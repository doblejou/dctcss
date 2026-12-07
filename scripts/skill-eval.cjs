"use strict";

const { spawnSync } = require("node:child_process");
const { existsSync } = require("node:fs");
const { resolve } = require("node:path");
const briefs = require("./skill-briefs.json");

const [mode, directory, manifest] = process.argv.slice(2);
if (mode === "briefs")
{
  for (const { id, titulo, encargo, revisar } of briefs)
  {
    console.log(`\n## ${id}: ${titulo}\n\n${encargo}\n`);
    revisar.forEach(item => console.log(`- [ ] ${item}`));
  }
}
else if (mode === "score" && directory)
{
  let failures = 0;
  for (const { id, revisar } of briefs)
  {
    console.log(`\n## ${id}`);
    const artifact = resolve(directory, id, "index.html");
    if (!existsSync(artifact))
    {
      console.error(`Falta ${artifact}`);
      failures += 1;
      continue;
    }

    const check = spawnSync("php", [
      resolve(__dirname, "dctcss-validate.php"), "--manifest", manifest || resolve(__dirname, "../src/dctcss-api.json"), artifact,
    ], { stdio: "inherit" });
    if (check.error) throw check.error;
    if (check.status !== 0) failures += 1;
    console.log("Revisión manual pendiente (móvil, escritorio y teclado):");
    revisar.forEach(item => console.log(`- [ ] ${item}`));
  }

  process.exitCode = Number(failures > 0);
}
else
{
  console.error("Uso: skill-eval.cjs briefs | score DIRECTORIO [MANIFIESTO]");
  process.exitCode = 2;
}
