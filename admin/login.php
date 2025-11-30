<?php
session_start();
require_once '../config/database.php';

if(isset($_POST['login'])){
    $username = $mysqli->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $q = $mysqli->query("SELECT * FROM admins WHERE username='$username' LIMIT 1");
    if($q->num_rows){
        $admin = $q->fetch_assoc();
        // password stored as MD5 in database.sql sample; in production use password_hash()
        if(md5($password) === $admin['password']){
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: dashboard.php');
            exit;
        }
    }
    $error = 'Username atau password salah';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Admin Login</title>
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
<body class="bg-gray-200 min-h-screen flex items-center justify-center">

<a href="../index.php" class="absolute top-6 right-6 bg-white hover:bg-gray-100 text-primary font-semibold py-2 px-4 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
  </svg>
  <span>Kembali ke Beranda</span>
</a>

<div class="w-full max-w-md">
  <div class="bg-white p-8 rounded-xl shadow-2xl">
    <h2 class="text-3xl font-bold mb-6 text-center text-primary">Login Admin</h2>
    <?php if(!empty($error)): ?>
      <p class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <?php echo htmlspecialchars($error); ?>
      </p>
    <?php endif; ?>
    <form method="post" class="space-y-4">
      <input type="text" name="username" placeholder="Username" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <input type="password" name="password" placeholder="Password" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
      <button type="submit" name="login" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 px-4 rounded-lg transition duration-150 shadow-md">Masuk</button>
    </form>
  </div>
</div>
</body>
</html>