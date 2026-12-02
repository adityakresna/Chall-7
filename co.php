<?php
// HALAMAN NOTA
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$nota = $_SESSION["nota"] ?? null;

if ($nota === null) {
    pindahKe("index.php");
}

$judulHalaman = "Nota";
$halamanAktif = "";

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Nota Pembelian</h1>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <p class="text-sm text-slate-500">No: <?= e($nota["nomor"]) ?> &middot; <?= e($nota["tanggal"]) ?></p>
    <p class="mb-4">Pembeli: <strong><?= e($nota["pembeli"]) ?></strong></p>

    <table class="w-full text-left">
        <tr class="border-b text-sm text-slate-500">
            <th class="py-2">Produk</th>
            <th class="text-center">Jumlah</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Subtotal</th>
        </tr>
        <?php foreach ($nota["baris"] as $b): ?>
            <tr class="border-b">
                <td class="py-2"><?= e($b["nama"]) ?></td>
                <td class="text-center"><?= $b["jumlah"] ?></td>
                <td class="text-right"><?= formatRupiah($b["harga"]) ?></td>
                <td class="text-right"><?= formatRupiah($b["subtotal"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="mt-4 space-y-1">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($nota["belanja"]) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($nota["potongan"]) ?></span></p>
        <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($nota["bayar"]) ?></span></p>
    </div>

    <a href="index.php" class="inline-block mt-6 text-blue-600 underline">Kembali ke katalog</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
