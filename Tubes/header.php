<?php $base = "/Tubes"; ?>
<header class="navbar">
  <div class="nav-left">
    <a href="<?= $base ?>/index.php">
      <img class="PWI" src="<?= $base ?>/img/pwi-1-1.png" alt="Logo Peta Priangan">
    </a>
  </div>

  <div class="nav-center">
    <form action="<?= $base ?>/pages/destination.php" method="GET" class="navbar-search">
      <input type="search" name="q" placeholder="Cari destinasi di Priangan..."
             value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
    </form>
  </div>

  <div class="nav-right">
    <nav>
      <ul class="nav-list">
        <li><a href="<?= $base ?>/pages/destination.php">Destination</a></li>
        <li><a href="<?= $base ?>/pages/map.php">Peta Priangan</a></li>
        <li><a href="<?= $base ?>/pages/event.php">Event & Budaya</a></li>
        <li><a href="<?= $base ?>/pages/culinary.php">Kuliner</a></li>
        <li>
          <a href="<?= $base ?>/login.php">
            <img class="profile-icon" src="<?= $base ?>/img/desain-tanpa-judul-1.png" alt="Profil">
          </a>
        </li>
      </ul>
    </nav>
  </div>

  <!-- INLINE CSS -->
  <style>
    :root {
      --navbar-height: 85px;
      --nav-left-width: 222px;
      --nav-right-width: 400px;
      --search-width: 320px;
      --search-max-width: 90%;
      --search-height: 36px;
    }

    body, html {
      margin: 0; padding: 0; box-sizing: border-box; font-family: "Nunito", sans-serif;
    }

    .navbar {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: var(--navbar-height);
      display: flex; justify-content: space-between; align-items: center;
      padding: 0 20px;
      background: #004bad;
      z-index: 999;
    }

    .nav-left {
      width: var(--nav-left-width); display: flex; align-items: center;
    }

    .nav-left .PWI {
      width: 100%; max-width: 222px; transition: transform .4s ease;
    }

    .nav-left .PWI:hover { transform: scale(1.05); }

    .nav-center {
      flex: 1; display: flex; justify-content: center;
    }

    .navbar-search {
      width: var(--search-width); max-width: var(--search-max-width); height: var(--search-height);
    }

    .navbar-search input {
      width: 100%; height: 100%;
      border-radius: 19px; border: none; padding: 0 15px;
      font-size: 14px; text-align: center; caret-color: #999;
    }

    .nav-right {
      width: var(--nav-right-width); display: flex; justify-content: flex-end;
      align-items: center; gap: 10px;
    }

    .nav-list {
      display: flex; gap: 10px; list-style: none; margin: 0; padding: 0;
    }

    .nav-list a {
      min-width: 112px; height: 32px; display: flex;
      align-items: center; justify-content: center;
      font-size: 14px; font-weight: 700; color: #fff;
      border-radius: 6px; position: relative; overflow: hidden;
      transition: transform .3s ease, color .3s ease;
      text-decoration: none;
    }

    .nav-list a::after {
      content: ""; position: absolute; inset: 0;
      background: #004bad89; border-radius: 6px;
      transform: scaleX(0); transform-origin: left;
      transition: transform .3s ease; z-index: -1;
    }

    .nav-list a:hover { transform: translateY(-2px) scale(1.02); }
    .nav-list a:hover::after { transform: scaleX(1); }
    .nav-list a.active { background: #004bad27; }

    .profile-icon {
      width: 43px; height: 40px; border-radius: 50%;
      object-fit: cover; object-position: bottom;
      transition: transform .25s ease;
    }
    .profile-icon:hover { transform: scale(1.1); }

    /* padding-top supaya navbar fixed */
    main { padding-top: var(--navbar-height); }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar { flex-wrap: wrap; height: auto; }
      .nav-center { order: 2; width: 100%; margin: 8px 0; }
      .navbar-search { width: 90%; }
      .nav-right { order: 3; width: 100%; justify-content: center; margin-bottom: 8px; }
      .nav-left { width: auto; }
    }
    @media (max-width: 480px) {
      .nav-list a { min-width: 80px; font-size: 12px; }
      .profile-icon { width: 36px; height: 36px; }
    }
  </style>
</header>
