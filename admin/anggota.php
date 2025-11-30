<?php
session_start();
require_once '../config/database.php';
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

// --- DATA UNTUK BULK INSERT (diambil dari input user) ---
$bulk_data_sql = "
    ('GUGUN GUNAWAN', 'Anggota MPKT', '', '', '', 'L'),
    ('YANTI DANIATI', 'Anggota MPKT', '', '', '', 'P'),
    ('WAWAN SAEFULLOH', 'Anggota MPKT', '', '', '', 'L'),
    ('RIKA OKTAVIANI HENDRA', 'Anggota MPKT', '', '', '', 'P'),
    ('ALFI NURIZKY A', 'Anggota Bidang Organisasi dan Kelembagaan', '', '', '', 'L'),
    ('AGUS AMALIAH', 'Anggota Bidang Organisasi dan Kelembagaan', '', '', '', 'P'),
    ('ARI INDRA', 'Anggota Bidang Organisasi dan Kelembagaan', '', '', '', 'L'),
    ('CRYTHINA', 'Anggota Bidang Pendidikan, Penelitian, dan Pengembangan', '', '', '', 'P'),
    ('RAFA ARBUSTA', 'Anggota Bidang Pendidikan, Penelitian, dan Pengembangan', '', '', '', 'L'),
    ('MUHAMAD JAMIL', 'Anggota Bidang Olahraga dan Kesenian', '', '', '', 'L'),
    ('YARI ARDIANSYAH', 'Anggota Bidang Olahraga dan Kesenian', '', '', '', 'L'),
    ('AHMAD ROSIDIN', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '', '', 'L'),
    ('MUHAMAD QIFGI RIFALDY', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '', '', 'L'),
    ('LISTA AMALIA', 'Anggota Bidang Humas, Publikasi, dan Media Informasi', '', '', '', 'P'),
    ('SANI NUR\\'ABSIYYAH', 'Anggota Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '', '', 'P'),
    ('ASEF MUHIDIN', 'Anggota Bidang Pengembangan Pemberdayaan Sumber Daya dan Kesejahteraan Sosial', '', '', '', 'L'),
    ('CECEP DIKDIK T', 'Anggota Bidang Usaha Ekonomi Produktif', '', '', '', 'L'),
    ('AYI SAEFUDIN', 'Anggota Bidang Usaha Ekonomi Produktif', '', '', '', 'L'),
    ('BAJURI', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '', '', 'L'),
    ('YUDA MAULANA', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '', '', 'L'),
    ('SITI NUROHMAH', 'Anggota Bidang Lingkungan Hidup dan Kepariwisataan', '', '', '', 'P'),
    ('NURIL AKBAR H', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '', '', 'L'),
    ('UJANG SAEFULOH', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '', '', 'L'),
    ('AGUNG RIKARDO', 'Anggota Bidang Kerjasama Kemitraan dengan Pemerintah PSKS dan Badan Usaha', '', '', '', 'L'),
    ('GIAN PERMANA PUTRA', 'Anggota Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '', '', 'L'),
    ('POPO SAFRUDIN', 'Anggota Bidang Advokasi, Hukum, dan Hak Asasi Manusia', '', '', '', 'L'),
    ('MISBAHUL MUNIR', 'Anggota Bidang Kerohanian dan Pembinaan Mental', '', '', '', 'L')
";
// --- END DATA BULK INSERT ---

// add anggota (Single Insert)
if(isset($_POST['add'])){
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $tgl = $_POST['tanggal_lahir']?:NULL;
    $alamat = $mysqli->real_escape_string($_POST['alamat']);
    $jk = $_POST['jenis_kelamin']?:'L';
    $no = $mysqli->real_escape_string($_POST['no_hp']);
    $keahlian = $mysqli->real_escape_string($_POST['keahlian']);
    $foto_name = '';
    if(!empty($_FILES['foto']['name'])){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = time().".".$ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../upload/anggota/'.$foto_name);
    }
    $mysqli->query("INSERT INTO anggota (nama,tanggal_lahir,alamat,jenis_kelamin,no_hp,keahlian,foto) VALUES ('$nama', ".($tgl?"'{$tgl}'":"NULL").", '$alamat', '$jk', '$no', '$keahlian', '$foto_name')");
    header('Location: anggota.php'); exit;
}

// Bulk Insert Logic
if(isset($_POST['bulk_insert_data'])){
    $mysqli->query("INSERT INTO anggota (nama, keahlian, foto, alamat, no_hp, jenis_kelamin) VALUES {$bulk_data_sql}");
    // Tambahkan notifikasi atau log di sini jika perlu
    header('Location: anggota.php?status=inserted'); exit;
}

if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    $r = $mysqli->query("SELECT foto FROM anggota WHERE id=$id");
    if($r->num_rows){
        $f = $r->fetch_assoc()['foto'];
        if($f && file_exists('../upload/anggota/'.$f)) unlink('../upload/anggota/'.$f);
    }
    $mysqli->query("DELETE FROM anggota WHERE id=$id");
    header('Location: anggota.php'); exit;
}

