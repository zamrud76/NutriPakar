<?php
function hitungBMI($berat, $tinggiCm) {
    $tinggiM = $tinggiCm / 100;
    if ($tinggiM <= 0) return 0;
    return round($berat / ($tinggiM * $tinggiM), 2);
}

function kategoriBMI($bmi) {
    if ($bmi < 18.5) return ['label' => 'Underweight', 'badge' => 'warning', 'deskripsi' => 'Berat badan kurang'];
    if ($bmi < 25.0) return ['label' => 'Normal Weight', 'badge' => 'success', 'deskripsi' => 'Berat badan ideal'];
    if ($bmi < 30.0) return ['label' => 'Overweight', 'badge' => 'warning', 'deskripsi' => 'Berat badan berlebih'];
    return ['label' => 'Obese', 'badge' => 'danger', 'deskripsi' => 'Obesitas'];
}

function hitungBMR($jk, $berat, $tinggiCm, $umur) {
    $nilai = (10 * $berat) + (6.25 * $tinggiCm) - (5 * $umur);
    return round($nilai + ($jk === 'Pria' ? 5 : -161));
}

function getActivityMultiplier($activity) {
    return [
        'sedentary' => 1.2,
        'light' => 1.375,
        'moderate' => 1.55,
        'very' => 1.725,
        'extra' => 1.9,
    ][$activity] ?? 1.2;
}

function hitungNutrisiGoal($tdee, $berat, $goal) {
    if ($goal === 'Bulking') {
        $kaloriMin = round($tdee + 300);
        $kaloriMax = round($tdee + 500);
        $proteinMin = round(1.6 * $berat, 1);
        $proteinMax = round(2.2 * $berat, 1);
        $karboPersen = '50 - 60%';
        $lemakPersen = '20 - 30%';
    } elseif ($goal === 'Cutting') {
        $kaloriMin = round(max(1200, $tdee - 500));
        $kaloriMax = round(max(1200, $tdee - 300));
        $proteinMin = round(1.8 * $berat, 1);
        $proteinMax = round(2.4 * $berat, 1);
        $karboPersen = '40 - 50%';
        $lemakPersen = '20 - 25%';
    } else {
        $kaloriMin = round($tdee - 100);
        $kaloriMax = round($tdee + 100);
        $proteinMin = round(1.2 * $berat, 1);
        $proteinMax = round(1.6 * $berat, 1);
        $karboPersen = '45 - 55%';
        $lemakPersen = '25 - 30%';
    }

    return [
        'kalori_min' => $kaloriMin,
        'kalori_max' => $kaloriMax,
        'kalori_target' => round(($kaloriMin + $kaloriMax) / 2),
        'protein_min' => $proteinMin,
        'protein_max' => $proteinMax,
        'protein_target' => round(($proteinMin + $proteinMax) / 2, 1),
        'karbo_persen' => $karboPersen,
        'lemak_persen' => $lemakPersen,
    ];
}

function angkaNutrisi($nilai) {
    return round((float) $nilai, 1);
}

function filterVegetarianSql(string $query, bool $vegetarianOnly): string {
    if (!$vegetarianOnly) return $query;

    // Jangan hanya mengandalkan flag vegetarian. Dataset lama pernah menandai telur sebagai vegetarian.
    return $query . " AND LOWER(nama_makanan) NOT REGEXP 'ayam|daging|ikan|udang|cumi|kerang|kepiting|salmon|tuna|lele|gurame|nila|tongkol|kembung|bandeng|kakap|patin|sarden|kalkun|kambing|sapi|telur|seafood'";
}

function makananAmanVegetarian(array $item): bool {
    if ((int) ($item['vegetarian'] ?? 0) !== 1) return false;

    $nama = strtolower((string) ($item['nama_makanan'] ?? ''));
    return !preg_match('/ayam|daging|ikan|udang|cumi|kerang|kepiting|salmon|tuna|lele|gurame|nila|tongkol|kembung|bandeng|kakap|patin|sarden|kalkun|kambing|sapi|telur|seafood/', $nama);
}

function tambahItemMenu(&$menu, $item, $jumlah = 1) {
    $jumlah = max(1, (int) $jumlah);
    $baris = $item;
    $baris['jumlah'] = $jumlah;
    $baris['kalori_total'] = (int) round($item['kalori'] * $jumlah);
    $baris['protein_total'] = angkaNutrisi($item['protein'] * $jumlah);
    $baris['karbo_total'] = angkaNutrisi($item['karbo'] * $jumlah);
    $baris['lemak_total'] = angkaNutrisi($item['lemak'] * $jumlah);
    $menu[] = $baris;
}

function totalMenu($menu) {
    $total = ['kalori' => 0, 'protein' => 0, 'karbo' => 0, 'lemak' => 0];
    foreach ($menu as $item) {
        $total['kalori'] += (int) $item['kalori_total'];
        $total['protein'] += (float) $item['protein_total'];
        $total['karbo'] += (float) $item['karbo_total'];
        $total['lemak'] += (float) $item['lemak_total'];
    }
    $total['protein'] = angkaNutrisi($total['protein']);
    $total['karbo'] = angkaNutrisi($total['karbo']);
    $total['lemak'] = angkaNutrisi($total['lemak']);
    return $total;
}

