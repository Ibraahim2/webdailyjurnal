<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
require_once "koneksi.php";
require_once "upload_foto.php";

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }

$notice = "";
$error = "";
$edit = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($aksi === "hapus") {
        $id = (int)($_POST["id"] ?? 0);
        $stmt = $conn->prepare("SELECT gambar FROM article WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $del = $conn->prepare("DELETE FROM article WHERE id = ?");
        $del->bind_param("i", $id);
        if ($del->execute()) {
            if ($old && !empty($old["gambar"]) && is_file(__DIR__ . "/img/" . basename($old["gambar"]))) {
                @unlink(__DIR__ . "/img/" . basename($old["gambar"]));
            }
            $notice = "Artikel berhasil dihapus.";
        } else { $error = "Artikel gagal dihapus."; }
        $del->close();
    } elseif (($aksi === "tambah" || $aksi === "edit") && $judul !== "" && $isi !== "") {
        $gambar = "";
        if (isset($_FILES["gambar"]) && ($_FILES["gambar"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $up = upload_foto($_FILES["gambar"]);
            if (!$up["status"]) { $error = $up["message"]; }
            else { $gambar = $up["message"]; }
        }

    if ($error === "" && $aksi === "tambah") {
        $username = $_SESSION["username"];

        $stmt = $conn->prepare(
            "INSERT INTO article (judul, isi, gambar, tanggal, username)
            VALUES (?, ?, ?, NOW(), ?)"
        );

        if (!$stmt) {
            $error = "Query gagal: " . $conn->error;
        } else {
            $stmt->bind_param("ssss", $judul, $isi, $gambar, $username);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: article.php?status=tambah");
                exit;
            }

            $error = "Gagal menyimpan artikel: " . $stmt->error;
            $stmt->close();
        }
    }
        } elseif ($error === "" && $aksi === "edit") {
            $id = (int)($_POST["id"] ?? 0);
            if ($gambar !== "") {
                $stmt = $conn->prepare("SELECT gambar FROM article WHERE id = ?");
                $stmt->bind_param("i", $id); $stmt->execute();
                $old = $stmt->get_result()->fetch_assoc(); $stmt->close();
                $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=NOW() WHERE id=?");
                $stmt->bind_param("sssi", $judul, $isi, $gambar, $id);
                $ok = $stmt->execute(); $stmt->close();
                if ($ok && $old && !empty($old["gambar"]) && is_file(__DIR__ . "/img/" . basename($old["gambar"]))) {
                    @unlink(__DIR__ . "/img/" . basename($old["gambar"]));
                }
            } else {
                $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, tanggal=NOW() WHERE id=?");
                $stmt->bind_param("ssi", $judul, $isi, $id);
                $ok = $stmt->execute(); $stmt->close();
            }
            if ($ok) { header("Location: article.php?status=edit"); exit; }
            $error = "Gagal memperbarui artikel.";
        }
    } else {
        $error = "Judul dan isi artikel wajib diisi.";
    }


if (isset($_GET["status"])) {
    $notice = $_GET["status"] === "tambah" ? "Artikel berhasil ditambahkan." : ($_GET["status"] === "edit" ? "Artikel berhasil diperbarui." : "");
}
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM article WHERE id = ?");
    $stmt->bind_param("i", $id); $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc(); $stmt->close();
}

?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Artikel | My Daily Journal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">\n<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>body{background:#060812;color:#e8f4ff}.panel{background:#10162d;border:1px solid #24516a;border-radius:18px}.form-control{background:#0b1022;color:#e8f4ff;border-color:#34506a}.form-control:focus{background:#0b1022;color:#fff}.text-cyan{color:#22e4ff}</style>
</head><body>
<nav class="navbar navbar-dark px-3 py-3" style="background:#10162d"><a class="navbar-brand text-cyan" href="admin.php">My Daily Journal | Admin</a><div><a class="btn btn-outline-info btn-sm" href="admin.php">Dashboard</a> <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a></div></nav>
<main class="container py-4">
<h1 class="mb-4">Kelola Artikel</h1>
<?php if ($notice): ?><div class="alert alert-success"><?= e($notice) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="panel p-4 mb-4">
<h4 class="text-cyan"><?= $edit ? "Edit Artikel" : "Tambah Artikel" ?></h4>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="aksi" value="<?= $edit ? "edit" : "tambah" ?>">
<?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit["id"] ?>"><?php endif; ?>
<div class="mb-3"><label class="form-label">Judul</label><input class="form-control" name="judul" maxlength="200" required value="<?= e($edit["judul"] ?? "") ?>"></div>
<div class="mb-3"><label class="form-label">Isi Artikel</label><textarea class="form-control" name="isi" rows="5" required><?= e($edit["isi"] ?? "") ?></textarea></div>
<div class="mb-3"><label class="form-label">Foto (opsional, maks. 2 MB)</label><input class="form-control" type="file" name="gambar" accept="image/jpeg,image/png,image/gif,image/webp"><?php if ($edit && !empty($edit["gambar"])): ?><small class="text-secondary">Foto saat ini: <?= e($edit["gambar"]) ?></small><?php endif; ?></div>
<button class="btn btn-info" type="submit"><?= $edit ? "Simpan Perubahan" : "Tambah Artikel" ?></button>
<?php if ($edit): ?> <a class="btn btn-outline-light" href="article.php">Batal</a><?php endif; ?>
</form></div>
<div class="panel p-4">
<div class="row mb-3 align-items-center">
  <div class="col-md-6">
    <h4 class="text-cyan mb-2 mb-md-0">Daftar Artikel</h4>
  </div>
  <div class="col-md-6">
    <div class="input-group">
      <input type="text" id="search" class="form-control" placeholder="Ketikkan minimal 3 karakter untuk pencarian...">
      <span class="input-group-text"><i class="bi bi-search"></i></span>
    </div>
  </div>
</div>
<div class="table-responsive">
<table class="table table-dark table-hover align-middle">
<thead><tr><th>No.</th><th>Foto</th><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
<tbody id="result"></tbody>
</table>
</div>
</div>
</main>
<script>
function loadData(keyword = '') {
    $.ajax({
        url: "article_search.php",
        type: "POST",
        data: { keyword: keyword },
        success: function(data) {
            $("#result").html(data);
        },
        error: function() {
            $("#result").html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data artikel.</td></tr>');
        }
    });
}

// Muat seluruh artikel saat halaman pertama kali dibuka.
loadData();

// Cari setelah pengguna berhenti mengetik; kosong = tampilkan semua data.
$("#search").on("keyup", function() {
    let keyword = $(this).val().trim();
    if (keyword.length >= 3 || keyword.length === 0) {
        loadData(keyword);
    }
});
</script>
</body></html>
