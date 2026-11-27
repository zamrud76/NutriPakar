<?php
require_once __DIR__ . '/db.php';
require_once 'layout.php';
np_head('Rencana nutrisi harian');
np_nav('beranda');
?>
<section class="max-w-7xl mx-auto px-4 sm:px-8 py-12 lg:py-16">
  <div class="grid lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-7">
      <div class="inline-flex items-center gap-2 bg-surface-container px-4 py-2 rounded-full text-sm font-semibold text-primary mb-5 animate-[slideInLeft_0.6s]">
        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>Perhitungan nutrisi dan menu satu hari
      </div>
      <h1 class="font-display text-4xl sm:text-5xl font-extrabold leading-tight max-w-3xl animate-[slideInLeft_0.7s]">Kenali kebutuhan tubuh. Susun menu yang lebih terarah.</h1>
      <p class="mt-5 text-lg leading-8 text-on-surface-variant max-w-2xl animate-[slideInLeft_0.8s]">Masukkan data tubuh dan aktivitas untuk melihat estimasi BMI, BMR, TDEE, target nutrisi, serta rekomendasi makanan sesuai pilihan bulking, cutting, atau maintenance.</p>
      <div class="flex flex-wrap gap-3 mt-8 animate-[slideInLeft_0.9s]">
        <a href="kalkulator.php" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-full font-semibold hover:bg-primary-container hover:scale-105 hover:shadow-lg transition-all shadow-md">
          <span class="material-symbols-outlined">calculate</span>Mulai hitung
        </a>
        <a href="panduan.php" class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-full font-semibold shadow-sm hover:shadow-lg hover:scale-105 hover:bg-surface-container-low transition-all">
          <span class="material-symbols-outlined">menu_book</span>Lihat panduan
        </a>
      </div>
      <div class="grid grid-cols-3 gap-4 mt-10 max-w-xl animate-[slideInLeft_1s]">
        <div class="border-l-4 border-primary pl-4 hover:scale-110 transition-transform cursor-default">
          <div class="font-display text-2xl font-bold text-primary">3</div>
          <div class="text-sm text-on-surface-variant">Pilihan program</div>
        </div>
        <div class="border-l-4 border-secondary pl-4 hover:scale-110 transition-transform cursor-default">
          <div class="font-display text-2xl font-bold text-secondary">4</div>
          <div class="text-sm text-on-surface-variant">Waktu makan</div>
        </div>
        <div class="border-l-4 border-tertiary pl-4 hover:scale-110 transition-transform cursor-default">
          <div class="font-display text-2xl font-bold text-tertiary">1 hari</div>
          <div class="text-sm text-on-surface-variant">Rencana menu</div>
        </div>
      </div>
    </div>
    <div class="lg:col-span-5 animate-[slideInRight_1s]">
      <div class="relative rounded-[2rem] bg-surface-container-high p-5 sm:p-8 hover:shadow-xl transition-all duration-300">
        <div class="aspect-square rounded-full border-4 border-primary/20 bg-surface-container-lowest flex items-center justify-center overflow-hidden hover:border-primary/40 transition-all duration-300">
          <div class="w-[82%] aspect-square rounded-full border-[12px] border-surface-container-high bg-surface-container-low flex flex-col items-center justify-center text-center p-8 hover:scale-105 transition-transform duration-300">
            <img src="assets/logo-nutripakar.png" alt="Logo NutriPakar" class="w-24 h-24 object-contain animate-[bounce_2s_infinite]">
            <div class="font-display text-2xl font-bold mt-4">Nutrisi terukur</div>
            <div class="text-sm text-on-surface-variant mt-2">Perhitungan berbasis data yang Anda masukkan</div>
          </div>
        </div>
        <div class="absolute left-0 top-8 bg-white rounded-xl px-4 py-3 shadow-md hover:shadow-lg hover:scale-110 transition-all duration-300 hover:-translate-x-1 group">
          <div class="text-xs text-on-surface-variant group-hover:text-primary transition-colors">Estimasi energi</div>
          <div class="font-bold text-primary flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">bolt</span>BMR · TDEE
          </div>
        </div>
        <div class="absolute right-0 bottom-8 bg-white rounded-xl px-4 py-3 shadow-md hover:shadow-lg hover:scale-110 transition-all duration-300 hover:translate-x-1 group">
          <div class="text-xs text-on-surface-variant group-hover:text-secondary transition-colors">Menu sesuai tujuan</div>
          <div class="font-bold text-secondary flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">restaurant</span>Bulking · Cutting
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-surface-container-low py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-8">
    <div class="max-w-2xl mb-7">
      <h2 class="font-display text-3xl font-bold">Dari data tubuh ke rencana menu</h2>
      <p class="text-on-surface-variant mt-2">Sistem menghitung kebutuhan dasar, menyesuaikan tujuan, lalu memilih kombinasi makanan dari dataset.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
      <?php
      $steps = [
        ['person', 'Isi data diri', 'Masukkan umur, jenis kelamin, tinggi, berat, dan aktivitas.', 1],
        ['track_changes', 'Tentukan tujuan', 'Sistem memberi saran otomatis. Anda dapat mengubahnya sesuai kebutuhan.', 2],
        ['restaurant_menu', 'Tinjau hasil', 'Lihat target kalori dan menu harian beserta total gizinya.', 3]
      ];
      foreach ($steps as [$icon, $title, $desc, $order]):
      ?>
      <article class="bg-white rounded-2xl p-6 hover:shadow-lg hover:scale-105 hover:-translate-y-2 transition-all duration-300 group relative overflow-hidden">
        <div class="absolute -right-8 -top-8 w-20 h-20 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
          <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 group-hover:bg-primary group-hover:text-white transition-all duration-300 mb-4">
            <span class="material-symbols-outlined text-primary group-hover:text-white"><?= $icon ?></span>
          </div>
          <div class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-primary text-white text-xs font-bold ml-2"><?= $order ?></div>
          <h3 class="font-display text-xl font-bold mt-4 group-hover:text-primary transition-colors"><?= $title ?></h3>
          <p class="text-sm leading-6 text-on-surface-variant mt-2"><?= $desc ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-8 py-12 lg:py-16">
  <div class="max-w-2xl mb-10">
    <h2 class="font-display text-3xl font-bold">Metodologi sistem</h2>
    <p class="text-on-surface-variant mt-2">Kombinasi perhitungan kesehatan dan inferensi berbasis aturan.</p>
  </div>
  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg hover:scale-102 transition-all group">
      <div class="flex items-start gap-4">
        <div class="flex-shrink-0">
          <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 group-hover:bg-primary group-hover:text-white transition-all">
            <span class="material-symbols-outlined text-primary group-hover:text-white text-lg">analytics</span>
          </div>
        </div>
        <div>
          <h3 class="font-bold text-lg group-hover:text-primary transition-colors">Perhitungan Berbasis Sains</h3>
          <p class="text-sm text-on-surface-variant mt-2">BMR (Mifflin–St Jeor), TDEE dengan faktor aktivitas, target nutrisi berdasarkan tujuan program.</p>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg hover:scale-102 transition-all group">
      <div class="flex items-start gap-4">
        <div class="flex-shrink-0">
          <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-secondary/10 group-hover:bg-secondary group-hover:text-white transition-all">
            <span class="material-symbols-outlined text-secondary group-hover:text-white text-lg">schema</span>
          </div>
        </div>
        <div>
          <h3 class="font-bold text-lg group-hover:text-secondary transition-colors">Forward Chaining</h3>
          <p class="text-sm text-on-surface-variant mt-2">Sistem pakar yang menerapkan aturan berurutan untuk memilih kombinasi makanan optimal dari dataset.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}
</style>

<?php np_footer(); ?>
