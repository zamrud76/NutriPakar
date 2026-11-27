<?php
require_once __DIR__ . '/db.php';
require_once 'expert_system.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['error' => 'Hanya POST yang diperbolehkan']);
    exit;
}

if (empty($_SESSION['hasil'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Belum ada hasil konsultasi']);
    exit;
}

$action = $_POST['action'] ?? 'list';
$index_menu = (int) ($_POST['index_menu'] ?? -1);

$menu = $_SESSION['hasil']['inferensi']['menu'] ?? [];
if ($index_menu < 0 || $index_menu >= count($menu)) {
    http_response_code(400);
    echo json_encode(['error' => 'Index menu tidak valid']);
    exit;
}

$item_saat_ini = $menu[$index_menu];

// Aksi 1: Ambil daftar makanan alternatif
if ($action === 'list') {
    $id_saat_ini = (int) ($item_saat_ini['id_makanan'] ?? 0);
    $kategori = $item_saat_ini['kategori'] ?? '';
    $tipe_sumber = $item_saat_ini['tipe_sumber'] ?? '';
    $kalori_saat = (float) ($item_saat_ini['kalori'] ?? 0);
    $protein_saat = (float) ($item_saat_ini['protein'] ?? 0);
    $vegetarian = $_SESSION['hasil']['vegetarian'] ?? false;

    $query = "SELECT * FROM makanan WHERE kategori = :kategori AND tipe_sumber = :tipe_sumber AND halal = 1 AND id_makanan != :id_saat_ini";
    if ($vegetarian) {
        $query .= " AND vegetarian = 1";
        $query = filterVegetarianSql($query, true);
        if (!makananAmanVegetarian($item_saat_ini)) {
            http_response_code(409);
            echo json_encode(['error' => 'Item saat ini bukan menu vegetarian. Hitung ulang setelah memilih preferensi vegetarian.']);
            exit;
        }
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':kategori' => $kategori,
        ':tipe_sumber' => $tipe_sumber,
        ':id_saat_ini' => $id_saat_ini,
    ]);
    $kandidat = $stmt->fetchAll();

    $alternatif = [];
    foreach ($kandidat as $cand) {
        $kalori_c = (float) $cand['kalori'];
        $protein_c = (float) $cand['protein'];
        $karbo_c = (float) $cand['karbo'];
        $lemak_c = (float) $cand['lemak'];

        // Toleransi kalori +/-35% atau selisih kalori < 100 kkal agar fleksibel
        $selisih_kalori = abs($kalori_c - $kalori_saat);
        $toleransi_persen = $kalori_saat > 0 ? ($selisih_kalori / $kalori_saat) * 100 : 0;

        if ($toleransi_persen <= 35 || $selisih_kalori <= 100) {
            $alternatif[] = [
                'id_makanan' => (int) $cand['id_makanan'],
                'nama_makanan' => $cand['nama_makanan'],
                'porsi_standar' => $cand['porsi_standar'],
                'kalori' => (int) $cand['kalori'],
                'protein' => angkaNutrisi($protein_c),
                'karbo' => angkaNutrisi($karbo_c),
                'lemak' => angkaNutrisi($lemak_c),
                'selisih_kalori' => (int) round($kalori_c - $kalori_saat),
            ];
        }
    }

    // Urutkan alternatif berdasarkan selisih kalori terkecil
    usort($alternatif, function($a, $b) {
        return abs($a['selisih_kalori']) <=> abs($b['selisih_kalori']);
    });

    echo json_encode([
        'success' => true,
        'saat_ini' => [
            'id_makanan' => (int) $item_saat_ini['id_makanan'],
            'nama_makanan' => $item_saat_ini['nama_makanan'],
            'porsi_standar' => $item_saat_ini['porsi_standar'],
            'jumlah' => (int) $item_saat_ini['jumlah'],
            'kalori' => (int) $item_saat_ini['kalori'],
            'protein' => angkaNutrisi($item_saat_ini['protein']),
            'karbo' => angkaNutrisi($item_saat_ini['karbo']),
            'lemak' => angkaNutrisi($item_saat_ini['lemak']),
        ],
        'alternatif' => $alternatif,
    ]);
    exit;
}

// Aksi 2: Terapkan makanan pengganti ke sesi
if ($action === 'replace') {
    $id_alternatif = (int) ($_POST['id_alternatif'] ?? 0);
    if ($id_alternatif <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'ID makanan alternatif tidak valid']);
        exit;
    }

    $kategori = $item_saat_ini['kategori'] ?? '';
    $tipe_sumber = $item_saat_ini['tipe_sumber'] ?? '';
    $vegetarian = $_SESSION['hasil']['vegetarian'] ?? false;
    $query = "SELECT * FROM makanan WHERE id_makanan = :id AND kategori = :kategori AND tipe_sumber = :tipe_sumber AND halal = 1";
    if ($vegetarian) {
        $query .= " AND vegetarian = 1";
        $query = filterVegetarianSql($query, true);
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':id' => $id_alternatif,
        ':kategori' => $kategori,
        ':tipe_sumber' => $tipe_sumber,
    ]);
    $item_baru = $stmt->fetch();

    if (!$item_baru) {
        http_response_code(404);
        echo json_encode(['error' => 'Makanan alternatif tidak ditemukan']);
        exit;
    }

    $jumlah = max(1, (int) ($item_saat_ini['jumlah'] ?? 1));
    $baris = $item_baru;
    $baris['jumlah'] = $jumlah;
    $baris['kalori_total'] = (int) round($item_baru['kalori'] * $jumlah);
    $baris['protein_total'] = angkaNutrisi($item_baru['protein'] * $jumlah);
    $baris['karbo_total'] = angkaNutrisi($item_baru['karbo'] * $jumlah);
    $baris['lemak_total'] = angkaNutrisi($item_baru['lemak'] * $jumlah);

    // Ganti item di array menu
    $menu[$index_menu] = $baris;
    $_SESSION['hasil']['inferensi']['menu'] = $menu;

    // Hitung ulang total akumulasi
    $total = totalMenu($menu);
    $targetKalori = (int) $_SESSION['hasil']['nutrisi']['kalori_target'];
    $targetProtein = (float) $_SESSION['hasil']['nutrisi']['protein_target'];

    $_SESSION['hasil']['inferensi']['total_kalori'] = $total['kalori'];
    $_SESSION['hasil']['inferensi']['total_protein'] = $total['protein'];
    $_SESSION['hasil']['inferensi']['total_karbo'] = $total['karbo'];
    $_SESSION['hasil']['inferensi']['total_lemak'] = $total['lemak'];
    $_SESSION['hasil']['inferensi']['selisih_kalori'] = $total['kalori'] - $targetKalori;
    $_SESSION['hasil']['inferensi']['selisih_protein'] = angkaNutrisi($total['protein'] - $targetProtein);

    // Catat ke rules log
    $_SESSION['hasil']['inferensi']['rules_fired'][] = "SUBSTITUSI PENGGUNA: '{$item_saat_ini['nama_makanan']}' diganti dengan '{$item_baru['nama_makanan']}' ({$baris['kalori_total']} kkal, {$baris['protein_total']}g protein).";

    echo json_encode([
        'success' => true,
        'message' => "Makanan berhasil diganti menjadi {$item_baru['nama_makanan']}",
        'item_baru' => $baris,
        'total' => [
            'kalori' => $total['kalori'],
            'protein' => $total['protein'],
            'karbo' => $total['karbo'],
            'lemak' => $total['lemak'],
            'selisih_kalori' => $total['kalori'] - $targetKalori,
            'selisih_protein' => angkaNutrisi($total['protein'] - $targetProtein),
        ],
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Aksi tidak dikenal']);
