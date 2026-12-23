"use strict";

const assert = require("node:assert/strict");
const { readFileSync } = require("node:fs");
const { resolve } = require("node:path");
const { pathToFileURL } = require("node:url");
const { chromium, firefox, webkit } = require("playwright");

const recipes = readFileSync(resolve(__dirname, "../docs/RECIPES.md"), "utf8");

function recipeHtml(heading)
{
  const section = recipes.split(/^## /m).find((text) => text.startsWith(`${heading}\n`));
  const snippet = section?.match(/^```html\n(.*?)^```$/ms)?.[1];
  assert.ok(snippet, `Falta el ejemplo HTML de ${heading}`);
  return snippet;
}

async function checkInteractiveRecipes(browser)
{
  const page = await browser.newPage({ viewport: { width: 390, height: 844 } });
  await page.setContent(recipeHtml("Shell administrativo responsive") + recipeHtml("Navbar interactiva"));

  const menuToggle = page.locator('[aria-controls="main-menu"]');
  const menu = page.locator("#main-menu");
  const adminMenu = page.locator("#admin-menu");
  assert.equal(await menu.isHidden(), true);
  assert.equal(await adminMenu.isHidden(), true);
  await menuToggle.click();
  assert.equal(await menuToggle.getAttribute("aria-expanded"), "true");
  assert.equal(await menu.isVisible(), true);
  assert.equal(await adminMenu.isHidden(), true);

  await page.setViewportSize({ width: 1440, height: 900 });
  await menuToggle.waitFor({ state: "hidden" });
  assert.equal(await adminMenu.isVisible(), true);
  await page.setViewportSize({ width: 390, height: 844 });
  await menuToggle.waitFor({ state: "visible" });
  assert.equal(await menuToggle.getAttribute("aria-expanded"), "false");
  assert.equal(await menu.isHidden(), true);

  await page.setContent(recipeHtml("Confirmación con diálogo"));
  const trigger = page.locator("#delete-project");
  const dialog = page.locator("#delete-dialog");
  await trigger.click();
  await dialog.locator('[value="confirm"]').click();
  await dialog.waitFor({ state: "hidden" });
  assert.equal(await dialog.evaluate((element) => element.returnValue), "confirm");
  await trigger.click();
  await page.keyboard.press("Escape");
  await dialog.waitFor({ state: "hidden" });
  assert.equal(await dialog.evaluate((element) => element.returnValue), "");
  await page.waitForFunction(() => document.activeElement?.id === "delete-project");
}

async function checkDetailList(browser)
{
  const css = readFileSync(resolve(process.argv[2], "downloads/dct.min.css"), "utf8");
  const page = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 900, height: 600 } });
  try
  {
    await page.setContent(`<!doctype html><html lang="es"><style>${css}</style>${recipeHtml("Lista compacta de pares")}`);
    const list = page.locator(".dct-detail-list");
    const pairs = list.locator(".dct-detail-pair");
    const comfortableGap = await list.evaluate(element => parseFloat(getComputedStyle(element).gap));
    const lightLabel = await pairs.first().locator("dt").evaluate(term => getComputedStyle(term).color);
    const wideRows = await pairs.evaluateAll(items => items.map(item => item.offsetTop));
    assert.equal(new Set(wideRows).size, 1, "Los pares deben caber en una fila ancha");

    await page.evaluate(() =>
    {
      document.documentElement.dataset.dctTheme = "dark";
      document.documentElement.dataset.dctDensity = "compact";
    });
    const compactGap = await list.evaluate(element => parseFloat(getComputedStyle(element).gap));
    assert.ok(compactGap < comfortableGap, "La densidad compacta debe reducir la separación");
    assert.notEqual(await pairs.first().locator("dt").evaluate(term => getComputedStyle(term).color), lightLabel);

    await page.setViewportSize({ width: 240, height: 600 });
    await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
    const narrowRows = await pairs.evaluateAll(items => items.map(item => item.offsetTop));
    assert.ok(new Set(narrowRows).size > 1, "Los pares deben pasar a otra fila en un ancho estrecho");
    assert.equal(await pairs.evaluateAll(items => items.every(pair =>
    {
      const [term, value] = pair.children;
      return term.getBoundingClientRect().bottom <= value.getBoundingClientRect().top
        && pair.scrollWidth <= pair.clientWidth + 1;
    })), true, "Cada etiqueta debe quedar sobre su valor y el par no debe desbordarse");
    const emailLines = await pairs.last().locator("dd").evaluate(value =>
    {
      const text = document.createRange();
      text.selectNodeContents(value);
      return text.getClientRects().length;
    });
    assert.ok(emailLines > 1, "El correo debe partirse en varias líneas");
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth), true);
  }
  finally
  {
    await page.close();
  }
}

