<?php
session_start();
require_once '../config/database.php';
if(empty($_SESSION['admin_logged'])){
    header('Location: login.php'); exit;
}

// counts
$c1 = $mysqli->query('SELECT COUNT(*) as c FROM pengurus')->fetch_assoc()['c'];
$c2 = $mysqli->query('SELECT COUNT(*) as c FROM anggota')->fetch_assoc()['c'];
$c3 = $mysqli->query('SELECT COUNT(*) as c FROM kegiatan')->fetch_assoc()['c'];
$c4 = $mysqli->query('SELECT COUNT(*) as c FROM pengumuman')->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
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
    <h2 class="text-2xl font-bold text-white">Dashboard Admin</h2>
    <div class="text-white">
      <span class="mr-4">Halo, **<?php echo htmlspecialchars($_SESSION['admin_name']); ?>**</span>
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded transition duration-150">Logout</a>
    </div>
  </div>
</header>

<main class="container mx-auto px-4 py-8">
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
      <p class="text-lg text-gray-500">Pengurus</p>
      <strong class="text-4xl font-extrabold text-blue-800"><?php echo $c1; ?></strong>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
      <p class="text-lg text-gray-500">Anggota</p>
      <strong class="text-4xl font-extrabold text-green-800"><?php echo $c2; ?></strong>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
      <p class="text-lg text-gray-500">Kegiatan</p>
      <strong class="text-4xl font-extrabold text-yellow-800"><?php echo $c3; ?></strong>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-purple-500">
      <p class="text-lg text-gray-500">Pengumuman</p>
      <strong class="text-4xl font-extrabold text-purple-800"><?php echo $c4; ?></strong>
    </div>
  </section>

  <section class="bg-white p-8 rounded-xl shadow-lg">
    <h3 class="text-2xl font-semibold mb-4 border-b pb-2 text-gray-700">Menu Cepat</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <a href="pengurus.php" class="block text-center p-4 bg-primary text-white rounded-lg shadow-md hover:bg-secondary transition duration-150">Kelola Pengurus</a>
      <a href="anggota.php" class="block text-center p-4 bg-primary text-white rounded-lg shadow-md hover:bg-secondary transition duration-150">Kelola Anggota</a>
      <a href="kegiatan.php" class="block text-center p-4 bg-primary text-white rounded-lg shadow-md hover:bg-secondary transition duration-150">Kelola Kegiatan</a>
      <a href="pengumuman.php" class="block text-center p-4 bg-primary text-white rounded-lg shadow-md hover:bg-secondary transition duration-150">Kelola Pengumuman</a>
    </div>
  </section>
</main>
</body>
</html>