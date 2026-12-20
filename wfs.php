<?php
/*
 * wfs.php: perantara (proxy) ke layanan WFS GeoServer.
 * Browser memanggil wfs.php (satu asal dengan halaman), PHP yang memanggil GeoServer,
 * sehingga tidak perlu mengatur CORS di GeoServer.
 * Parameter opsional: cql_filter (filter yang sama dengan layer WMS).
 * Hasil: GeoJSON (FeatureCollection).
 */
require 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$param = [
    'service'      => 'WFS',
    'version'      => '1.0.0',          // urutan koordinat GeoJSON: longitude, latitude
    'request'      => 'GetFeature',
    'typeName'     => WMS_LAYER,
    'outputFormat' => 'application/json',
    'srsName'      => 'EPSG:4326',
];
$cql = trim($_GET['cql_filter'] ?? '');
if ($cql !== '') {
    $param['cql_filter'] = $cql;
}
$url = WFS_URL . '?' . http_build_query($param, '', '&', PHP_QUERY_RFC3986);

function galat_wfs($kode, $pesan)
{
    http_response_code($kode);
    echo json_encode(['error' => $pesan], JSON_UNESCAPED_UNICODE);
    exit;
}

$isi = false;
if (function_exists('curl_init')) {
    $c = curl_init($url);
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 5]);
    $isi  = curl_exec($c);
    $http = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
    curl_close($c);
    if ($isi !== false && $http >= 400) {
        $isi = false;
    }
} else {
    $isi = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 20, 'ignore_errors' => false]]));
}

if ($isi === false || $isi === '') {
    galat_wfs(502, 'Layanan WFS GeoServer tidak dapat dihubungi atau menolak permintaan.');
}
$json = json_decode($isi, true);
if (!is_array($json) || !isset($json['features'])) {
    galat_wfs(502, 'Respons WFS GeoServer bukan GeoJSON yang valid.');
}
echo $isi;
