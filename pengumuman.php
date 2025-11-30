<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Pengumuman - Karang Taruna Kecamatan Cikancung</title>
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
<body class="bg-gray-100 min-h-screen">
<header class="bg-gradient-to-r from-primary to-secondary p-4 shadow-xl">
  <div class="max-w-6xl mx-auto flex justify-between items-center">
    <h1 class="text-3xl font-bold text-white">Pengumuman</h1>
    <nav class="space-x-4">
      <a href="index.php" class="text-white font-medium hover:text-accent transition">Beranda</a>
      <a href="tentang.php" class="text-white font-medium hover:text-accent transition">Tentang</a>
      <a href="kegiatan.php" class="text-white font-medium hover:text-accent transition">Kegiatan</a>
      <a href="pengumuman.php" class="text-accent font-medium transition border-b-2 border-accent pb-1">Pengumuman</a>
      <a href="data_anggota.php" class="text-white font-medium hover:text-accent transition">Data Anggota</a>
    </nav>
  </div>
</header>

<main class="max-w-4xl mx-auto p-6">
  <h2 class="text-4xl font-bold text-primary mb-8 text-center">Daftar Pengumuman</h2>
  <div class="space-y-6">
  <?php
  $res = $mysqli->query("SELECT * FROM pengumuman ORDER BY tanggal DESC");
  while($p = $res->fetch_assoc()):
  ?>
    <article class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-accent hover:shadow-xl transition duration-300">
      <div class="flex justify-between items-start mb-2">
        <h3 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($p['judul']); ?></h3>
        <small class="text-sm text-gray-500 bg-gray-200 px-3 py-1 rounded-full"><?php echo date('d F Y', strtotime($p['tanggal'])); ?></small>
      </div>
      <hr class="mb-3">
      <p class="text-gray-700 whitespace-pre-wrap leading-relaxed"><?php echo nl2br(htmlspecialchars($p['isi'])); ?></p>
    </article>
  <?php endwhile; ?>
  </div>
</main>

<footer class="bg-gray-800 text-white text-center p-6 mt-8">
  <p>&copy; <?php echo date('Y'); ?> Karang Taruna Kecamatan Cikancung</p>
</footer>
</body>
</html>