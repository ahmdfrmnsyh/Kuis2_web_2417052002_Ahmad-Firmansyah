<?php

$nama_toko = "Warung Digital Unila";

function hitungTotal($harga_barang) {
    global $nama_toko;

    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

    echo "<h2>Selamat Datang di $nama_toko</h2>";
    echo "<p>Transaksi ke-$jumlah_transaksi</p>";
    echo "<p>Harga Barang: Rp " . number_format($harga_barang, 0, ',', '.') . "</p>";
    echo "<hr>";
}

hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);