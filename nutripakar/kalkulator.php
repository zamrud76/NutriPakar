<?php
require_once __DIR__ . '/db.php';
require_once 'layout.php';
require_once 'expert_system.php';
$error = $_SESSION['form_error'] ?? null;
unset($_SESSION['form_error']);
$old = $_SESSION['old_input'] ?? [];
np_head('Kalkulator nutrisi');
np_nav('kalkulator');
?>
<section class="max-w-7xl mx-auto px-4 sm:px-8 py-10">
  <div class="max-w-3xl mx-auto text-center mb-9">
    <div class="inline-flex items-center gap-2 bg-surface-container px-4 py-2 rounded-full text-xs font-semibold text-primary mb-3">
      <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>Formulir data pengguna
    </div>
    <h1 class="font-display text-4xl font-extrabold">Kalkulator nutrisi</h1>
    <p class="text-on-surface-variant mt-3">Isi data tubuh dan aktivitas. Setelah itu sistem menyarankan tujuan program berdasarkan BMI sebagai panduan awal.</p>
  </div>
  <?php if ($error): ?><div role="alert" class="max-w-4xl mx-auto mb-5 p-4 rounded-xl bg-red-50 text-error border border-red-200 animate-[shake_0.3s]"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form action="process.php" method="post" class="max-w-4xl mx-auto" id="form-kalkulator">
    <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm mb-5 transition-all hover:shadow-md">
      <div class="flex items-center gap-3 border-b border-surface-container pb-4 mb-6">
        <span class="material-symbols-outlined text-primary text-3xl">person</span>
        <div>
          <h2 class="font-display text-xl font-bold">Data diri dan antropometri</h2>
          <p class="text-sm text-on-surface-variant">Dipakai untuk estimasi BMI, BMR, dan TDEE.</p>
        </div>
      </div>
      <label class="block font-semibold mb-2">Jenis kelamin</label>
      <div class="grid sm:grid-cols-2 gap-3 mb-5">
        <label class="flex items-center gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container hover:scale-[1.02]">
          <input type="radio" name="gender" value="male" <?= ($old['gender'] ?? 'male') === 'male' ? 'checked' : '' ?> required>
          <span class="material-symbols-outlined text-primary">male</span>
          <span>Pria</span>
        </label>
        <label class="flex items-center gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container hover:scale-[1.02]">
          <input type="radio" name="gender" value="female" <?= ($old['gender'] ?? '') === 'female' ? 'checked' : '' ?>>
          <span class="material-symbols-outlined text-primary">female</span>
          <span>Wanita</span>
        </label>
      </div>
      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label for="umur" class="block text-sm font-semibold mb-2">Umur (tahun)</label>
          <input id="umur" name="umur" type="number" min="12" max="100" required value="<?= htmlspecialchars($old['umur'] ?? '20') ?>" class="w-full rounded-xl bg-surface-container-low px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all">
        </div>
        <div>
          <label for="tinggi" class="block text-sm font-semibold mb-2">Tinggi (cm)</label>
          <input id="tinggi" name="tinggi" type="number" min="100" max="250" step="0.1" required value="<?= htmlspecialchars($old['tinggi'] ?? '175') ?>" class="w-full rounded-xl bg-surface-container-low px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all">
        </div>
        <div>
          <label for="berat" class="block text-sm font-semibold mb-2">Berat (kg)</label>
          <input id="berat" name="berat" type="number" min="30" max="250" step="0.1" required value="<?= htmlspecialchars($old['berat'] ?? '70') ?>" class="w-full rounded-xl bg-surface-container-low px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all">
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm mb-5 transition-all hover:shadow-md">
      <div class="flex items-center gap-3 border-b border-surface-container pb-4 mb-6">
        <span class="material-symbols-outlined text-secondary text-3xl">directions_run</span>
        <div>
          <h2 class="font-display text-xl font-bold">Aktivitas fisik</h2>
          <p class="text-sm text-on-surface-variant">Pilih gambaran rata-rata aktivitas per minggu.</p>
        </div>
      </div>
      <label for="aktivitas" class="block text-sm font-semibold mb-2">Tingkat aktivitas</label>
      <select id="aktivitas" name="aktivitas" class="w-full rounded-xl bg-surface-container-low px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all">
        <?php foreach (['sedentary'=>'Sedentary — jarang olahraga','light'=>'Ringan — olahraga 1–3 kali per minggu','moderate'=>'Sedang — olahraga 3–5 kali per minggu','very'=>'Aktif — olahraga 6–7 kali per minggu','extra'=>'Sangat aktif — latihan berat/pekerjaan fisik'] as $key=>$label): ?>
          <option value="<?= $key ?>" <?= ($old['aktivitas'] ?? 'moderate') === $key ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </section>

    <section class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm mb-5 transition-all hover:shadow-md">
      <div class="flex items-center gap-3 border-b border-surface-container pb-4 mb-6">
        <span class="material-symbols-outlined text-tertiary text-3xl">track_changes</span>
        <div>
          <h2 class="font-display text-xl font-bold">Rekomendasi tujuan dan preferensi</h2>
          <p class="text-sm text-on-surface-variant">Bagian ini muncul setelah data tubuh tersedia. Sistem memberi saran awal dari BMI; Anda tetap dapat memilih tujuan lain.</p>
        </div>
      </div>

      <div class="rounded-xl bg-surface-container-low p-4 mb-5 overflow-hidden transition-all duration-300" id="rekomendasi-bmi" aria-live="polite">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex-1">
            <p class="font-semibold text-primary text-xs mb-1 tracking-wide">STATUS BMI</p>
            <p class="font-display text-lg font-bold text-primary" id="rekomendasi-judul">Lengkapi berat dan tinggi untuk melihat saran.</p>
            <p class="text-sm text-on-surface-variant mt-1" id="rekomendasi-keterangan">Saran berdasarkan BMI hanya panduan awal, bukan penilaian komposisi tubuh atau nasihat medis.</p>
          </div>
          <div class="hidden transition-all duration-300" id="bmi-badge">
            <div class="px-4 py-2 rounded-full font-bold text-sm text-white bg-primary shadow-lg" id="bmi-label-badge">NORMAL</div>
          </div>
        </div>
        <div class="mt-5 hidden transition-all duration-500" id="bmi-visual">
          <div class="grid grid-cols-[46.25fr_16.25fr_12.5fr_25fr] gap-1 text-[11px] font-bold mb-2">
            <span class="text-[#a16207]">Underweight</span>
            <span class="text-[#047857]">Normal</span>
            <span class="text-[#c2410c]">Overweight</span>
            <span class="text-[#b91c1c] text-right">Obese</span>
          </div>
          <div class="h-4 w-full rounded-full relative shadow-inner overflow-visible" aria-label="Skala kategori BMI">
            <div class="absolute inset-0 flex overflow-hidden rounded-full">
              <div class="w-[46.25%] bg-[#facc15] border-r-2 border-white"></div>
              <div class="w-[16.25%] bg-[#34d399] border-r-2 border-white"></div>
              <div class="w-[12.5%] bg-[#fb923c] border-r-2 border-white"></div>
              <div class="flex-1 bg-[#f87171]"></div>
            </div>
            <div class="absolute top-0 bottom-0 left-[46.25%] border-l-2 border-white/90 pointer-events-none"></div>
            <div class="absolute top-0 bottom-0 left-[62.5%] border-l-2 border-white/90 pointer-events-none"></div>
            <div class="absolute top-0 bottom-0 left-[75%] border-l-2 border-white/90 pointer-events-none"></div>
            <div class="absolute w-5 h-5 -ml-2.5 -top-0.5 rounded-full bg-primary shadow-lg ring-[3px] ring-white transition-all duration-500 ease-out z-10" id="bmi-marker" style="left: 0%;"></div>
          </div>
          <div class="relative mt-2 h-4 text-[10px] text-on-surface-variant font-semibold">
            <span class="absolute left-0">0</span>
            <span class="absolute -translate-x-1/2 left-[46.25%]">18.5</span>
            <span class="absolute -translate-x-1/2 left-[62.5%]">25</span>
            <span class="absolute -translate-x-1/2 left-[75%]">30</span>
            <span class="absolute right-0">40+</span>
          </div>
        </div>
      </div>

      <label for="goal" class="block text-sm font-semibold mb-2">Tujuan program yang dipakai</label>
      <select id="goal" name="goal" class="w-full rounded-xl bg-surface-container-low px-4 py-3 mb-5 focus:outline-none focus:ring-2 focus:ring-primary transition-all">
        <?php foreach (['bulking'=>'Bulking — menaikkan massa','cutting'=>'Cutting — menurunkan lemak','maintenance'=>'Maintenance — menjaga berat'] as $key=>$label): ?>
          <option value="<?= $key ?>" <?= ($old['goal'] ?? 'maintenance') === $key ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>

      <label class="flex items-start gap-3 p-4 rounded-xl bg-surface-container-low cursor-pointer transition-all hover:bg-surface-container hover:scale-[1.01]">
        <input type="checkbox" name="vegetarian" value="1" class="mt-1" <?= !empty($old['vegetarian']) ? 'checked' : '' ?>>
        <span>
          <span class="block font-semibold">Menu vegetarian saja</span>
          <span class="block text-sm text-on-surface-variant mt-1">Preferensi ini mengatur pilihan makanan; sistem tidak menyimpulkannya dari BMI.</span>
        </span>
      </label>
    </section>

    <div class="bg-[#FBF3E0] border border-[#E5C384] rounded-xl p-4 text-sm leading-6 text-[#765016] mb-5">
      <span class="material-symbols-outlined text-base align-middle">info</span> BMI tidak membedakan massa otot dan lemak. Pertimbangkan tujuan pribadi serta kondisi kesehatan saat memilih program.
    </div>

    <div class="flex flex-wrap gap-3 items-center">
      <button type="submit" class="inline-flex items-center justify-center gap-2 bg-primary text-white px-7 py-3.5 rounded-full font-bold hover:bg-primary-container hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all shadow-lg hover:shadow-xl">
        <span class="material-symbols-outlined">calculate</span>Hitung dan lihat rekomendasi
      </button>
      <button type="button" data-toggle="modal-metode" class="inline-flex items-center justify-center gap-2 bg-white text-primary border-2 border-primary px-6 py-3 rounded-full font-semibold hover:bg-surface-container-low hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
        <span class="material-symbols-outlined">help</span>Metode
      </button>
    </div>
  </form>
