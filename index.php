<?php
session_start();
include "config.php";

$error = "";

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-300 via-purple-200 to-pink-100">

<div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border-t-4 border-pink-400">

    <!-- Heading -->
    <h2 class="text-3xl font-extrabold text-center text-pink-500 mb-6 tracking-wide">
        Welcome Back 💖
    </h2>

    <!-- Error Message -->
    <?php if(!empty($error)): ?>
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-center font-medium">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" class="space-y-5">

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
            name="login"
            class="w-full bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 rounded-lg transition transform hover:scale-105 shadow-md"
        >
            Login
        </button>
    </form>

    <!-- Register Link -->
    <p class="mt-6 text-center text-gray-600">
        Don't have an account?
        <a href="register.php" class="text-pink-500 hover:underline font-medium">
            Register
        </a>
    </p>

</div>

</body>
</html>
