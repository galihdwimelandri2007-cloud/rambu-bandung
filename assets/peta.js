/*
 * peta.js: halaman peta.
 * Data dari PHP tersedia di window.APP (lihat peta.php).
 *
 * Peta dasar dan layer titik dipisah:
 *  - Peta dasar (OpenStreetMap / Citra satelit): pilih salah satu lewat kontrol layer.
 *    Penggantian peta dasar tidak menyentuh layer titik.
 *  - Layer WMS GeoServer (layer utama, aktif bawaan): menggambar semua titik rambu, ukuran
 *    simbol tetap, tanpa klaster dan tanpa angka. Digambar di pane sendiri yang selalu di
 *    atas peta dasar. Di atasnya ada area klik transparan (dari MySQL, ukuran piksel tetap)
 *    untuk popup; keduanya satu grup sehingga aktif/nonaktif bersama.
 *  - Layer WFS GeoServer (opsional, nonaktif bawaan): titik diambil dari GeoServer lewat
 *    wfs.php dan digambar sebagai titik vektor berukuran tetap, dengan popup sendiri.
 */
(function () {
    var A = window.APP;

    // ---------- Peta dan peta dasar (tanpa API key) ----------
    var map = L.map('map', { zoomControl: false, maxZoom: 19 });
    L.control.zoom({ position: 'topright' }).addTo(map);
    L.control.scale({ position: 'bottomright', imperial: false }).addTo(map);

    // Pane khusus WMS: selalu di atas pane peta dasar (tilePane, z-index 200),
    // sehingga peta dasar yang baru dipilih tidak pernah menutupi titik.
    map.createPane('paneWms');
    map.getPane('paneWms').style.zIndex = 250;

    var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var citra = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community'
    });

    // ---------- Layer utama: WMS GeoServer ----------
    var wms = L.tileLayer.wms(A.wmsUrl, {
        layers: A.layer, format: 'image/png', transparent: true, version: '1.1.0',
        maxZoom: 19, pane: 'paneWms'
    });

    // ---------- Area klik popup (satu per rambu, ukuran piksel tetap) ----------
    var RADIUS = 8;
    var gayaTersembunyi = { radius: RADIUS, stroke: false, fill: true, fillOpacity: 0, interactive: true };
    var gayaPengganti   = { radius: 6, stroke: true, color: '#ffffff', weight: 2, opacity: 1, fillColor: '#e50914', fillOpacity: 1 };
    var gayaTerpilih    = { radius: RADIUS + 2, stroke: true, color: '#ffffff', weight: 2, opacity: 1, fillOpacity: 0 };

    var wmsGagal = false;
    var elGagal = document.getElementById('gagal-wms');

    function gayaDasar() { return wmsGagal ? gayaPengganti : gayaTersembunyi; }

    function esc(t) {
        return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function baris(label, nilai) {
        return (nilai === null || nilai === '' || nilai === undefined) ? '' : '<dt>' + label + '</dt><dd>' + esc(nilai) + '</dd>';
    }
    function popup(d) {
        return '<div class="pop"><h3>' + esc(d.jenis || 'Rambu') + '</h3><dl>' +
            baris('Ruas jalan', d.ruas_jalan) + baris('Lokasi', d.lokasi) + baris('Sumber', d.sumber) +
            baris('Tahun', d.tahun) + baris('Update', d.update_) +
            baris('Koordinat', d.y.toFixed(6) + ', ' + d.x.toFixed(6)) +
            '</dl><a class="btn btn-merah btn-sm" href="edit.php?id=' + d.id + '">Edit data</a></div>';
    }

    var semua = A.data.map(function (d) {
        var m = L.circleMarker([d.y, d.x], L.extend({}, gayaTersembunyi));
        m.d = d;
        m.bindPopup(function () { return popup(d); }, { maxWidth: 300 });
        m.bindTooltip(d.jenis || 'Rambu', { direction: 'top', offset: [0, -6] });
        m.on('popupopen',  function (e) { e.target.setStyle(gayaTerpilih); });
        m.on('popupclose', function (e) { e.target.setStyle(gayaDasar()); });
        return m;
    });

    var grup = L.featureGroup();                  // area klik popup untuk layer WMS
    var grupWms = L.layerGroup([wms, grup]).addTo(map);   // aktif/nonaktif bersama

    // ---------- Pencarian dan filter (area klik dan WMS memakai filter yang sama) ----------
    var elCari = document.getElementById('cari');
    var elJenis = document.getElementById('jenis');
    var elTampil = document.getElementById('n-tampil');
    var elKosong = document.getElementById('kosong');
    var kata = '', jenis = '', wmsDifilter = false;

    function cocok(d) {
        if (jenis && d.jenis !== jenis) return false;
        if (kata) {
            var t = ((d.jenis || '') + ' ' + (d.ruas_jalan || '') + ' ' + (d.lokasi || '')).toLowerCase();
            if (t.indexOf(kata) < 0) return false;
        }
        return true;
    }

    // Filter untuk GeoServer (CQL_FILTER)
    function q(s) { return s.replace(/'/g, "''"); }
    function cql() {
        var p = [];
        if (jenis) p.push("jenis='" + q(jenis) + "'");
        if (kata) {
            var k = q(kata);
            p.push("(jenis ILIKE '%" + k + "%' OR ruas_jalan ILIKE '%" + k + "%' OR lokasi ILIKE '%" + k + "%')");
        }
        return p.join(' AND ');
    }

    function terapkan(sesuaikanPeta) {
        var tampil = semua.filter(function (m) { return cocok(m.d); });
        grup.clearLayers();
        tampil.forEach(function (m) { m.setStyle(gayaDasar()); grup.addLayer(m); });
        elTampil.textContent = tampil.length;
        elKosong.hidden = tampil.length > 0;

        var f = cql();
        if (f) { wms.setParams({ cql_filter: f }); wmsDifilter = true; }
        else if (wmsDifilter) { delete wms.wmsParams.cql_filter; wms.redraw(); wmsDifilter = false; }

        if (map.hasLayer(wfs)) muatWfs();

        if (sesuaikanPeta && tampil.length) {
            map.fitBounds(L.latLngBounds(tampil.map(function (m) { return m.getLatLng(); })).pad(0.15), { maxZoom: 17 });
        }
    }

    var tunda;
    elCari.addEventListener('input', function () {
        kata = elCari.value.trim().toLowerCase();
        clearTimeout(tunda);
        tunda = setTimeout(function () { terapkan(true); }, 350);
    });
    elJenis.addEventListener('change', function () { jenis = elJenis.value; terapkan(true); });
    document.getElementById('atur-ulang').addEventListener('click', function () {
        elCari.value = ''; elJenis.value = ''; kata = ''; jenis = '';
        map.closePopup(); terapkan(false); tampilAwal();
    });

    // ---------- Layer WFS GeoServer (lewat wfs.php), dimuat saat layer diaktifkan ----------
    var elGagalWfs = document.getElementById('gagal-wfs');
    var gayaWfs = { radius: 6, stroke: true, color: '#e50914', weight: 3, opacity: 1, fillColor: '#ffffff', fillOpacity: 1 };
    var nomorMuat = 0;

    var wfs = L.geoJSON(null, {
        filter: function (f) {      // buang fitur tanpa titik atau berkoordinat 0,0
            var g = f.geometry;
            return g && g.type === 'Point' && !(g.coordinates[0] === 0 && g.coordinates[1] === 0);
        },
        pointToLayer: function (f, latlng) { return L.circleMarker(latlng, gayaWfs); },
        onEachFeature: function (f, layer) {
            var p = f.properties || {};
            var id = p.id != null ? p.id : parseInt(String(f.id || '').split('.').pop(), 10);
            var d = {
                id: id, jenis: p.jenis, ruas_jalan: p.ruas_jalan, lokasi: p.lokasi,
                sumber: p.sumber, tahun: p.tahun, update_: p.update_,
                x: f.geometry.coordinates[0], y: f.geometry.coordinates[1]
            };
            layer.bindPopup(function () { return popup(d); }, { maxWidth: 300 });
            layer.bindTooltip(d.jenis || 'Rambu', { direction: 'top', offset: [0, -6] });
        }
    });

    function muatWfs() {
        var saya = ++nomorMuat;
        var f = cql();
        var url = A.wfsProxy + (f ? '?cql_filter=' + encodeURIComponent(f) : '');
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(function (geojson) {
                if (saya !== nomorMuat) return;          // permintaan lama diabaikan
                wfs.clearLayers();                       // bersihkan dulu: tidak ada duplikasi
                wfs.addData(geojson);
                elGagalWfs.hidden = true;
            })
            .catch(function () {
                if (saya !== nomorMuat) return;
                elGagalWfs.hidden = false;
            });
    }
    wfs.on('add', muatWfs);
    wfs.on('remove', function () { nomorMuat++; wfs.clearLayers(); elGagalWfs.hidden = true; });

    // ---------- Kontrol layer: peta dasar (pilih satu) dan layer data (aktif/nonaktif) ----------
    var overlay = {};
    overlay['WMS GeoServer'] = grupWms;
    overlay['WFS GeoServer'] = wfs;
    L.control.layers(
        { 'OpenStreetMap': osm, 'Citra satelit': citra },
        overlay,
        { position: 'topright', collapsed: true }
    ).addTo(map);

    // ---------- Jika WMS gagal dimuat: tampilkan peringatan dan titik pengganti ----------
    function setGagal(nilai) {
        if (wmsGagal === nilai) return;
        wmsGagal = nilai;
        elGagal.hidden = !wmsGagal;
        grup.eachLayer(function (m) { if (!m.isPopupOpen()) m.setStyle(gayaDasar()); });
    }
    wms.on('tileerror', function () { setGagal(true); });
    wms.on('tileload',  function () { setGagal(false); });
    map.on('overlayremove', function (e) { if (e.layer === grupWms) { elGagal.hidden = true; } });
    map.on('overlayadd',    function (e) { if (e.layer === grupWms) { elGagal.hidden = !wmsGagal; } });

    // ---------- Tampilan awal ----------
    function tampilAwal() {
        if (semua.length) {
            map.fitBounds(L.latLngBounds(semua.map(function (m) { return m.getLatLng(); })).pad(0.05));
        } else {
            map.fitBounds([[-6.98, 107.4], [-6.85, 107.8]]);   // bounding box layer rambu
        }
    }
    tampilAwal();

    // Jenis dari tautan di beranda (peta.php?jenis=...)
    if (A.jenisAwal && A.jenis.indexOf(A.jenisAwal) > -1) {
        elJenis.value = A.jenisAwal; jenis = A.jenisAwal;
    }
    terapkan(!!jenis);

    // Fokus ke satu rambu dari tabel (peta.php?id=...)
    if (A.fokus) {
        var target = semua.filter(function (m) { return m.d.id === A.fokus; })[0];
        if (target && grup.hasLayer(target)) {
            map.setView(target.getLatLng(), 18);
            target.openPopup();
        }
    }

    window.addEventListener('resize', function () { map.invalidateSize(); });
})();
