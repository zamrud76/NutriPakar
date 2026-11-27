<?php
function np_head(string $title): void {
    ?>
    <!doctype html>
    <html class="light" lang="id">
    <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title><?= htmlspecialchars($title) ?> · NutriPakar</title>
      <link rel="preconnect" href="https://fonts.googleapis.com" />
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
      <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
      <script src="https://cdn.tailwindcss.com"></script>
      <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                primary: "#36664b",
                "primary-container": "#4f7f63",
                "primary-fixed": "#baeecd",
                "on-primary": "#ffffff",
                "on-surface": "#111e18",
                "on-surface-variant": "#414943",
                surface: "#edfdf2",
                "surface-container": "#e1f2e7",
                "surface-container-low": "#e7f8ed",
                "surface-container-high": "#dcece1",
                "surface-container-lowest": "#ffffff",
                secondary: "#2f6578",
                "secondary-fixed": "#b8eaff",
                tertiary: "#845016",
                "tertiary-fixed": "#ffdcbf",
                outline: "#717972",
                error: "#ba1a1a"
              },
              fontFamily: {
                sans: ["Inter", "sans-serif"],
                display: ["Nunito Sans", "sans-serif"]
              }
            }
          }
        };
      </script>
    </head>
    <body class="bg-surface font-sans text-on-surface antialiased">
    <?php
}

function np_method_modal(): void {
    ?>
    <!-- Modal metode perhitungan -->
    <div id="modal-metode" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm transition-opacity duration-300" aria-hidden="true" role="dialog" aria-labelledby="modal-metode-title">
      <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-4">
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl max-h-[90vh] overflow-y-auto">
          <div class="sticky top-0 bg-surface-container-lowest border-b border-surface-container-high p-4 flex items-center justify-between">
            <h2 id="modal-metode-title" class="font-display text-xl font-bold text-primary">Metode Perhitungan</h2>
            <button type="button" id="close-metode" class="material-symbols-outlined text-on-surface-variant hover:text-primary" aria-label="Tutup">close</button>
          </div>
          <div class="p-6 space-y-5 text-sm leading-relaxed text-on-surface-variant">
            <section>
              <h3 class="font-semibold text-on-surface mb-2">BMR (Basal Metabolic Rate)</h3>
              <p class="mb-2">Dihitung dengan persamaan Mifflin–St Jeor dari studi pada 498 subjek sehat:</p>
              <div class="bg-surface-container p-3 rounded-xl text-on-surface text-sm">
                <div class="font-mono">Pria: 10 × berat(kg) + 6.25 × tinggi(cm) – 5 × umur + 5</div>
                <div class="font-mono mt-1">Wanita: 10 × berat(kg) + 6.25 × tinggi(cm) – 5 × umur – 161</div>
              </div>
              <p class="mt-2 text-xs"><a href="https://pubmed.ncbi.nlm.nih.gov/2305711/" target="_blank" class="text-primary hover:underline font-medium">Sumber: PubMed 2305711</a> – Mifflin MD et al. A new predictive equation for resting energy expenditure in healthy individuals. Am J Clin Nutr. 1990 Feb;51(2):241-7.</p>
            </section>
            <section>
              <h3 class="font-semibold text-on-surface mb-2">TDEE (Total Daily Energy Expenditure)</h3>
              <p>BMR dikalikan faktor aktivitas berdasarkan aktivitas fisik rata-rata:</p>
              <ul class="mt-2 space-y-1">
                <li>Sedentary (jarang olahraga): BMR × 1.2</li>
                <li>Ringan (olahraga 1–3× per minggu): BMR × 1.375</li>
                <li>Sedang (olahraga 3–5× per minggu): BMR × 1.55</li>
                <li>Aktif (olahraga 6–7× per minggu): BMR × 1.725</li>
                <li>Sangat aktif (latihan berat/pekerjaan fisik): BMR × 1.9</li>
              </ul>
              <p class="mt-2 text-xs"><a href="https://www.ncbi.nlm.nih.gov/books/NBK591031/" target="_blank" class="text-primary hover:underline font-medium">Sumber: NCBI Bookshelf – Total Energy Expenditure Components</a></p>
            </section>
            <section>
              <h3 class="font-semibold text-on-surface mb-2">Target Kalori dan Makronutrien</h3>
              <ul class="space-y-1">
                <li><strong>Bulking</strong>: TDEE +250 sampai +500 kkal (surplus moderat untuk naik massa otot)</li>
                <li><strong>Cutting</strong>: TDEE -300 sampai -500 kkal (defisit moderat untuk turun berat)</li>
                <li><strong>Maintenance</strong>: TDEE ±0 kkal (jaga berat badan)</li>
              </ul>
              <div class="mt-2 text-sm bg-surface-container p-3 rounded-xl">
                <strong>Target protein</strong>: 1.6–2.2 g per kg berat badan<br>
                <strong>Karbohidrat</strong>: 4–7 g per kg berat badan<br>
                <strong>Lemak</strong>: 20–30% dari total kalori
              </div>
              <p class="mt-2 text-xs">
                <a href="https://keslan.kemkes.go.id/view_artikel/4200/apa-itu-bulking" target="_blank" class="text-primary hover:underline font-medium">Sumber: Kemenkes RI – Apa Itu Bulking</a><br>
                <a href="https://kalkulin.id/kesehatan/kalkulator-bmr-kalori" target="_blank" class="text-primary hover:underline font-medium">Referensi: Kalkulin.id – Kalkulator BMR & Kalori</a>
              </p>
            </section>
            <section>
              <h3 class="font-semibold text-on-surface mb-2">Inferensi Menu dengan Forward Chaining</h3>
              <p>Sistem memilih makanan berdasarkan:</p>
              <ul class="mt-1 space-y-1">
                <li>Kategori waktu makan (sarapan, makan siang, makan malam, camilan)</li>
                <li>Tipe sumber (protein, karbohidrat, sayur/buah, pelengkap)</li>
                <li>Preferensi vegetarian (jika aktif) dan status halal</li>
                <li>Kedekatan kalori dan makronutrien dengan target</li>
                <li>Komposisi berimbang per waktu makan</li>
              </ul>
              <p class="mt-2">Aturan-aturan diaktifkan secara berurutan sampai menu mendekati target harian.</p>
            </section>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const modalMetode = document.getElementById('modal-metode');
        const closeMetode = document.getElementById('close-metode');
        const btnMetode = document.querySelector('[data-toggle="modal-metode"]');

        if (modalMetode && closeMetode) {
          closeMetode.addEventListener('click', () => modalMetode.classList.add('hidden'));
          modalMetode.addEventListener('click', (event) => {
            if (event.target === modalMetode) modalMetode.classList.add('hidden');
          });
        }

        if (btnMetode) {
          btnMetode.addEventListener('click', () => {
            if (modalMetode) modalMetode.classList.remove('hidden');
          });
        }
      });
    </script>
    <?php
}

