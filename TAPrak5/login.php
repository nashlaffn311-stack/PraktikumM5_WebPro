<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["login"] = true;
        $_SESSION["nama"] = $user["nama"];
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['email'];
        $_SESSION['password'] = $password;

        header("Location: beranda.php");
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Smart Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 h-screen flex items-center justify-center p-4">

<div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row h-[500px]">
    
    <div class="hidden md:flex w-1/2 bg-blue-600 p-10 flex-col justify-center text-white">
        <h2 class="text-3xl font-bold mb-4">Welcome Back!</h2>
        <p class="opacity-90 text-sm">
            Masuk untuk mengakses layanan Smart Bus Sumedang.
        </p>
    </div>

    <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
        <h3 class="text-2xl font-bold text-gray-800 mb-1">Masuk ke Smart Bus</h3>

        <?php if ($error != ""): ?>
            <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="email" name="email" class="w-full p-3 border rounded-lg" placeholder="Email" required>
            <input type="password" name="password" class="w-full p-3 border rounded-lg" placeholder="Password" required>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs mt-4">
            Belum punya akun?
            <a href="register.php" class="text-blue-600 font-bold">Daftar</a>
        </p>
    </div>
</div>

</body>
</html>