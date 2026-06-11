<?php
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/lib/Auth.php';

// Redirect to dashboard if already logged in
if (!empty($_SESSION['user'])) {
    header("Location: public/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="google" content="notranslate">
  <title>CUET Apps</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      overflow: hidden;
      position: relative;
      color: white;
    }

    .bokeh-background {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 0;
    }

    .bokeh {
      position: absolute;
      width: 180px;
      height: 180px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 50%;
      filter: blur(60px);
      animation: float 30s infinite ease-in-out alternate;
      mix-blend-mode: screen;
    }

    .b1 { background: rgba(255, 100, 150, 0.15); top: 10%; left: 20%; animation-delay: 2s; animation-duration: 28s; }
    .b2 { background: rgba(100, 255, 200, 0.15); top: 40%; left: 70%; animation-delay: 4s; animation-duration: 31s; }
    .b3 { background: rgba(150, 150, 255, 0.15); top: 60%; left: 30%; animation-delay: 6s; animation-duration: 34s; }
    .b4 { background: rgba(255, 255, 150, 0.15); top: 25%; left: 50%; animation-delay: 8s; animation-duration: 37s; }
    .b5 { background: rgba(255, 150, 255, 0.15); top: 80%; left: 10%; animation-delay: 10s; animation-duration: 40s; }
    .b6 { background: rgba(150, 255, 255, 0.15); top: 15%; left: 85%; animation-delay: 12s; animation-duration: 43s; }
    .b7 { background: rgba(255, 180, 180, 0.15); top: 50%; left: 60%; animation-delay: 14s; animation-duration: 46s; }

    @keyframes float {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(60px, -60px) scale(1.2); }
      100% { transform: translate(-60px, 60px) scale(1); }
    }

    .login-card {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 50px 40px;
      border-radius: 25px;
      width: 340px;
      text-align: center;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease;
    }

    .login-card:hover {
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
    }

    .login-card h2 {
      margin-bottom: 25px;
      font-weight: 600;
      font-size: 24px;
      color: #ffffff;
    }

    .clay-btn {
      background: #B00;
      border-radius: 15px;
      box-shadow:
        8px 8px 16px rgba(0, 0, 0, 0.2),
        inset -8px -8px 12px rgba(0, 0, 0, 0.2),
        inset 8px 8px 12px rgba(255, 255, 255, 0.4);
      padding: 14px 24px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      color: white;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background 0.3s ease, transform 0.2s;
      border: none;
      width: 100%;
    }

    .clay-btn:hover {
      background: #b10000;
    }

    .clay-btn:active {
      animation: bounce 0.3s;
    }

    @keyframes bounce {
      0% { transform: scale(1); }
      25% { transform: scale(0.95); }
      50% { transform: scale(1.1); }
      75% { transform: scale(0.98); }
      100% { transform: scale(1); }
    }

    .music-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      z-index: 10;
      background: rgba(255, 255, 255, 0.2);
      border: none;
      border-radius: 50%;
      padding: 10px;
      cursor: pointer;
      backdrop-filter: blur(10px);
      transition: background 0.3s;
    }

    .music-toggle:hover {
      background: rgba(255, 255, 255, 0.4);
    }

    .music-toggle svg {
      width: 24px;
      height: 24px;
      stroke: white;
    }
  </style>
</head>
<body>

  <div class="bokeh-background">
    <div class="bokeh b1"></div>
    <div class="bokeh b2"></div>
    <div class="bokeh b3"></div>
    <div class="bokeh b4"></div>
    <div class="bokeh b5"></div>
    <div class="bokeh b6"></div>
    <div class="bokeh b7"></div>
  </div>

  <div class="login-card">
  <img src="public/images/cuet_logo.png" alt="Image Description" width="160" height="200">
    <h2>CUET Apps</h2>
    <button class="clay-btn" onclick="window.location.href='<?="public/login.php" ?>'">
      <i class="fab fa-google fa-lg" style="color: white;"></i>
      <strong>Verify CUET Identity</strong>
    </button>
  </div>

  
</body>
</html>

