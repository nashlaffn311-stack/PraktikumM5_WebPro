<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (nama, email, password) 
    VALUES ('$nama', '$email', '$password')");

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl">

    <h2 class="text-2xl font-bold mb-4">Daftar</h2>

    <form method="POST" class="space-y-4">

        <input type="text" name="nama" class="w-full p-3 border rounded-lg" placeholder="Nama" required>
        <input type="email" name="email" class="w-full p-3 border rounded-lg" placeholder="Email" required>
        <input type="password" name="password" class="w-full p-3 border rounded-lg" placeholder="Password" required>

        <button class="w-full bg-blue-600 text-white py-3 rounded-lg">
            Daftar
        </button>
    </form>

</div>
</body>
</html>