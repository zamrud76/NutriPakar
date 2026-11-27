<?php
require_once __DIR__ . '/db.php';
require_once 'layout.php';
np_head('Panduan penggunaan');
np_nav('panduan');
?>
<section class="max-w-5xl mx-auto px-4 sm:px-8 py-12">
  <div class="max-w-3xl mb-9"><div class="inline-flex items-center gap-2 bg-surface-container px-4 py-2 rounded-full text-sm font-semibold text-primary mb-4"><span class="material-symbols-outlined text-base">menu_book</span>Panduan penggunaan</div><h1 class="font-display text-4xl font-extrabold">Cara memakai NutriPakar</h1><p class="text-on-surface-variant mt-3 leading-7">Ikuti alur dari pengisian data sampai membaca rekomendasi menu. Data konsultasi disimpan sementara di sesi browser/server sampai sesi dihapus atau berakhir.</p></div>
  <div class="space-y-4">
    <?php foreach ([['Isi data diri','Pilih jenis kelamin, lalu masukkan umur, tinggi, dan berat badan sesuai kondisi saat ini.'],['Pilih aktivitas','Gunakan tingkat yang paling mendekati rutinitas mingguan Anda. Aktivitas memengaruhi estimasi TDEE.'],['Tentukan tujuan','Pilih bulking, cutting, atau maintenance. Sistem menerapkan rentang target kalori yang sesuai dengan pilihan.'],['Atur preferensi menu','Centang vegetarian jika ingin sistem hanya memilih bahan yang ditandai vegetarian dalam database.'],['Lihat metode perhitungan','Di kalkulator dan dasbor, tombol Metode membuka rumus BMR, faktor aktivitas, target kalori, dan tautan sumber. Hasil tetap estimasi edukatif.'],['Baca dasbor hasil','Periksa BMI, BMR, TDEE, rentang kalori, target makro, total menu, dan selisihnya. Jejak aturan tersedia di bagian bawah. Tombol Ganti mengganti satu komponen dengan alternatif nutrisi mirip.'],['Hapus sesi bila perlu','Pilih “Hapus sesi” pada navigasi untuk menghapus hasil konsultasi dari sesi. Anda dapat mengisi kalkulator kembali.']] as $i=>[$title,$text]): ?>
      <article class="flex gap-4 rounded-2xl bg-white p-5 sm:p-6"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface-container text-primary font-display font-bold"><?= $i+1 ?></div><div><h2 class="font-display text-lg font-bold"><?= $title ?></h2><p class="text-sm leading-6 text-on-surface-variant mt-1"><?= $text ?></p></div></article>
    <?php endforeach; ?>
  </div>
  <div class="mt-7 rounded-2xl border border-[#E5C384] bg-[#FBF3E0] p-5 text-sm leading-6 text-[#765016]"><strong>Catatan:</strong> Hasil adalah estimasi edukatif dan tidak menggantikan konsultasi dokter atau dietisien. Kandungan makanan pada dataset contoh bersifat dummy; cek dan sesuaikan data sebelum digunakan untuk keputusan nyata.</div>
  <a href="kalkulator.php" class="inline-flex items-center gap-2 mt-7 bg-primary text-white px-6 py-3 rounded-full font-semibold"><span class="material-symbols-outlined">calculate</span>Buka kalkulator</a>
</section>
<?php np_footer(); ?>