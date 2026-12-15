# Alas Dose — Dynamic PHP Catalog

## Platform
`web` (server-rendered PHP 8.x HTML document, responsive desktop and mobile viewports)

## Stack
- PHP 8.5 (local `php -S localhost:8000` / XAMPP compatible, zero database required)
- `require` partials (`partials/header.php`, `partials/footer.php`)
- Tailwind CSS v4 Play CDN (`@tailwindcss/browser@4`) + custom CSS tokens (`assets/css/tokens.css`)

## Product Truth
- **Brand:** Alas Dose — an independent Filipino-inspired specialty coffee house and reserve bar inspired by Starbucks, elevated into a sharper, craft-forward editorial menu experience.
- **Primary User:** Walk-in cafe guests checking daily drink/bakery availability and prices, plus Web Programming (`WEBPROG`) reviewers inspecting server-rendered PHP output (`Ctrl + U` View Page Source).
- **Core Capabilities:**
  - Server-rendered catalog of signature beverages and pastries stored in a multidimensional associative array in `index.php`.
  - Live-rendered availability status badges (`Out of Stock`, `Low Stock`, `In Stock`) driven by PHP `if / elseif / else`.
  - Formatted Philippine Peso (`₱`) pricing via `formatPrice()` (`number_format()`), plus an inventory summary header calculated via custom PHP summary function(s).
  - Lightweight server-side PHP category filtering via `$_GET['category']` (optional pure-PHP query filter links, zero client JS required).
  - Automatic footer server year via `date('Y')`.

## Durable Constraints
- No hardcoded repeating HTML cards; all menu cards must render dynamically via `foreach`.
- `View Page Source` (`Ctrl + U`) must reveal clean, valid, semantic HTML with zero raw PHP tags.
- Zero emojis in UI headings, badges, or documentation; zero faculty names anywhere in files.
- All prices in PHP (`₱`, formatted with `number_format()`).
- Inferred assumptions (approved via "do whatever you recommend, go on"): Philippine specialty coffee menu items and realistic Manila cafe pricing (`₱145.00`–`₱295.00`).
