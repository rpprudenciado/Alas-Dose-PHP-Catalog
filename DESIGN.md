---
name: Alas Dose
description: Botanical espresso reserve and warm crema editorial ledger for a server-rendered Philippine specialty coffee catalog.
colors:
  forest: "#0d3329"
  forest-deep: "#08231c"
  forest-soft: "#16493b"
  forest-border: "#1f5143"
  gold: "#c99a49"
  gold-light: "#e7c888"
  crema: "#f4efe6"
  bone: "#faf7f2"
  soldout-surface: "#efeae0"
  espresso: "#1b1917"
  muted: "#5c554c"
  soldout-ink: "#6d655b"
  rule: "#d8cfc0"
  rule-soldout: "#cfc5b4"
  emerald: "#146c43"
  emerald-bg: "#dcfce7"
  emerald-border: "#86efac"
  brass: "#9a5806"
  brass-bg: "#fef3c7"
  brass-border: "#e5b869"
  crimson: "#9e1c1c"
  crimson-bg: "#fee2e2"
  crimson-border: "#fca5a5"
typography:
  display:
    fontFamily: "Bricolage Grotesque, system-ui, sans-serif"
    fontSize: "3rem"
    fontWeight: 800
    lineHeight: 1.05
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Bricolage Grotesque, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Bricolage Grotesque, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.375
    letterSpacing: "-0.025em"
  body:
    fontFamily: "Figtree, system-ui, -apple-system, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.625
    letterSpacing: "0em"
  label-mono:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, monospace"
    fontSize: "0.875rem"
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: "0em"
rounded:
  md: "6px"
  lg: "12px"
  pill: "9999px"
spacing:
  sm: "12px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  nav-pill-active:
    backgroundColor: "{colors.crema}"
    textColor: "{colors.forest}"
    rounded: "{rounded.pill}"
    padding: "10px 16px"
  nav-pill-idle:
    backgroundColor: "{colors.forest}"
    textColor: "{colors.crema}"
    rounded: "{rounded.pill}"
    padding: "10px 16px"
  menu-card:
    backgroundColor: "{colors.bone}"
    textColor: "{colors.espresso}"
    rounded: "{rounded.lg}"
    padding: "24px"
  menu-card-soldout:
    backgroundColor: "{colors.soldout-surface}"
    textColor: "{colors.espresso}"
    rounded: "{rounded.lg}"
    padding: "24px"
  status-in-stock:
    backgroundColor: "{colors.emerald-bg}"
    textColor: "{colors.emerald}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  status-low-stock:
    backgroundColor: "{colors.brass-bg}"
    textColor: "{colors.brass}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  status-out-of-stock:
    backgroundColor: "{colors.crimson-bg}"
    textColor: "{colors.crimson}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
---

# Design System: Alas Dose

## Overview

**Creative North Star: "The Noon Reserve Ledger"**

Alas Dose bridges the authority of a heritage reserve coffeehouse with the tactile clarity of a printed daily tasting ledger. Rather than scattering translucent cards or generic category banners over stark white pages, the system anchors its upper threshold in deep botanical forest green (`#0d3329`) and transitions cleanly onto warm crema parchment (`#f4efe6`) for high-density menu scanning.

Every surface earns its hierarchy through ruled hairlines, restrained ink contrast, and tabular monospace telemetry (`JetBrains Mono` for Philippine Peso pricing, SKU codes, and live stock counts). Decorative gradients, neon halos, eyebrow kickers, and emoji placeholders are explicitly rejected in favor of crisp vector marks and structured typographic rhythm.

**Key Characteristics:**
- Botanical dark-green opening band paired with warm parchment menu ground
- Ruled bone-white catalog cells with single-line price and stock telemetry
- Three-tier semantic availability badges (`In Stock`, `Low Stock`, `Out of Stock`) using tinted surfaces and colored indicator dots
- Tabular monospace alignment across every currency value, SKU, and inventory summary figure

## Colors

The palette pairs deep roasted botanical greens with warm unbleached parchment neutrals and three high-contrast stock-status semantic sets.

### Primary
- **Botanical Roast Forest** (`#0d3329`): Grounds the header, opening reserve band, text selection fill, and rendered currency figures on light cards.
- **Deep Canopy** (`#08231c`): Anchors the daily bar inventory summary ledger panel and the site footer.
- **Pressed Sage Forest** (`#16493b`): Provides hover backgrounds on header navigation links, emblem badges, and active card borders.

### Secondary
- **Burnished Crema Gold** (`#c99a49`) & **Warm Sunbeam Gold** (`#e7c888`): Used strictly for keyboard focus outlines (`focus-visible`), the sunburst brand emblem, and high-priority ledger figures (`Total Inventory Value`, `Orderable` ratio) on dark forest surfaces.

### Neutral
- **Warm Crema Parchment** (`#f4efe6`): Primary page canvas and active navigation pill fill.
- **Steamed Bone Paper** (`#faf7f2`): Elevated surface for available menu item cards and primary display headings on dark forest ground.
- **Resting Oat Surface** (`#efeae0`): Muted surface for sold-out menu cards (dashed `#cfc5b4` border, full WCAG AA ink contrast) so unavailable items visibly recede without losing legibility.
- **Dark Espresso Ink** (`#1b1917`): Primary headings and item titles on light parchment surfaces.
- **Roasted Umber Muted** (`#5c554c`): Tasting notes, serving metadata, and uppercase category labels.
- **Parchment Hairline Rule** (`#d8cfc0`) & **Sold-Out Rule** (`#ded6c8`): Subtle 1px structural borders separating cards and internal footer dividers.

