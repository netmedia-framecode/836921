<?php
require_once("config/Base.php");
$publicActive = 'informasi';
$publicTitle = 'Ketentuan Simpan Pinjam | ' . (($data_utilities['name_web'] ?? '') ?: $name_website);
$publicDescription = 'Informasi simpanan pokok, wajib, dan sukarela serta ketentuan pinjaman dan pembayaran angsuran di KSU St. Karolus.';
require_once("sections/public_head.php");
require_once("sections/public_navbar.php");
?>

<main class="bg-white text-slate-600">
  <header class="relative overflow-hidden bg-slate-950 pt-20">
    <img src="assets/img/kantor.jpeg" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-slate-950/20"></div>
    <div class="relative mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
      <span class="text-sm font-bold uppercase tracking-widest text-blue-200">Informasi</span>
      <h1 class="mt-3 text-4xl font-extrabold leading-tight text-white sm:text-5xl">Ketentuan Simpan Pinjam</h1>
      <p class="mt-5 max-w-3xl text-lg leading-8 text-slate-100">
        Layanan simpan pinjam KSU St. Karolus membantu memenuhi kebutuhan keuangan anggota sekaligus mendukung kesejahteraan dan kemandirian ekonomi mereka.
      </p>
    </div>
  </header>

  <div class="mx-auto max-w-6xl px-4 py-12 leading-7 sm:px-6 lg:px-8 lg:py-16">
    <section>
      <h2 class="text-3xl font-extrabold text-ink">Simpanan</h2>
      <p class="mt-3">Anggota dapat memiliki tiga jenis simpanan sesuai dengan ketentuan koperasi.</p>
      <div class="mt-7 grid gap-6 lg:grid-cols-3">
        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
          <h3 class="text-xl font-bold text-primary">Simpanan Pokok</h3>
          <p class="mt-3">Anggota membayar simpanan pokok setahun sekali atau sekali selama menjadi anggota. Besarannya ditetapkan dalam Rapat Anggota Tahunan (RAT). Simpanan ini hanya dapat diambil kembali saat anggota keluar dari koperasi.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
          <h3 class="text-xl font-bold text-primary">Simpanan Wajib</h3>
          <p class="mt-3">Anggota wajib menyetor simpanan ini sesuai jadwal yang ditetapkan koperasi, misalnya setiap bulan dengan jumlah yang sama.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
          <h3 class="text-xl font-bold text-primary">Simpanan Sukarela</h3>
          <p class="mt-3">Anggota menentukan sendiri jumlah simpanan sesuai kemampuan. Simpanan sukarela dapat disetor dan diambil setiap saat.</p>
        </article>
      </div>
    </section>

    <div class="mt-12 grid gap-8 md:grid-cols-2 lg:gap-14">
      <section>
        <h2 class="text-2xl font-extrabold text-ink">Pinjaman</h2>
        <p class="mt-3">Anggota dapat mengajukan pinjaman dengan memenuhi persyaratan dan ketentuan koperasi. Besaran pinjaman dan jangka waktu pengembalian disesuaikan dengan kebijakan koperasi serta kemampuan anggota untuk membayar.</p>
      </section>
      <section>
        <h2 class="text-2xl font-extrabold text-ink">Angsuran</h2>
        <p class="mt-3">Anggota membayar angsuran secara berkala sesuai jadwal yang telah disepakati. Pembayaran tepat waktu membantu menjaga kelancaran administrasi dan keberlangsungan layanan koperasi.</p>
      </section>
    </div>

    <aside class="mt-10 rounded-r-xl border-l-4 border-primary bg-blue-50 px-6 py-5 text-slate-700">
      <h2 class="mb-1 font-bold text-primary">Catatan</h2>
      <p>Besaran pinjaman, jangka waktu, bunga, angsuran, dan persyaratan lainnya mengikuti ketentuan yang berlaku di KSU St. Karolus.</p>
    </aside>
  </div>
</main>

<?php require_once("sections/public_footer.php"); ?>
