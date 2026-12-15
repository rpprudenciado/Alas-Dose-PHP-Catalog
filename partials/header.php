<?php
/*
PROGRAM NAME: header.php
DESCRIPTION: Shared HTML head, navigation bar, and brand identity for Alas Dose.
AUTHOR: Prudenciado, Rhona-Mae
DATE COMPILED: Dec. 15, 2026

================================================================================
     DATE                      DESCRIPTION                    PROGRAMMER NAME   
================================================================================
  12/15/2026         Created shared PHP header partial             RMP          
  12/15/2026      Updated nav pills to 44px touch-target height    RMP          
================================================================================
*/

$pageTitle = $pageTitle ?? 'Alas Dose | Craft Coffee & Roastery Catalog';
$activeCategory = $activeCategory ?? 'All';
$onlyAvailable = $onlyAvailable ?? false;
$categories = $categories ?? ['All', 'Espresso Bar', 'Cold Craft', 'Tea & Matcha', 'Bakery'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap"
    rel="stylesheet"
  />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="assets/css/tokens.css" />
</head>
<body class="min-h-screen flex flex-col antialiased">
  <a
    href="#catalog-board"
    class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-md focus:bg-[#f4efe6] focus:text-[#0d3329] focus:font-semibold"
  >
    Skip to menu catalog
  </a>

  <header class="bg-[#0d3329] text-[#f4efe6] border-b border-[#1f5143]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-wrap items-center justify-between gap-4 py-3.5">
        <a href="index.php" class="inline-flex items-center gap-3 ad-focus rounded-md min-h-[44px] group">
          <span
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#16493b] border border-[#2c6e5b] text-[#e7c888] transition-transform duration-200 group-hover:scale-105"
            aria-hidden="true"
          >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4" />
              <path d="M12 2v3" />
              <path d="M12 19v3" />
              <path d="m4.93 4.93 2.12 2.12" />
              <path d="m16.95 16.95 2.12 2.12" />
              <path d="M2 12h3" />
              <path d="M19 12h3" />
              <path d="m4.93 19.07 2.12-2.12" />
              <path d="m16.95 7.05 2.12-2.12" />
            </svg>
          </span>
          <span>
            <span class="font-display text-xl font-bold tracking-tight block leading-none">
              Alas Dose
            </span>
            <span class="text-xs text-[#b8cfc6] tracking-wide block mt-1">
              Noon Reserve &amp; Roastery Bar
            </span>
          </span>
        </a>

        <nav aria-label="Menu category filter" class="flex flex-wrap items-center gap-2">
          <?php foreach ($categories as $categoryOption): ?>
            <?php
              $isActive = ($activeCategory === $categoryOption);
              $queryParams = [];
              if ($categoryOption !== 'All') {
                  $queryParams['category'] = $categoryOption;
              }
              if ($onlyAvailable) {
                  $queryParams['available'] = '1';
              }
              $href = empty($queryParams)
                  ? 'index.php'
                  : 'index.php?' . http_build_query($queryParams);
            ?>
            <a
              href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>"
              class="ad-focus inline-flex items-center min-h-[44px] px-4 rounded-full text-sm font-medium transition-colors <?php echo $isActive
                ? 'bg-[#f4efe6] text-[#0d3329] font-semibold'
                : 'text-[#d8e6e0] hover:bg-[#16493b] hover:text-white border border-transparent'; ?>"
              <?php echo $isActive ? 'aria-current="page"' : ''; ?>
            >
              <?php echo htmlspecialchars($categoryOption, ENT_QUOTES, 'UTF-8'); ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>
    </div>
  </header>
