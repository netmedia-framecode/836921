<?php foreach ($kunjunganAnggota as $kunjungan) {
  $setoran = $kunjungan['layanan'] === 'simpanan';
  $realisasi = $kunjungan['realisasi'];
  $jamKantor = new DateTimeImmutable($kunjungan['waktu'], new DateTimeZone('Asia/Makassar'));
  $lewat = $jamKantor->getTimestamp() < time();
?>
  <div class="alert alert-<?= $realisasi ? 'success' : ($lewat ? 'warning' : 'primary') ?> d-flex flex-wrap align-items-center justify-content-between gap-3" role="status">
    <div>
      <h5><?= $realisasi ? ($setoran ? 'Setoran diterima' : 'Pinjaman dicairkan') : 'Jadwal ke kantor koperasi' ?> · <?= ucfirst($kunjungan['layanan']) ?> #<?= (int)$kunjungan['nomor'] ?></h5>
      <strong><?= date('d-m-Y H:i', strtotime($realisasi ?: $kunjungan['waktu'])) ?> WITA · <?= $formatRupiah($kunjungan['nominal']) ?></strong>
      <?php if (!$realisasi) { ?>
        <div><?= $setoran ? 'Serahkan uang simpanan kepada bendahara.' : ($kunjungan['jaminan'] ? 'Jaminan sudah diterima. Menunggu pencairan pinjaman.' : 'Bawa dokumen dan jaminan untuk pencairan pinjaman.') ?></div>
        <?php if ($lewat) { ?><div>Jadwal telah lewat. Hubungi bendahara jika transaksi belum selesai.</div><?php } ?>
      <?php } ?>
    </div>
    <a class="btn btn-light btn-sm" href="manajemen-keuangan/serah-terima?jenis=<?= $kunjungan['layanan'] ?>&amp;id=<?= (int)$kunjungan['nomor'] ?>">Lihat Detail</a>
  </div>
<?php } ?>
