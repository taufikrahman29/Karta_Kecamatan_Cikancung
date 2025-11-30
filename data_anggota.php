<?php
require_once 'config/database.php';

// ===============================================
// 1. QUERIES UNTUK DATA PENGURUS (Management)
// ===============================================

// Ambil semua data pengurus dan urutkan berdasarkan prioritas jabatan
$res_all_pengurus = $mysqli->query("SELECT * FROM pengurus ORDER BY 
    CASE 
        WHEN jabatan = 'Ketua' THEN 1
        WHEN jabatan LIKE 'Pengurus Harian Wakil Ketua%' THEN 2
        WHEN jabatan = 'Sekretaris' THEN 3
        WHEN jabatan = 'Pengurus Harian Wakil Sekretaris' THEN 4
        WHEN jabatan = 'Bendahara' THEN 5
        WHEN jabatan = 'Pengurus Harian Wakil Bendahara' THEN 6
        WHEN jabatan LIKE 'Ketua MPKT' THEN 7
        WHEN jabatan LIKE 'Wakil Ketua MPKT' THEN 8
        WHEN jabatan LIKE 'Sekretaris MPKT' THEN 9
        ELSE 10 
    END,
    nama ASC");

$pengurus_inti = []; // Untuk Pengurus Harian dan MPKT
$ketua_bidang = [];  // Untuk Ketua Bidang

while($p = $res_all_pengurus->fetch_assoc()) {
    // Pisahkan data berdasarkan adanya kata "Bidang"
    if (strpos($p['jabatan'], 'Bidang') !== false) {
        $ketua_bidang[] = $p;
    } else {
        $pengurus_inti[] = $p;
    }
}

// ===============================================
// 2. QUERIES UNTUK DATA ANGGOTA (General Members)
// ===============================================
// Mengambil semua anggota dan mengurutkan berdasarkan keahlian/bidang
$res_anggota = $mysqli->query("SELECT * FROM anggota ORDER BY keahlian ASC, nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Data Gabungan - Struktur Organisasi & Anggota Karang Taruna</title>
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Poppins', sans-serif; }
</style>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-primary p-6 shadow-xl sticky top-0 z-10">
  <div class="max-w-7xl mx-auto flex justify-between items-center">
    <div class="flex items-center space-x-3">
      <div class="h-10 w-10 bg-accent rounded-full flex items-center justify-center text-primary font-bold text-xl border-2 border-white">KT</div>
      <h1 class="text-3xl font-extrabold text-white">Struktur & Data Anggota</h1>
    </div>
    
    <nav class="space-x-8 hidden lg:flex items-center">
      <a href="index.php" class="text-white font-medium hover:text-accent transition text-lg">Beranda</a>
      <a href="tentang.php" class="text-white font-medium hover:text-accent transition text-lg">Tentang</a>
      <a href="kegiatan.php" class="text-white font-medium hover:text-accent transition text-lg">Kegiatan</a>
      <a href="pengumuman.php" class="text-white font-medium hover:text-accent transition text-lg">Pengumuman</a>
      <a href="data_anggota.php" class="text-accent font-bold transition border-b-2 border-accent pb-1 text-lg">Data Anggota</a>
    </nav>
  </div>
</header>

<main class="max-w-7xl mx-auto p-6 space-y-12">

    <section class="bg-white p-8 rounded-xl shadow-2xl border-t-8 border-primary">
        <h2 class="text-4xl font-bold text-gray-800 mb-8 border-b-4 border-accent pb-2">Struktur Kepengurusan (Periode 2025-2030)</h2>
        
        <h3 class="text-3xl font-bold text-primary mb-6 border-b pb-2">Pengurus Harian & MPKT</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 mb-12">
            <?php foreach($pengurus_inti as $p): ?>
            <div class="bg-gray-50 p-4 rounded-lg shadow-md text-center border-b-4 border-accent hover:shadow-lg transition duration-200">
                <div class="w-20 h-20 mx-auto mb-3">
                    <?php if($p['foto'] && file_exists('upload/pengurus/'.$p['foto'])): ?>
                        <img src="upload/pengurus/<?php echo htmlspecialchars($p['foto']); ?>" alt="foto" class="w-full h-full object-cover rounded-full border-2 border-primary">
                    <?php else: ?>
                        <div class="w-full h-full rounded-full bg-gray-300 mx-auto flex items-center justify-center text-gray-600 font-semibold border-2 border-primary">👤</div>
                    <?php endif; ?>
                </div>
                
                <p class="text-lg font-bold text-gray-800 line-clamp-2"><?php echo htmlspecialchars($p['nama']); ?></p>
                <p class="text-primary font-semibold text-sm mt-1 line-clamp-2"><?php echo htmlspecialchars($p['jabatan']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <h3 class="text-3xl font-bold text-secondary mb-6 border-b pb-2">Koordinator Bidang</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($ketua_bidang as $p): ?>
            <div class="bg-gray-50 p-5 rounded-lg shadow-md hover:shadow-lg transition duration-200 border-l-4 border-secondary">
                <p class="text-sm text-gray-500 mb-1"><?php echo htmlspecialchars($p['jabatan']); ?></p>
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0 w-12 h-12">
                        <?php if($p['foto'] && file_exists('upload/pengurus/'.$p['foto'])): ?>
                            <img src="upload/pengurus/<?php echo htmlspecialchars($p['foto']); ?>" alt="foto" class="w-full h-full object-cover rounded-full border-2 border-primary">
                        <?php else: ?>
                            <div class="w-full h-full rounded-full bg-gray-300 flex items-center justify-center text-xs text-gray-600 border-2 border-primary">👤</div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-gray-800"><?php echo htmlspecialchars($p['nama']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bg-white p-8 rounded-xl shadow-2xl border-t-8 border-accent">
        <h2 class="text-4xl font-bold text-gray-800 mb-8 border-b-4 border-primary pb-2">Daftar Anggota Aktif</h2>
        
        <div class="bg-white rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-secondary">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Jabatan / Bidang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Umur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Jenis Kelamin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Alamat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No HP</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                <?php
                if ($res_anggota->num_rows > 0) {
                    while($a = $res_anggota->fetch_assoc()):
                    ?>
                      <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?php if($a['foto'] && file_exists('upload/anggota/'.$a['foto'])): ?>
                                <img src="upload/anggota/<?php echo htmlspecialchars($a['foto']); ?>" alt="Foto" class="h-10 w-10 rounded-full object-cover border-2 border-primary shadow-sm">
                            <?php else: ?>
                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-xs text-gray-600">👤</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold"><?php echo htmlspecialchars($a['nama']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600 font-medium">
                            <?php 
                                // Keahlian/Bidang dari tabel Anggota
                                echo htmlspecialchars($a['keahlian']) ?: 'Anggota Biasa'; 
                            ?>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                          <?php 
                            if($a['tanggal_lahir']) {
                              $age = date_diff(date_create($a['tanggal_lahir']), date_create('now'))->y;
                              echo $age . ' thn';
                            } else echo '-';
                          ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo ($a['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($a['alamat']) ?: '-'; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($a['no_hp']) ?: '-'; ?></td>
                      </tr>
                    <?php 
                    endwhile; 
                } else {
                    ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada data anggota yang dimasukkan.</td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
              </table>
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