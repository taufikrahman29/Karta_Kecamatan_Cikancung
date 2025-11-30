<?php
session_start();
require_once '../config/database.php';
// Pastikan hanya admin yang login yang bisa mengakses halaman ini
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

if(isset($_POST['add'])){
    $judul = $mysqli->real_escape_string($_POST['judul']);
    $des = $mysqli->real_escape_string($_POST['deskripsi']);
    $lok = $mysqli->real_escape_string($_POST['lokasi']);
    $tgl = $_POST['tanggal']?:NULL;
    $foto_name = '';
    
    // Proses upload foto
    if(!empty($_FILES['dokumentasi']['name'])){
        $ext = pathinfo($_FILES['dokumentasi']['name'], PATHINFO_EXTENSION);
        $foto_name = time().".".$ext;
        // Pastikan folder '../upload/kegiatan/' ada
        move_uploaded_file($_FILES['dokumentasi']['tmp_name'], '../upload/kegiatan/'.$foto_name);
    }
    
    $mysqli->query("INSERT INTO kegiatan (judul,deskripsi,lokasi,tanggal,dokumentasi) VALUES ('$judul','$des','$lok', ".($tgl?"'{$tgl}'":"NULL").", '$foto_name')");
    header('Location: kegiatan.php'); exit;
}

if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    // Hapus file foto terkait sebelum menghapus data
    $r = $mysqli->query("SELECT dokumentasi FROM kegiatan WHERE id=$id");
    if($r->num_rows){
        $f = $r->fetch_assoc()['dokumentasi'];
        if($f && file_exists('../upload/kegiatan/'.$f)) unlink('../upload/kegiatan/'.$f);
    }
    $mysqli->query("DELETE FROM kegiatan WHERE id=$id");
    header('Location: kegiatan.php'); exit;
}

$res = $mysqli->query('SELECT * FROM kegiatan ORDER BY tanggal DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola Kegiatan - Admin</title>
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
    <h2 class="text-2xl font-bold text-white">Kelola Kegiatan</h2>
    <a href="dashboard.php" class="bg-accent text-primary font-semibold py-2 px-4 rounded-lg hover:bg-yellow-400 transition duration-150">Kembali ke Dashboard</a>
</header>

<main class="max-w-6xl mx-auto p-6 space-y-10">
    <section class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Tambah Kegiatan Baru</h3>
        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="judul" placeholder="Judul Kegiatan" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            <textarea name="deskripsi" placeholder="Narasi Berita/Deskripsi Kegiatan" required rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
            <input type="text" name="lokasi" placeholder="Lokasi Kegiatan" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            <label class="block text-sm font-medium text-gray-700 pt-2">Tanggal Kegiatan:</label>
            <input type="date" name="tanggal" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            <label class="block text-sm font-medium text-gray-700 pt-2">Dokumentasi (Foto):</label>
            <input type="file" name="dokumentasi" class="w-full p-3 border border-gray-300 rounded-lg bg-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
            
            <button type="submit" name="add" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 rounded-lg transition duration-150 shadow-md mt-4">Simpan Kegiatan</button>
        </form>
    </section>

    <section class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Daftar Kegiatan</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                <?php $no=1; while($k = $res->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $no++; ?></td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($k['dokumentasi'] && file_exists('../upload/kegiatan/'.$k['dokumentasi'])): ?>
                                <img src="../upload/kegiatan/<?php echo htmlspecialchars($k['dokumentasi']); ?>" alt="Dokumentasi" class="h-10 w-10 object-cover rounded-md border border-gray-300 shadow-sm">
                            <?php else: ?>
                                <span class="text-xs text-gray-400">No Foto</span>
                            <?php endif; ?>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($k['judul']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $k['tanggal']; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($k['lokasi']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="edit_kegiatan.php?id=<?php echo $k['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <a href="kegiatan.php?delete=<?php echo $k['id']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600 hover:text-red-900">Hapus</a>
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