<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}

$keyword = trim($_POST["keyword"] ?? "");

$sql = "SELECT * FROM article
        WHERE judul LIKE ?
           OR isi LIKE ?
           OR tanggal LIKE ?
           OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo '<tr><td colspan="5" class="text-center text-danger">Query pencarian gagal. Periksa struktur tabel article.</td></tr>';
    exit;
}

$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();
$hasil = $stmt->get_result();

function highlight_keyword($value, $keyword) {
    $safe = htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    if ($keyword === "") {
        return $safe;
    }
    $safeKeyword = htmlspecialchars($keyword, ENT_QUOTES, "UTF-8");
    return str_ireplace(
        $safeKeyword,
        '<span class="bg-danger-subtle text-dark rounded px-1">' . $safeKeyword . '</span>',
        $safe
    );
}

$no = 1;
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $id = (int)$row["id"];
        $judul = highlight_keyword($row["judul"] ?? "", $keyword);
        $tanggal = highlight_keyword($row["tanggal"] ?? "", $keyword);
        $isi = highlight_keyword($row["isi"] ?? "", $keyword);
        $username = highlight_keyword($row["username"] ?? "", $keyword);
        $gambar = !empty($row["gambar"]) ? basename($row["gambar"]) : "";

        echo '<tr>';
        echo '<td>' . $no++ . '</td>';
        echo '<td>';
        if ($gambar !== "" && is_file(__DIR__ . "/img/" . $gambar)) {
            echo '<img src="img/' . htmlspecialchars($gambar, ENT_QUOTES, "UTF-8") . '" width="70" height="55" style="object-fit:cover" alt="Gambar artikel">';
        } else {
            echo '-';
        }
        echo '</td>';
        echo '<td><strong>' . $judul . '</strong><br><small class="text-secondary">oleh: ' . $username . '</small></td>';
        echo '<td>' . $tanggal . '</td>';
        echo '<td class="text-nowrap">';
        echo '<a class="btn btn-sm btn-outline-info" href="article.php?edit=' . $id . '">Edit</a> ';
        echo '<form method="post" class="d-inline" onsubmit="return confirm(\'Hapus artikel ini?\')">';
        echo '<input type="hidden" name="aksi" value="hapus">';
        echo '<input type="hidden" name="id" value="' . $id . '">';
        echo '<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>';
        echo '</form>';
        echo '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="5" class="text-center text-secondary">Artikel tidak ditemukan.</td></tr>';
}

$stmt->close();
?>