function np_nav(string $active): void {
    $items = [
        'beranda' => ['index.php', 'Beranda'],
        'kalkulator' => ['kalkulator.php', 'Kalkulator'],
        'dasbor' => ['dasbor.php', 'Dasbor'],
        'panduan' => ['panduan.php', 'Panduan'],
    ];
    ?>
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(31,45,38,0.04)] transition-all duration-300 hover:shadow-[0_4px_16px_rgba(31,45,38,0.1)]">
      <div class="h-20 max-w-7xl mx-auto px-4 sm:px-8 flex items-center justify-between gap-4">
        <a href="index.php" class="flex items-center gap-2 group hover:scale-105 transition-transform">
          <img src="assets/logo-nutripakar.png" alt="Logo NutriPakar" class="h-10 w-10 object-contain group-hover:drop-shadow-lg transition-all">
          <span class="font-display text-lg font-bold text-primary tracking-tight group-hover:text-primary-container transition-colors">NutriPakar</span>
        </a>
        <nav class="hidden lg:flex items-center gap-1 bg-surface-container-low/70 px-1 py-1 rounded-full hover:bg-surface-container-low/90 transition-all">
          <?php foreach ($items as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="px-4 py-2 rounded-full text-sm font-semibold transition-all group <?= $active === $key ? 'bg-surface-container-high text-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container hover:scale-105' ?>"><?= $label ?></a>
          <?php endforeach; ?>
        </nav>
        <div class="flex items-center gap-2">
          <?php if (!empty($_SESSION['hasil'])): ?>
            <a href="logout.php" class="hidden sm:inline-flex text-sm font-semibold text-on-surface-variant hover:text-error hover:scale-105 px-3 py-2 transition-all rounded-full hover:bg-red-50">Hapus sesi</a>
          <?php endif; ?>
          <a href="kalkulator.php" class="inline-flex items-center justify-center gap-1 text-sm font-semibold text-on-primary bg-primary hover:bg-primary-container px-5 py-2.5 rounded-full hover:scale-110 hover:shadow-lg transition-all group">
            <span class="material-symbols-outlined text-sm group-hover:animate-pulse">calculate</span>
            <span class="hidden sm:inline">Mulai Hitung</span>
          </a>
        </div>
      </div>
    </header>
    <main class="w-full pt-20 min-h-[calc(100vh-80px)]">
    <?php
}

function np_footer(): void {
    ?>
    </main>
    <footer class="bg-surface-container-low mt-10">
      <div class="max-w-7xl mx-auto px-4 sm:px-8 py-10 text-sm text-on-surface-variant">
        <div class="flex items-center gap-2 mb-3">
          <img src="assets/logo-nutripakar.png" alt="Logo NutriPakar" class="h-12 w-12 object-contain">
          <p class="font-display text-primary font-bold text-base">NutriPakar</p>
        </div>
        <p class="max-w-2xl leading-relaxed">Sistem pakar edukatif untuk hitung BMI, BMR, TDEE, lalu susun menu harian bulking, cutting, atau maintenance dengan forward chaining. Bukan pengganti saran dokter atau dietisien.</p>
        <p class="mt-6 text-xs">© <?= date('Y') ?> NutriPakar. Tugas mata kuliah Sistem Pakar.</p>
      </div>
    </footer>
    </body></html>
    <?php
}
?>