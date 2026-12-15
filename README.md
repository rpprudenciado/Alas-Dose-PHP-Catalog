# Alas Dose: Dynamic PHP Catalog

> A server-rendered specialty coffee house and roastery menu built with PHP 8, modular layout partials, Tailwind CSS v4 Play CDN, and custom CSS design tokens.

- **Working Branch:** `20261215_RMP_PHPCatalog-AlasDose`

---

## Overview
Alas Dose is a dynamic, server-rendered catalog application inspired by modern specialty coffeehouse reserve menus. Instead of hardcoding repetitive HTML cards, the application stores menu offerings in a multidimensional associative array, computes inventory summaries via custom PHP functions, renders stock-level availability badges with conditional branching, and splits shared layout markup into reusable `require` partials.

## Technical Stack
- **Core / Language:** PHP 8.5 (`require`, `date()`, `number_format()`, `htmlspecialchars()`, associative arrays, `foreach`, `if / elseif / else`)
- **Markup:** Semantic HTML5
- **Styling:** Tailwind CSS v4 Play CDN (`@tailwindcss/browser@4`) + Custom CSS Tokens (`assets/css/tokens.css`)
- **Typography:** Bricolage Grotesque, Figtree, and JetBrains Mono (Google Fonts)
- **Local Server:** PHP Built-in CLI Server (`php -S localhost:8000`) / XAMPP compatible

## Engineering Decisions
- **Server-Side Rendering Only:** All menu filtering (`$_GET['category']`), currency formatting, inventory totals, and stock status badges execute strictly on the server so `View Page Source (Ctrl + U)` displays clean, standards-compliant HTML with zero raw PHP tags.
- **Modular Layout Partials:** Shared `<head>`, navigation, and footer markup reside in `partials/header.php` and `partials/footer.php`, loaded via `require __DIR__ . '/partials/...'` for reliable relative path resolution across environments.
- **Server-Side Filtering & Scoped Summaries:** Supports `?category=` and `?available=1` query filters validated against an explicit allowlist, dynamically recalculating the top inventory summary to match the active view and displaying a clear notice on unrecognized category names.
- **Responsive Design & Accessibility:** 44px minimum touch targets on filter controls, semantic HTML5 landmarks, `aria-current="page"` navigation states, and dimmed/dashed styling for sold-out offerings.

## Key Features
- **Dynamic Multidimensional Catalog:** Nine curated drinks and pastries (`Espresso Bar`, `Cold Craft`, `Tea & Matcha`, `Bakery`) rendered via a single `foreach` loop.
- **Conditional Stock Badges:** Displays **Out of Stock** (`0`), **Low Stock** (`1–5`), or **In Stock** (`6+`) badges using `if / elseif / else`.
- **Custom PHP Functions:**
  - `formatPrice($amount)` formats Philippine Peso currency (`₱1,250.00`) using `number_format()`.
  - `getCatalogSummary($items)` computes total orderable offerings, available stock units, low/out-of-stock counts, and total inventory value displayed in the top reserve summary ledger.
- **Automatic Footer Year:** `partials/footer.php` renders the current server year dynamically with `date('Y')`.

## Coursework Concept Map
| Concept / Rubric Criterion | Implementation File |
| :--- | :--- |
| Layout Partials & `require` | `partials/header.php`, `partials/footer.php`, `index.php` |
| Automatic Server Year (`date('Y')`) | `partials/footer.php` |
| Multidimensional Associative Array | `index.php` (`$menuItems`) |
| `foreach` Loop & `if / elseif / else` Badges | `index.php` |
| Custom Formatting & Summary Functions | `index.php` (`formatPrice()`, `getCatalogSummary()`) |
| Responsive Styling (Tailwind Play CDN + Custom Tokens) | `partials/header.php`, `assets/css/tokens.css` |

## Folder Structure
```text
Alas-Dose-PHP-Catalog/
├── .gitignore
├── README.md
├── index.php
├── partials/
│   ├── header.php
│   └── footer.php
└── assets/
    └── css/
        └── tokens.css
```

## Getting Started
Run the catalog locally using either the PHP built-in server or XAMPP:

```bash
# 1. Clone the repository and switch to the working branch
git clone https://github.com/rpprudenciado/Alas-Dose-PHP-Catalog.git
cd Alas-Dose-PHP-Catalog
git checkout 20261215_RMP_PHPCatalog-AlasDose

# 2. Start the built-in PHP development server (Windows XAMPP path or system php)
php -S localhost:8000
# On Windows with XAMPP PHP not on PATH:
# C:\xampp\php\php.exe -S localhost:8000
```

Then open `http://localhost:8000` in your browser and press `Ctrl + U` to inspect the rendered HTML source.

## Security & Privacy
- This application runs locally with an in-memory PHP array and uses no database, external API keys, or `.env` secrets.
- Query-string category filters (`?category=`) are validated against an explicit allowlist and escaped via `htmlspecialchars()`.

## Attribution
- **Proponent:** Rhona-Mae P. Prudenciado
- **Course:** Web Programming (`WEBPROG`)
- **Institution:** Asia Pacific College (APC)
- **External Resources:** PHP Manual, Tailwind CSS Play CDN, Google Fonts

## License
This project is maintained for academic coursework and personal developer portfolio demonstration.