</section>

<style>
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  75% { transform: translateX(5px); }
}
</style>

<script>
(() => {
  const berat = document.getElementById('berat');
  const tinggi = document.getElementById('tinggi');
  const goal = document.getElementById('goal');
  const title = document.getElementById('rekomendasi-judul');
  const desc = document.getElementById('rekomendasi-keterangan');
  const badge = document.getElementById('bmi-badge');
  const badgeLabel = document.getElementById('bmi-label-badge');
  const visual = document.getElementById('bmi-visual');
  const marker = document.getElementById('bmi-marker');
  const oldGoal = <?= json_encode($old['goal'] ?? null) ?>;
  let userChangedGoal = Boolean(oldGoal);

  goal.addEventListener('change', () => { userChangedGoal = true; });

  function updateRecommendation() {
    const w = parseFloat(berat.value);
    const h = parseFloat(tinggi.value) / 100;

    if (!w || !h || h < 1 || h > 2.5) {
      title.textContent = 'Lengkapi berat dan tinggi untuk melihat saran.';
      desc.textContent = 'Saran berdasarkan BMI hanya panduan awal, bukan penilaian komposisi tubuh atau nasihat medis.';
      badge.classList.add('hidden');
      visual.classList.add('hidden');
      return;
    }

    const bmi = w / (h * h);
    let suggested, category, badgeText, badgeColor;

    if (bmi < 18.5) {
      suggested = 'bulking';
      category = 'BMI di bawah rentang normal';
      badgeText = 'UNDERWEIGHT';
      badgeColor = '#d97706';
    } else if (bmi >= 30) {
      suggested = 'cutting';
      category = 'BMI obesitas';
      badgeText = 'OBESE';
      badgeColor = '#dc2626';
    } else if (bmi >= 25) {
      suggested = 'cutting';
      category = 'BMI di atas rentang normal';
      badgeText = 'OVERWEIGHT';
      badgeColor = '#ea580c';
    } else {
      suggested = 'maintenance';
      category = 'BMI dalam rentang normal';
      badgeText = 'NORMAL';
      badgeColor = '#047857';
    }

    if (!userChangedGoal) goal.value = suggested;

    const labels = {bulking:'Bulking', cutting:'Cutting', maintenance:'Maintenance'};
    title.textContent = `BMI ${bmi.toFixed(1)} (${category})`;
    desc.textContent = `Saran sistem: ${labels[suggested]}. Pilihan saat ini: ${labels[goal.value]}. Anda dapat mengubahnya sebelum menghitung.`;

    badgeLabel.textContent = badgeText;
    badgeLabel.style.backgroundColor = badgeColor;
    badge.classList.remove('hidden');

    visual.classList.remove('hidden');
    // Skala visual 0–40. Nilai di atas 40 dipasang di ujung skala.
    const markerPos = Math.min(Math.max((bmi / 40) * 100, 0), 100);
    marker.style.left = `${markerPos}%`;
  }

  berat.addEventListener('input', updateRecommendation);
  tinggi.addEventListener('input', updateRecommendation);
  goal.addEventListener('change', updateRecommendation);
  updateRecommendation();
})();
</script>
<?php np_method_modal(); ?>
<?php np_footer(); ?>
