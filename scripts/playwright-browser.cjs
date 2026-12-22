"use strict";

const { chromium } = require("playwright");

async function main() {
  const [mode, target, widthValue, heightValue, output, selector] = process.argv.slice(2);
  const width = Number.parseInt(widthValue, 10);
  const height = Number.parseInt(heightValue, 10);
  if (!mode || !target || !Number.isInteger(width) || !Number.isInteger(height)) {
    throw new Error("Usage: playwright-browser.cjs dump|screenshot URL WIDTH HEIGHT [OUTPUT [SELECTOR]]");
  }

  const browser = await chromium.launch({
    headless: true,
    args: ["--allow-file-access-from-files"],
  });
  try {
    const url = new URL(target);
    const reducedMotion = url.searchParams.has("reduced") ? "reduce" : "no-preference";
    const context = await browser.newContext({ viewport: { width, height }, reducedMotion });
    const page = await context.newPage();
    if (mode === "screenshot" && url.protocol === "file:") {
      await page.route(/^https?:\/\//, (route) => route.abort());
    }
    await page.goto(target, { waitUntil: "load" });

    if (mode === "dump") {
      await page.waitForSelector("body[data-browser-check]", { state: "attached", timeout: 10000 });
      process.stdout.write(await page.content());
      return;
    }
    if (mode === "screenshot" && output) {
      if (selector) {
        // Fixed navigation can overlap a section when it extends past the viewport.
        await page.locator(selector).screenshot({
          path: output,
          style: ".site-header, .site-mobile-index, .dct-skip-link { visibility: hidden; }",
        });
      } else {
        await page.screenshot({ path: output });
      }
      return;
    }
    throw new Error("Screenshot mode requires an output path.");
  } finally {
    await browser.close();
  }
}

main().catch((error) => {
  console.error(error instanceof Error ? error.message : String(error));
  process.exit(1);
});
