<?php
session_start();
require_once 'config.php';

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
    <title>Tailor Login - TailorMitra</title>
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
        .input-custom {
            border-radius: 1.5rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            width: 100%;
            transition: all 0.2s;
        }
        .input-custom:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        .btn-gradient {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 2rem;
            padding: 0.75rem;
            font-weight: 600;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-gradient:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md glass-card p-6 md:p-8">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full text-indigo-700 mb-3">
                <i class="fas fa-user-tailor text-3xl"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-800">Tailor Login</h1>
            <p class="text-gray-500 text-sm mt-1">Enter your name or phone number</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded-xl mb-4 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                <span>Invalid username or PIN. Please try again.</span>
            </div>
        <?php endif; ?>

        <form action="tailor_auth.php" method="POST" class="space-y-4">
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="username" class="input-custom pl-10" placeholder="Name or Phone Number" required>
            </div>
            <div class="relative">
                <i class="fas fa-key absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="password" name="pin" class="input-custom pl-10" placeholder="4-digit PIN" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" required>
            </div>
            <button type="submit" class="btn-gradient w-full text-white flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="register_tailor.php" class="text-indigo-600 hover:text-indigo-800 text-sm">New Tailor? Register here</a>
        </div>
        <div class="text-center mt-4">
            <a href="index.php" class="text-indigo-600 hover:text-indigo-800 text-sm">← Back to Home</a>
        </div>
    </div>
</body>
</html>