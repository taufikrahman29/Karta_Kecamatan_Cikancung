<?php
session_start();
require_once '../config/database.php';
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

if(isset($_POST['add'])){
    $judul = $mysqli->real_escape_string($_POST['judul']);
    $isi = $mysqli->real_escape_string($_POST['isi']);
    $tgl = $_POST['tanggal']?:date('Y-m-d');
    $mysqli->query("INSERT INTO pengumuman (judul,isi,tanggal) VALUES ('$judul','$isi','$tgl')");
    header('Location: pengumuman.php'); exit;
}

if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    $mysqli->query("DELETE FROM pengumuman WHERE id=$id");
    header('Location: pengumuman.php'); exit;
}

$res = $mysqli->query('SELECT * FROM pengumuman ORDER BY tanggal DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Pengumuman</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#004aad',
          secondary: '#0066d6',
        }
      }
    }
  }
</script>
</head>
<body class="bg-gray-100">
<header class="bg-primary shadow-md">
  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white">Kelola Pengumuman</h2>
    <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition duration-150">Kembali ke Dashboard</a>
  </div>
</header>
<main class="container mx-auto px-4 py-8">
  
  <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
    <h3 class="text-xl font-semibold mb-4 text-gray-700">Buat Pengumuman Baru</h3>
    <form method="post" class="space-y-4">
      <input type="text" name="judul" placeholder="Judul Pengumuman" required class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">
      <textarea name="isi" placeholder="Isi pengumuman" required rows="5" class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary"></textarea>
      <div class="flex items-center space-x-4">
        <label for="tanggal" class="text-sm font-medium text-gray-700">Tanggal:</label>
        <input type="date" id="tanggal" name="tanggal" class="p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">
      </div>
      <button type="submit" name="add" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded transition duration-150">Simpan Pengumuman</button>
    </form>
  </div>

  <div class="bg-white p-6 rounded-xl shadow-lg">
    <h3 class="text-xl font-semibold mb-4 text-gray-700">Daftar Pengumuman</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
        <?php $no=1; while($p = $res->fetch_assoc()): ?>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap"><?php echo $no++; ?></td>
            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?php echo htmlspecialchars($p['judul']); ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $p['tanggal']; ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
              <a href="pengumuman.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Hapus pengumuman ini?')" class="text-red-600 hover:text-red-900">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>