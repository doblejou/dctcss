"use strict";

const statusRegion = document.querySelector("[data-site-status]");
const copyResetTimers = new WeakMap();
const copyOriginalLabels = new WeakMap();
let statusTimer;

const dialogSelector = 'button[aria-haspopup="dialog"][aria-controls]';

document.querySelectorAll(dialogSelector).forEach((button) =>
{
  const dialog = document.getElementById(button.getAttribute("aria-controls"));
  if (dialog instanceof HTMLDialogElement) button.hidden = false;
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

    const choices = fields.querySelectorAll("select, input:checked");
    summary.textContent = `${fields.dataset.preview}: ${Array.from(choices, field => field.value).join(" · ")}`;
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

document.querySelectorAll("[data-site-copy]").forEach((button) => {
  copyOriginalLabels.set(button, button.textContent);
  button.hidden = false;
});

function setStatus(message) {
  if (!statusRegion) return;
  window.clearTimeout(statusTimer);
  statusRegion.textContent = "";
  statusTimer = window.setTimeout(() => {
    statusRegion.textContent = message;
  }, 20);
}

document.addEventListener("click", async (event) => {
  const copyButton = event.target.closest("[data-site-copy]");
  if (copyButton) {
    const code = document.getElementById(copyButton.dataset.siteCopy);
    if (!code) return;

    const originalText = copyOriginalLabels.get(copyButton);
    const context = copyButton.getAttribute("aria-label")?.replace(/^Copiar\s+/i, "") || "codigo";

    try {
      await navigator.clipboard.writeText(code.textContent);
      copyButton.textContent = "Copiado";
      setStatus(`Se ha copiado ${context} al portapapeles.`);
    } catch {
      const selection = window.getSelection();
      if (!selection) {
        setStatus(`No se pudo copiar ${context} automáticamente.`);
        return;
      }
      const range = document.createRange();
      range.selectNodeContents(code);
      selection.removeAllRanges();
      selection.addRange(range);
      setStatus(`No se pudo copiar ${context} automáticamente. El código queda seleccionado para copiarlo manualmente.`);
    }

    window.clearTimeout(copyResetTimers.get(copyButton));
    const resetTimer = window.setTimeout(() => {
      copyButton.textContent = originalText;
      copyResetTimers.delete(copyButton);
    }, 2000);
    copyResetTimers.set(copyButton, resetTimer);
    return;
  }

  const dialogButton = event.target.closest(dialogSelector);
  if (dialogButton) {
    const dialog = document.getElementById(dialogButton.getAttribute("aria-controls"));
    if (dialog instanceof HTMLDialogElement) {
      dialog.addEventListener("close", () => window.setTimeout(() => dialogButton.focus()), { once: true });
      dialog.returnValue = "";
      dialog.showModal();
    }
  }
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
