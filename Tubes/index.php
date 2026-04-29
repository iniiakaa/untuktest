<?php
$search = "";
if (isset($_GET['q'])) {
  $search = htmlspecialchars($_GET['q']);
}
?>

<?php include 'header.php'; ?>

<main class="dashboard">
<link rel="stylesheet" href="style.css">

  <!-- CAROUSEL -->
  <section class="carousel">
    <div class="carousel-track">

      <figure class="carousel-item slide-1">
        <a href="#GunungGede" class="carousel-link"></a>
        <figcaption>
          <h1 class="text-wrapper-5">Gunung Gede</h1>
          <p class="text-wrapper-6">Kabupaten Cianjur</p>
        </figcaption>
      </figure>

      <figure class="carousel-item slide-2">
        <a href="#SituGunung" class="carousel-link"></a>
        <figcaption>
          <h1 class="text-wrapper-5">Situ Gunung</h1>
          <p class="text-wrapper-6">Kabupaten Sukabumi</p>
        </figcaption>
      </figure>

      <figure class="carousel-item slide-3">
        <a href="#PalabuhanRatu" class="carousel-link"></a>
        <figcaption>
          <h1 class="text-wrapper-5">Palabuhan Ratu</h1>
          <p class="text-wrapper-6">Kabupaten Sukabumi</p>
        </figcaption>
      </figure>

    </div>
  </section>

  <!-- ARTIKEL -->
  <section class="lokasi-intro">
    <h2 class="lokasi-intro-title">Apa itu Priangan?</h2>
    <p class="lokasi-intro-text">
      Priangan adalah wilayah di Jawa Barat yang terbagi menjadi tiga bagian utama, yaitu Priangan Barat, Priangan Tengah, dan Priangan Timur.
    </p>
    <p class="lokasi-intro-text">
      Priangan Barat meliputi daerah-daerah seperti Cianjur, Sukabumi, dan Bogor bagian selatan. Wilayah ini dikenal dengan pegunungan dan perkebunan teh yang subur.
    </p>
    <p class="lokasi-intro-text">
      Priangan Tengah mencakup daerah seperti Bandung, Garut, dan Sumedang. Kawasan ini menjadi pusat kegiatan ekonomi, pendidikan, dan budaya Sunda.
    </p>
    <p class="lokasi-intro-text">
      Priangan Timur meliputi daerah seperti Tasikmalaya, Ciamis, dan Pangandaran. Wilayah ini terkenal dengan pantai, pertanian, dan kerajinan lokal.
    </p>
    <p class="lokasi-intro-text">
      Secara umum, Priangan memiliki kekayaan budaya Sunda, kuliner khas, dan keindahan alam yang beragam dari barat ke timur.
    </p>
  </section>

  <!-- KARTU -->
  <div class="lokasi-list">
    <div class="lokasi-card">
      <img class="thumbnail" src="img/1.png" alt="Priangan Barat" />
      <div class="lokasi-content">
        <h3 class="lokasi-title">Priangan Barat</h3>
        <p class="lokasi-subtitle">Sunda Bagian Barat</p>
      </div>
    </div>

    <div class="lokasi-card">
      <img class="thumbnail" src="img/2.png" alt="Priangan Tengah" />
      <div class="lokasi-content">
        <h3 class="lokasi-title">Priangan Tengah</h3>
        <p class="lokasi-subtitle">Sunda Bagian Tengah</p>
      </div>
    </div>

    <div class="lokasi-card">
      <img class="thumbnail" src="img/3.png" alt="Priangan Timur" />
      <div class="lokasi-content">
        <h3 class="lokasi-title">Priangan Timur</h3>
        <p class="lokasi-subtitle">Sunda Bagian Timur</p>
      </div>
    </div>
  </div>

</main>

<?php include 'footer.php'; ?>

<script>
const track = document.querySelector('.carousel-track');
const slides = document.querySelectorAll('.carousel-item');

let index = 0;
let interval = null;

// fungsi pindah slide
function showSlide(i) {
    index = i;
    if(index < 0) index = slides.length - 1;
    if(index >= slides.length) index = 0;
    track.style.transform = `translateX(-${index * 100}%)`;
}

// mulai otomatis scroll
function startCarousel() {
    interval = setInterval(() => showSlide(index + 1), 3000);
}

// pause on hover
track.parentElement.addEventListener('mouseenter', () => clearInterval(interval));
track.parentElement.addEventListener('mouseleave', () => startCarousel());

// mulai carousel
startCarousel();
</script>