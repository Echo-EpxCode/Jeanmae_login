<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-300 via-purple-200 to-pink-100">

<div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-10 border-t-4 border-pink-400 text-center animate-fade-in">

    <!-- Welcome -->
    <h1 class="text-3xl font-extrabold text-pink-500 mb-3 tracking-wide">
        Hello, <?= htmlspecialchars($_SESSION['username']); ?>! 🌸
    </h1>

    <p class="text-gray-700 mb-6">
        We're so happy to see you! 💖 Here’s your personal dashboard where you can check your activity and manage your account.
    </p>


    <!-- Logout Button -->
    <a href="logout.php"
       class="inline-block bg-pink-400 hover:bg-pink-500 text-white font-bold py-3 px-8 rounded-lg shadow-md transition transform hover:scale-105">
        Sign Out
    </a>

</div>

</body>
</html>
