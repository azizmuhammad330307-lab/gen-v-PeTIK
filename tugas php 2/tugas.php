<?php
// 1. Deklarasi Variabel
$namaProduk   = "Keripik Pisang Lumer";
$hargaSatuan  = 25000;
$jumlahBeli   = 4;
$diskonPersen = 0.15; // 15%
$tersedia     = true;
$varianRasa   = ["Cokelat", "Matcha", "Tiramisu", "Keju"];

// 2. Perhitungan Transaksi
$subtotal   = $hargaSatuan * $jumlahBeli;
$potongan   = $subtotal * $diskonPersen;
$totalBayar = $subtotal - $potongan;

// 3. Tampilkan Ringkasan Transaksi
echo "<h2>=== RINGKASAN TRANSAKSI ===</h2>";
echo "Nama Produk   : " . $namaProduk . "<br>";
echo "Status Stok   : " . ($tersedia ? "Tersedia" : "Habis") . "<br>";
echo "Varian Rasa   : " . implode(", ", $varianRasa) . "<br>";
echo "Harga Satuan  : Rp " . number_format($hargaSatuan, 0, ',', '.') . "<br>";
echo "Jumlah Beli   : " . $jumlahBeli . " pcs<br>";
echo "------------------------------------<br>";
echo "Subtotal      : Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
echo "Diskon (" . ($diskonPersen * 100) . "%) : -Rp " . number_format($potongan, 0, ',', '.') . "<br>";
echo "<strong>Total Bayar   : Rp " . number_format($totalBayar, 0, ',', '.') . "</strong><br>";

// Bukti Inspeksi Tipe Data
echo "<hr>";
echo "<h3>=== BUKTI INSPEKSI TIPE DATA ===</h3>";
echo "<pre>";
var_dump($namaProduk);
var_dump($hargaSatuan);
var_dump($jumlahBeli);
var_dump($diskonPersen);
var_dump($tersedia);
var_dump($varianRasa);
var_dump($totalBayar);
echo "</pre>";
?>
