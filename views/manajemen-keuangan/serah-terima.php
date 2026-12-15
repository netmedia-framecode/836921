<?php
require_once '../../config/Base.php';
require_once 'redirect.php';
require_once '../../config/Auth.php';
require_once '../../config/Alert.php';
require_once '../../controller/serah-terima.php';

$layanan = (string)($_GET['jenis'] ?? '');
$nomor = (int)($_GET['id'] ?? 0);
$akun = (int)$id_user;
$urlBukti = 'serah-terima?jenis='.$layanan.'&id='.$nomor;
header('Cache-Control: private, no-store');
try {
    $transaksi = dataSerahTerima($conn, $layanan, $nomor, $akun);
    $bendahara = $transaksi['peran'] === 'bendahara';
    if ($bendahara && !canAction('view', 'manajemen-keuangan/data-'.$layanan)) throw new DomainException();
} catch (DomainException $e) {
    http_response_code(403); exit('Transaksi tidak tersedia untuk akun ini.');
}
$bukti = $transaksi['bukti'];
if (isset($_GET['foto'])) {
    $foto = $_GET['foto'];
    if (!is_string($foto) || !isset($bukti[$foto])) { http_response_code(404); exit; }
    $stmt = $conn->prepare('SELECT foto FROM bukti_serah_terima WHERE id_jadwal=? AND tahap=?');
    $stmt->bind_param('is',$transaksi['jadwal'],$foto);
    $stmt->execute();
    $bytes = $stmt->get_result()->fetch_row()[0];
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; sandbox");
    header('Content-Type: '.getimagesizefromstring($bytes)['mime']);
    echo $bytes;
    exit;
}
$bolehCatat = $bendahara && canAction('edit','manajemen-keuangan/data-'.$layanan);
$_SESSION['csrf_serah'] ??= bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$bolehCatat || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf_serah'],$_POST['csrf'])) {
        http_response_code(403); exit('Permintaan tidak diizinkan. Muat ulang halaman.');
    }
    try {
        catatSerahTerima($conn,$layanan,$nomor,$akun,$_POST,$_FILES['foto'] ?? []);
        alert($_POST['tahap']==='jadwal' ? 'Jadwal sudah tampil di dashboard anggota.' : 'Bukti serah terima tersimpan.', 'success');
        header('Location: '.$urlBukti,true,303); exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        $error = 'Data gagal disimpan. Muat ulang dan periksa kembali transaksi.';
    }
}
$simpanan = $layanan==='simpanan';
$tujuan = $simpanan ? 'Penyerahan uang simpanan' : 'Penyerahan jaminan dan pencairan pinjaman';
$labelTahap = ['setoran'=>'Setoran diterima koperasi','jaminan'=>'Jaminan diterima koperasi','pencairan'=>'Pinjaman dicairkan kepada anggota'];
$formatJam = fn($value) => date('d-m-Y H:i',strtotime($value)).' WITA';
$sekarang = new DateTimeImmutable('now',new DateTimeZone('Asia/Makassar'));
$selesai = isset($bukti['setoran']) || isset($bukti['pencairan']);
$_SESSION['project_ksu_st_karolus']['name_page'] = 'Data '.ucfirst($layanan);
require_once '../../templates/views_top.php';
?>
<div class="nxl-content">
  <div class="page-header d-flex justify-content-between">
    <h5>Serah Terima <?= ucfirst($layanan) ?> #<?= $nomor ?></h5>
    <a href="data-<?= $layanan ?>" class="btn btn-light">Kembali</a>
  </div>
  <div class="main-content">
    <?php if ($error) { ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div><?php } ?>
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card"><div class="card-body">
          <h5><?= htmlspecialchars($transaksi['nama_lengkap'], ENT_QUOTES,'UTF-8',false) ?></h5>
          <p class="fs-5 fw-bold text-primary">Rp <?= number_format($transaksi['nominal'],0,',','.') ?></p>
          <h6>Jadwal ke kantor koperasi</h6>
          <p><?= $tujuan ?></p>
          <p class="fw-bold"><?= $transaksi['waktu'] ? $formatJam($transaksi['waktu']) : 'Menunggu jadwal dari bendahara' ?></p>
          <?php if ($bolehCatat && !$bukti) { ?>
            <form method="post">
              <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_serah'] ?>">
              <input type="hidden" name="tahap" value="jadwal">
              <label for="jadwal" class="form-label">Tanggal dan jam kunjungan (WITA)</label>
              <input id="jadwal" class="form-control mb-3" type="datetime-local" name="waktu" required min="<?= $sekarang->modify('+1 minute')->format('Y-m-d\TH:i') ?>">
              <button class="btn btn-primary"><?= $transaksi['jadwal'] ? 'Perbarui Jadwal' : 'Kirim Jadwal ke Anggota' ?></button>
            </form>
          <?php } ?>
        </div></div>
      </div>
      <div class="col-lg-7">
        <div class="card"><div class="card-body">
          <h5 class="mb-3">Bukti Serah Terima</h5>
          <?php if (!$bukti) { ?><p>Belum ada realisasi yang tercatat.</p><?php } ?>
          <?php foreach ($bukti as $kode=>$item) { ?>
            <section class="border rounded p-3 mb-3">
              <h6 class="text-success"><?= $labelTahap[$kode] ?></h6>
              <p><?= $formatJam($item['waktu']) ?><?= $item['nominal']!==null ? ' · Rp '.number_format($item['nominal'],0,',','.') : '' ?></p>
              <div>Anggota · <?= htmlspecialchars($item['nama_anggota'],ENT_QUOTES,'UTF-8',false) ?></div>
              <div>Bendahara · <?= htmlspecialchars($item['nama_bendahara'],ENT_QUOTES,'UTF-8',false) ?></div>
              <small>Dicatat pada <?= $formatJam($item['dicatat']) ?></small>
              <p class="text-break"><?= htmlspecialchars($item['catatan']) ?></p>
              <a class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener" href="<?= htmlspecialchars($urlBukti) ?>&amp;foto=<?= $kode ?>">Lihat Foto Bukti</a>
            </section>
          <?php } ?>
          <?php if ($bolehCatat && $transaksi['jadwal'] && !$selesai) { ?>
            <form method="post" enctype="multipart/form-data">
              <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_serah'] ?>">
              <label class="form-label" for="tahap">Realisasi</label>
              <select class="form-select mb-3" id="tahap" name="tahap" required>
                <?php foreach ($labelTahap as $kode=>$label) {
                  if (($kode==='setoran') !== $simpanan || isset($bukti[$kode])) continue; ?>
                  <option value="<?= $kode ?>"><?= $label ?></option>
                <?php } ?>
              </select>
              <label for="waktu" class="form-label">Tanggal dan jam serah terima (WITA)</label>
              <input class="form-control mb-3" type="datetime-local" id="waktu" name="waktu" required value="<?= $sekarang->format('Y-m-d\TH:i') ?>">
              <label for="catatan" class="form-label">Catatan<?= $simpanan ? '' : ' (isi jenis jaminan saat menerima jaminan)' ?></label>
              <textarea class="form-control mb-3" id="catatan" name="catatan" maxlength="500"></textarea>
              <label for="foto" class="form-label">Foto dokumentasi wajib (JPG atau PNG, maksimal 2 MB)</label>
              <input class="form-control mb-3" type="file" id="foto" name="foto" accept="image/jpeg,image/png" required>
              <p>Periksa kembali data sebelum menyimpan. Bukti yang tersimpan tidak dapat ditimpa.<?= $simpanan ? '' : ' Catat jaminan terlebih dahulu jika ada. Pencairan menutup pencatatan.' ?></p>
              <button class="btn btn-success">Simpan Bukti</button>
            </form>
          <?php } ?>
        </div></div>
      </div>
    </div>
  </div>
</div>
<?php require_once '../../templates/views_bottom.php'; ?>
