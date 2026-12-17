<?php
// Nama: Muhammad Iqbal Zulkarnain
// Kelas: X RPL
// Tanggal: 2026-07-06

$bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
"Juli", "Agustus", "September", "Oktober", "November", "Desember"];

echo "\n=== TAMPILAN SEMUA ISI ARRAY DARI BULAN JANUARI SAMPAI DESEMBER ===\n";

for ($i = 0; $i < count($bulan); $i++) {
    echo ($i + 1) . ". " . $bulan[$i] . "\n";
}

echo "\n=== TAMPILAN SEMUA ISI ARRAY DARI BULAN DESEMBER SAMPAI JANUARI ===\n";

for ($i = count($bulan) - 1; $i >= 0; $i--) {
    echo ($i + 1) . ". " . $bulan[$i] . "\n";
}

echo "\n=== TAMPILAN ARRAY YANG HANYA BULAN GENAP SAJA ===\n";

for ($i = 0; $i < count($bulan); $i++) {
    if ($i % 2 == 1) {
        echo ($i + 1) . ". " . $bulan[$i] . "\n";
    }
}
?>