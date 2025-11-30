<?php
session_start();
require_once '../config/database.php';
if(empty($_SESSION['admin_logged'])){ header('Location: login.php'); exit; }

$id = (int) ($_GET['id'] ?? 0);
$q = $mysqli->query("SELECT * FROM pengurus WHERE id=$id");
if(!$q->num_rows){ header('Location: pengurus.php'); exit; }
$data = $q->fetch_assoc();

if(isset($_POST['save'])){
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $jabatan = $mysqli->real_escape_string($_POST['jabatan']);
    $kontak = $mysqli->real_escape_string($_POST['kontak']);
    $periode = $mysqli->real_escape_string($_POST['periode']);
    $foto_name = $data['foto'];
    if(!empty($_FILES['foto']['name'])){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = time().".".$ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../upload/pengurus/'.$foto_name);
    }
    $mysqli->query("UPDATE pengurus SET nama='$nama', jabatan='$jabatan', kontak='$kontak', foto='$foto_name', periode='$periode' WHERE id=$id");
    header('Location: pengurus.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Pengurus</title>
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
    <h2 class="text-2xl font-bold text-white">Edit Pengurus: <?php echo htmlspecialchars($data['nama']); ?></h2>
    <a href="pengurus.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition duration-150">Kembali</a>
  </div>
</header>
<main class="container mx-auto px-4 py-8">
  <div class="bg-white p-6 rounded-xl shadow-lg">
    <form method="post" enctype="multipart/form-data" class="space-y-4">
      <label class="block text-sm font-medium text-gray-700">Nama</label>
      <input type="text" name="nama" required value="<?php echo htmlspecialchars($data['nama']); ?>" class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">
      
      <label class="block text-sm font-medium text-gray-700">Jabatan</label>
      <input type="text" name="jabatan" required value="<?php echo htmlspecialchars($data['jabatan']); ?>" class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">
      
      <label class="block text-sm font-medium text-gray-700">Kontak</label>
      <input type="text" name="kontak" value="<?php echo htmlspecialchars($data['kontak']); ?>" class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">
      
      <label class="block text-sm font-medium text-gray-700">Periode</label>
      <input type="text" name="periode" value="<?php echo htmlspecialchars($data['periode']); ?>" class="w-full p-2 border border-gray-300 rounded focus:ring-primary focus:border-primary">

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto</label>
        <?php if($data['foto'] && file_exists('../upload/pengurus/'.$data['foto'])): ?>
          <p class="mb-2">Foto saat ini: <img src="../upload/pengurus/<?php echo $data['foto']; ?>" class="h-16 w-16 object-cover rounded-full inline-block align-middle ml-2"></p>
        <?php else: ?>
          <p class="mb-2 text-red-500">Tidak ada foto saat ini.</p>
        <?php endif; ?>
        <input type="file" name="foto" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-secondary">
      </div>
      <button type="submit" name="save" class="w-full bg-primary hover:bg-secondary text-white font-bold py-2 px-4 rounded transition duration-150">Simpan Perubahan</button>
    </form>
  </div>
</main>
</body>
</html>