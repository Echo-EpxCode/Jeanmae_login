<?php
include "config.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists!";
    } else {
        mysqli_query($conn, "INSERT INTO users(username,email,password) VALUES('$username','$email','$password')");
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-300 via-purple-200 to-pink-100">

<div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border-t-4 border-pink-400">

    <!-- Heading -->
    <h2 class="text-3xl font-extrabold text-center text-pink-500 mb-6 tracking-wide">
        Create Account 💖
    </h2>

    <!-- Error Message -->
    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-center font-medium">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if (!empty($success)): ?>
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4 text-center font-medium">
            <?= $success; ?>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" class="space-y-5">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
            class="w-full px-4 py-3 border border-pink-200 rounded-lg bg-pink-50 text-gray-800 focus:outline-none focus:ring-2 focus:ring-pink-400 transition"
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
            class="w-full px-4 py-3 border border-pink-200 rounded-lg bg-pink-50 text-gray-800 focus:outline-none focus:ring-2 focus:ring-pink-400 transition"
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
            class="w-full px-4 py-3 border border-pink-200 rounded-lg bg-pink-50 text-gray-800 focus:outline-none focus:ring-2 focus:ring-pink-400 transition"
        >

        <button
            type="submit"
            name="register"
            class="w-full bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 rounded-lg transition transform hover:scale-105 shadow-md"
        >
            Register
        </button>
    </form>

    <!-- Login Link -->
    <p class="mt-6 text-center text-gray-600">
        Already have an account?
        <a href="index.php" class="text-pink-500 hover:underline font-medium">
            Login
        </a>
    </p>

</div>

</body>
</html>
