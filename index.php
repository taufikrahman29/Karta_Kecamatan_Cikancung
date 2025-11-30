<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karang Taruna Kecamatan Cikancung</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              primary: '#004aad', /* Biru Utama */
              secondary: '#0066d6', /* Biru Sekunder */
              accent: '#FFD700', /* Emas/Kuning */
            },
          }
        }
      }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
      body { font-family: 'Poppins', sans-serif; }
      .hero-bg {
          /* Ganti dengan path gambar yang benar di server Anda */
          background-image: url('assets/img/karangtaruna-bg.jpg');
          background-size: cover;
          background-position: center;
      }
    </style>
</head>
<body class="bg-gray-100">

<header class="bg-primary p-6 shadow-xl">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        
        <h1 class="text-4xl font-extrabold text-white">Karang Taruna</h1>

        <nav class="space-x-8 hidden lg:flex items-center"> 
            <a href="index.php" class="text-accent font-bold transition border-b-2 border-accent pb-1 text-lg">Beranda</a>
            <a href="tentang.php" class="text-white font-medium hover:text-accent transition text-lg">Tentang & Visi Misi</a>
            <a href="kegiatan.php" class="text-white font-medium hover:text-accent transition text-lg">Kegiatan</a>
            <a href="pengumuman.php" class="text-white font-medium hover:text-accent transition text-lg">Pengumuman</a>
            <a href="data_anggota.php" class="text-white font-medium hover:text-accent transition text-lg">Data Anggota</a>
        </nav>
        
        <nav class="space-x-4 flex lg:hidden">
            <a href="index.php" class="text-accent font-medium text-sm">Beranda</a>
            <a href="tentang.php" class="text-white font-medium text-sm">Tentang</a>
            <a href="kegiatan.php" class="text-white font-medium text-sm">Kegiatan</a>
            <a href="pengumuman.php" class="text-white font-medium text-sm">Pengumuman</a>
        </nav>
    </div>
</header>
<main class="max-w-6xl mx-auto p-6 space-y-12">
    <section class="hero-bg text-white p-20 rounded-xl shadow-2xl relative overflow-hidden" style="height: 350px;">
        <div class="absolute inset-0 bg-black bg-opacity-50 rounded-xl"></div>
        <div class="relative z-10 flex flex-col justify-center h-full">
            <h2 class="text-6xl font-extrabold mb-3 leading-tight drop-shadow-lg">Selamat Datang</h2>
            <p class="text-xl font-light drop-shadow-md">Informasi kegiatan, kepengurusan, dan peran pemuda Karang Taruna Kecamatan Cikancung.</p>
            <div class="mt-6">
                <a href="tentang.php" class="bg-accent text-primary font-bold py-3 px-6 rounded-lg hover:bg-yellow-400 transition duration-300 shadow-xl inline-block mr-4">Lihat Visi & Misi</a>
                <a href="kegiatan.php" class="bg-white text-primary font-bold py-3 px-6 rounded-lg hover:bg-gray-200 transition duration-300 shadow-xl inline-block">Cek Kegiatan Terbaru</a>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white p-8 rounded-xl shadow-lg">
        <div>
            <h3 class="text-3xl font-bold mb-4 border-l-4 border-primary pl-4 text-gray-800">Tentang Kami</h3>
            <p class="text-gray-700 mb-4 text-justify">Karang Taruna Kecamatan Cikancung didirikan sebagai wujud nyata kepedulian pemuda terhadap lingkungan sosial dan pembangunan wilayah. Berawal dari inisiatif sejumlah tokoh pemuda setempat, organisasi ini secara resmi dibentuk untuk menjadi wadah aspirasi, kreativitas, dan aksi nyata dalam menghadapi berbagai tantangan sosial. Sejak awal pendiriannya, kami berkomitmen untuk menjadi mitra strategis pemerintah kecamatan dan masyarakat dalam menciptakan generasi muda yang mandiri, berkarakter, dan siap berkontribusi penuh bagi kemajuan Cikancung</p>
            <a href="tentang.php" class="text-primary font-semibold hover:text-secondary transition duration-300 border-b border-primary">Baca Selengkapnya →</a>
        </div>
        
        <div class="space-y-4">
            <div class="border-l-4 border-green-500 pl-4 bg-green-50 p-3 rounded-lg">
                <h4 class="text-xl font-semibold text-green-700">Visi</h4>
                <p class="text-gray-700 text-sm">MENJADIKAN KARANG TARUNA YANG AKTIF</p>
            </div>
            <div class="border-l-4 border-indigo-500 pl-4 bg-indigo-50 p-3 rounded-lg">
                <h4 class="text-xl font-semibold text-indigo-700">Misi</h4>
<ol class="list-decimal list-inside text-gray-700 text-sm space-y-2">
    <li>MENUMBUHKAN JIWA KEPEMIMPINAN YANG ADAPTIF TERHADAP PERKEMBANGAN ZAMAN</li>
    <li>MENGEMBANGKAN POTENSI PEMUDA AGAR LEBIH KREATIF</li>
    <li>MENINGKATKAN KESADARAN TANGGUNG JAWAB SOSIAL DALAM BERMASYARAKAT</li>
    <li>MENDORONG PEMUDA UNTUK SELALU INOVATIF DALAM BERBAGAI ASPEK</li>
    <li>FOKUS DALAM MENCIPTAKAN GENERASI YANG BERDAYA SAING DEMI TERCAPAINYA VISI INDONESIA EMAS TAHUN 2045</li>
