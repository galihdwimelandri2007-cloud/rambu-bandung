<?php
/*
 * Footer + pemuatan script.
 * Variabel dari halaman (opsional):
 *   $tanpa_footer  = true  -> footer tidak ditampilkan (halaman peta)
 *   $pakai_peta    = true  -> muat Leaflet
 *   $app_js        = array -> dikirim ke JavaScript sebagai window.APP
 *   $js_halaman    = path file JS khusus halaman
 */
$tanpa_footer = $tanpa_footer ?? false;
$pakai_peta   = $pakai_peta ?? false;
?>
<?php if (!$tanpa_footer): ?>
<footer class="kaki">
    <div class="container">
        <span>Praktikum Pemrograman Geospasial: Web (SVIG223324)</span>
        <span>Data: sebaran rambu pemberhentian transportasi umum Kota Bandung</span>
    </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($pakai_peta): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<?php if (isset($app_js)): ?>
<script>
    window.APP = <?= json_encode($app_js, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php endif; ?>
<?php if (!empty($js_halaman)): ?>
<script src="<?= h($js_halaman) ?>"></script>
<?php endif; ?>
</body>
</html>
