<?php
/*
PROGRAM NAME: index.php
DESCRIPTION: Server-rendered dynamic catalog page for Alas Dose Coffee House.
AUTHOR: Prudenciado, Rhona-Mae
DATE COMPILED: Dec. 15, 2026

================================================================================
     DATE                      DESCRIPTION                    PROGRAMMER NAME   
================================================================================
  12/15/2026      Created dynamic PHP catalog with summary         RMP          
  12/15/2026      Scoped summary, added filters, refined states    RMP          
================================================================================
*/

/**
 * Formats a numeric amount into Philippine Peso currency format.
 */
function formatPrice(float|int $amount): string
{
    return '₱' . number_format((float) $amount, 2);
}

/**
 * Computes catalog inventory metrics across a list of menu items.
 *
 * @param array<int, array<string, mixed>> $items
 * @return array<string, int|float>
 */
function getCatalogSummary(array $items): array
{
    $totalItems = count($items);
    $availableItems = 0;
    $lowStockItems = 0;
    $outOfStockItems = 0;
    $totalUnits = 0;
    $totalInventoryValue = 0.0;

    foreach ($items as $item) {
        $stock = (int) $item['stock'];
        $price = (float) $item['price'];

        if ($stock <= 0) {
            $outOfStockItems++;
        } elseif ($stock <= 5) {
            $lowStockItems++;
            $availableItems++;
        } else {
            $availableItems++;
        }

        $totalUnits += $stock;
        $totalInventoryValue += ($price * $stock);
    }

    return [
        'total_items' => $totalItems,
        'available_items' => $availableItems,
        'low_stock_items' => $lowStockItems,
        'out_of_stock_items' => $outOfStockItems,
        'total_units' => $totalUnits,
        'inventory_value' => $totalInventoryValue,
    ];
}

// Multidimensional associative array storing the Alas Dose catalog
$menuItems = [
    [
        'name' => 'Noon Muscovado Oat Cortado',
        'category' => 'Espresso Bar',
        'price' => 185.00,
        'stock' => 18,
        'serving' => '8 oz Hot / Iced',
        'dietary' => 'Plant-Based Oat Milk',
        'notes' => 'Double ristretto pulled over Negros muscovado syrup and steamed barista oat milk.',
    ],
    [
        'name' => 'Tablea Espresso Reserve',
        'category' => 'Espresso Bar',
        'price' => 210.00,
        'stock' => 4,
        'serving' => '12 oz Hot / Iced',
        'dietary' => 'Contains Dairy',
        'notes' => 'Single-origin Benguet espresso whisked with roasted Davao heirloom cacao.',
    ],
    [
        'name' => 'Bukidnon Honey Flat White',
        'category' => 'Espresso Bar',
        'price' => 195.00,
        'stock' => 0,
        'serving' => '8 oz Hot Only',
        'dietary' => 'Contains Dairy & Honey',
        'notes' => 'Silky microfoam infused with raw wildflower honey over washed Mt. Apo beans.',
    ],
    [
        'name' => 'Salted Caramel Cold Foam Nitro',
        'category' => 'Cold Craft',
        'price' => 225.00,
        'stock' => 11,
        'serving' => '16 oz Chilled',
        'dietary' => 'Contains Dairy',
        'notes' => '18-hour cold-steeped nitrogen pour topped with sea-salt caramel cream.',
    ],
    [
        'name' => 'Calamansi Cascara Tonic',
        'category' => 'Cold Craft',
        'price' => 190.00,
        'stock' => 3,
        'serving' => '16 oz Over Ice',
        'dietary' => 'Dairy-Free Botanical',
        'notes' => 'Sparkling botanical tonic layered with sun-dried coffee cherry tea and fresh calamansi.',
    ],
    [
        'name' => 'Kyoto First-Harvest Matcha',
        'category' => 'Tea & Matcha',
        'price' => 235.00,
        'stock' => 9,
        'serving' => '12 oz Hot / Iced',
        'dietary' => 'Plant-Based Coconut',
        'notes' => 'Hand-whisked ceremonial Uji matcha balanced with cold-pressed coconut milk.',
    ],
    [
        'name' => 'Roasted Hojicha Cream Latte',
        'category' => 'Tea & Matcha',
        'price' => 215.00,
        'stock' => 0,
        'serving' => '12 oz Hot / Iced',
        'dietary' => 'Contains Dairy',
        'notes' => 'Toasty slow-roasted green tea leaves finished with a light vanilla bean cap.',
    ],
    [
        'name' => 'Brown-Butter Ensaymada Croissant',
        'category' => 'Bakery',
        'price' => 165.00,
        'stock' => 2,
        'serving' => 'Fresh Morning Bake',
        'dietary' => 'Gluten, Eggs & Dairy',
        'notes' => 'Flaky 27-layer laminated pastry glazed with cultured butter and aged queso.',
    ],
    [
        'name' => 'Dark Cacao Kouign-Amann',
        'category' => 'Bakery',
        'price' => 155.00,
        'stock' => 14,
        'serving' => 'Fresh Morning Bake',
        'dietary' => 'Gluten & Dairy',
        'notes' => 'Caramelized Breton pastry folded with 70% dark chocolate batons and flaky salt.',
    ],
];

