"use strict";

const statusRegion = document.querySelector("[data-site-status]");
let statusTimer;

document.querySelectorAll("#validacion input").forEach((input) =>
{
  const field = input.closest(".dct-field");
  const help = field.querySelector(".dct-help");
  const error = input.type === "email"
    ? "Introduce una dirección de correo válida."
    : "Usa de 3 a 20 letras sin tilde, números, guiones o guiones bajos.";
  input.readOnly = false;
  input.required = true;
  const validate = () =>
  {
    const valid = input.validity.valid;
    field.classList.toggle("dct-is-success", valid);
    field.classList.toggle("dct-is-error", !valid);
    input.setAttribute("aria-invalid", String(!valid));
    const message = valid ? "Formato válido." : error;
    if (help.textContent !== message) help.textContent = message;
  };

  input.addEventListener("input", validate);
  validate();
});

const reportButton = document.getElementById("application-dialog-trigger");
reportButton?.addEventListener("click", () =>
{
  const period = document.getElementById("application-period").selectedOptions[0].textContent;
  const owner = document.getElementById("application-owner").value.trim() || "Todos los equipos";
  const retained = document.querySelector('#application-settings [name="risk-only"]').checked;
  document.getElementById("report-summary").textContent =
    `${period} · ${owner} · ${retained ? "Solo pedidos retenidos" : "Todos los pedidos"}`;
});

document.querySelectorAll("[data-checklist]").forEach((list) =>
{
  const tasks = list.querySelectorAll('input[type="checkbox"]');
  const progress = list.querySelector("progress");
  const count = document.getElementById(list.dataset.checklist);
  const badge = list.querySelector(".dct-badge");
  const update = () =>
  {
    const done = list.querySelectorAll("input:checked").length;
    count.textContent = `${done} de ${tasks.length}`;
    progress.value = done;
    if (badge)
    {
      badge.textContent = done === tasks.length ? "Completado" : "En curso";
      badge.classList.toggle("dct-is-success", done === tasks.length);
      badge.classList.toggle("dct-is-info", done !== tasks.length);
    }

  };

  for (const task of tasks) task.disabled = false;
  progress.parentElement.hidden = false;
  list.addEventListener("change", update);
  update();
});

document.querySelectorAll('button[aria-haspopup="dialog"][aria-controls]').forEach((button) =>
{
  const dialog = document.getElementById(button.getAttribute("aria-controls"));
  if (!(dialog instanceof HTMLDialogElement)) return;

  button.hidden = false;
  button.addEventListener("click", () =>
  {
    dialog.addEventListener("close", () => button.focus(), { once: true });
    dialog.returnValue = "";
    dialog.showModal();
  });
});

document.querySelectorAll("[data-preview]").forEach((fields) =>
{
  const summary = document.createElement("output");
  fields.append(summary);
  const products = fields.querySelectorAll("[data-price]");
  const update = () =>
  {
    if (products.length)
    {
      let total = 0;
      for (const product of products)
      {
        total += Number(product.value) * Number(product.dataset.price);
      }

      summary.textContent = total ? `Total de la cesta: ${total} €` : "La cesta está vacía";
      return;
    }

    const choices = Array.from(fields.querySelectorAll("select, input:checked"), field => field.value);
    if (fields.dataset.menuPrice)
    {
      choices.push(`${Number.parseInt(choices[0], 10) * Number(fields.dataset.menuPrice)} €`);
    }

    summary.textContent = `${fields.dataset.preview}: ${choices.join(" · ")}`;
  };

  fields.addEventListener("change", update);
  update();
});

const galleryIndex = document.querySelector(".site-page-ejemplos .site-mobile-index");
if (galleryIndex)
{
  galleryIndex.classList.add("site-index-enhanced");
  galleryIndex.addEventListener("click", (event) =>
  {
    if (event.target.closest("a")) galleryIndex.open = false;
  });

  galleryIndex.addEventListener("focusout", (event) =>
  {
    if (event.relatedTarget && !galleryIndex.contains(event.relatedTarget)) galleryIndex.open = false;
  });

  galleryIndex.addEventListener("keydown", (event) =>
  {
    if (event.key === "Escape")
    {
      galleryIndex.open = false;
      galleryIndex.querySelector("summary").focus();
    }
  });
}

function setStatus(message)
{
  if (!statusRegion) return;
  window.clearTimeout(statusTimer);
  statusRegion.textContent = "";
  statusTimer = window.setTimeout(() =>
  {
    statusRegion.textContent = message;
  }, 20);
}

document.querySelectorAll("[data-site-copy]").forEach((button) =>
{
  const code = document.getElementById(button.dataset.siteCopy);
  if (!code) return;

  const originalText = button.textContent;
  const context = button.getAttribute("aria-label")?.replace(/^Copiar\s+/i, "") || "el código";
  let resetTimer;
  let copying = false;

  button.hidden = false;
  button.addEventListener("click", async () =>
  {
    if (copying) return;
    copying = true;
    window.clearTimeout(resetTimer);
    button.textContent = originalText;

    try
    {
      await navigator.clipboard.writeText(code.textContent);
      button.textContent = "Copiado";
      resetTimer = window.setTimeout(() =>
      {
        button.textContent = originalText;
      }, 2000);
      setStatus(`Se ha copiado ${context} al portapapeles.`);
    }
    catch
    {
      const selection = window.getSelection();
      if (!selection)
      {
        setStatus(`No se pudo copiar ${context} automáticamente.`);
        return;
      }

      selection.selectAllChildren(code);
      setStatus(`No se pudo copiar ${context} automáticamente. El código queda seleccionado para copiarlo manualmente.`);
    }
    finally
    {
      copying = false;
    }

  });
});

const desktopNavbar = window.matchMedia("(min-width: 64rem)");

document.querySelectorAll("[data-site-navbar-toggle]").forEach((toggle) =>
{
  const menu = document.getElementById(toggle.getAttribute("aria-controls"));
  if (!menu) return;

  const setExpanded = (expanded) =>
  {
    menu.hidden = !expanded;
    toggle.setAttribute("aria-expanded", String(expanded));
  };

  const syncNavbar = () =>
  {
    toggle.hidden = desktopNavbar.matches;
    setExpanded(desktopNavbar.matches);
  };

  toggle.addEventListener("click", () =>
  {
    if (!desktopNavbar.matches) setExpanded(menu.hidden);
  });

  desktopNavbar.addEventListener("change", syncNavbar);
  syncNavbar();
});

const siteHeader = document.querySelector(".site-header");
if (siteHeader && "ResizeObserver" in window)
{
  const root = document.documentElement;
  const syncHeader = () =>
  {
    const height = siteHeader.offsetHeight;
    root.style.setProperty("--site-header-height", `${height}px`);
    root.classList.toggle("site-has-sticky-header", height <= window.innerHeight / 2);
  };

  new ResizeObserver(syncHeader).observe(siteHeader);
  window.addEventListener("resize", syncHeader);
  syncHeader();
}
