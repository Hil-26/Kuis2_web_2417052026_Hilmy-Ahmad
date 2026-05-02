<?php
$nama_toko = "Warung Digital Unila";

function hitungTotal($harga) {
    global $nama_toko;
    echo "<b>Selamat Datang di $nama_toko</b><br>";
    
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;
    
    echo "Transaksi ke-$jumlah_transaksi<br>";
    echo "Harga Barang: Rp " . number_format($harga, 0, ',', '.') . "<br><br>";
    echo "<hr><br>";
}

hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);
?>
