<?php
$publicWebName = ($data_utilities['name_web'] ?? '') ?: $name_website;
$publicLogo = 'logo-kop.png';
$publicLogoPath = preg_match('/^(https?:\/\/|assets\/|\/)/', $publicLogo) ? $publicLogo : 'assets/img/' . $publicLogo;
$publicActive = $publicActive ?? 'beranda';
$publicLinks = [
  'beranda' => 'Beranda', 'tentang' => 'Tentang', 'layanan' => 'Layanan',
  'informasi' => 'Informasi', 'pengumuman' => 'Pengumuman', 'kontak' => 'Kontak',
];
?>
<nav class="fixed inset-x-0 top-0 z-50 border-b border-white/20 bg-white/90 backdrop-blur">
  <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
    <a href="./" class="flex items-center gap-3">
      <img src="<?= htmlspecialchars($publicLogoPath) ?>" alt="Logo <?= htmlspecialchars($publicWebName) ?>" class="h-11 w-11 rounded-xl object-contain">
      <div>
        <div class="text-sm sm:text-lg font-extrabold leading-tight text-ink"><?= htmlspecialchars($publicWebName) ?></div>
      </div>
    </a>

    <div class="hidden items-center gap-7 text-sm font-semibold text-slate-600 lg:flex">
      <?php foreach ($publicLinks as $key => $label) { ?>
        <a href="<?= $key === 'beranda' ? './' : $key ?>" <?= $publicActive === $key ? 'aria-current="page"' : '' ?>
          class="<?= $publicActive === $key ? 'text-primary' : 'transition hover:text-primary' ?>"><?= $label ?></a>
      <?php } ?>
    </div>

    <div class="flex items-center gap-3">
      <a href="auth/" class="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-700">Masuk</a>
      <details class="lg:hidden">
        <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg text-ink" aria-label="Menu navigasi">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 6h18M3 12h18M3 18h18"/>
          </svg>
        </summary>
        <div class="absolute inset-x-0 top-full grid max-h-[70vh] overflow-y-auto bg-white px-6 py-3 text-sm font-semibold text-slate-600 shadow-lg [&_a]:py-3">
          <?php foreach ($publicLinks as $key => $label) { ?>
            <a href="<?= $key === 'beranda' ? './' : $key ?>" <?= $publicActive === $key ? 'aria-current="page"' : '' ?>
              class="<?= $publicActive === $key ? 'text-primary' : 'transition hover:text-primary' ?>"><?= $label ?></a>
          <?php } ?>
        </div>
      </details>
    </div>
  </div>
</nav>