$res = $mysqli->query('SELECT * FROM anggota ORDER BY nama ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Anggota</title>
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
    <h2 class="text-2xl font-bold text-white">Kelola Anggota</h2>
    <a href="dashboard.php" class="bg-accent text-primary font-semibold py-2 px-4 rounded-lg hover:bg-yellow-400 transition duration-150">Kembali ke Dashboard</a>
</header>
<main class="max-w-7xl mx-auto p-6 space-y-10">

  <?php if(isset($_GET['status']) && $_GET['status'] == 'inserted'): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
      <strong class="font-bold">Berhasil!</strong>
      <span class="block sm:inline">Semua data anggota telah dimasukkan ke database.</span>
    </div>
  <?php endif; ?>

  <?php 
  $count_check = $mysqli->query("SELECT COUNT(*) as c FROM anggota WHERE keahlian='Anggota MPKT'");
  $is_inserted = $count_check->fetch_assoc()['c'] > 0;
  
  if(!$is_inserted): // Hanya tampilkan jika data belum dimasukkan
  ?>
  <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 p-4 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold mb-3">🛠️ Tambah Data Anggota Sekaligus</h3>
    <p class="mb-4">Tekan tombol di bawah untuk memasukkan 27 data anggota (MPKT & Bidang) yang telah Anda siapkan ke database secara otomatis.</p>
    <form method="post">
        <button type="submit" name="bulk_insert_data" onclick="return confirm('Yakin ingin memasukkan 27 data anggota sekaligus?')" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
            Masukkan Data Massal (27 Anggota)
        </button>
    </form>
  </div>
  <?php endif; ?>

  <section class="bg-white p-6 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Tambah Anggota Satuan</h3>
    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <input type="text" name="nama" placeholder="Nama" required class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="date" name="tanggal_lahir" placeholder="Tanggal Lahir" class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="text" name="alamat" placeholder="Alamat" class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <select name="jenis_kelamin" class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
      <input type="text" name="no_hp" placeholder="No HP" class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="text" name="keahlian" placeholder="Keahlian / Jabatan Bidang" class="p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      
      <div class="col-span-1 md:col-span-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Anggota</label>
        <input type="file" name="foto" class="w-full p-3 border border-gray-300 rounded-lg bg-white file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary">
      </div>
      
      <button type="submit" name="add" class="col-span-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition duration-150 shadow-md">Simpan Satuan</button>
    </form>
  </section>

  <section class="bg-white p-6 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Daftar Anggota</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan/Bidang</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No HP</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
        <?php $no=1; while($a = $res->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
                <?php if($a['foto'] && file_exists('../upload/anggota/'.$a['foto'])): ?>
                    <img src="../upload/anggota/<?php echo htmlspecialchars($a['foto']); ?>" alt="Foto" class="h-10 w-10 object-cover rounded-full border border-gray-300 shadow-sm">
                <?php else: ?>
                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center text-xs text-gray-600">👤</div>
                <?php endif; ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?php echo htmlspecialchars($a['nama']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600 font-medium"><?php echo htmlspecialchars($a['keahlian']) ?: 'Anggota Biasa'; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($a['no_hp']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
              <a href="anggota.php?delete=<?php echo $a['id']; ?>" onclick="return confirm('Hapus?')" class="text-red-600 hover:text-red-900">Hapus</a>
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