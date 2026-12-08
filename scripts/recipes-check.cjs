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

async function checkRecipes(engine)
{
  const browser = await engine.launch();
  try
  {
    const page = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 1440, height: 900 } });
    await page.goto(pathToFileURL(resolve(process.argv[2], "ejemplos.html")).href);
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