### Named Rules
**The Tinted-Surface Status Rule.** Stock badges never rely on a colored dot alone or raw saturated fills; each status pairs a tinted background (`#dcfce7`, `#fef3c7`, `#fee2e2`), a matching hairline border, a small solid dot, and high-contrast ink (`#146c43`, `#9a5806`, `#9e1c1c`).

## Typography

**Display Font:** Bricolage Grotesque (with `system-ui, sans-serif` fallback)
**Body Font:** Figtree (with `system-ui, -apple-system, sans-serif` fallback)
**Label/Mono Font:** JetBrains Mono (with `ui-monospace, SFMono-Regular, monospace` fallback)

**Character:** Expressive, warm-edged editorial display lettering paired with clean humanist UI copy and strict `tabular-nums` monospace alignment for prices and bar stock telemetry.

### Hierarchy
- **Display** (800 weight, `2.25rem`–`3rem`, `1.05` line-height, `-0.025em` tracking): Opening reserve thesis headline in the `#0d3329` threshold.
- **Headline** (700 weight, `1.5rem`–`1.875rem`, `1.2` line-height, `-0.025em` tracking): Section titles (`Full Roastery Menu` or active category name).
- **Title** (700 weight, `1.25rem`, `1.375` line-height, `-0.025em` tracking): Individual drink and pastry titles inside menu cards.
- **Body** (400–500 weight, `0.875rem`–`1rem`, `1.625` line-height): Lead description and card tasting notes.
- **Label / Telemetry** (500–600 weight, `0.75rem`–`1.5rem`, `JetBrains Mono` with `tabular-nums`): Prices (`₱185.00`), SKU identifiers (`AD-101`), stock remaining, and summary ledger counters.

### Named Rules
**The Tabular Figures Rule.** Every currency amount, SKU code, and inventory count must render in `JetBrains Mono` with `font-variant-numeric: tabular-nums` so columns and card footers scan vertically without jitter.

## Layout

Content sits inside a centered `max-w-7xl` (`1280px`) container with responsive horizontal padding (`16px` mobile, `24px` tablet, `32px` desktop). The opening reserve band uses a 12-column grid splitting editorial thesis copy (`7` columns) and the PHP inventory summary ledger (`5` columns) on desktop (`lg:` and above), stacking cleanly below `1024px`.

The catalog board uses a responsive 1 / 2 / 3-column grid (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3` with `24px` gaps), keeping card heights uniform via vertical flex distribution (`justify-between`).

## Elevation & Depth

Alas Dose uses a **calm tonal-surface** strategy rather than interactive card lift or heavy drop shadows. Available catalog cards sit softly anchored (`0 2px 10px -4px rgba(13, 51, 41, 0.08)` with a `1px solid #d8cfc0` border) with no hover transform, matching their read-only menu nature. Sold-out cards drop shadow entirely, switch to a dashed `#cfc5b4` border on `#efeae0`, and render prices with a muted strikethrough while preserving full WCAG AA text contrast.

### Named Rules
**The Honest-Static-Card Rule.** Read-only menu cards never lift or shift borders on hover; interactive affordance belongs strictly to category filter pills, the availability toggle, and reset controls (all `44px` minimum height).

## Shapes

The system uses crisp pill geometry (`9999px`) for category filter controls, availability badges, and the brand emblem medallion, paired with clean `12px` (`rounded-xl`) corners on container cards and the inventory summary ledger. Keyboard focus rings use a sharp `2px solid #c99a49` outline with `2px` offset.

## Components

### Navigation
- **Style:** Single-row horizontal bar inside `#0d3329` with a `1px` bottom border (`#1f5143`), pairing the bespoke sunburst SVG medallion on the left with wrap-friendly category filter links on the right.
- **States:** Active filter pill displays `#f4efe6` fill with `#0d3329` semibold ink (`aria-current="page"`); idle links show `#d8e6e0` text shifting to `#16493b` background on hover.

### Chips
- **Style:** Availability badges pair a `6px` solid status dot with `12px` semibold copy inside a `9999px` pill (`padding: 4px 10px`) and `1px` border.
- **State:** `In Stock` (`6+`), `Low Stock` (`1–5`), and `Out of Stock` (`0`).

### Cards / Containers
- **Corner Style:** Soft architectural curve (`12px` radius).
- **Background:** `#faf7f2` for orderable items; `#efeae0` for sold-out items.
- **Shadow Strategy:** Subtle resting ambient shadow (`0 2px 10px -4px rgba(13, 51, 41, 0.08)`) on available cards; flat (`none`) on sold-out cards.
- **Border:** `1px solid #d8cfc0` on available cards; `1px dashed #cfc5b4` on sold-out cards.
- **Internal Padding:** `24px` with a hairline-separated metadata footer (`padding-top: 16px`, `1px solid #e5ddd0`) displaying serving size, dietary note, price, and daily stock count.

### Daily Bar Inventory Summary (Signature Component)
A dark canopy (`#08231c`) ledger panel bordered in `#255b4b` (`12px` radius, `20px` padding) displaying 4 PHP-computed metrics in a 2x2 `<dl>` grid (`Available Stock`, `Total Inventory Value`, `Low Stock Warnings`, `Out of Stock`) capped by a live `Orderable` ratio header.

## Do's and Don'ts

### Do:
- **Do** keep `JetBrains Mono` with `tabular-nums` on every price and inventory metric.
- **Do** preserve the high-contrast forest (`#0d3329`) to crema (`#f4efe6`) threshold split and `44px` minimum height on all interactive filter controls.
- **Do** keep semantic HTML landmarks, `aria-current="page"` on active category links, and `2px` `#c99a49` `focus-visible` outlines.

### Don't:
- **Don't** add small uppercase eyebrow kickers above section or hero headings.
- **Don't** add hover-lift animations to read-only catalog cards (`ad-card`).
- **Don't** substitute Unicode emojis for the custom inline SVG sunburst emblem or status indicators.
