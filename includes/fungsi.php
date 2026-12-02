<?php
// FUNGSI SESSION
// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        simpanTujuan();
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Mengamankan teks sebelum ditampilkan di HTML
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

// 15000 -> "Rp 15.000"
function formatRupiah(int|float $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Harga setelah dipotong diskon produk (pecahan: 0.10 = 10%)
function hargaSetelahDiskon(int|float $harga, int|float $diskon): int|float
{
    return $harga - ($harga * $diskon);
}

// Diskon belanja: 10% jika total belanja >= Rp 100.000
function diskonBelanja(int|float $total): int|float
{
    return $total >= 100000 ? $total * 0.10 : 0;
}

// Batas tidak aktif sebelum logout otomatis (detik). Untuk uji coba, ubah jadi 10.
const BATAS_DIAM = 15 * 60;

//  Banyaknya JENIS produk di keranjang 
function jumlahJenis(): int
{
    return count($_SESSION["keranjang"] ?? []);
}

// Ingat halaman yang tadi ingin dibuka
function simpanTujuan(): void
{
    $_SESSION["tujuan"] = ($_SERVER["REQUEST_METHOD"] === "GET")
        ? basename($_SERVER["SCRIPT_NAME"])
        : "keranjang.php";
}

// Logout otomatis jika terlalu lama tidak aktif
function cekTidakAktif(): void
{
    if (!isset($_SESSION["pengguna"])) {
        return;
    }

    $terakhir = $_SESSION["aktivitas_terakhir"] ?? time();

    if (time() - $terakhir > BATAS_DIAM) {
        $_SESSION = [];
        session_regenerate_id(true);
        simpanTujuan();
        aturFlash("Anda logout otomatis karena tidak aktif 15 menit.", "gagal");
        pindahKe("login.php");
    }

    $_SESSION["aktivitas_terakhir"] = time();
}
