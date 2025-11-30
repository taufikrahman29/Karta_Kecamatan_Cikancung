<?php
session_start();
require_once '../config/database.php';
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

// --- DATA UNTUK BULK INSERT (diambil dari input user, PERIODE ASUMSI 2024-2026) ---
$bulk_data_sql = "
    ('RIDWAN NUR ROHMAN', 'Ketua', '', '2024-2026', ''),
    ('MUHAMAD NUR', 'Pengurus Harian Wakil Ketua I', '', '2024-2026', ''),
    ('MUHAMAD RIDWAN', 'Pengurus Harian Wakil Ketua II', '', '2024-2026', ''),
    ('RIZWAN MAZIAH', 'Pengurus Harian Wakil Ketua III', '', '2024-2026', ''),
    ('MUHAMAD ZAMZAM TAUFIK', 'Pengurus Harian Wakil Ketua IV', '', '2024-2026', ''),
    ('FELIPE ARMANDO SIBORO', 'Sekretaris', '', '2024-2026', ''),
    ('YANU RAMDAN', 'Pengurus Harian Wakil Sekretaris', '', '2024-2026', ''),
    ('AGIL MULYANA', 'Bendahara', '', '2024-2026', ''),
    ('LUSI LUSILAWATI', 'Pengurus Harian Wakil Bendahara', '', '2024-2026', ''),
    ('AGUS SOFWAN', 'Ketua MPKT', '', '2024-2026', ''),
    ('INDRA', 'Wakil Ketua MPKT', '', '2024-2026', ''),
    ('A. GUITIARA', 'Sekretaris MPKT', '', '2024-2026', ''),
    ('JAJANG NURJAMAN', 'Ketua Bidang Organisasi dan Kelembagaan', '', '2024-2026', ''),
    ('BUDI MULYADI', 'Ketua Bidang Pendidikan, Penelitian, dan Pengembangan', '', '2024-2026', ''),
    ('BADAN DANDY', 'Ketua Bidang Olahraga dan Kesenian', '', '2024-2026', ''),
    ('TAUFIK RAHMAN', 'Ketua Bidang Humas, Publikasi, dan Media Informasi', '', '2024-2026', ''),
    ('HERI SAEFUDIN', 'Ketua Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '2024-2026', ''),
    ('LUKMAN HAKIM', 'Ketua Bidang Usaha Ekonomi Produktif', '', '2024-2026', ''),
    ('BUDI BURHANUDIN', 'Ketua Bidang Lingkungan Hidup dan Kepariwisataan', '', '2024-2026', ''),
    ('IWAN SETIAWAN', 'Ketua Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '2024-2026', ''),
    ('IRWANDI HADIANSYAH', 'Ketua Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '2024-2026', ''),
    ('ERI SONJAYA', 'Ketua Bidang Kerohanian dan Pembinaan Mental', '', '2024-2026', '')
";
// --- END DATA BULK INSERT ---

// --- LOGIC PENAMBAHAN SATUAN (TIDAK BERUBAH) ---
if(isset($_POST['add'])){
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $jabatan = $mysqli->real_escape_string($_POST['jabatan']);
    $kontak = $mysqli->real_escape_string($_POST['kontak']);
    $periode = $mysqli->real_escape_string($_POST['periode']);
    // handle foto upload
    $foto_name = '';
    if(!empty($_FILES['foto']['name'])){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = time().".".$ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../upload/pengurus/'.$foto_name);
    }
    $mysqli->query("INSERT INTO pengurus (nama,jabatan,kontak,foto,periode) VALUES ('$nama','$jabatan','$kontak','$foto_name','$periode')");
    header('Location: pengurus.php'); exit;
}
// --------------------------------------------------------

// Bulk Insert Logic
if(isset($_POST['bulk_insert_data'])){
    // Nama, Jabatan, Kontak, Periode, Foto
    $mysqli->query("INSERT INTO pengurus (nama, jabatan, kontak, periode, foto) VALUES {$bulk_data_sql}");
    header('Location: pengurus.php?status=inserted'); exit;
}

if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    // delete foto file
    $r = $mysqli->query("SELECT foto FROM pengurus WHERE id=$id");
    if($r->num_rows){
        $f = $r->fetch_assoc()['foto'];
        if($f && file_exists('../upload/pengurus/'.$f)) unlink('../upload/pengurus/'.$f);
    }
    $mysqli->query("DELETE FROM pengurus WHERE id=$id");
    header('Location: pengurus.php'); exit;
}

// Ambil semua data pengurus untuk ditampilkan
$res = $mysqli->query('SELECT * FROM pengurus ORDER BY id ASC');

// Pisahkan data menjadi Pengurus Inti dan Ketua Bidang untuk tampilan terstruktur
$pengurus_inti = [];
$ketua_bidang = [];

while($p = $res->fetch_assoc()){
    if (stripos($p['jabatan'], 'Ketua Bidang') !== false || stripos($p['jabatan'], 'Koordinator') !== false) {
        $ketua_bidang[] = $p;
    } else {
        $pengurus_inti[] = $p;
    }
}

// Reset pointer hasil query untuk daftar lengkap
$res->data_seek(0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Pengurus - Admin</title>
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
<body class="bg-gray-100 font-sans">
<header class="bg-primary shadow-lg p-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white">Kelola Pengurus</h2>
    <a href="dashboard.php" class="bg-accent text-primary font-semibold py-2 px-4 rounded-lg hover:bg-yellow-400 transition duration-150">Kembali ke Dashboard</a>
</header>
<main class="max-w-7xl mx-auto p-6 space-y-10">
  
  <?php if(isset($_GET['status']) && $_GET['status'] == 'inserted'): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
      <strong class="font-bold">Berhasil!</strong>
      <span class="block sm:inline">Semua data pengurus telah dimasukkan ke database.</span>
    </div>
  <?php endif; ?>

  <?php 
  $count_check = $mysqli->query("SELECT COUNT(*) as c FROM pengurus WHERE jabatan='Ketua MPKT'");
  $is_inserted = $count_check->fetch_assoc()['c'] > 0;
  
  if(!$is_inserted): // Hanya tampilkan jika data belum dimasukkan
  ?>
  <div class="bg-indigo-100 border border-indigo-400 text-indigo-700 p-4 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold mb-3">🛠️ Tambah Data Pengurus & Bidang Sekaligus</h3>
    <p class="mb-4">Tekan tombol di bawah untuk memasukkan 22 data Pengurus Harian, MPKT, dan Ketua Bidang yang telah Anda siapkan ke database secara otomatis.</p>
    <form method="post">
        <button type="submit" name="bulk_insert_data" onclick="return confirm('Yakin ingin memasukkan 22 data pengurus sekaligus?')" class="bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
            Masukkan Data Massal (22 Pengurus)
        </button>
    </form>
  </div>
  <?php endif; ?>

  <section class="bg-white p-6 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Tambah Pengurus Satuan</h3>
    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <input type="text" name="nama" placeholder="Nama" required class="col-span-1 md:col-span-1 p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="text" name="jabatan" placeholder="Jabatan (cth: Ketua, Sekretaris, Ketua Bidang A)" required class="col-span-1 md:col-span-1 p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="text" name="kontak" placeholder="Kontak (Opsional)" class="col-span-1 md:col-span-1 p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="text" name="periode" placeholder="Periode (mis: 2024-2026)" class="col-span-1 p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="file" name="foto" class="col-span-1 p-3 border border-gray-300 rounded-lg bg-white file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary">
      <button type="submit" name="add" class="col-span-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition duration-150 shadow-md">Simpan Satuan</button>
    </form>
  </section>

  <section>
    <h3 class="text-2xl font-bold text-primary mb-6 border-b pb-2">Struktur Pengurus Inti & MPKT</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php foreach($pengurus_inti as $p): ?>
      <div class="bg-white p-6 rounded-xl shadow-lg text-center hover:shadow-xl transition duration-300">
        <?php if($p['foto'] && file_exists('../upload/pengurus/'.$p['foto'])): ?>
            <img src="../upload/pengurus/<?php echo htmlspecialchars($p['foto']); ?>" alt="Foto" class="w-24 h-24 rounded-full object-cover mx-auto mb-3 border-4 border-accent shadow-md">
        <?php else: ?>
            <div class="w-24 h-24 rounded-full bg-gray-300 mx-auto mb-3 flex items-center justify-center text-xl text-gray-600 border-4 border-accent">👤</div>
        <?php endif; ?>
        
        <h4 class="text-lg font-bold text-gray-800"><?php echo htmlspecialchars($p['nama']); ?></h4>
        <p class="text-sm font-semibold text-primary mb-2"><?php echo htmlspecialchars($p['jabatan']); ?></p>
        <small class="text-gray-500 block">Kontak: <?php echo htmlspecialchars($p['kontak'] ?: '-'); ?></small>
        <div class="mt-4 space-x-2">
          <a href="edit_pengurus.php?id=<?php echo $p['id']; ?>" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
          <span class="text-gray-300">|</span>
          <a href="pengurus.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Hapus?')" class="text-red-600 hover:text-red-900 text-sm">Hapus</a>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </section>

  <section>
    <h3 class="text-2xl font-bold text-primary mb-6 border-b pb-2">Ketua Bidang & Koordinator</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach($ketua_bidang as $p): ?>
      <div class="bg-white p-4 rounded-xl shadow-lg flex items-center space-x-4 hover:shadow-xl transition duration-300">
        <?php if($p['foto'] && file_exists('../upload/pengurus/'.$p['foto'])): ?>
            <img src="../upload/pengurus/<?php echo htmlspecialchars($p['foto']); ?>" alt="Foto" class="w-16 h-16 rounded-full object-cover border-2 border-primary">
        <?php else: ?>
            <div class="w-16 h-16 rounded-full bg-gray-300 flex items-center justify-center text-md text-gray-600 border-2 border-primary">👤</div>
        <?php endif; ?>
        
        <div class="flex-grow">
          <p class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($p['nama']); ?></p>
          <p class="text-md font-bold text-primary mb-2"><?php echo htmlspecialchars($p['jabatan']); ?></p>
          <div class="text-xs space-x-2">
            <a href="anggota.php?bidang=<?php echo urlencode($p['jabatan']); ?>" class="text-green-600 hover:text-green-800">Daftar Anggota Bidang</a>
            <span class="text-gray-300">|</span>
            <a href="anggota.php" class="text-blue-600 hover:text-blue-800">Daftar Anggota Umum</a>
          </div>
        </div>
        
        <div class="flex flex-col space-y-1">
            <a href="edit_pengurus.php?id=<?php echo $p['id']; ?>" class="text-indigo-600 hover:text-indigo-900 text-xs">Edit</a>
            <a href="pengurus.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Hapus?')" class="text-red-600 hover:text-red-900 text-xs">Hapus</a>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </section>
  
  <section class="mt-10">
    <h3 class="text-2xl font-bold text-gray-700 mb-4 border-b pb-2">Daftar Pengurus (Tabel Lengkap)</h3>
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
        <?php $no=1; $res->data_seek(0); while($p = $res->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $no++; ?></td>
            <td class="px-6 py-4 whitespace-nowrap">
                <?php if($p['foto'] && file_exists('../upload/pengurus/'.$p['foto'])): ?>
                    <img src="../upload/pengurus/<?php echo htmlspecialchars($p['foto']); ?>" alt="Foto" class="h-8 w-8 object-cover rounded-full border shadow-sm">
                <?php else: ?>
                    <div class="h-8 w-8 rounded-full bg-gray-200"></div>
                <?php endif; ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?php echo htmlspecialchars($p['nama']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-primary font-semibold"><?php echo htmlspecialchars($p['jabatan']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($p['kontak']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($p['periode']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <a href="edit_pengurus.php?id=<?php echo $p['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
              <a href="pengurus.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Hapus?')" class="text-red-600 hover:text-red-900">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>
  
</main>
</body>
</html>