function inferensiMenuForwardChaining($pdo, $nutrisi, $vegetarianOnly = false) {
    $log = [];
    $targetKalori = (int) $nutrisi['kalori_target'];
    $targetProtein = (float) $nutrisi['protein_target'];
    $log[] = "FAKTA AWAL: Target kalori harian = {$targetKalori} kkal; target protein = {$targetProtein} g.";

    $alokasi = [
        'Sarapan' => 0.25,
        'Makan Siang' => 0.35,
        'Makan Malam' => 0.25,
        'Camilan' => 0.15,
    ];
    $menu = [];
    $usedIds = [];

    foreach ($alokasi as $kategori => $bobot) {
        $query = "SELECT * FROM makanan WHERE kategori = :kategori AND halal = 1";
        if ($vegetarianOnly) $query .= " AND vegetarian = 1";
        $query = filterVegetarianSql($query, $vegetarianOnly);
        $query .= " ORDER BY kalori DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':kategori' => $kategori]);
        $items = $stmt->fetchAll();
        if (!$items) continue;

        $targetKategori = (int) round($targetKalori * $bobot);
        $kategoriMenu = [];
        $kategoriKalori = 0;
        $kategoriProtein = 0;

        // Komponen wajib: pilih protein dan karbohidrat agar satu waktu makan tidak hanya satu paket.
        foreach (['Protein', 'Karbohidrat'] as $tipe) {
            $kandidat = array_values(array_filter($items, function ($item) use ($tipe) {
                return $item['tipe_sumber'] === $tipe;
            }));
            if (!$kandidat) continue;
            usort($kandidat, function ($a, $b) use ($targetKategori) {
                return abs($a['kalori'] - ($targetKategori * 0.45)) <=> abs($b['kalori'] - ($targetKategori * 0.45));
            });
            $pilihan = $kandidat[0];
            if (!isset($usedIds[$pilihan['id_makanan']])) {
                tambahItemMenu($menu, $pilihan);
                $kategoriMenu[] = $pilihan['nama_makanan'];
                $usedIds[$pilihan['id_makanan']] = true;
                $kategoriKalori += (int) $pilihan['kalori'];
                $kategoriProtein += (float) $pilihan['protein'];
            }
        }

        // Tambah komponen sampai alokasi waktu makan mendekati target.
        $sisa = $targetKategori - $kategoriKalori;
        $guard = 0;
        while ($sisa > 60 && $guard < 8) {
            $guard++;
            $tersedia = array_values(array_filter($items, function ($item) use ($usedIds) {
                return !isset($usedIds[$item['id_makanan']]);
            }));
            if (!$tersedia) break;
            usort($tersedia, function ($a, $b) use ($sisa) {
                return abs($a['kalori'] - $sisa) <=> abs($b['kalori'] - $sisa);
            });
            $pilihan = $tersedia[0];
            tambahItemMenu($menu, $pilihan);
            $kategoriMenu[] = $pilihan['nama_makanan'];
            $usedIds[$pilihan['id_makanan']] = true;
            $kategoriKalori += (int) $pilihan['kalori'];
            $kategoriProtein += (float) $pilihan['protein'];
            $sisa = $targetKategori - $kategoriKalori;
        }

        if ($kategoriMenu) {
            $log[] = "RULE [{$kategori}]: IF target waktu makan = {$targetKategori} kkal THEN gabungkan komponen: " . implode(' + ', $kategoriMenu) . ". Total waktu makan = {$kategoriKalori} kkal.";
        }
    }

    // Tahap koreksi global: tambah porsi/komponen paling sesuai sampai target harian tercapai.
    $total = totalMenu($menu);
    $semuaItem = [];
    foreach ($alokasi as $kategori => $bobot) {
        $query = "SELECT * FROM makanan WHERE kategori = :kategori AND halal = 1";
        if ($vegetarianOnly) $query .= " AND vegetarian = 1";
        $query = filterVegetarianSql($query, $vegetarianOnly);
        $stmt = $pdo->prepare($query);
        $stmt->execute([':kategori' => $kategori]);
        foreach ($stmt->fetchAll() as $item) $semuaItem[] = $item;
    }

    $guard = 0;
    while ($total['kalori'] < $targetKalori - 80 && $guard < 20 && $semuaItem) {
        $guard++;
        $kekurangan = $targetKalori - $total['kalori'];
        usort($semuaItem, function ($a, $b) use ($kekurangan, $targetProtein, $total) {
            $scoreA = abs($a['kalori'] - min($kekurangan, 300)) + (max(0, $targetProtein - $total['protein']) > 0 ? -($a['protein'] * 4) : ($a['lemak'] * 2));
            $scoreB = abs($b['kalori'] - min($kekurangan, 300)) + (max(0, $targetProtein - $total['protein']) > 0 ? -($b['protein'] * 4) : ($b['lemak'] * 2));
            return $scoreA <=> $scoreB;
        });
        $pilihan = $semuaItem[0];
        tambahItemMenu($menu, $pilihan);
        $total = totalMenu($menu);
    }

    $total = totalMenu($menu);
    $log[] = "RULE KOREKSI TARGET: IF total kalori < target harian THEN tambahkan komponen/porsi sampai mendekati target.";
    $log[] = "KESIMPULAN AKHIR: Total = {$total['kalori']} kkal; Protein = {$total['protein']} g; Karbo = {$total['karbo']} g; Lemak = {$total['lemak']} g.";

    return [
        'menu' => $menu,
        'total_kalori' => $total['kalori'],
        'total_protein' => $total['protein'],
        'total_karbo' => $total['karbo'],
        'total_lemak' => $total['lemak'],
        'selisih_kalori' => $total['kalori'] - $targetKalori,
        'selisih_protein' => angkaNutrisi($total['protein'] - $targetProtein),
        'rules_fired' => $log,
    ];
}
