<?php require_once __DIR__ . '/../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>darikopi - #mulaidarisini</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/admin/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #80a18aff 0%, #2D5F3F 50%, #9FBF95 100%); box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php" style="font-weight: 700; font-size: 1.4rem; letter-spacing: 1.5px;">
      <img src="/admin/assets/img/logo.jpg" alt="0xsociety.id" class="logo me-2" style="border-radius: 50%; border: 3px solid #C8E6C9; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
      <span style="color: #C8E6C9; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">darikopi</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item">
          <a class="nav-link <?= ($_GET['page'] ?? 'home') == 'home' ? 'active' : '' ?>" 
             href="index.php?page=home" 
             style="font-weight: 500; transition: all 0.3s; padding: 0.5rem 1.2rem;">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($_GET['page'] ?? '') == 'about' ? 'active' : '' ?>" 
             href="index.php?page=about"
             style="font-weight: 500; transition: all 0.3s; padding: 0.5rem 1.2rem;">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($_GET['page'] ?? '') == 'menu' ? 'active' : '' ?>" 
             href="index.php?page=menu"
             style="font-weight: 500; transition: all 0.3s; padding: 0.5rem 1.2rem;">Menu</a>
        </li>
      
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

