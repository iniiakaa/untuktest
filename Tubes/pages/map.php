<?php
$base = "/Tubes";
include '../header.php';
?>

<link rel="stylesheet" href="<?= $base ?>/css/page-map.css">

<main class="page-article">
    
  <!-- INTERAKTIF MAP -->
  <section class="map-wrapper">
    <a href="#" class="map-region map-barat">
      <img src="<?= $base ?>/img/map-barat.png" alt="Priangan Barat">
      <span>Priangan Barat</span>
    </a>
    <a href="#" class="map-region map-tengah">
      <img src="<?= $base ?>/img/map-tengah.png" alt="Priangan Tengah">
      <span>Priangan Tengah</span>
    </a>
    <a href="#" class="map-region map-timur">
      <img src="<?= $base ?>/img/map-timur.png" alt="Priangan Timur">
      <span>Priangan Timur</span>
    </a>
  </section>
</main>
