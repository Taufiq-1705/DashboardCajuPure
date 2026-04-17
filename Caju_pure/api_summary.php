<?php
include 'koneksi.php';

// Total barang terjual
$qTerjual = $conn->query("
    SELECT SUM(qty) AS total_qty
    FROM penjualan
    WHERE status = 'Paid'
")->fetch_assoc();

// Total pendapatan
$qPendapatan = $conn->query("
    SELECT SUM(total) AS total_pendapatan
    FROM penjualan
    WHERE status = 'Paid'
")->fetch_assoc();

// Total produk (opsional)
$qProduk = $conn->query("
    SELECT COUNT(DISTINCT produk) AS total_produk
    FROM penjualan
")->fetch_assoc();

echo json_encode([
    'barang_terjual' => (int) $qTerjual['total_qty'],
    'pendapatan'     => (int) $qPendapatan['total_pendapatan'],
    'total_produk'   => (int) $qProduk['total_produk']
]);