async function checkDistributedPanel(browser)
{
  const css = readFileSync(resolve(process.argv[2], "downloads/dct.min.css"), "utf8");
  const api = JSON.parse(readFileSync(resolve(process.argv[2], "downloads/dctcss-api.json"), "utf8"));
  const page = await browser.newPage({ reducedMotion: "reduce" });
  try
  {
    await page.setContent(`<!doctype html><html lang="es"><style>${css}</style>
      ${recipeHtml("Panel de administración")}
      <button type="button" class="dct-button dct-is-icon-only" aria-label="Seguir" aria-pressed="false">
        <svg class="dct-icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" fill="currentColor"/></svg>
      </button>`);
    await page.evaluate(() =>
    {
      document.getElementById("stock-tools").hidden = false;
      document.getElementById("stock-pages").hidden = false;
    });

    for (const zoom of [100, 200])
    {
      await page.evaluate(value => { document.documentElement.style.fontSize = `${value}%`; }, zoom);
      for (const width of [1440, 390, 320])
      {
        await page.setViewportSize({ width, height: 844 });
        const contentWidth = await page.evaluate(() => document.documentElement.scrollWidth);
        assert.ok(contentWidth <= width + 1, `Panel sin CSS de la web: ${contentWidth}px a ${width}px y ${zoom}%`);
        const visible = await page.evaluate(classes =>
        {
          const samples = classes.map(({ name, elements }) =>
          {
            const node = document.createElement(elements?.[0] ?? "div");
            node.className = name.slice(1);
            node.hidden = true;
            document.body.append(node);
            return node;
          });
          const failures = samples.filter(node => getComputedStyle(node).display !== "none").map(node => node.className);
          for (const node of samples) node.remove();
          return failures;
        }, api.classes);
        assert.deepEqual(visible, [], `hidden debe prevalecer a ${width}px`);
      }
    }

    if (browser.browserType().name() === "chromium")
    {
      await page.emulateMedia({ forcedColors: "active" });
      const icon = page.locator("button.dct-is-icon-only");
      const before = await icon.screenshot();
      await icon.evaluate(node => node.setAttribute("aria-pressed", "true"));
      assert.ok(!before.equals(await icon.screenshot()), "Debe distinguirse el icono pulsado con colores forzados");
    }
  }
  finally
  {
    await page.close();
  }
}

