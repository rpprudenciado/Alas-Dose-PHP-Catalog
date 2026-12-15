<?php
/*
PROGRAM NAME: footer.php
DESCRIPTION: Shared site footer with dynamic server year via PHP date().
AUTHOR: Prudenciado, Rhona-Mae
DATE COMPILED: Dec. 15, 2026

================================================================================
     DATE                      DESCRIPTION                    PROGRAMMER NAME   
================================================================================
  12/15/2026         Created shared PHP footer partial             RMP          
================================================================================
*/

$currentYear = date('Y');
?>
  <footer class="mt-auto bg-[#08231c] text-[#d8e6e0] border-t border-[#1f5143]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <p class="font-display text-lg font-bold text-[#f4efe6]">Alas Dose Coffee House</p>
          <p class="text-sm text-[#a5bfb5] mt-1 max-w-xl">
            Small-batch Philippine single-origin espresso, slow-steeped cold craft, and daily-baked viennoiserie poured from high noon.
          </p>
        </div>

        <div class="sm:text-right text-sm space-y-1">
          <p class="font-medium text-[#f4efe6]">
            &copy; <?php echo htmlspecialchars($currentYear, ENT_QUOTES, 'UTF-8'); ?> Alas Dose. All rights reserved.
          </p>
          <p class="text-xs text-[#9cb8ad]">
            Server-rendered PHP Catalog &middot; Rhona-Mae P. Prudenciado &middot; WEBPROG (APC)
          </p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
