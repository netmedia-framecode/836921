<?php
require_once '../config/Base.php';
require_once 'redirect.php';
require_once '../config/Auth.php';
require_once '../controller/foto-persyaratan.php';

header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'none'; sandbox");
$jenis = $_GET['foto'] ?? '';
if (!is_string($jenis) || !isset(FOTO_SYARAT[$jenis])) {
    http_response_code(404); exit;
}
$layanan = $_GET['layanan'] ?? '';
if ($layanan === '' && in_array(strtolower($role), ['anggota','member'], true)) {
    $stmt = $conn->prepare('SELECT foto FROM foto_persyaratan WHERE id_user=? AND jenis=?');
    $stmt->bind_param('is', $id_user, $jenis);
} elseif (in_array($layanan, ['simpanan','pinjaman'], true) && (pemeriksaKoperasi($role) || kepalaKoperasi($role))
    && canAction('view', 'manajemen-keuangan/data-'.$layanan)) {
    $id = (int)($_GET['id'] ?? 0);
    $status = $layanan === 'simpanan' ? 'status_simpanan' : 'status_pinjam';
    $tahap = pemeriksaKoperasi($role) ? 'Pengajuan' : 'Diverifikasi';
    $stmt = $conn->prepare("SELECT f.foto FROM $layanan p JOIN anggota a ON a.id_anggota=p.id_anggota
        JOIN foto_persyaratan f ON f.id_user=a.id_user WHERE p.id_$layanan=? AND p.$status=? AND f.jenis=?");
    $stmt->bind_param('iss', $id, $tahap, $jenis);
} else {
    http_response_code(403); exit;
}
$stmt->execute();
$bytes = $stmt->get_result()->fetch_column();
if (!$bytes) { http_response_code(404); exit('Foto belum tersedia.'); }
header('Content-Type: ' . getimagesizefromstring($bytes)['mime']);
echo $bytes;
