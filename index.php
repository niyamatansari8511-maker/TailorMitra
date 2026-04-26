<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}
if (isset($_SESSION['tailor_id'])) {
    header("Location: tailor_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TailorMitra – Choose Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
            font-family: 'Inter', system-ui, sans-serif;
        }
        .glass-card {
            backdrop-filter: blur(2px);
            background: rgba(255, 255, 255, 0.96);
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
        }
        .choice-btn {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 2rem;
            padding: 1rem;
            font-weight: 600;
            transition: transform 0.15s, box-shadow 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        .choice-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md glass-card p-6 md:p-8 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-100 rounded-full text-indigo-700 mb-4">
            <i class="fas fa-cut text-4xl"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-800">Tailor<span class="text-indigo-600">Mitra</span></h1>
        <p class="text-gray-500 mt-2 mb-6">Select your login type</p>

        <div class="space-y-4">
            <a href="admin_login.php" class="choice-btn w-full text-white">
                <i class="fas fa-user-shield text-xl"></i> Admin Login
            </a>
            <a href="tailor_login.php" class="choice-btn w-full text-white">
                <i class="fas fa-user-tailor text-xl"></i> Tailor Login
            </a>
        </div>

        <div class="text-center text-xs text-gray-400 mt-8">
            <i class="fas fa-shield-alt"></i> Secure garment management system
        </div>
    </div>
</body>
</html>