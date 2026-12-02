<?php
// ============================================
// PROSES KERANJANG: file ini tidak menampilkan apa pun.
// Setelah memproses data, pengguna dialihkan (Post/Redirect/Get).
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Kode produk harus ada, kecuali aksi yang tidak memakai kode
if (!in_array($aksi, ["kosongkan", "checkout"], true) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

// Keranjang berbentuk: kode produk => jumlah
$keranjang   = $_SESSION["keranjang"] ?? [];
$tujuanAkhir = "keranjang.php";

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    //Isi jumlah langsung + validasi
    case "ubah":
        $jumlah = filter_var($_POST["jumlah"] ?? "", FILTER_VALIDATE_INT);

        if ($jumlah === false || $jumlah < 0) {
            aturFlash("Jumlah harus berupa angka bulat 0 atau lebih.", "gagal");
        } elseif ($jumlah > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " hanya " . $produk[$kode]["stok"] . ".", "gagal");
        } elseif ($jumlah === 0) {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        } else {
            $keranjang[$kode] = $jumlah;
            aturFlash("Jumlah " . $produk[$kode]["nama"] . " diperbarui.");
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    // buat nota, kosongkan keranjang, lalu redirect (PRG)
    case "checkout":
        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            break;
        }

        $baris        = [];
        $totalBelanja = 0;

        foreach ($keranjang as $k => $jml) {
            $hargaAkhir    = hargaSetelahDiskon($produk[$k]["harga"], $produk[$k]["diskon"]);
            $subtotal      = $hargaAkhir * $jml;
            $totalBelanja += $subtotal;

            $baris[] = [
                "nama"     => $produk[$k]["nama"],
                "jumlah"   => $jml,
                "harga"    => $hargaAkhir,
                "subtotal" => $subtotal,
            ];
        }

        $potongan = diskonBelanja($totalBelanja);

        $_SESSION["nota"] = [
            "nomor"    => "INV-" . date("YmdHis"),
            "tanggal"  => date("d-m-Y H:i"),
            "pembeli"  => $_SESSION["pengguna"]["nama"],
            "baris"    => $baris,
            "belanja"  => $totalBelanja,
            "potongan" => $potongan,
            "bayar"    => $totalBelanja - $potongan,
        ];

        $keranjang   = [];
        $tujuanAkhir = "co.php";
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe($tujuanAkhir);
