<?php
session_start();

//Data Buku
$buku_list = [
    [
        "kode"      => "BK-001",
        "judul"     => "Pemrograman PHP untuk Pemula",
        "kategori"  => "Programming",
        "pengarang" => "Budi Speed",
        "penerbit"  => "Gramedia",
        "tahun"     => 2023,
        "harga"     => 75000,
        "stok"      => 10
    ],
    [
        "kode"      => "BK-002",
        "judul"     => "Mastering MySQL Database",
        "kategori"  => "Database",
        "pengarang" => "Zalden Programmer",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2022,
        "harga"     => 95000,
        "stok"      => 5
    ],
    [
        "kode"      => "BK-003",
        "judul"     => "Laravel Framework Advanced",
        "kategori"  => "Programming",
        "pengarang" => "Junaedi Hasanan",
        "penerbit"  => "Informatika",
        "tahun"     => 2024,
        "harga"     => 125000,
        "stok"      => 8
    ],
    [
        "kode"      => "BK-004",
        "judul"     => "Web Design Principles",
        "kategori"  => "Web Design",
        "pengarang" => "Sukma Kautsar",
        "penerbit"  => "Andi",
        "tahun"     => 2023,
        "harga"     => 85000,
        "stok"      => 15
    ],
    [
        "kode"      => "BK-005",
        "judul"     => "Network Security Fundamentals",
        "kategori"  => "Networking",
        "pengarang" => "Amin Hidayat",
        "penerbit"  => "Erlangga",
        "tahun"     => 2023,
        "harga"     => 110000,
        "stok"      => 3
    ],
    [
        "kode"      => "BK-006",
        "judul"     => "PHP Web Services",
        "kategori"  => "Programming",
        "pengarang" => "Bobon Santoso",
        "penerbit"  => "Informatika",
        "tahun"     => 2024,
        "harga"     => 90000,
        "stok"      => 12
    ],
    [
        "kode"      => "BK-007",
        "judul"     => "PostgreSQL Advanced",
        "kategori"  => "Database",
        "pengarang" => "Windah Basudara",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2024,
        "harga"     => 115000,
        "stok"      => 7
    ],
    [
        "kode"      => "BK-008",
        "judul"     => "JavaScript Modern",
        "kategori"  => "Programming",
        "pengarang" => "Muhammad Jannah",
        "penerbit"  => "Informatika",
        "tahun"     => 2023,
        "harga"     => 80000,
        "stok"      => 0
    ],
    [
        "kode"      => "BK-009",
        "judul"     => "Cyber Security Roadmap",
        "kategori"  => "Networking",
        "pengarang" => "Firdaus Aldian",
        "penerbit"  => "Erlangga",
        "tahun"     => 2021,
        "harga"     => 150000,
        "stok"      => 2
    ],
    [
        "kode"      => "BK-010",
        "judul"     => "Data Science with Python",
        "kategori"  => "Programming",
        "pengarang" => "Eko Kurniawan",
        "penerbit"  => "Andi",
        "tahun"     => 2022,
        "harga"     => 135000,
        "stok"      => 6
    ],
    [
        "kode"      => "BK-011",
        "judul"     => "UI/UX Design Masterclass",
        "kategori"  => "Web Design",
        "pengarang" => "Ujang Zhafran",
        "penerbit"  => "Gramedia",
        "tahun"     => 2024,
        "harga"     => 145000,
        "stok"      => 20
    ],
    [
        "kode"      => "BK-012",
        "judul"     => "React JS Component",
        "kategori"  => "Programming",
        "pengarang" => "Joko Anwar",
        "penerbit"  => "Informatika",
        "tahun"     => 2023,
        "harga"     => 95000,
        "stok"      => 0
    ],
    [
        "kode"      => "BK-013",
        "judul"     => "Cloud Computing AWS",
        "kategori"  => "Networking",
        "pengarang" => "Muafasyah",
        "penerbit"  => "Graha Ilmu",
        "tahun"     => 2022,
        "harga"     => 160000,
        "stok"      => 4
    ],
    [
        "kode"      => "BK-014",
        "judul"     => "NoSQL Database MongoDB",
        "kategori"  => "Database",
        "pengarang" => "Davith Aqil",
        "penerbit"  => "Andi",
        "tahun"     => 2023,
        "harga"     => 105000,
        "stok"      => 11
    ],
    [
        "kode"      => "BK-015",
        "judul"     => "Fullstack Javascript Web",
        "kategori"  => "Programming",
        "pengarang" => "Gilang Sanz",
        "penerbit"  => "Gramedia",
        "tahun"     => 2024,
        "harga"     => 175000,
        "stok"      => 8
    ]
];


// Ambil Parameter GET
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$status = $_GET['status'] ?? 'semua';
$sort = $_GET['sort'] ?? 'judul';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Sesuai spesifikasi: 10 item per page

// Validasi
$errors = [];
if (!empty($min_harga) && !empty($max_harga) && $min_harga > $max_harga) {
    $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum.";
}
if (!empty($tahun) && ($tahun < 1900 || $tahun > date("Y"))) {
    $errors[] = "Tahun harus antara 1900 sampai " . date("Y") . ".";
}

// Menyimpan ke Session 
if (!empty($keyword)) {
    if (!isset($_SESSION['recent_searches'])) $_SESSION['recent_searches'] = [];
    if (!in_array($keyword, $_SESSION['recent_searches'])) {
        array_unshift($_SESSION['recent_searches'], $keyword);
        $_SESSION['recent_searches'] = array_slice($_SESSION['recent_searches'], 0, 5); // Simpan max 5 pencarian terakhir
    }
}

