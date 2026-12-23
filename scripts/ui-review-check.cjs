"use strict";

const assert = require("node:assert/strict");
const { readFileSync } = require("node:fs");
const { resolve } = require("node:path");
const { pathToFileURL } = require("node:url");
const { chromium } = require("playwright");
const { compare, inventory } = require("./ui-contract.cjs");
const { findObstructions, contrastPairings } = require("./ui-review.cjs");

const publicDirectory = resolve(process.argv[2]);
const gallery = pathToFileURL(resolve(publicDirectory, "ejemplos.html")).href;
const recipes = readFileSync(resolve(__dirname, "../docs/RECIPES.md"), "utf8");

async function checkForm(page)
{
  await page.goto(gallery);
  const section = recipes.split(/^## /m).find(text => text.startsWith("Formulario que conserva los valores al fallar\n"));
  const [html, js] = ["html", "js"].map(language => section.match(new RegExp(`^\\x60{3}${language}\\n(.*?)^\\x60{3}$`, "ms"))[1]);
  await page.setContent(html);
  const snapshot = await inventory(page);
  await page.addScriptTag({ content: js });
  assert.equal(await page.locator(":focus").getAttribute("aria-labelledby"), "contact-error-title");
  await page.keyboard.press("Tab");
  await page.keyboard.press("Enter");
  await page.waitForFunction(() => document.activeElement?.id === "recovery-email");
  const email = page.locator("#recovery-email");
  await email.fill("incorrecto");
  assert.equal(await email.getAttribute("aria-invalid"), "true");
  await email.fill("nuevo@example.com");
  await email.fill("final@example.com");
  assert.equal(await email.getAttribute("aria-describedby"), "recovery-email-help");
  assert.equal(await email.getAttribute("aria-invalid"), null);
  assert.equal(await page.locator("#recovery-name").inputValue(), "Noa Vidal");
  assert.equal(await page.locator("#recovery-topic").inputValue(), "support");
  assert.equal(await page.locator("#recovery-message").inputValue(), "Necesito cambiar el correo de facturación.");
  assert.equal(await page.locator('[name="terms"]').isChecked(), true);
  assert.deepEqual(compare(snapshot, await inventory(page)), ['Destino retirado: "#recovery-email"']);
  await email.evaluate(element => { element.name = "renamed"; });
  assert.ok(compare(snapshot, await inventory(page)).some(finding => finding.startsWith("Campo retirado")));
  const moved = structuredClone(snapshot);
  moved.forms[0].method = "get";
  assert.ok(compare(snapshot, moved).some(finding => finding.startsWith("Formulario retirado")));
}

async function checkObstructions(page)
{
  await page.setContent(`
    <button id="hidden-focus" style="position:absolute;top:15px;left:15px">Campo cubierto</button>
    <p id="hidden-text" style="position:absolute;top:60px;left:15px">Texto cubierto</p>
    <button id="visible-focus" style="position:absolute;top:150px;left:15px">Campo visible</button>
    <div id="cover" style="position:fixed;inset:0 0 auto;height:130px;background:white"></div>`);
  assert.ok((await findObstructions(page)).some(finding => finding.includes("#hidden-text") && finding.includes("#cover")));
  await page.keyboard.press("Tab");
  assert.match((await findObstructions(page, true)).join(), /#hidden-focus.*#cover/);
  await page.keyboard.press("Tab");
  assert.deepEqual(await findObstructions(page, true), []);
}

async function checkFocusContrast(page)
{
  for (const scheme of ["light", "dark"])
  {
    await page.emulateMedia({ colorScheme: scheme });
    await page.setContent(`
      <article class="dct-card dct-is-elevated"><div class="dct-card-body">
        <p id="card-copy">Ficha del pedido</p><button class="dct-button" type="button" id="card-action">Abrir ficha</button>
      </div></article>
      <section id="brand"><p id="brand-copy">Catálogo</p><button class="dct-button" type="button" id="brand-action">Ver catálogo</button></section>
      <button class="dct-button" id="trigger" type="button" popovertarget="info">Detalles</button>
      <div class="dct-popover" id="info" popover><p id="pop-copy">Detalles del pedido</p><button class="dct-button" type="button" id="pop-action">Cerrar detalles</button></div>
      <style>#brand { padding: 1rem; background: #19332c; color: #e2fff4; --dct-color-focus: #a4ffdc; }</style>`);
    await page.addStyleTag({ path: resolve(publicDirectory, "downloads/dct.min.css") });
    await page.keyboard.press("Tab");
    for (const id of ["card-action", "brand-action", "pop-action"])
    {
      if (id === "pop-action") await page.locator("#trigger").press("Enter");
      await page.locator(`#${id}`).focus();
      const [pairing] = await contrastPairings(page, `#${id}`, "focus");
      assert.ok(pairing.ratio >= 3, `${scheme} / ${id}: contraste de foco ${JSON.stringify(pairing)}`);
    }

    for (const pairing of await contrastPairings(page, "#card-copy, #brand-copy, #pop-copy", "text"))
    {
      assert.ok(pairing.ratio >= 4.5, `${scheme} / ${pairing.name}: contraste del texto ${JSON.stringify(pairing)}`);
    }

    await page.locator("#brand").evaluate(element => { element.style.setProperty("--dct-color-focus", "#19332c"); });
    await page.locator("#pop-action").press("Escape");
    await page.locator("#brand-action").focus();
    const [pairing] = await contrastPairings(page, "#brand-action", "focus");
    assert.ok(pairing.ratio < 3, "Debe detectar un foco indistinguible del fondo");
  }
}

async function checkTableAndQueue(page)
{
  await page.goto(gallery);
  const queue = page.locator("#estados-de-la-cola details");
  assert.equal(await queue.count(), 5);
  await queue.nth(1).locator("summary").press("Enter");
  assert.equal(await queue.nth(1).getAttribute("open"), "");
  await queue.last().locator("summary").press("Enter");
  await queue.nth(2).locator("summary").press("Enter");
  await queue.nth(2).getByRole("link").press("Enter");
  await page.locator("#cola-datos").waitFor({ state: "visible" });
  const table = page.locator("#identidad-de-fila .dct-table-wrap");
  const header = table.locator("tbody th").first();
  assert.equal(await header.evaluate(element => getComputedStyle(element).position), "sticky");

  for (const direction of ["ltr", "rtl"])
  {
    await page.evaluate((dir) =>
    {
      document.documentElement.dir = dir;
      document.documentElement.lang = dir === "rtl" ? "ar" : "es";
      document.querySelectorAll(".app-order-table tbody td")[2].textContent =
        dir === "rtl" ? "بانتظار تأكيد عنوان التسليم من المستودع الإقليمي" : "Pendiente de confirmación de dirección desde el almacén regional";
      const amount = new Intl.NumberFormat(dir === "rtl" ? "ar-EG" : "es-ES", { style: "currency", currency: "EUR" });
      document.querySelector(".app-order-table tbody td.dct-is-numeric").textContent = amount.format(125.2);
      document.querySelector('label[for="recovery-email"]').textContent = dir === "rtl"
        ? "عنوان البريد الإلكتروني المخصص لإشعارات جهة الاتصال"
        : "Correo electrónico para los avisos de esta persona de contacto";
    }, direction);
    const result = await table.evaluate((element, dir) =>
    {
      element.scrollLeft = dir === "rtl" ? -10000 : 10000;
      const wrapper = element.getBoundingClientRect();
      const link = element.querySelector('th[scope="row"] a').getBoundingClientRect();
      return { moved: element.scrollLeft !== 0, visible: link.left >= wrapper.left && link.right <= wrapper.right };
    }, direction);
    assert.deepEqual(result, { moved: true, visible: true }, direction);
    assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), true, direction);
    await page.locator('#recuperacion-formulario a[href="#recovery-email"]').press("Enter");
    await page.waitForFunction(() => document.activeElement?.id === "recovery-email");
  }

  await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
  assert.equal(await header.evaluate(element => getComputedStyle(element).position), "static");
  assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), true, "Texto al 200 %");
}

