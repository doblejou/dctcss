"use strict";

async function findObstructions(page, focusOnly = false)
{
  return page.evaluate((onlyFocus) =>
  {
    const findings = new Set();
    const label = (element) => element.id ? `#${element.id}` : element.localName;
    const describe = (element) => `${label(element)} (${(element.getAttribute("aria-label") || element.textContent || "").trim().replace(/\s+/g, " ").slice(0, 60)})`;

    function coveringElement(element, rect)
    {
      if (rect.left < 0 || rect.top < 0 || rect.right > innerWidth || rect.bottom > innerHeight || !rect.width || !rect.height) return null;
      const points = [0.2, 0.5, 0.8].map((fraction) => [rect.left + rect.width * fraction, rect.top + rect.height / 2]);
      const covers = points.map(([x, y]) =>
      {
        const top = document.elementFromPoint(x, y);
        if (!top || element.contains(top) || top.contains(element)) return null;
        for (let cover = top; cover && !cover.contains(element); cover = cover.parentElement)
        {
          const style = getComputedStyle(cover);
          if (onlyFocus && !["sticky", "fixed"].includes(style.position)) continue;
          if (style.opacity !== "1") return null;
          if (style.backgroundColor.startsWith("rgb(") || ["IMG", "VIDEO", "CANVAS"].includes(cover.tagName)) return cover;
        }

        return null;
      });

      return covers[0] && covers.every((item) => item === covers[0]) ? covers[0] : null;
    }

    if (onlyFocus)
    {
      const active = document.activeElement;
      if (!active || active === document.body) return [];
      const cover = coveringElement(active, active.getBoundingClientRect());
      return cover ? [`Foco tapado: ${describe(active)} por ${label(cover)}`] : [];
    }

    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    const range = document.createRange();
    while (walker.nextNode())
    {
      const text = walker.currentNode;
      const element = text.parentElement;
      if (!text.data.trim() || !element || element.closest("script, style, noscript, template, svg, select, [aria-hidden=true]")) continue;
      if (!element.checkVisibility({ checkOpacity: true, checkVisibilityCSS: true, contentVisibilityAuto: true }))
      {
        continue;
      }

      const closed = element.closest("details:not([open])");
      if (closed && !closed.querySelector(":scope > summary")?.contains(element)) continue;
      const style = getComputedStyle(element);
      if (style.visibility !== "visible" || style.opacity === "0") continue;
      range.selectNodeContents(text);
      for (const rect of range.getClientRects())
      {
        if (rect.width < 5 || rect.height < 6) continue;
        const cover = coveringElement(element, rect);
        if (cover) findings.add(`Texto tapado: ${describe(element)} por ${label(cover)}`);
      }
    }

    return [...findings];
  }, focusOnly);
}

async function contrastPairings(page, selector, channel)
{
  return page.locator(selector).evaluateAll((elements, kind) =>
  {
    const canvas = document.createElement("canvas");
    canvas.width = canvas.height = 1;
    const context = canvas.getContext("2d", { willReadFrequently: true });

    function paint(color)
    {
      context.fillStyle = color;
      context.fillRect(0, 0, 1, 1);
    }

    function tone()
    {
      const [red, green, blue] = context.getImageData(0, 0, 1, 1).data;
      return [red, green, blue].reduce((total, byte, index) =>
      {
        const channel = byte / 255;
        const linear = channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
        return total + linear * [0.2126, 0.7152, 0.0722][index];
      }, 0);
    }

    return elements.map((element) =>
    {
      const styles = [];
      for (let ancestor = element.parentElement; ancestor; ancestor = ancestor.parentElement) styles.unshift(getComputedStyle(ancestor));
      const focus = getComputedStyle(element);
      const name = element.id || element.localName;
      if (kind === "focus" && (focus.outlineStyle === "none" || parseFloat(focus.outlineWidth) === 0)) return { name, ratio: 0 };
      if (kind === "text" || parseFloat(focus.outlineOffset) < 0) styles.push(focus);
      if (styles.some((style) => style.backgroundImage !== "none" || style.opacity !== "1"))
      {
        return { name, ratio: null, reason: "El fondo no es plano; requiere revisión visual." };
      }

      context.clearRect(0, 0, 1, 1);
      paint(getComputedStyle(document.documentElement).colorScheme === "dark" ? "#121212" : "#ffffff");
      styles.forEach(style => paint(style.backgroundColor));
      const background = tone();
      paint(kind === "focus" ? focus.outlineColor : focus.color);
      const foreground = tone();
      return { name, ratio: (Math.max(background, foreground) + 0.05) / (Math.min(background, foreground) + 0.05) };
    });
  }, channel);
}

module.exports = { findObstructions, contrastPairings };
