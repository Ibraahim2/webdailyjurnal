<?php
/**
 * Upload foto artikel ke folder img/.
 * Mengembalikan ['status' => bool, 'message' => nama file/pesan].
 */
function upload_foto(array $file): array
{
    $hasil = ["status" => false, "message" => "Tidak ada file yang diunggah."];

    if (!isset($file["error"]) || $file["error"] !== UPLOAD_ERR_OK) {
        if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $hasil["message"] = "Upload gagal. Periksa ukuran dan konfigurasi server.";
        }
        return $hasil;
    }

    if (($file["size"] ?? 0) > 2 * 1024 * 1024) {
        $hasil["message"] = "Ukuran foto maksimal 2 MB.";
        return $hasil;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    if (!isset($allowed[$mime])) {
        $hasil["message"] = "Format foto harus JPG, PNG, GIF, atau WEBP.";
        return $hasil;
    }

    $folder = __DIR__ . "/img";
    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        $hasil["message"] = "Folder img tidak dapat dibuat.";
        return $hasil;
    }

    $nama = bin2hex(random_bytes(12)) . "." . $allowed[$mime];
    if (move_uploaded_file($file["tmp_name"], $folder . "/" . $nama)) {
        $hasil = ["status" => true, "message" => $nama];
    } else {
        $hasil["message"] = "Gagal menyimpan foto ke folder img.";
    }
    return $hasil;
}