// Build unique category list dynamically for header navigation
$categories = ['All'];
foreach ($menuItems as $item) {
    if (!in_array($item['category'], $categories, true)) {
        $categories[] = $item['category'];
    }
}

$requestedCategory = isset($_GET['category']) ? trim((string) $_GET['category']) : 'All';
$invalidCategoryRequested = (
    $requestedCategory !== '' &&
    $requestedCategory !== 'All' &&
    !in_array($requestedCategory, $categories, true)
);
$activeCategory = in_array($requestedCategory, $categories, true) ? $requestedCategory : 'All';
$onlyAvailable = (isset($_GET['available']) && (string) $_GET['available'] === '1');

// Filter items by category and optional availability toggle
$availableFiltered = [];
$soldOutFiltered = [];
foreach ($menuItems as $item) {
    $matchesCategory = ($activeCategory === 'All' || $item['category'] === $activeCategory);
    if (!$matchesCategory) {
        continue;
    }
    if ((int) $item['stock'] <= 0) {
        if (!$onlyAvailable) {
            $soldOutFiltered[] = $item;
        }
    } else {
        $availableFiltered[] = $item;
    }
}

// Present orderable items first, followed by sold-out items
$filteredItems = array_merge($availableFiltered, $soldOutFiltered);

// Scope summary metrics to the active view so ledger and grid always agree
$catalogSummary = getCatalogSummary($filteredItems);
$totalCatalogCount = count($menuItems);
$summaryHeading = $activeCategory === 'All'
    ? 'Daily Bar Inventory Summary'
    : $activeCategory . ' Inventory Summary';

$availableToggleParams = [];
if ($activeCategory !== 'All') {
    $availableToggleParams['category'] = $activeCategory;
}
if (!$onlyAvailable) {
    $availableToggleParams['available'] = '1';
}
$availableToggleHref = empty($availableToggleParams)
    ? 'index.php'
    : 'index.php?' . http_build_query($availableToggleParams);

$pageTitle = $activeCategory === 'All'
    ? 'Alas Dose | Craft Coffee & Roastery Catalog'
    : 'Alas Dose | ' . $activeCategory . ' Menu';

require __DIR__ . '/partials/header.php';
?>

