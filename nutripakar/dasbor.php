<?php
require_once __DIR__ . '/db.php';
require_once 'layout.php';
$h = $_SESSION['hasil'] ?? null;
np_head('Dasbor rekomendasi');
np_nav('dasbor');
?>
<section class="max-w-7xl mx-auto px-4 sm:px-8 py-10">
<?php if (!$h): ?>
  <div class="max-w-2xl mx-auto text-center bg-white rounded-2xl p-10 shadow-lg">
    <span class="material-symbols-outlined text-5xl text-primary animate-pulse">monitoring</span>
    <h1 class="font-display text-3xl font-bold mt-4">Belum ada hasil konsultasi</h1>
    <p class="text-on-surface-variant mt-3">Isi kalkulator terlebih dahulu untuk melihat estimasi nutrisi dan menu.</p>
    <a href="kalkulator.php" class="inline-flex items-center gap-2 mt-6 bg-primary text-white px-6 py-3 rounded-full font-semibold hover:scale-105 transition-all shadow-lg">
      <span class="material-symbols-outlined">calculate</span>Buka kalkulator
    </a>
  </div>
<?php else: $n=$h['nutrisi']; $r=$h['inferensi']; ?>
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-7">
    <div>
      <div class="text-sm font-semibold text-primary flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>RINGKASAN PERSONAL
      </div>
      <h1 class="font-display text-3xl sm:text-4xl font-extrabold mt-1">Dasbor rekomendasi nutrisi</h1>
      <p class="text-on-surface-variant mt-2">Program <?= htmlspecialchars($h['goal']) ?> · <?= $h['vegetarian'] ? 'Vegetarian' : 'Menu umum' ?> · Profil <?= $h['jk'] ?>, <?= $h['umur'] ?> tahun</p>
    </div>
    <a href="kalkulator.php" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-primary font-semibold shadow-sm hover:shadow-lg hover:scale-105 transition-all">
      <span class="material-symbols-outlined">edit</span>Ubah data
    </a>
  </div>

  <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <?php
    $cards = [
      ['BMI', number_format($h['bmi'],1).' kg/m²', $h['katBMI']['label'], $h['katBMI']['badge'], 'monitor_weight'],
      ['BMR', number_format($h['bmr']).' kkal', 'Energi saat istirahat', 'info', 'local_fire_department'],
      ['TDEE', number_format($h['tdee']).' kkal', 'Estimasi kebutuhan harian', 'info', 'bolt'],
      ['Target kalori', number_format($n['kalori_min']).'–'.number_format($n['kalori_max']), 'Target '.$h['goal'], 'info', 'restaurant']
    ];
    foreach ($cards as [$label, $value, $note, $badge, $icon]):
      $badgeColors = [
        'success' => 'bg-green-100 text-green-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-blue-100 text-blue-800'
      ];
      $badgeClass = $badgeColors[$badge] ?? 'bg-surface-container text-on-surface-variant';
    ?>
    <article class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
      <div class="flex items-center justify-between mb-3">
        <div class="text-sm text-on-surface-variant"><?= $label ?></div>
        <span class="material-symbols-outlined text-primary opacity-50 group-hover:opacity-100 transition-opacity"><?= $icon ?></span>
      </div>
      <div class="font-display text-2xl font-extrabold mt-2"><?= $value ?></div>
      <div class="text-xs px-2 py-1 rounded-full inline-block mt-2 <?= $badgeClass ?>"><?= $note ?></div>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="flex flex-wrap gap-2 mb-6">
    <button type="button" data-toggle="modal-metode" class="inline-flex items-center justify-center gap-2 bg-white text-primary border-2 border-primary px-5 py-2 rounded-full font-semibold hover:bg-surface-container-low hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
      <span class="material-symbols-outlined text-lg">help</span>Metode
    </button>
  </div>

  <div class="grid lg:grid-cols-3 gap-5 mb-6">
    <article class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all">
      <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
        <div>
          <h2 class="font-display text-xl font-bold">Target makronutrien</h2>
          <p class="text-sm text-on-surface-variant mt-1">Dibandingkan dengan akumulasi menu yang direkomendasikan.</p>
        </div>
        <span class="rounded-full bg-surface-container px-3 py-1 text-sm text-primary font-semibold flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">sync</span>Forward chaining
        </span>
      </div>
      <div class="grid sm:grid-cols-3 gap-3">
        <?php
        $makros = [
          ['Protein', $n['protein_min'].'–'.$n['protein_max'].' g', $r['total_protein'].' g', '#3b82f6', 'protein'],
          ['Karbohidrat', htmlspecialchars($n['karbo_persen']), $r['total_karbo'].' g', '#f59e0b', 'grain'],
          ['Lemak', htmlspecialchars($n['lemak_persen']), $r['total_lemak'].' g', '#eab308', 'water_drop']
        ];
        foreach ($makros as [$name, $target, $menu, $color, $icon]):
        ?>
        <div class="rounded-xl bg-surface-container-low p-4 hover:bg-surface-container transition-all group">
          <div class="flex items-center justify-between mb-2">
            <div class="text-sm text-on-surface-variant"><?= $name ?></div>
            <span class="material-symbols-outlined text-sm opacity-50 group-hover:opacity-100 transition-opacity" style="color: <?= $color ?>"><?= $icon ?></span>
          </div>
          <div class="font-display text-xl font-bold mt-1"><?= $target ?></div>
          <div class="text-sm mt-2">Menu: <span class="font-semibold" id="disp-total-<?= strtolower($name === 'Karbohidrat' ? 'karbo' : $name) ?>"><?= $menu ?></span></div>
        </div>
        <?php endforeach; ?>
      </div>
    </article>

    <article class="bg-gradient-to-br from-primary to-primary-container text-white rounded-2xl p-6 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all">
      <div class="flex items-center justify-between mb-2">
        <div class="text-sm text-white/75">AKUMULASI MENU</div>
        <span class="material-symbols-outlined text-white/75">restaurant_menu</span>
      </div>
      <div class="font-display text-4xl font-extrabold mt-2 transition-all duration-300" id="disp-total-kalori"><?= number_format($r['total_kalori']) ?></div>
      <div class="text-sm">kkal per hari</div>
      <div class="border-t border-white/20 mt-5 pt-4 flex justify-between gap-3">
        <span>Selisih dari target tengah</span>
        <strong class="transition-all duration-300" id="disp-selisih-kalori"><?= $r['selisih_kalori'] >= 0 ? '+' : '' ?><?= $r['selisih_kalori'] ?> kkal</strong>
      </div>
      <div class="text-xs text-white/75 mt-3 flex items-start gap-1">
        <span class="material-symbols-outlined text-xs mt-0.5">info</span>
        <span>Estimasi menu dapat berbeda dari kebutuhan aktual. Sesuaikan berdasarkan perkembangan dan saran tenaga kesehatan.</span>
      </div>
    </article>
  </div>

  <section class="bg-white rounded-2xl overflow-hidden mb-6 shadow-sm hover:shadow-lg transition-all">
    <div class="p-6 border-b border-surface-container flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <div>
        <h2 class="font-display text-xl font-bold flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">restaurant</span>Menu satu hari
        </h2>
        <p class="text-sm text-on-surface-variant mt-1">Komponen tiap waktu makan. Klik tombol <strong>Ganti</strong> jika bahan tidak tersedia di sekitar Anda.</p>
      </div>
      <span class="inline-flex items-center gap-1 text-xs text-primary font-semibold bg-surface-container px-3 py-1.5 rounded-full">
        <span class="material-symbols-outlined text-sm">tune</span>Bisa disesuaikan
      </span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-5 py-3">Waktu</th>
            <th class="px-5 py-3">Komponen dan porsi</th>
            <th class="px-5 py-3 text-right">Energi</th>
            <th class="px-5 py-3 text-right">Protein</th>
            <th class="px-5 py-3 text-right">Karbo</th>
            <th class="px-5 py-3 text-right">Lemak</th>
            <th class="px-5 py-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-menu-body">
          <?php
          $kategoriIcons = [
            'Sarapan' => 'egg',
            'Makan Siang' => 'lunch_dining',
            'Makan Malam' => 'dinner_dining',
            'Camilan' => 'cookie'
          ];
          foreach ($r['menu'] as $idx => $item):
            $icon = $kategoriIcons[$item['kategori']] ?? 'restaurant';
          ?>
          <tr class="border-t border-surface-container hover:bg-surface-container-low/40 transition-all duration-200" id="row-menu-<?= $idx ?>">
            <td class="px-5 py-4">
              <span class="rounded-full bg-surface-container px-3 py-1 text-xs font-semibold flex items-center gap-1 w-fit">
                <span class="material-symbols-outlined text-xs"><?= $icon ?></span>
                <?= htmlspecialchars($item['kategori']) ?>
              </span>
            </td>
            <td class="px-5 py-4">
              <div class="font-semibold nama-item"><?= htmlspecialchars($item['nama_makanan']) ?></div>
              <div class="text-xs text-on-surface-variant mt-1 porsi-item"><?= (int)$item['jumlah'] ?> porsi · <?= htmlspecialchars($item['porsi_standar']) ?></div>
            </td>
            <td class="px-5 py-4 text-right font-semibold kalori-item"><?= $item['kalori_total'] ?> kkal</td>
            <td class="px-5 py-4 text-right protein-item"><?= $item['protein_total'] ?> g</td>
            <td class="px-5 py-4 text-right karbo-item"><?= $item['karbo_total'] ?> g</td>
            <td class="px-5 py-4 text-right lemak-item"><?= $item['lemak_total'] ?> g</td>
            <td class="px-5 py-4 text-center">
              <button type="button" class="btn-ganti inline-flex items-center gap-1 bg-surface-container hover:bg-primary hover:text-white text-primary px-3 py-1.5 rounded-full text-xs font-semibold transition-all hover:scale-105" data-idx="<?= $idx ?>">
                <span class="material-symbols-outlined text-sm">swap_horiz</span>Ganti
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot class="bg-surface-container-low font-bold">
          <tr>
            <td colspan="2" class="px-5 py-4">Total menu</td>
            <td class="px-5 py-4 text-right" id="foot-total-kalori"><?= number_format($r['total_kalori']) ?> kkal</td>
            <td class="px-5 py-4 text-right" id="foot-total-protein"><?= $r['total_protein'] ?> g</td>
            <td class="px-5 py-4 text-right" id="foot-total-karbo"><?= $r['total_karbo'] ?> g</td>
            <td class="px-5 py-4 text-right" id="foot-total-lemak"><?= $r['total_lemak'] ?> g</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <details class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all group">
    <summary class="font-display font-bold cursor-pointer flex items-center gap-2 group-hover:text-primary transition-colors">
      <span class="material-symbols-outlined">code</span>Lihat jejak aturan forward chaining
    </summary>
    <div class="mt-4 space-y-2 font-mono text-xs text-on-surface-variant bg-surface-container-low p-4 rounded-xl" id="rules-log">
      <?php foreach ($r['rules_fired'] as $line): ?>
        <p class="break-words">&gt; <?= htmlspecialchars($line) ?></p>
      <?php endforeach; ?>
    </div>
  </details>
