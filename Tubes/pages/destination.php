<?php
$base = "/Tubes"; 
include '../config.php';
include '../header.php';

// ambil data destinasi
$result = $conn->query("SELECT * FROM destinations ORDER BY name ASC");
?>

<link rel="stylesheet" href="destination.css">

<main class="page-destination">
    <div class="container">
        <div class="card-wrapper">
            <div class="destinations-grid">
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="card">
                            <div class="rectangle">
                                <img src="<?= $base ?>/uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
                            </div>
                            <div class="text-wrapper"><?= $row['name'] ?></div>
                            <div class="text-wrapper-2"><?= $row['wilayah'] ?></div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty">Destinasi tidak ditemukan</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
