<?php
/**
 * File: helpers/ongkir_helper.php
 * Helper untuk perhitungan ongkos kirim
 */

/**
 * Tarif ongkir per wilayah (per kg)
 */
function getTarifOngkir() {
    return [
        'Jakarta' => 24000,
        'Depok' => 24000,
        'Bekasi' => 25000,
        'Tangerang' => 25000,
        'Bogor' => 27000,
        'Jawa Barat' => 31000,
        'Jawa Tengah' => 39000,
        'Jawa Timur' => 47000
    ];
}

/**
 * Get list wilayah yang tersedia
 */
function getWilayahTersedia() {
    return array_keys(getTarifOngkir());
}

/**
 * Cek apakah wilayah tersedia
 */
function isWilayahTersedia($wilayah) {
    $tarif = getTarifOngkir();
    return isset($tarif[$wilayah]);
}

/**
 * Get tarif per kg untuk wilayah tertentu
 */
function getTarifPerKg($wilayah) {
    $tarif = getTarifOngkir();
    return $tarif[$wilayah] ?? 0;
}

/**
 * Hitung berat dalam kg berdasarkan jumlah kaos
 * Setiap 3 kaos = 1 kg
 * Contoh: 1-3 kaos = 1kg, 4-6 kaos = 2kg, dst
 */
function hitungBeratKg($jumlahKaos) {
    if ($jumlahKaos <= 0) {
        return 0;
    }
    // Pembulatan ke atas: ceil(jumlahKaos / 3)
    return (int) ceil($jumlahKaos / 3);
}

/**
 * Hitung ongkir berdasarkan wilayah dan jumlah kaos
 * 
 * @param string $wilayah Nama wilayah
 * @param int $jumlahKaos Jumlah kaos yang dibeli
 * @return array ['berat_kg' => int, 'ongkir' => float, 'tarif_per_kg' => float]
 */
function hitungOngkir($wilayah, $jumlahKaos) {
    // Validasi wilayah
    if (!isWilayahTersedia($wilayah)) {
        return [
            'error' => true,
            'message' => 'Wilayah tidak tersedia',
            'berat_kg' => 0,
            'ongkir' => 0,
            'tarif_per_kg' => 0
        ];
    }
    
    // Hitung berat
    $beratKg = hitungBeratKg($jumlahKaos);
    
    // Hitung ongkir
    $tarifPerKg = getTarifPerKg($wilayah);
    $ongkir = $tarifPerKg * $beratKg;
    
    return [
        'error' => false,
        'berat_kg' => $beratKg,
        'ongkir' => $ongkir,
        'tarif_per_kg' => $tarifPerKg,
        'wilayah' => $wilayah
    ];
}

/**
 * Format ongkir dalam Rupiah
 */
function formatOngkir($ongkir) {
    return 'Rp ' . number_format($ongkir, 0, ',', '.');
}

/**
 * Get detail ongkir untuk ditampilkan
 */
function getDetailOngkir($wilayah, $jumlahKaos) {
    $result = hitungOngkir($wilayah, $jumlahKaos);
    
    if ($result['error']) {
        return $result;
    }
    
    return [
        'error' => false,
        'wilayah' => $result['wilayah'],
        'jumlah_kaos' => $jumlahKaos,
        'berat_kg' => $result['berat_kg'],
        'tarif_per_kg' => $result['tarif_per_kg'],
        'ongkir' => $result['ongkir'],
        'tarif_per_kg_formatted' => formatOngkir($result['tarif_per_kg']),
        'ongkir_formatted' => formatOngkir($result['ongkir'])
    ];
}
?>