<?php endif; ?>
</section>

<!-- Modal Ganti Makanan -->
<div id="modal-ganti" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300">
  <div class="bg-white rounded-2xl max-w-xl w-full max-h-[85vh] flex flex-col shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modal-content">
    <div class="px-6 py-4 border-b border-surface-container flex items-center justify-between bg-surface-container-low">
      <div>
        <h3 class="font-display font-bold text-lg flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">swap_horiz</span>Pilih Makanan Pengganti
        </h3>
        <p class="text-xs text-on-surface-variant">Alternatif dengan kandungan nutrisi mendekati menu awal</p>
      </div>
      <button type="button" id="close-modal" class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-all hover:rotate-90">
        <span class="material-symbols-outlined text-lg">close</span>
      </button>
    </div>

    <div class="p-6 overflow-y-auto space-y-4">
      <div class="rounded-xl border border-primary/20 bg-primary/5 p-4">
        <div class="text-xs font-semibold text-primary uppercase tracking-wide flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">restaurant</span>Makanan yang akan diganti:
        </div>
        <div class="font-bold text-base mt-1" id="modal-current-name">-</div>
        <div class="text-xs text-on-surface-variant" id="modal-current-portion">-</div>
        <div class="flex flex-wrap gap-3 mt-2 text-xs">
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">local_fire_department</span><strong id="modal-current-kalori">-</strong></span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">fitness_center</span>Protein: <strong id="modal-current-protein">-</strong></span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">grain</span>Karbo: <strong id="modal-current-karbo">-</strong></span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">water_drop</span>Lemak: <strong id="modal-current-lemak">-</strong></span>
        </div>
      </div>

      <div>
        <div class="text-sm font-bold mb-2">Pilihan Alternatif Mirip:</div>
        <div id="modal-loading" class="text-center py-8 text-on-surface-variant text-sm">
          <span class="material-symbols-outlined animate-spin text-3xl text-primary mb-2 inline-block">progress_activity</span>
          <div>Mencari alternatif...</div>
        </div>
        <div id="modal-empty" class="hidden text-center py-8 text-on-surface-variant text-sm bg-surface-container-low rounded-xl p-4">
          <span class="material-symbols-outlined text-3xl mb-2">search_off</span>
          <div>Tidak ada alternatif dengan nutrisi mirip di kategori ini.</div>
        </div>
        <div id="modal-alternatif-list" class="space-y-2"></div>
      </div>
    </div>
  </div>
