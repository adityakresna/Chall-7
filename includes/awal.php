<?php
// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

cekTidakAktif();   // logout otomatis jika 15 menit tidak aktif
