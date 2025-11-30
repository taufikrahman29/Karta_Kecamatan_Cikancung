<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tentang - Karang Taruna Kecamatan Cikancung</title>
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
        <h1 class="text-3xl font-bold text-white">Karang Taruna</h1>
        <nav class="space-x-4">
            <a href="index.php" class="text-white font-medium hover:text-accent transition">Beranda</a>
            <a href="tentang.php" class="text-accent font-medium transition border-b-2 border-accent pb-1">Tentang</a>
            <a href="kegiatan.php" class="text-white font-medium hover:text-accent transition">Kegiatan</a>
            <a href="pengumuman.php" class="text-white font-medium hover:text-accent transition">Pengumuman</a>
            <a href="data_anggota.php" class="text-white font-medium hover:text-accent transition">Data Anggota</a>
        </nav>
    </div>
</header>

<main class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-lg mt-8">
  <h2 class="text-4xl font-bold text-primary mb-6 border-b pb-2">Tentang Kami</h2>
  
  <p class="text-gray-700 mb-4 text-justify"> Karang Taruna Kecamatan Cikancung didirikan sebagai wujud nyata kepedulian pemuda terhadap lingkungan sosial dan pembangunan wilayah. Berawal dari inisiatif sejumlah tokoh pemuda setempat, organisasi ini secara resmi dibentuk untuk menjadi wadah aspirasi, kreativitas, dan aksi nyata dalam menghadapi berbagai tantangan sosial. Sejak awal pendiriannya, kami berkomitmen untuk menjadi mitra strategis pemerintah kecamatan dan masyarakat dalam menciptakan generasi muda yang mandiri, berkarakter, dan siap berkontribusi penuh bagi kemajuan Cikancung</p>

  <div class="space-y-6">
    <section class="border-l-4 border-green-500 pl-4 bg-green-50 p-4 rounded-lg">
      <h3 class="text-2xl font-semibold text-green-700 mb-2">Visi</h3>
      <p class="text-gray-700">MENJADIKAN KARANG TARUNA YANG AKTIF</p>
    </section>

    <section class="border-l-4 border-indigo-500 pl-4 bg-indigo-50 p-4 rounded-lg">
      <h3 class="text-2xl font-semibold text-indigo-700 mb-2">Misi</h3>
      <ul class="list-disc list-inside text-gray-700 space-y-1">
       <li>MENUMBUHKAN JIWA KEPEMIMPINAN YANG ADAPTIF TERHADAP PERKEMBANGAN ZAMAN</li>
        <li>MENGEMBANGKAN POTENSI PEMUDA AGAR LEBIH KREATIF</li>
        <li>MENINGKATKAN KESADARAN TANGGUNG JAWAB SOSIAL DALAM BERMASYARAKAT</li>
        <li>MENDORONG PEMUDA UNTUK SELALU INOVATIF DALAM BERBAGAI ASPEK</li>
        <li>FOKUS DALAM MENCIPTAKAN GENERASI YANG BERDAYA SAING DEMI TERCAPAINYA VISI     INDONESIA EMAS TAHUN 2045</li>
    </ol>
      </ul>
    </section>
  </div>
</main>

<footer class="bg-gray-800 text-white text-center p-6 mt-8">
  <p>&copy; <?php echo date('Y'); ?> Karang Taruna Kecamatan Cikancung</p>
</footer>
</body>
</html>