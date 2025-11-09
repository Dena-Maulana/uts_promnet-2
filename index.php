<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggrek Showroom</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<header class="navbar">
    
</header>

<section class="hero">
    <h1>Welcome To Anggrek Showroom</h1>
    <h3>Wujudkan Motor Keren mu bersama Anggrek Showroom</h3>

    <div class="filter-container">
        <button class="filter-btn active" data-filter="all">Tampilkan Semua</button>
        <button class="filter-btn" data-filter="Yamaha">Yamaha</button>
        <button class="filter-btn" data-filter="Honda">Honda</button>
    </div>
</section>

<section class="product-section">
<?php 
$products = [
    ["uts_promnet img/Honda beat 2024.jpeg","Honda Beat 2024",160000,"Honda"],
    ["uts_promnet img/Honda sonic 150r.jpeg","Honda Sonic 150R",120000,"Honda"],
    ["uts_promnet img/Yamaha aerox.jpeg","Yamaha Aerox",230000,"Yamaha"],
    ["uts_promnet img/Yamaha Mio.jpeg","Yamaha Mio",240000,"Yamaha"],
    ["uts_promnet img/Yamaha xsr155.jpeg","Yamaha XSR155",130000,"Yamaha"],
    ["uts_promnet img/Honda beat.jpeg","Honda Beat",130000,"Honda"],
];


foreach($products as $p): ?>
<div class="card card-item" data-category="<?= $p[3] ?>">
    <img src="<?= $p[0] ?>" alt="" class="product-img">
    <h4><?= $p[1] ?></h4>
    <p><?= $p[3] ?></p>
    <p class="price">Rp <?= number_format($p[2],0,",",".") ?></p>
    <button class="add-cart">Tambah ke Keranjang</button>
</div>
<?php endforeach; ?>
</section>

<section class="cart-section">
    <h2>Keranjang Belanja</h2>
    <table class="cart-table">
        <tbody id="cart-body"></tbody>
    </table>
    <h3 id="cart-total">Total: Rp 0</h3>
</section>

<footer class="footer">
    &copy; Auto Part | UTS Pemrograman Internet
</footer>

<script src="script.js"></script>

</body>
</html>