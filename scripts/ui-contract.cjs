"use strict";

const { spawnSync } = require("node:child_process");
const { readFileSync, writeFileSync, mkdtempSync, rmSync } = require("node:fs");
const { tmpdir } = require("node:os");
const { join, resolve } = require("node:path");
const { pathToFileURL } = require("node:url");
const { chromium } = require("playwright");

const validator = resolve(__dirname, "dctcss-validate.php");
const defaultManifest = resolve(__dirname, "../src/dctcss-api.json");

function inventory(page)
{
  return page.evaluate(() =>
  {
    function destination(value)
    {
      if (value === null) return "(actual)";
      if (location.protocol === "file:")
      {
        if (!/^(?:\w+:|\/\/)/.test(value)) return value;
      }

      const url = new URL(value, document.baseURI);
      if (url.origin !== location.origin) return url.href;
      return url.pathname + url.search + url.hash;
    }

    const links = [...document.querySelectorAll("a[href]")].map(link => destination(link.getAttribute("href")));
    const forms = [...document.forms].map(form =>
    {
      const fields = [...form.elements]
        .filter(control => /^(INPUT|SELECT|TEXTAREA|BUTTON)$/.test(control.tagName))
        .map(control => [control.tagName.toLowerCase(), control.type, control.name, control.getAttribute("formmethod"),
          control.hasAttribute("formaction") ? destination(control.getAttribute("formaction")) : null]);
      return { id: form.id || null, action: destination(form.getAttribute("action")), method: form.method, fields };
    });
    const hooks = [...document.querySelectorAll("[data-testid], [data-test], [data-cy]")].flatMap(element =>
      ["data-testid", "data-test", "data-cy"].filter(name => element.hasAttribute(name)).map(name => [name, element.getAttribute(name)]));
    return { links, forms, hooks };
  });
}

function compare(previous, current)
{
  const findings = [];
  function subset(label, original, actual)
  {
    const counts = new Map();
    for (const entry of actual)
    {
      const key = JSON.stringify(entry);
      counts.set(key, (counts.get(key) || 0) + 1);
    }

    for (const entry of original)
    {
      const key = JSON.stringify(entry);
      const count = counts.get(key) || 0;
      if (count > 0) counts.set(key, count - 1);
      else findings.push(`${label}: ${key}`);
    }
  }

  subset("Destino retirado", previous.links, current.links);
  subset("Selector de prueba retirado", previous.hooks, current.hooks);
  const candidates = [...current.forms];
  for (const form of previous.forms)
  {
    const matching = candidates.map((candidate, index) => ({ candidate, index })).filter(({ candidate }) =>
      form.id ? candidate.id === form.id : candidate.action === form.action && candidate.method === form.method);
    const match = matching.find(({ candidate }) => candidate.action === form.action && candidate.method === form.method &&
      form.fields.every(field => candidate.fields.some(item => JSON.stringify(item) === JSON.stringify(field)))) ?? matching[0];
    if (!match)
    {
      findings.push(`Formulario retirado: ${form.id || `${form.method} ${form.action}`}`);
      continue;
    }

    candidates.splice(match.index, 1);
    if (match.candidate.action !== form.action || match.candidate.method !== form.method)
    {
      findings.push(`Destino o método modificado: ${form.id || form.action}`);
    }

    subset(`Campo retirado o modificado (${form.id || form.action})`, form.fields, match.candidate.fields);
  }

  return findings;
}

function routeUrl(target)
{
  if (!/^https?:\/\//i.test(target)) return pathToFileURL(resolve(target));
  const url = new URL(target);
  if (!["localhost", "127.0.0.1", "[::1]"].includes(url.hostname) || url.username || url.password)
  {
    throw new Error("Indica un archivo local o la URL de un servidor de desarrollo local.");
  }

  return url;
}

async function main()
{
  const [mode, target, output, scenario] = process.argv.slice(2);
  const usage = "Uso: ui-contract.cjs record|compare RUTA JSON [ESCENARIO.json] | validate RUTA [MANIFIESTO|-] [ESCENARIO.json]";
  if (!["record", "compare", "validate"].includes(mode) || !target || (mode !== "validate" && !output)) throw new Error(usage);
  const url = routeUrl(target);
  const browser = await chromium.launch();
  try
  {
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });
    const response = await page.goto(url.href);
    if (response && !response.ok()) throw new Error(`La ruta devolvió HTTP ${response.status()}`);
    if (page.url() !== url.href && new URL(page.url()).origin !== url.origin) throw new Error("La ruta redirigió fuera del origen local.");
    if (scenario)
    {
      const steps = JSON.parse(readFileSync(scenario, "utf8"));
      for (const { click, visible } of steps)
      {
        if (typeof click === "string") await page.locator(click).click();
        if (typeof visible === "string") await page.locator(visible).waitFor({ state: "visible" });
      }
    }

    if (mode === "validate")
    {
      const temporary = mkdtempSync(join(tmpdir(), "dctcss-ui-"));
      try
      {
        const html = join(temporary, "rendered.html");
        writeFileSync(html, await page.content());
        const result = spawnSync("php", [validator, "--manifest", !output || output === "-" ? defaultManifest : output, html], { stdio: "inherit" });
        if (result.error) throw result.error;
        process.exitCode = result.status ?? 1;
      }
      finally
      {
        rmSync(temporary, { recursive: true, force: true });
      }

      return;
    }

    const snapshot = await inventory(page);
    if (mode === "record")
    {
      writeFileSync(output, `${JSON.stringify(snapshot, null, 2)}\n`, { flag: "wx" });
      console.log(`Inventario escrito en ${output}`);
      return;
    }

    const findings = compare(JSON.parse(readFileSync(output, "utf8")), snapshot);
    if (findings.length) console.error(findings.join("\n"));
    else console.log("Se conservaron los destinos, formularios, campos y selectores registrados.");
    process.exitCode = Number(findings.length > 0);
  }
  finally
  {
    await browser.close();
  }
}

if (require.main === module)
{
  main().catch(error =>
  {
    console.error(error.message);
    process.exitCode = 1;
  });
}

module.exports = { compare, inventory };