async function checkExpandedDesktopNavigation(page)
{
  await page.setViewportSize({ width: 1024, height: 768 });
  await page.goto(gallery);
  await page.emulateMedia({ reducedMotion: "reduce" });
  await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
  await page.waitForFunction(() =>
  {
    const header = document.querySelector(".site-header");
    const root = getComputedStyle(document.documentElement);
    return parseFloat(root.scrollPaddingTop) > header.getBoundingClientRect().height;
  });
  await page.locator('.site-desktop-index a[href="#componentes"]').press("Enter");
  await page.waitForFunction(() => location.hash === "#componentes");
  const layout = await page.evaluate(() =>
  {
    const heading = document.querySelector("#componentes h2").getBoundingClientRect();
    const header = document.querySelector(".site-header");
    return {
      sticky: getComputedStyle(header).position === "sticky",
      headingVisible: heading.top >= header.getBoundingClientRect().bottom && heading.bottom <= innerHeight,
      overflow: document.documentElement.scrollWidth > innerWidth + 1,
    };
  });
  assert.deepEqual(layout, { sticky: true, headingVisible: true, overflow: false });
  await page.emulateMedia({ reducedMotion: null });
}

async function checkGallery(browser, javaScriptEnabled)
{
  const page = await browser.newPage({ javaScriptEnabled, reducedMotion: "reduce", viewport: { width: 320, height: 800 } });
  await page.goto(gallery);
  assert.equal(await page.locator('button[aria-haspopup="dialog"]:visible').count(), javaScriptEnabled ? 2 : 0);
  const index = page.locator(".site-mobile-index");
  await index.locator("summary").press("Enter");
  await index.locator('a[href="#sectores"]').press("Enter");
  await page.waitForURL(/#sectores$/);
  if (javaScriptEnabled)
  {
    assert.equal(await index.evaluate(element => element.open), false);
    assert.ok((await page.locator("#sectores").boundingBox()).y >= (await index.boundingBox()).height);
  }

  const panels = page.locator("#sectores > details");
  assert.equal(await panels.count(), 5);
  for (const panel of await panels.all())
  {
    await panel.locator(":scope > summary").press("Enter");
    assert.ok(await panel.locator("pre code").isVisible());
    assert.equal(await panel.locator("[data-site-copy]").isVisible(), javaScriptEnabled);
  }

  if (javaScriptEnabled)
  {
    const basket = page.locator("#tienda output");
    await page.locator("[data-price]").first().selectOption("2");
    await page.locator("[data-price]").last().selectOption("1");
    assert.equal(await basket.innerText(), "Total de la cesta: 26 €");
    await page.locator("#agenda input").last().check();
    assert.match(await page.locator("#agenda output").innerText(), /11:00/);
    await page.locator("#restaurante select").first().selectOption("4 personas");
    assert.match(await page.locator("#restaurante output").innerText(), /4 personas.*96 €/);
    await page.locator("#empresa select").first().selectOption("Local comercial");
    assert.match(await page.locator("#empresa output").innerText(), /Local comercial/);
    await page.locator("#revision input").last().check();
    assert.equal(await page.locator("#revision-count").innerText(), "2 de 3");
    await page.locator("#validation-email").fill("correo@example.com");
    assert.equal(await page.locator("#validation-email").getAttribute("aria-invalid"), "false");
    await page.locator("#validation-user").fill("a");
    assert.equal(await page.locator("#validation-user").getAttribute("aria-invalid"), "true");
    await page.locator("#application-period").selectOption("week");
    await page.locator("#application-owner").fill("Almacén");
    await page.locator('#application-settings [name="risk-only"]').check();
    await page.locator("#application-dialog-trigger").press("Enter");
    assert.equal(await page.locator("#report-summary").innerText(), "Esta semana · Almacén · Solo pedidos retenidos");
    await page.keyboard.press("Escape");
  }

  await page.locator('#button button[popovertarget="atlas-preview"]').first().press("Enter");
  assert.ok(await page.locator("#atlas-preview").isVisible());
  await page.keyboard.press("Escape");
  assert.ok(await page.locator("#application-orders").evaluate(section =>
    section.querySelector("tbody td:nth-child(3)").getBoundingClientRect().right <= section.getBoundingClientRect().right));
  await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
  assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1));
  await page.close();
}