</ol>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white p-8 rounded-xl shadow-lg">
            <h3 class="text-3xl font-bold mb-6 border-l-4 border-primary pl-4 text-gray-800">Kegiatan Terbaru</h3>
            <div class="space-y-4">
                <?php
                $r_kegiatan = $mysqli->query("SELECT * FROM kegiatan ORDER BY tanggal DESC LIMIT 2");
                while($k = $r_kegiatan->fetch_assoc()):
                ?>
                <div class="border border-gray-200 p-4 rounded-lg hover:bg-gray-50 transition duration-200">
                    <strong class="text-lg font-semibold text-gray-900 line-clamp-1"><?php echo htmlspecialchars($k['judul']); ?></strong>
                    <span class="text-sm text-gray-500 block">📅 <?php echo date('d M Y', strtotime($k['tanggal'])); ?> - 📍 <?php echo htmlspecialchars($k['lokasi']); ?></span>
                    <?php if($k['dokumentasi'] && file_exists('upload/kegiatan/'.$k['dokumentasi'])): ?>
                      <img src="upload/kegiatan/<?php echo htmlspecialchars($k['dokumentasi']); ?>" alt="Dokumentasi" class="mt-2 h-20 w-full object-cover rounded-md">
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-6">
                <a href="kegiatan.php" class="text-primary font-semibold hover:text-secondary transition duration-300 border-b border-primary">Lihat Semua Kegiatan →</a>
            </div>
        </div>
        
        <div class="bg-white p-8 rounded-xl shadow-lg">
            <h3 class="text-3xl font-bold mb-6 border-l-4 border-accent pl-4 text-gray-800">Pengumuman Terbaru</h3>
            <ul class="space-y-4">
                <?php
                $r_pengumuman = $mysqli->query("SELECT * FROM pengumuman ORDER BY tanggal DESC LIMIT 3");
                while($p = $r_pengumuman->fetch_assoc()):
                ?>
                <li class="border border-gray-200 p-4 rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="flex justify-between items-start mb-1">
                        <strong class="text-lg font-semibold text-gray-900 line-clamp-1"><?php echo htmlspecialchars($p['judul']); ?></strong>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full"><?php echo date('d M Y', strtotime($p['tanggal'])); ?></span>
                    </div>
                    <p class="text-gray-600 mt-1 text-sm line-clamp-2"><?php echo nl2br(htmlspecialchars($p['isi'])); ?></p>
                </li>
                <?php endwhile; ?>
            </ul>
            <div class="text-center mt-6">
                <a href="pengumuman.php" class="text-primary font-semibold hover:text-secondary transition duration-300 border-b border-primary">Lihat Semua Pengumuman →</a>
            </div>
        </div>
    </section>

    <section>
        <h3 class="text-3xl font-bold mb-6 border-l-4 border-primary pl-4 text-gray-800">Informasi Keanggotaan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            // Ambil 3 Pengurus Inti untuk ditampilkan sebagai highlight
            $res = $mysqli->query("SELECT * FROM pengurus WHERE jabatan LIKE 'Ketua%' OR jabatan LIKE 'Sekretaris%' ORDER BY id ASC LIMIT 3");
            while($row = $res->fetch_assoc()):
            ?>
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 text-center border-t-4 border-accent">
                <?php if($row['foto'] && file_exists('upload/pengurus/'.$row['foto'])): ?>
                    <img src="upload/pengurus/<?php echo htmlspecialchars($row['foto']); ?>" alt="foto" class="w-16 h-16 rounded-full object-cover mx-auto mb-3 border-2 border-primary">
                <?php else: ?>
                    <div class="w-16 h-16 rounded-full bg-gray-300 mx-auto mb-3 flex items-center justify-center text-sm font-semibold text-gray-600 border-2 border-primary">👤</div>
                <?php endif; ?>
                <h4 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($row['nama']); ?></h4>
                <p class="text-primary font-medium text-sm"><?php echo htmlspecialchars($row['jabatan']); ?></p>
                <a href="tentang.php" class="text-xs text-indigo-500 hover:text-indigo-700 mt-2 block">Lihat Struktur Lengkap</a>
            </div>
            <?php endwhile; ?>

            <div class="bg-primary p-6 rounded-xl shadow-lg flex flex-col justify-center items-center text-white hover:bg-secondary transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-3" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18H4v-3a6 6 0 0112 0v3z"/>
                </svg>
                <h4 class="text-xl font-bold mb-2">Data Anggota Aktif</h4>
                <a href="data_anggota.php" class="bg-accent text-primary font-semibold py-2 px-4 rounded-full text-sm hover:bg-yellow-400 transition">Lihat Data Lengkap →</a>
            </div>
        </div>
    </section>
</main>

<footer class="bg-gray-800 text-white text-center p-6 mt-12">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <p>&copy; <?php echo date('Y'); ?> Karang Taruna Kecamatan Cikancung</p>
        <a href="admin/login.php" class="bg-accent text-primary font-bold py-2 px-4 rounded-lg hover:bg-yellow-400 transition duration-300 shadow-md">🔐 Admin Login</a>
    </div>
</footer>

</body>
</html>