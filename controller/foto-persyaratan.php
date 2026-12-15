<?php
const FOTO_SYARAT = ['ktp'=>'Foto KTP', 'pas_foto'=>'Pas foto'];

function bacaFotoSyarat(array $file, string $label): string
{
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152 || !is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException("$label gagal diunggah. Pilih foto maksimal 2 MB.");
    }
    $path = $file['tmp_name'];
    $info = @getimagesize($path);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true) || $info[0] * $info[1] > 20000000) {
        throw new InvalidArgumentException("$label harus berupa JPG atau PNG maksimal 20 megapiksel.");
    }
    $bytes = file_get_contents($path);
    $image = @imagecreatefromstring($bytes);
    if (!$image) throw new InvalidArgumentException("$label tidak dapat dibaca.");
    return $bytes;
}

function simpanFotoSyarat(mysqli $conn, int $user, array $files): void
{
    $photos = [];
    foreach (FOTO_SYARAT as $key => $label) {
        if (($files[$key]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $photos[$key] = bacaFotoSyarat($files[$key], $label);
        }
    }
    if (!$photos) throw new InvalidArgumentException('Pilih foto KTP atau pas foto terlebih dahulu.');
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare('INSERT INTO foto_persyaratan (id_user,jenis,foto) VALUES (?,?,?) ON DUPLICATE KEY UPDATE foto=VALUES(foto)');
        foreach ($photos as $key => $bytes) {
            $stmt->bind_param('iss', $user, $key, $bytes);
            if (!$stmt->execute()) throw new RuntimeException('Gagal menyimpan foto.');
        }
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}