async function main()
{
  const browser = await chromium.launch();
  try
  {
    const page = await browser.newPage({ viewport: { width: 430, height: 900 } });
    await checkForm(page);
    await checkObstructions(page);
    await checkFocusContrast(page);
    await checkTableAndQueue(page);
    await checkExpandedDesktopNavigation(page);
    await checkGallery(browser, true);
    await checkGallery(browser, false);
    await page.setViewportSize({ width: 320, height: 900 });
    for (const slug of ["index", "empezar-con-ia"])
    {
      await page.goto(pathToFileURL(resolve(publicDirectory, `${slug}.html`)).href);
      if (slug === "index")
      {
        await page.locator(".site-hero-demo summary").press("Enter");
        await page.locator(".site-hero-demo input").last().check();
        assert.equal(await page.locator("#atlas-count").innerText(), "3 de 3");
        assert.equal(await page.locator(".site-hero-demo .dct-badge").innerText(), "Completado");
      }

      await page.evaluate(() => { document.documentElement.style.fontSize = "200%"; });
      assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), true,
        `${slug}: el encabezado del ejemplo copiable debe envolver con texto al 200 %`);
    }

    console.log("Recuperación, inventario, oclusión, contraste y tabla móvil verificados.");
  }
  finally
  {
    await browser.close();
  }
}

main().catch(error =>
{
  console.error(error);
  process.exitCode = 1;
});