</div>

<script>
let currentEditIdx = -1;
const modal = document.getElementById('modal-ganti');
const modalContent = document.getElementById('modal-content');
const closeBtn = document.getElementById('close-modal');

document.querySelectorAll('.btn-ganti').forEach(btn => {
  btn.addEventListener('click', function() {
    currentEditIdx = parseInt(this.dataset.idx);
    openModalFor(currentEditIdx);
  });
});

closeBtn.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => {
  if (e.target === modal) closeModal();
});

function closeModal() {
  modalContent.classList.add('scale-95', 'opacity-0');
  setTimeout(() => modal.classList.add('hidden'), 200);
}

async function openModalFor(idx) {
  modal.classList.remove('hidden');
  setTimeout(() => modalContent.classList.remove('scale-95', 'opacity-0'), 10);

  document.getElementById('modal-loading').classList.remove('hidden');
  document.getElementById('modal-empty').classList.add('hidden');
  document.getElementById('modal-alternatif-list').innerHTML = '';

  try {
    const res = await fetch('ganti_makanan.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({action: 'list', index_menu: idx})
    });
    const data = await res.json();
    document.getElementById('modal-loading').classList.add('hidden');

    if (!data.success) {
      alert(data.error || 'Gagal memuat alternatif');
      closeModal();
      return;
    }

    const cur = data.saat_ini;
    document.getElementById('modal-current-name').textContent = cur.nama_makanan;
    document.getElementById('modal-current-portion').textContent = cur.jumlah + ' porsi · ' + cur.porsi_standar;
    document.getElementById('modal-current-kalori').textContent = cur.kalori + ' kkal';
    document.getElementById('modal-current-protein').textContent = cur.protein + ' g';
    document.getElementById('modal-current-karbo').textContent = cur.karbo + ' g';
    document.getElementById('modal-current-lemak').textContent = cur.lemak + ' g';

    if (data.alternatif.length === 0) {
      document.getElementById('modal-empty').classList.remove('hidden');
      return;
    }

    const listContainer = document.getElementById('modal-alternatif-list');
    data.alternatif.forEach(alt => {
      const card = document.createElement('div');
      card.className = 'border border-surface-container hover:border-primary rounded-xl p-3 flex items-center justify-between gap-3 hover:bg-surface-container-low hover:scale-[1.01] transition-all cursor-pointer';

      const infoDiv = document.createElement('div');
      infoDiv.className = 'flex-1';

      const headerDiv = document.createElement('div');
      headerDiv.className = 'flex items-center gap-2';

      const nameSpan = document.createElement('span');
      nameSpan.className = 'font-bold text-sm';
      nameSpan.textContent = alt.nama_makanan;

      const selisihLabel = alt.selisih_kalori > 0 ? `+${alt.selisih_kalori}` : `${alt.selisih_kalori}`;
      const badgeColor = Math.abs(alt.selisih_kalori) <= 30 ? 'bg-green-100 text-green-800' : 'bg-surface-container text-on-surface-variant';

      const badgeSpan = document.createElement('span');
      badgeSpan.className = `text-[10px] font-semibold px-2 py-0.5 rounded-full ${badgeColor}`;
      badgeSpan.textContent = `${selisihLabel} kkal`;

      headerDiv.appendChild(nameSpan);
      headerDiv.appendChild(badgeSpan);

      const porsiDiv = document.createElement('div');
      porsiDiv.className = 'text-xs text-on-surface-variant mt-0.5';
      porsiDiv.textContent = alt.porsi_standar;

      const nutriDiv = document.createElement('div');
      nutriDiv.className = 'flex gap-3 text-xs text-on-surface-variant mt-1.5';
      nutriDiv.innerHTML = `
        <span><strong>${alt.kalori}</strong> kkal</span>
        <span>Prot: <strong>${alt.protein}</strong>g</span>
        <span>Krb: <strong>${alt.karbo}</strong>g</span>
        <span>Lmk: <strong>${alt.lemak}</strong>g</span>
      `;

      infoDiv.appendChild(headerDiv);
      infoDiv.appendChild(porsiDiv);
      infoDiv.appendChild(nutriDiv);

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'btn-pilih-alt shrink-0 inline-flex items-center gap-1 bg-primary text-white text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-primary-container hover:scale-110 transition-all shadow-sm';
      btn.innerHTML = '<span class="material-symbols-outlined text-sm">check</span>Pilih';

      card.appendChild(infoDiv);
      card.appendChild(btn);

      card.addEventListener('click', () => pilihAlternatif(idx, alt.id_makanan));
      listContainer.appendChild(card);
    });

  } catch (err) {
    document.getElementById('modal-loading').classList.add('hidden');
    alert('Terjadi kesalahan jaringan.');
  }
}