<main id="catalog-board" class="flex-1">
  <!-- Opening Reserve Band & Scoped PHP Inventory Ledger -->
  <section class="bg-[#0d3329] text-[#f4efe6] pb-12 pt-8 border-b border-[#1f5143]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
        <div class="lg:col-span-7 space-y-4">
          <h1 class="font-display text-4xl sm:text-5xl font-extrabold tracking-tight text-[#faf7f2] leading-[1.08] text-balance">
            Crafted for the noon pour.
          </h1>
          <p class="text-base sm:text-lg text-[#d0e2db] max-w-2xl leading-relaxed text-pretty">
            Explore today's live roastery board at Alas Dose: single-origin Philippine espresso, nitrogen cold craft, ceremonial matcha, and warm viennoiserie tracked directly from our daily bar count.
          </p>
          <div class="flex flex-wrap items-center gap-3 pt-1 text-sm text-[#e7c888]">
            <span class="inline-flex items-center gap-2 font-medium">
              <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
              </svg>
              Counter Order Only &middot; Open Daily from 12:00 NN
            </span>
          </div>
        </div>

        <!-- Custom Summary Function Output -->
        <aside
          aria-label="Catalog inventory summary"
          class="lg:col-span-5 bg-[#08231c] border border-[#255b4b] rounded-xl p-5"
        >
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#1d4c3e] pb-3 mb-4">
            <h2 class="font-display text-base font-bold text-[#faf7f2]">
              <?php echo htmlspecialchars($summaryHeading, ENT_QUOTES, 'UTF-8'); ?>
            </h2>
            <span class="font-mono-tabular text-xs text-[#e7c888] shrink-0">
              <?php echo (int) $catalogSummary['available_items']; ?>/<?php echo (int) $catalogSummary['total_items']; ?> Orderable
            </span>
          </div>

          <dl class="grid grid-cols-2 gap-4">
            <div>
              <dt class="text-xs text-[#a5bfb5]">Available Stock</dt>
              <dd class="font-mono-tabular text-xl font-semibold text-[#faf7f2] mt-0.5">
                <?php echo (int) $catalogSummary['total_units']; ?> servings
              </dd>
            </div>
            <div>
              <dt class="text-xs text-[#a5bfb5]">Total Inventory Value</dt>
              <dd class="font-mono-tabular text-xl font-semibold text-[#e7c888] mt-0.5">
                <?php echo htmlspecialchars(formatPrice($catalogSummary['inventory_value']), ENT_QUOTES, 'UTF-8'); ?>
              </dd>
            </div>
            <div>
              <dt class="text-xs text-[#a5bfb5]">Low Stock Warnings</dt>
              <dd class="font-mono-tabular text-sm font-medium text-[#fcd34d] mt-0.5">
                <?php echo (int) $catalogSummary['low_stock_items']; ?> items (1&ndash;5 left)
              </dd>
            </div>
            <div>
              <dt class="text-xs text-[#a5bfb5]">Out of Stock</dt>
              <dd class="font-mono-tabular text-sm font-medium text-[#fca5a5] mt-0.5">
                <?php echo (int) $catalogSummary['out_of_stock_items']; ?> items sold out
              </dd>
            </div>
          </dl>
        </aside>
      </div>
    </div>
  </section>

  <!-- Catalog Menu Grid -->
  <section class="py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <?php if ($invalidCategoryRequested): ?>
        <div
          role="status"
          class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#e5b869] bg-[#fef3c7] px-4 py-3 text-sm text-[#783f04]"
        >
          <p>
            Category &ldquo;<?php echo htmlspecialchars($requestedCategory, ENT_QUOTES, 'UTF-8'); ?>&rdquo; is not on today's menu. Showing all offerings instead.
          </p>
          <a
            href="index.php"
            class="ad-focus inline-flex items-center min-h-[44px] px-3 font-semibold text-[#0d3329] underline underline-offset-4"
          >
            Dismiss
          </a>
        </div>
      <?php endif; ?>

      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-[#d8cfc0]">
        <div>
          <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#1b1917] text-balance">
            <?php echo $activeCategory === 'All' ? 'Full Roastery Menu' : htmlspecialchars($activeCategory, ENT_QUOTES, 'UTF-8'); ?>
          </h2>
          <p class="text-sm text-[#5c554c] mt-1 text-pretty">
            Showing <?php echo count($filteredItems); ?> of <?php echo $totalCatalogCount; ?> daily offerings<?php echo $onlyAvailable ? ' (in stock only)' : ' with live bar stock'; ?>.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <a
            href="<?php echo htmlspecialchars($availableToggleHref, ENT_QUOTES, 'UTF-8'); ?>"
            class="ad-focus inline-flex items-center min-h-[44px] px-4 rounded-full text-sm font-semibold border transition-colors <?php echo $onlyAvailable
              ? 'bg-[#0d3329] text-[#f4efe6] border-[#0d3329]'
              : 'bg-[#faf7f2] text-[#0d3329] border-[#d8cfc0] hover:border-[#0d3329]'; ?>"
            aria-pressed="<?php echo $onlyAvailable ? 'true' : 'false'; ?>"
          >
            <?php echo $onlyAvailable ? 'Showing In Stock Only' : 'Filter: In Stock Only'; ?>
          </a>

          <?php if ($activeCategory !== 'All' || $onlyAvailable): ?>
            <a
              href="index.php"
              class="ad-focus inline-flex items-center min-h-[44px] px-4 rounded-full text-sm font-semibold text-[#0d3329] bg-transparent border border-[#d8cfc0] hover:border-[#0d3329] transition-colors"
            >
              Reset all filters
            </a>
          <?php endif; ?>
        </div>
      </div>

      <?php if (empty($filteredItems)): ?>
        <div class="rounded-xl border border-[#d8cfc0] bg-[#faf7f2] p-8 text-center">
          <p class="font-display text-xl font-bold text-[#1b1917]">No offerings match this view</p>
          <p class="text-sm text-[#5c554c] mt-2">
            Try switching back to the full menu to inspect all drinks and pastries.
          </p>
          <a
            href="index.php"
            class="ad-focus mt-5 inline-flex items-center min-h-[44px] px-5 rounded-full bg-[#0d3329] text-[#f4efe6] text-sm font-semibold hover:bg-[#16493b] transition-colors"
          >
            Show all offerings
          </a>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($filteredItems as $item): ?>
            <?php
              $stock = (int) $item['stock'];
              $isOutOfStock = ($stock <= 0);

              if ($stock === 0) {
                  $statusLabel = 'Out of Stock';
                  $badgeClasses = 'bg-[#fee2e2] text-[#9e1c1c] border border-[#fca5a5]';
                  $dotClasses = 'bg-[#9e1c1c]';
              } elseif ($stock <= 5) {
                  $statusLabel = 'Low Stock';
                  $badgeClasses = 'bg-[#fef3c7] text-[#9a5806] border border-[#e5b869]';
                  $dotClasses = 'bg-[#9a5806]';
              } else {
                  $statusLabel = 'In Stock';
                  $badgeClasses = 'bg-[#dcfce7] text-[#146c43] border border-[#86efac]';
                  $dotClasses = 'bg-[#146c43]';
              }
            ?>
            <article class="ad-card <?php echo $isOutOfStock ? 'ad-card--soldout' : ''; ?> rounded-xl p-6 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between gap-3 mb-4">
                  <span class="text-xs font-semibold uppercase tracking-wider text-[#5c554c]">
                    <?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>

                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold <?php echo $badgeClasses; ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?php echo $dotClasses; ?>" aria-hidden="true"></span>
                    <?php echo $statusLabel; ?>
                  </span>
                </div>

                <h3 class="font-display text-xl font-bold leading-snug <?php echo $isOutOfStock ? 'text-[#5c554c]' : 'text-[#1b1917]'; ?>">
                  <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>

                <p class="text-sm text-[#5c554c] mt-2 leading-relaxed">
                  <?php echo htmlspecialchars($item['notes'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
              </div>

              <div class="mt-6 pt-4 border-t border-[#e5ddd0]">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#5c554c] mb-3">
                  <span><?php echo htmlspecialchars($item['serving'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <span><?php echo htmlspecialchars($item['dietary'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="flex items-baseline justify-between gap-4">
                  <p class="font-mono-tabular text-2xl font-semibold <?php echo $isOutOfStock ? 'text-[#6d655b] line-through' : 'text-[#0d3329]'; ?>">
                    <?php echo htmlspecialchars(formatPrice($item['price']), ENT_QUOTES, 'UTF-8'); ?>
                  </p>

                  <p class="font-mono-tabular text-sm font-medium <?php echo $isOutOfStock ? 'text-[#9e1c1c]' : 'text-[#1b1917]'; ?>">
                    <?php if ($isOutOfStock): ?>
                      Sold out today
                    <?php elseif ($stock <= 5): ?>
                      Only <?php echo $stock; ?> left
                    <?php else: ?>
                      <?php echo $stock; ?> ready today
                    <?php endif; ?>
                  </p>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php
require __DIR__ . '/partials/footer.php';
?>