// Proses Filtering
$hasil = [];
foreach ($buku_list as $buku) {
    $match = true;

    // Filter keyword (Judul / Pengarang)
    if ($keyword && stripos($buku['judul'], $keyword) === false && stripos($buku['pengarang'], $keyword) === false) {
        $match = false;
    }
    // Filter Kategori
    if ($kategori && $buku['kategori'] !== $kategori) {
        $match = false;
    }
    // Filter Range Harga
    if ($min_harga !== '' && $buku['harga'] < $min_harga) {
        $match = false;
    }
    if ($max_harga !== '' && $buku['harga'] > $max_harga) {
        $match = false;
    }
    // Filter Tahun
    if ($tahun !== '' && $buku['tahun'] != $tahun) {
        $match = false;
    }
    // Filter Status Ketersediaan (Stok)
    if ($status == 'tersedia' && $buku['stok'] <= 0) {
        $match = false;
    }
    if ($status == 'habis' && $buku['stok'] > 0) {
        $match = false;
    }

    if ($match) {
        $hasil[] = $buku;
    }
}

// Sorting Hasil
usort($hasil, function ($a, $b) use ($sort) {
    return $a[$sort] <=> $b[$sort];
});

// Export ke CSV
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="hasil_pencarian_buku.csv"');
    $output = fopen('php://output', 'w');

    // Header CSV
    fputcsv($output, ['Kode', 'Judul', 'Kategori', 'Pengarang', 'Penerbit', 'Tahun', 'Harga', 'Stok']);

    // Data CSV
    foreach ($hasil as $row) {
        fputcsv($output, [
            $row['kode'],
            $row['judul'],
            $row['kategori'],
            $row['pengarang'],
            $row['penerbit'],
            $row['tahun'],
            $row['harga'],
            $row['stok']
        ]);
    }
    fclose($output);
    exit;
}

// Pagination 
$total_hasil = count($hasil);
$offset = ($page - 1) * $limit;
$hasil_paginated = array_slice($hasil, $offset, $limit);

// Fungsi Highlight
function highlight($text, $search)
{
    if (empty($search)) return $text;
    // Menggunakan regex (mempertahankan huruf kapital asli)
    return preg_replace('/(' . preg_quote($search, '/') . ')/i', '<mark class="bg-warning px-1 rounded">$1</mark>', $text);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Search PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4">Pencarian Buku Perpustakaan</h2>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endforeach; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Keyword</label>
                        <input type="text" name="keyword" class="form-control" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari Judul / Pengarang...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <option value="Programming" <?= $kategori == 'Programming' ? 'selected' : '' ?>>Programming</option>
                            <option value="Database" <?= $kategori == 'Database' ? 'selected' : '' ?>>Database</option>
                            <option value="Web Design" <?= $kategori == 'Web Design' ? 'selected' : '' ?>>Web Design</option>
                            <option value="Networking" <?= $kategori == 'Networking' ? 'selected' : '' ?>>Networking</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Tahun Terbit</label>
                        <input type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($tahun) ?>" placeholder="Ex: 2023">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Urutkan Berdasarkan</label>
                        <select name="sort" class="form-select">
                            <option value="judul" <?= $sort == 'judul' ? 'selected' : '' ?>>Judul Buku (A-Z)</option>
                            <option value="harga" <?= $sort == 'harga' ? 'selected' : '' ?>>Harga (Termurah)</option>
                            <option value="tahun" <?= $sort == 'tahun' ? 'selected' : '' ?>>Tahun (Terlama)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Harga Minimum</label>
                        <input type="number" name="min_harga" class="form-control" value="<?= htmlspecialchars($min_harga) ?>" placeholder="Rp">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Harga Maksimum</label>
                        <input type="number" name="max_harga" class="form-control" value="<?= htmlspecialchars($max_harga) ?>" placeholder="Rp">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block fw-bold">Status Ketersediaan</label>
                        <div class="form-check form-check-inline mt-1">
                            <input class="form-check-input" type="radio" name="status" id="stat_semua" value="semua" <?= $status == 'semua' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="stat_semua">Semua</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="stat_tersedia" value="tersedia" <?= $status == 'tersedia' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="stat_tersedia">Tersedia</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="stat_habis" value="habis" <?= $status == 'habis' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="stat_habis">Habis</label>
                        </div>
                    </div>

                    <hr class="mt-4">

                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-primary">Cari Sekarang</button>
                        <a href="?" class="btn btn-outline-secondary">Reset Filter</a>
                        <button type="submit" name="export" value="csv" class="btn btn-success float-end">Download CSV</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($_SESSION['recent_searches'])): ?>
            <div class="mb-3">
                <small class="text-muted fw-bold">Pencarian Terakhir: </small>
                <?php foreach ($_SESSION['recent_searches'] as $s): ?>
                    <a href="?keyword=<?= urlencode($s) ?>" class="badge bg-secondary text-decoration-none me-1"><?= htmlspecialchars($s) ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($hasil_paginated) > 0): ?>
                        <?php foreach ($hasil_paginated as $b): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border"><?= $b['kode'] ?></span></td>
                                <td><?= highlight($b['judul'], $keyword) ?></td>
                                <td><?= $b['kategori'] ?></td>
                                <td><?= highlight($b['pengarang'], $keyword) ?></td>
                                <td><?= $b['penerbit'] ?></td>
                                <td><?= $b['tahun'] ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($b['stok'] > 0): ?>
                                        <span class="badge bg-success"><?= $b['stok'] ?> Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada buku yang sesuai dengan kriteria pencarian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($total_hasil > $limit): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= ceil($total_hasil / $limit); $i++): ?>
                    <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

    </div>
</body>

</html>