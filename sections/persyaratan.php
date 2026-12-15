<?php require_once __DIR__ . '/../config/Koperasi.php'; ?>
<div class="row g-3 mb-4" id="persyaratan" style="scroll-margin-top: 100px">
  <div class="col-lg-6">
    <div class="card h-100"><div class="card-body">
      <h5 class="mb-3">Persyaratan Simpanan dan Pinjaman</h5>
      <?php if (isset($fotoTersimpan)) { ?>
        <p>Unggah foto KTP dan pas foto satu kali untuk kedua layanan. Gunakan JPG atau PNG, maksimal 2 MB per foto.</p>
        <?php if ($pesanFoto) { ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesanFoto) ?></div><?php } ?>
        <form action="?unggah_foto=1#persyaratan" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf_foto" value="<?= htmlspecialchars($_SESSION['csrf_foto']) ?>">
          <?php foreach (FOTO_SYARAT as $key => $label) { ?>
            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <label class="form-label mb-0" for="<?= $key ?>"><?= $label ?></label>
                <?php if (in_array($key, $fotoTersimpan, true)) { ?>
                  <a href="foto-persyaratan?foto=<?= $key ?>" target="_blank" rel="noopener">Lihat foto tersimpan ↗</a>
                <?php } else { ?><small class="text-muted">Belum diunggah</small><?php } ?>
              </div>
              <input class="form-control" type="file" name="<?= $key ?>" id="<?= $key ?>" accept="image/jpeg,image/png">
            </div>
          <?php } ?>
          <?php if ($fotoTersimpan) { ?><p class="small text-muted">Hanya foto yang dipilih akan diganti.</p><?php } ?>
          <button class="btn btn-primary" type="submit">Simpan Foto</button>
        </form>
      <?php } else { ?>
        <p>Foto KTP dan pas foto diunggah melalui dashboard anggota untuk kedua layanan.</p>
        <?php if ($is_anggota_login) { ?><a class="btn btn-outline-primary btn-sm" href="../#persyaratan">Kelola Foto Persyaratan</a><?php } ?>
      <?php } ?>
    </div></div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100"><div class="card-body">
      <h5 class="mb-3">Dokumen Tambahan Pinjaman</h5>
      <p>Setelah pengajuan pinjaman disetujui dan petugas selesai melakukan survei, antar dokumen berikut langsung ke kantor koperasi.</p>
      <ul class="mb-3"><?php foreach ($koperasi['dokumen_langsung_pinjaman'] as $syarat) { ?><li class="mb-2"><?= htmlspecialchars($syarat) ?></li><?php } ?></ul>
      <a href="<?= htmlspecialchars($baseURL) ?>kontak" class="btn btn-outline-primary btn-sm">Kontak Koperasi</a>
    </div></div>
  </div>
</div>
