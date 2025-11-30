<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kegiatan - Karang Taruna Kecamatan Cikancung</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#004aad',
          secondary: '#0066d6',
          accent: '#FFD700',
        }
      }
    }
  }
</script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
<header class="bg-primary p-6 shadow-xl">
  <div class="max-w-7xl mx-auto flex justify-between items-center">
    
    <h1 class="text-4xl font-extrabold text-white">Kegiatan</h1>
    
    <nav class="space-x-8 flex items-center">
      <a href="index.php" class="text-white font-medium hover:text-accent transition text-lg">Beranda</a>
      <a href="tentang.php" class="text-white font-medium hover:text-accent transition text-lg">Tentang</a>
      <a href="kegiatan.php" class="text-accent font-bold transition border-b-2 border-accent pb-1 text-lg">Kegiatan</a>
      <a href="pengumuman.php" class="text-white font-medium hover:text-accent transition text-lg">Pengumuman</a>
      <a href="data_anggota.php" class="text-white font-medium hover:text-accent transition text-lg">Data Anggota</a>
    </nav>
  </div>
</header>

<main class="max-w-4xl mx-auto p-6">
  <h2 class="text-4xl font-bold text-primary mb-8 text-center">Daftar Kegiatan Kami</h2>
  
  <div class="grid grid-cols-1 gap-10">
  <?php
  $res = $mysqli->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
  // Saya akan menggunakan loop while untuk menampilkan semua data kegiatan yang ada
  // Jika ada 8 atau lebih, scroll akan aktif secara otomatis.
  while($k = $res->fetch_assoc()):
  ?>
    <article class="bg-white rounded-xl shadow-2xl p-6 hover:shadow-3xl transition duration-300 transform hover:scale-[1.005] border-t-8 border-primary">
      
      <?php if($k['dokumentasi'] && file_exists('upload/kegiatan/'.$k['dokumentasi'])): ?>
        <img 
          src="upload/kegiatan/<?php echo htmlspecialchars($k['dokumentasi']); ?>" 
          alt="Dokumentasi Kegiatan: <?php echo htmlspecialchars($k['judul']); ?>" 
          class="mb-6 max-h-96 w-full object-cover rounded-lg shadow-md"
        >
      <?php else: ?>
         <div class="mb-6 max-h-48 w-full bg-gray-200 flex items-center justify-center rounded-lg text-gray-500 font-semibold shadow-md">
            [Tidak Ada Foto Dokumentasi]
         </div>
      <?php endif; ?>

      <h3 class="text-3xl font-extrabold text-gray-800 mb-3"><?php echo htmlspecialchars($k['judul']); ?></h3>
      
      <div class="flex flex-wrap justify-between items-center mb-4 border-b pb-3">
          <span class="text-gray-600 font-semibold bg-primary/10 text-sm px-3 py-1 rounded-full">
            📅 Tanggal: <?php echo date('d F Y', strtotime($k['tanggal'])); ?>
          </span>
          <span class="text-sm text-indigo-600 font-medium">
            📍 Lokasi: <?php echo htmlspecialchars($k['lokasi']); ?>
          </span>
      </div>
      
      <div class="prose max-w-none text-gray-700">
        <p class="font-normal leading-relaxed whitespace-pre-wrap">
            <?php 
                echo nl2br(htmlspecialchars($k['deskripsi'] ?: "Tidak ada narasi berita yang disediakan untuk kegiatan ini."));
            ?>
        </p>
      </div>

    </article>
  <?php endwhile; ?>
  </div>
  
  <?php if($res->num_rows == 0): ?>
    <div class="text-center p-10 bg-white rounded-xl shadow-lg text-gray-500">
        <p class="text-xl font-medium">Belum ada data kegiatan yang diunggah.</p>
    </div>
  <?php endif; ?>
</main>

<footer class="bg-gray-800 text-white text-center p-6 mt-8">
  <p>&copy; <?php echo date('Y'); ?> Karang Taruna Kecamatan Cikancung</p>
</footer>
</body>
</html>