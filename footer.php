<div class="alert alert-primary" role="alert">
<?php
    // Masukkan link toko Shopee kamu di sini
    $link_ig     = "https://www.instagram.com/tokobukuarieyo?bqrl=MXI4dm01bjQ4cWJsbA==";
    $link_shopee = "https://id.shp.ee/YCTRFmuz";
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sosmed-container {
            display: flex;
            align-items: center;
            gap: 15px; /* Jarak antar ikon */
        }
        .sosmed-icon {
            font-size: 32px;
            text-decoration: none;
            transition: transform 0.2s ease;
            display: inline-flex;
            align-items: center;
        }
        .sosmed-icon:hover {
            transform: scale(1.15);
        }
        .fa-instagram { color: #E1306C; }
        .fa-facebook { color: #1877F2; }
        
        /* Mengatur ukuran gambar logo Shopee agar sejajar dengan ikon lain */
        .logo-shopee {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="sosmed-container">
    <!-- Instagram -->
    <a href="<?php echo $link_ig; ?>" target="_blank" rel="noopener noreferrer" class="sosmed-icon" title="Kunjungi Instagram">
        <i class="fa-brands fa-instagram"></i>
    </a>

    <!-- Shopee (Menggunakan file gambar) -->
    <a href="<?php echo $link_shopee; ?>" target="_blank" rel="noopener noreferrer" class="sosmed-icon" title="Kunjungi Toko Shopee">
        <img src="images/shopee.png" alt="Shopee" class="logo-shopee">
    </a>
</div>



  Develop By: Kelompok 7 Pemrograman Web-1 
  <dl>
        <dt>Ruang Literasi Paud</dt>
        <dd>Book store </dd>
    </dl>
    <address>
        <strong>Jl. Tirta Kencana 2, RT01/RW03 Kec Sukmajaya Kel Tirtajaya Kota Depok Jawa Barat</strong>
        <br/>
        <span>+62 811-1090-203</span>
      </address>
</div>
</body>
</html> 