async function checkInventory(browser)
{
  const page = await browser.newPage({ viewport: { width: 1440, height: 900 }, reducedMotion: "reduce" });
  page.setDefaultTimeout(5000);
  await page.goto(pathToFileURL(resolve(process.argv[2], "ejemplos.html")).href + "#administracion");
  const panel = page.locator("#stock-panel");
  const table = panel.locator("#stock-table");
  const rows = table.locator("tbody tr:visible");
  const summary = panel.locator(".dct-pagination-summary");
  const sidebar = panel.locator("aside");
  const filter = panel.getByRole("button", { name: "Filtrar" });
  const first = panel.getByRole("button", { name: "Seguir Cajas" });
  assert.equal(await sidebar.evaluate(node => getComputedStyle(node).position), "sticky");
  assert.equal(await rows.count(), 2);
  assert.equal(await rows.first().locator(".dct-meta").textContent(), "Urgente");
  assert.equal(await rows.last().locator(".dct-meta").textContent(), "Normal");
  assert.ok(await rows.first().locator("td.dct-is-actions button").isVisible());
  assert.equal(await panel.locator(".dct-progress-segment").first().evaluate(node =>
    Math.round(100 * node.getBoundingClientRect().width / node.parentElement.getBoundingClientRect().width)), 40);
  await first.press("Space");
  assert.equal(await first.getAttribute("aria-pressed"), "true");
  assert.equal(await first.evaluate(node => getComputedStyle(node).textDecorationLine), "underline");
  const detail = rows.first().locator("summary");
  await detail.press("Enter");
  assert.ok(await detail.evaluate(node => node.parentElement.open));
  await panel.getByRole("link", { name: /Siguiente/ }).press("Enter");
  assert.equal(await summary.textContent(), "3–4 de 5");
  assert.ok(await table.evaluate(node => document.activeElement === node && node.matches(":focus-visible")));
  const input = panel.locator("#stock-page");
  await input.fill("3");
  await input.press("Enter");
  assert.equal(await summary.textContent(), "5–5 de 5");
  assert.equal(await rows.count(), 1);
  await panel.locator('[value="disponible"]').check();
  await filter.click();
  assert.equal(await summary.textContent(), "1–2 de 3");
  await panel.getByRole("link", { name: /Siguiente/ }).click();
  assert.equal(await summary.textContent(), "3–3 de 3");
  await panel.locator("#stock-query").fill("Cajas");
  await filter.click();
  assert.ok(await table.isHidden());
  assert.ok(await panel.locator(".dct-pagination-list").isHidden());
  const destination = await sidebar.getByRole("link", { name: "Artículos" }).getAttribute("href");
  assert.ok(await page.locator(destination).isVisible());
  assert.match(await page.locator(destination).innerText(), /Ningún artículo coincide/);
  await panel.getByRole("button", { name: "Limpiar" }).click();
  assert.equal(await first.getAttribute("aria-pressed"), "true");
  await page.setViewportSize({ width: 320, height: 800 });
  assert.equal(await sidebar.evaluate(node => getComputedStyle(node).position), "static");
  assert.equal(await panel.locator(".dct-pagination-label").first().evaluate(node => node.offsetWidth), 1);
  await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
  assert.ok(await panel.evaluate(node => node.scrollWidth <= node.clientWidth + 1));
  await page.setContent(recipeHtml("Selección múltiple con buscador"));
  await page.locator("summary").press("Enter");
  await page.locator("#zone-query").fill("Norte");
  await page.locator('[value="all"]').click();
  assert.deepEqual(await page.locator("input[type=checkbox]").evaluateAll(items => items.map(item => item.checked)), [true, false]);
  await page.locator('[value="none"]').click();
  assert.equal(await page.locator("input:checked").count(), 0);
  await page.close();
}

async function checkRecipes(engine)
{
  const browser = await engine.launch();
  try
  {
    const page = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 1440, height: 900 } });
    await page.goto(pathToFileURL(resolve(process.argv[2], "ejemplos.html")).href);
    assert.equal(await page.locator("#stock-table tbody tr:visible").count(), 5);
    assert.ok(await page.locator("#stock-tools").isHidden());
    const panels = page.locator("#resumen-contenedor .app-resumen-entrega");
    const columns = await panels.evaluateAll(items => items.map(item => getComputedStyle(item).gridTemplateColumns.split(" ").length));
    assert.deepEqual(columns, [1, 2], "Una misma ventana debe mostrar una y dos columnas");

    const details = page.locator("#acordeones-exclusivos details");
    const summaries = details.locator("summary");
    await summaries.nth(0).focus();
    await page.keyboard.press("Tab");
    assert.equal(await summaries.nth(1).evaluate(item => item === document.activeElement), true);
    await page.keyboard.press("Enter");
    assert.deepEqual(await details.evaluateAll(items => items.map(item => item.open)), [false, true, true, false]);
    await summaries.nth(3).press("Space");
    assert.deepEqual(await details.evaluateAll(items => items.map(item => item.open)), [false, true, false, true]);

    await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
    for (const width of [390, 320])
    {
      await page.setViewportSize({ width, height: 844 });
      assert.equal(await panels.evaluateAll(items => items.every(item =>
        getComputedStyle(item).gridTemplateColumns.split(" ").length === 1 && item.scrollWidth <= item.clientWidth + 1)), true);
      assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth + 1), true,
        `La galería no debe desbordarse a ${width} px al ampliar el texto`);
    }

    await page.goto(pathToFileURL(resolve(process.argv[2], "empezar-con-ia.html")).href);
    const copyButton = page.locator("[data-site-copy]").first();
    assert.ok(await copyButton.count(), "La guía debe incluir un ejemplo copiable");
    assert.equal(await copyButton.isVisible(), false, "Sin JavaScript el botón de copia debe permanecer oculto");
    await checkDetailList(browser);
    await checkInteractiveRecipes(browser);
    await checkDistributedPanel(browser);
    await checkInventory(browser);
    console.log(`${engine.name()} ${browser.version()}: recetas con y sin JavaScript verificadas`);
  }
  finally
  {
    await browser.close();
  }

}

(async () =>
{
  for (const engine of [chromium, firefox, webkit])
  {
    await checkRecipes(engine);
  }

})().catch(error =>
{
  console.error(error);
  process.exitCode = 1;
});
