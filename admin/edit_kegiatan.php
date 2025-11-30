<?php
session_start();
require_once '../config/database.php';
// Cek apakah admin sudah login
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

// Dapatkan ID kegiatan dari URL
$id = (int) ($_GET['id'] ?? 0);

// Ambil data kegiatan dari database
$q = $mysqli->query("SELECT * FROM kegiatan WHERE id=$id");

// Jika ID tidak ditemukan, kembalikan ke halaman kegiatan.php
if(!$q->num_rows){ header('Location: kegiatan.php'); exit; }

$data = $q->fetch_assoc();

// ===========================================
// LOGIKA UPDATE DATA
// ===========================================
if(isset($_POST['save'])){
    $judul = $mysqli->real_escape_string($_POST['judul']);
    $des = $mysqli->real_escape_string($_POST['deskripsi']);
    $lok = $mysqli->real_escape_string($_POST['lokasi']);
    $tgl = $_POST['tanggal'] ?: NULL;
    $foto_name = $data['dokumentasi']; // Tetap gunakan foto lama secara default

    // Cek apakah ada file foto baru yang diunggah
    if(!empty($_FILES['dokumentasi']['name'])){
        $ext = pathinfo($_FILES['dokumentasi']['name'], PATHINFO_EXTENSION);
        $new_foto_name = time().".".$ext;
        
        // Hapus foto lama jika ada
        if($foto_name && file_exists('../upload/kegiatan/'.$foto_name)) {
            unlink('../upload/kegiatan/'.$foto_name);
        }
        
        // Pindahkan file foto baru
        if(move_uploaded_file($_FILES['dokumentasi']['tmp_name'], '../upload/kegiatan/'.$new_foto_name)){
            $foto_name = $new_foto_name; // Update nama foto ke yang baru
        } else {
            // Jika gagal upload, tampilkan pesan error atau hentikan proses
            // Untuk kesederhanaan, kita akan biarkan foto_name tetap yang lama jika gagal upload
            $error = "Gagal mengunggah foto baru. Periksa izin folder.";
        }
    }
    
    // Query untuk update data
    $update_query = "UPDATE kegiatan SET 
                        judul='$judul', 
                        deskripsi='$des', 
                        lokasi='$lok', 
                        tanggal=".($tgl ? "'{$tgl}'" : "NULL").", 
                        dokumentasi='$foto_name' 
                     WHERE id=$id";
                     
    $mysqli->query($update_query);
    
    // Redirect setelah sukses update
    header('Location: kegiatan.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Kegiatan</title>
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
<header class="bg-primary shadow-md">
  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-white">Edit Kegiatan</h2>
    <a href="kegiatan.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition duration-150">Kembali ke Daftar Kegiatan</a>
  </div>
</header>

<main class="container mx-auto px-4 py-8">
  <div class="bg-white p-6 rounded-xl shadow-lg">
    <h3 class="text-xl font-bold mb-4 text-gray-700">Mengedit: <?php echo htmlspecialchars($data['judul']); ?></h3>

    <?php if(!empty($error)) echo '<p class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">'.$error.'</p>'; ?>

    <form method="post" enctype="multipart/form-data" class="space-y-4">
      
      <label class="block text-sm font-medium text-gray-700">Judul Kegiatan</label>
      <input type="text" name="judul" required value="<?php echo htmlspecialchars($data['judul']); ?>" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      
      <label class="block text-sm font-medium text-gray-700">Narasi Berita/Deskripsi</label>
      <textarea name="deskripsi" required rows="6" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
      
      <label class="block text-sm font-medium text-gray-700">Lokasi Kegiatan</label>
      <input type="text" name="lokasi" value="<?php echo htmlspecialchars($data['lokasi']); ?>" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      
      <label class="block text-sm font-medium text-gray-700">Tanggal Kegiatan</label>
      <input type="date" name="tanggal" value="<?php echo htmlspecialchars($data['tanggal']); ?>" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">

      <div class="pt-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Foto Dokumentasi</label>
        <?php if($data['dokumentasi'] && file_exists('../upload/kegiatan/'.$data['dokumentasi'])): ?>
          <p class="mb-3">Foto saat ini:</p>
          <img src="../upload/kegiatan/<?php echo htmlspecialchars($data['dokumentasi']); ?>" style="max-height: 150px;" class="mb-4 rounded-lg shadow-md border">
        <?php else: ?>
          <p class="mb-3 text-red-500">Tidak ada foto dokumentasi saat ini.</p>
        <?php endif; ?>
        
        <input type="file" name="dokumentasi" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
      </div>
      
      <button type="submit" name="save" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition duration-150 shadow-md mt-6">Simpan Perubahan</button>
    </form>
  </div>
</main>
</body>
</html>