async function pilihAlternatif(idx, idAlt) {
  try {
    const res = await fetch('ganti_makanan.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({action: 'replace', index_menu: idx, id_alternatif: idAlt})
    });
    const data = await res.json();
    if (!data.success) {
      alert(data.error || 'Gagal mengganti makanan');
      return;
    }

    closeModal();

    const row = document.getElementById(`row-menu-${idx}`);
    if (row) {
      row.querySelector('.nama-item').textContent = data.item_baru.nama_makanan;
      row.querySelector('.porsi-item').textContent = `${data.item_baru.jumlah} porsi · ${data.item_baru.porsi_standar}`;
      row.querySelector('.kalori-item').textContent = `${data.item_baru.kalori_total} kkal`;
      row.querySelector('.protein-item').textContent = `${data.item_baru.protein_total} g`;
      row.querySelector('.karbo-item').textContent = `${data.item_baru.karbo_total} g`;
      row.querySelector('.lemak-item').textContent = `${data.item_baru.lemak_total} g`;
      row.classList.add('bg-primary-fixed/30', 'scale-[1.01]');
      setTimeout(() => row.classList.remove('bg-primary-fixed/30', 'scale-[1.01]'), 1500);
    }

    document.getElementById('foot-total-kalori').textContent = `${Number(data.total.kalori).toLocaleString()} kkal`;
    document.getElementById('foot-total-protein').textContent = `${data.total.protein} g`;
    document.getElementById('foot-total-karbo').textContent = `${data.total.karbo} g`;
    document.getElementById('foot-total-lemak').textContent = `${data.total.lemak} g`;

    document.getElementById('disp-total-kalori').textContent = Number(data.total.kalori).toLocaleString();
    document.getElementById('disp-total-protein').textContent = data.total.protein;
    document.getElementById('disp-total-karbo').textContent = data.total.karbo;
    document.getElementById('disp-total-lemak').textContent = data.total.lemak;

    const selisih = data.total.selisih_kalori;
    document.getElementById('disp-selisih-kalori').textContent = `${selisih >= 0 ? '+' : ''}${selisih} kkal`;

    const logBox = document.getElementById('rules-log');
    if (logBox) {
      const p = document.createElement('p');
      p.className = 'break-words text-primary font-bold animate-[fadeIn_0.5s]';
      p.textContent = `> SUBSTITUSI: Diganti menjadi ${data.item_baru.nama_makanan} (${data.item_baru.kalori_total} kkal).`;
      logBox.appendChild(p);
    }

  } catch (err) {
    alert('Terjadi kesalahan saat menyimpan perubahan.');
  }
}
</script>

<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>

<?php np_method_modal(); ?>
<?php np_footer(); ?>
