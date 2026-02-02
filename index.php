<?php
include 'db_admin.php';
include 'weather_data.php';
session_start();

// proteksi halaman (opsional tapi disarankan)
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// ambil data cuaca terbaru
$query = mysqli_query($conn, "
    SELECT * FROM cuaca
    ORDER BY updated_at DESC
    LIMIT 1
");

$data_cuaca = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Aria is a business focused HTML landing page template built with Bootstrap to help you create lead generation websites for companies and their services.">
    <meta name="author" content="Inovatik">

    <!-- OG Meta Tags to improve the way the post looks when you share the page on LinkedIn, Facebook, Google+ -->
	<meta property="og:site_name" content="" /> <!-- website name -->
	<meta property="og:site" content="" /> <!-- website link -->
	<meta property="og:title" content=""/> <!-- title shown in the actual shared post -->
	<meta property="og:description" content="" /> <!-- description shown in the actual shared post -->
	<meta property="og:image" content="" /> <!-- image link, make sure it's jpg -->
	<meta property="og:url" content="" /> <!-- where do you want your post to link to -->
	<meta property="og:type" content="article" />

    <!-- Website Title -->
    <title>Wana Wisata Pijar Park</title>
    
    <!-- Styles -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:500,700&display=swap&subset=latin-ext" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600&display=swap&subset=latin-ext" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/fontawesome-all.css" rel="stylesheet">
    <link href="css/swiper.css" rel="stylesheet">
	 <link href="css/magnific-popup.css" rel="stylesheet">
	 <link href="css/styles.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikon Tumbuhan</title>
    <script src="https://kit.fontawesome.com/YOUR-FONT-AWESOME-KIT.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js">
    <style>
    .cards-2 {
       padding-top: 6.625rem;	
       padding-bottom: 1.25rem;	
       background-color: #fbfbfb;
       background-size: cover; /* Agar gambar menutupi seluruh background */
       background-position: center; /* Posisikan di tengah */
       background-repeat: no-repeat; /* Hindari pengulangan gambar */
       padding: 50px 0; /* Tambahkan padding agar tidak terlalu mepet */
    }
    
    .about, .contact {
        padding-top: 20px;
        padding-bottom: 20px;
    }
    /* Untuk layar besar (PC/Laptop) */
    @media (min-width: 1024px) {
        body {
            background-color: lightblue;
        }
    }

    /* Untuk layar tablet */
    @media (max-width: 1023px) and (min-width: 768px) {
        body {
            background-color: lightgreen;
        }
    }

    /* Untuk layar HP */
    @media (max-width: 767px) {
        body {
            background-color: lightcoral;
        }
    }
    </script>
    </style>
	
	<!-- Favicon  -->
    <link rel="icon" href="img/logo1.png">
    <body data-spy="scroll" data-target=".fixed-top">
</head>  
    <!-- Preloader -->
	<div class="spinner-wrapper">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>
    <!-- end of preloader -->
    

    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-dark navbar-custom fixed-top">
        <!-- Text Logo - Use this if you don't have a graphic logo -->
        <!-- <a class="navbar-brand logo-text page-scroll" href="index.php">Aria</a> -->
        
        <!-- Mobile Menu Toggle Button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-awesome fas fa-bars"></span>
            <span class="navbar-toggler-awesome fas fa-times"></span>
        </button>
        <!-- end of mobile menu toggle button -->

        <div class="collapse navbar-collapse" id="navbarsExampleDefault">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link page-scroll" href="#header">HOME <span class="sr-only"></span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link page-scroll" href="#about_us">ABOUT US</a>
                </li>

                <!-- Dropdown Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#services" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">SERVICES</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="#resort"><span class="item-text">RESORT</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#jeep"><span class="item-text">JEEP ADVENTURE</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#waterpark"><span class="item-text">WATER PARK</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#berpijar"><span class="item-text">COFFEE, CAFE & RESTO</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#outbound"><span class="item-text">OUTBOUND</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#spotfoto"><span class="item-text">SPOT FOTO</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#playground"><span class="item-text">PLAYGROUND</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#gathering"><span class="item-text">GATHERING</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#berkuda"><span class="item-text">BERKUDA</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#atv"><span class="item-text">ATV and MINI TRAIL</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="#camp"><span class="item-text">CAMPING</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                    </div>
                </li>
                <!-- end of dropdown menu -->

                <li class="nav-item">
                    <a class="nav-link page-scroll" href="#souvenir">SOUVENIR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link page-scroll" href="#events">EVENTS</a>
                </li>

                <!-- Dropdown Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">ABOUT</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="#weather"><span class="item-text">WEATHER</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="terms-conditions.php"><span class="item-text">TERMS CONDITIONS</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="privacy-policy.php"><span class="item-text">PRIVACY POLICY</span></a>
                    </div>
                </li>
                <!-- end of dropdown menu -->

                <li class="nav-item">
                    <a class="nav-link page-scroll" href="#contact">CONTACT</a>
                </li>
            </ul>
            <span class="nav-item social-icons">
                <span class="fa-stack">
                    <a href="https://www.facebook.com/wanawisatapijarpark">
                        <span class="hexagon"></span>
                        <i class="fab fa-facebook-f fa-stack-1x"></i>
                    </a>
                </span>
                <span class="fa-stack">
                    <a href="https://www.instagram.com/pijarpark?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
                        <span class="hexagon"></span>
                        <i class="fab fa-instagram fa-stack-1x"></i>
                    </a>
                </span>
            </span>
        </div>
    </nav> <!-- end of navbar -->
    <!-- end of navbar -->


    <!-- Header -->
    <header id="header" class="header">
        <div class="header-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-container">
                            <h1>PIJAR <span id="js-rotating">FEST, RESORT, WATERPARK, JEEP ADVENTURE, OUTBOUND, CAMPING, CAFE & RESTO, PLAYGROUND, SPOT FOTO, GATHERING, HORSEBACK RIDING, ATV and MINI TRAIL</span></h1>
                            <p class="p-heading p-large">Wana Wisata Pijar Park Hutan Pinus adalah destinasi rekreasi di tengah hutan pinus dengan berbagai wahana seperti camping, hiking, outbound, flying fox, dan ATV. Dilengkapi fasilitas seperti mushola, toilet, area parkir, dan kafe, tempat ini menawarkan pengalaman alam yang nyaman dan seru, termasuk hiburan live akustik untuk melengkapi suasana.</p>
                            <a class="btn-solid-lg page-scroll" href="#contact">Get a Quote</a>
                        </div>
                    </div> <!-- end of col -->
                </div> <!-- end of row -->
            </div> <!-- end of container -->
        </div> <!-- end of header-content -->
    </header> <!-- end of header -->
    <!-- end of header -->

    <!-- ABOUT -->
    <div id="about_us" class="basic-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="text-container">
                        <div class="section-title">ABOUT US</div>
                        <h2>WANA WISATA PIJAR PARK</h2>
                        <p class="about_text"><p>Di sini, Anda dapat menikmati berbagai aktivitas menarik seperti <span class="highlight">berkemah</span>, 
                        berjalan-jalan di hutan, hingga menikmati keindahan matahari terbenam di spot-spot strategis. Pijar Park juga memiliki area khusus untuk 
                        <span class="highlight">kafe dan resort</span> yang menawarkan pengalaman kuliner dan penginapan yang berkesan.
                        </p></p>
                        <a class="btn-solid-lg page-scroll" href="aboutpijar.php">Read More</a>
                    </div> <!-- end of text-container -->
                </div> <!-- end of col -->
                <div class="col-lg-7">
                    <div class="image-container">
                        <img class="img-fluid" src="img/pijarspot.jpg" alt="alternative">
                    </div> <!-- end of image-container -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of basic-1 -->
    <!-- end of intro -->

    <!-- Description -->
    <div class="cards-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3>Manfaat Pohon Pinus</h3> <br><br>
                    <!-- Card -->
                    <div class="card">
                        <div class="icon">
                            <span class="hexagon"></span>
                            <i class="fas fa-tint"></i>
                        </div>
                        </span>
                        <div class="card-body">
                            <h4 class="card-title">Getah</h4>
                            <p>- <b>Getah pinus</b> disuling menjadi <b>gondorukem</b> (padat) untuk tinta, vernis, cat, dan plastik, serta <b>terpentin</b> (cair) sebagai pelarut. <br><br>  
                                - Getah dapat diambil saat pohon berumur <b>10 tahun</b>dengan melukai kulitnya. <br><br>  
                                - <b>Resin pinus sangat mudah terbakar</b>, sehingga perlu penanganan hati-hati.</p>
                        </div>
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div class="card">
                            <div class="icon">
                                <span class="hexagon"></span>
                                <i class="fas fa-leaf"></i>
                            </div>
                        </span>
                        <div class="card-body">
                            <h4 class="card-title">Daun</h4>
                            <p><b>Daun pinus</b> dapat dimanfaatkan menjadi teh karena mengandung vitamin A dan C yang tinggi.</p>
                            <p>- Kandungan vitamin C lebih tinggi 3-5 kali dari jeruk</p>
                            <p>- Hasil penyulingan dunnya juga ber- manfaat sebagai minyak atsirih untuk aro- ma terapi.</p>
                        </div>
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div class="card">
                        <div class="icon">
                                <span class="hexagon"></span>
                                <i class="fas fa-seedling"></i>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">Biji</h4>
                            <p>- <b>Biji pinus</b>, dikenal sebagai <b>kacang pinus</b>, dapat dimakan dan kaya akan <b>vitamin A dan C</b>. Namun, tidak semua jenis pinus menghasilkan kacang yang aman dikonsumsi; beberapa justru beracun.</p>  
                            <p>- <b>Benih pada kerucut jantan</b> memiliki sayap untuk penyebaran lewat angin, tetapi karena ringan, hanya dapat tersebar hingga <b>90 meter</b> dari pohon induk.</p>
                        </div>
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div class="card">
                        <div class="icon">
                            <span class="hexagon"></span>
                            <i class="fas fa-tree"></i>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">Kayu</h4>
                            <p><b>- Kayu pinus</b> cukup kuat dan sering digunakan untuk <b>furniture</b> serta perabotan rumah.  
                                <p>- Memiliki warna <b>krem hingga kekuningan</b>, membuatnya mudah dikenali dibanding kayu lain.</p>  
                                <p>- <b>Pohon pinus untuk kayu pulp</b> dapat dipanen pada usia <b>10-15 tahun</b>.</p>  
                                <p>- <b>Kulit kayunya</b> memiliki <b>aroma khas</b> yang sering digunakan untuk <b>aromaterapi</b>.</p></p>
                        </div>
                    </div>
                    <!-- end of card -->
                    
                    <!-- Card -->
                    <div class="card">
                        <div class="icon">
                            <span class="hexagon"></span>
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">Akar</h4>
                            <p> <b>Akar pohon pinus</b> adalah akar tunggang dengan sistem perakaran yang dalam dan kuat sehingga cocok tumbuh di tanah dengan tekstur ringan hingga sedang. 
                                Selain itu, tingkat keasaman tanah atau pH tanah untuk habitat pinus juga be- ragamam, 
                                atau dengan kata lain tumbuhan pinus mampu tumbuh pada tanah ber-pH asam maupun basa.</p>
                        </div>
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div class="card">
                        <div class="icon">
                            <span class="hexagon"></span>
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">Limbah</h4> 
                                <p>- <b>Bahan Baku Industri</b>: Limbah pohon pinus dapat digunakan untuk pembuatan kertas, furnitur, papan kayu (MDF, plywood), dan kerajinan tangan.</p>  
                                <p>- <b>Sumber Energi dan Bahan Kimia</b>: Dapat diolah menjadi bahan bakar biomassa (pelet kayu, briket) serta diekstrak resin dan minyak terpentin untuk industri cat, farmasi, dan kosmetik.</p>
                                <p>- <b>Pupuk dan Pengolahan Lingkungan</b>: Serbuk kayu dan kulit pinus bisa dimanfaatkan sebagai kompos, mulsa, serta media penyerap polutan dalam penjernihan air.</p>    
                                    
                                </p>
                        </div>
                    </div>
                    <!-- end of card -->

                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of cards-1 -->
    <!-- end of description -->

    <!-- Services -->
    <div id="services" class="cards-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>APA AJA SIH YANG ADA DI PIJAR PARK?</h2>
                </div> <!-- end of col -->
            </div> <!-- end of row -->
            <div class="row">
                <div class="col-lg-12">
                    
                <!-- Card -->
                    <div id="resort" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/services-1.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PENGINAPAN PIJAR RESORT</h3>
                            <p> Bangun dengan udara segar, pemandangan indah, dan suasana damai hanya di Pijar Resort 
                                surga tersembunyi untuk relaksasi!
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">King Size Bed</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Kitchen Bar, dll</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 750.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="resortpijar.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="jeep" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/services-2.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR JEEP ADVENTURE</h3>
                            <p> Off-road seru, tantangan menegangkan, dan pengalaman tak terlupakan. 
                                Rasakan kebebasan sejati, menjelajah alam liar dengan gaya dan penuh aksi hanya di Pijar Jeep Adventure
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Foto dan Video selama perjalanan</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Pengalaman penuh tantangan</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 100.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="jeeppijar.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="waterpark" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/services-3.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR WATERPARK</h3>
                            <p> Rasakan segarnya air dan nikmati petualangan seru di Pijar Water Park. 
                                Meluncur, bermain, dan tertawa bersama tempat bermain air untuk semua usia! 
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Pelampung bebek</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Perosotan</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 20.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="waterpark.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="berpijar" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/berpijar.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">BERPIJAR COFFEE, CAE & RESTO</h3>
                            <p> Rasa yang menggugah, aroma yang menenangkan, dan suasana yang nyaman 
                                hanya di Berpijar Coffee, Café & Resto! </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Comfy Place</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Mini Concert</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 10.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="cafeandresto.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->
                    <div id="outbound" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/outbound.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR OUTBOUND</h3>
                            <p> Serunya tantangan, asiknya kebersamaan! 
                                Pijar Outbound, destinasi terbaik untuk bonding dan self-growth!</p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Tempat yang luas</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Properti</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 70.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="outbound.php">DETAILS</a>
                        </div>
                    </div>
                    

                    <!-- Card -->
                    <div id="spotfoto" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/spotfoto.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR SPOT FOTO</h3>
                            <p> Dari panorama alam hingga spot unik yang estetik, Pose, jepret, unggah!
                                Pijar Spot Foto siap membuat feed kamu sempurna dan keren! 
                                </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Spot estetik</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Perfect view</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 0</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="spotfotopijar.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="playground" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/playground.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR PLAYGROUND</h3>
                            <p> Biarkan imajinasi anak berkembang dengan permainan seru di Pijar Playground
                                Keamanan, kenyamanan, dan keseruan dalam satu tempat! 
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Jungkat-jungkit</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Ayunan, dll</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 20.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="playground.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="gathering" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/gathering.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR GATHERING</h3>
                            <p> Satu tempat untuk segala jenis pertemuan bisnis, reuni, atau acara keluarga
                                Pijar Gathering jawabannya! Temukan kenyamanan dan kemudahan dalam setiap momen bersama
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Acara pertunjukan</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Acara pernikahan</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 1.000.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="gathering.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="berkuda" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/berkuda.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR BERKUDA</h3>
                            <p> Bawa petualanganmu ke level berikutnya dengan Pijar Berkuda menunggang kuda di tengah keindahan alam.
                                Dari pemula hingga mahir, Pijar Berkuda memberikan pengalaman berkuda yang menyenangkan dan penuh tantangan! 
                            </p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Pemandu</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Sensasi jalan-jalan menunggangi kuda</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 50.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="berkuda.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="atv" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/services-2.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR ATV and MINI TRAIL</h3>
                            <p> Rasakan sensasi petualangan seru dengan Pijar ATV dan Mini Trail! 
                                Jelajahi medan ekstrem, nikmati keindahan alam, dan buktikan keberanianmu dalam setiap perjalanan</p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">ATV lengkap dengan pemandu</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Mini Trail yang menyenangkan</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 50.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="atv.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>
                    <!-- end of card -->

                    <!-- Card -->
                    <div id="camp" class="card">
                        <div class="card-image">
                            <img class="img-fluid" src="img/camp.jpg" alt="alternative">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title">PIJAR CAMPING</h3>
                            <p> Temukan kedamaian alam dan petualangan tak terlupakan di Pijar Camping! 
                                Nikmati malam di bawah bintang, api unggun yang hangat, dan suasana alam yang menyegarkan.</p>
                            <ul class="list-unstyled li-space-lg">
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Tenda</div>
                                </li>
                                <li class="media">
                                    <i class="fas fa-square"></i>
                                    <div class="media-body">Perlengkapan seperti kompor portable, dll</div>
                                </li>
                            </ul>
                            <p class="price">Starting at <span>Rp. 100.000</span></p>
                        </div>
                        <div class="button-container">
                            <a class="btn-solid-reg page-scroll" href="camp.php">DETAILS</a>
                        </div> <!-- end of button-container -->
                    </div>

                    <!-- Mulai tampilkan kartu dari database -->
                    <?php
                    include 'db_admin.php';
                    $result = mysqli_query($conn, "SELECT * FROM services");
                    while($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <div id="<?= $row['category']; ?>" class="card">
                            <div class="card-image">
                                <img class="img-fluid" src="<?= $row['image']; ?>" alt="<?= $row['title']; ?>">
                            </div>
                            <div class="card-body">
                                <h3 class="card-title"><?= strtoupper($row['title']); ?></h3>
                                <p><?= $row['description']; ?></p>
                                <ul class="list-unstyled li-space-lg">
                                    <li class="media">
                                        <i class="fas fa-square"></i>
                                        <div class="media-body"><?= $row['facility_1']; ?></div>
                                    </li>
                                    <li class="media">
                                        <i class="fas fa-square"></i>
                                        <div class="media-body"><?= $row['facility_2']; ?></div>
                                    </li>
                                </ul>
                                <p class="price">Starting at <span><?= $row['price']; ?></span></p>
                            </div>
                            <div class="button-container">
                                <!-- Edit and Delete Buttons -->
                                <div class="icon-buttons">
                                    <a href="edit_service.php?id=<?= $row['id']; ?>" class="btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_service.php?id=<?= $row['id']; ?>" class="btn-delete" title="Delete" onclick="return confirm('Yakin ingin menghapus layanan ini?');">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="service-card">

                        <img src="<?= htmlspecialchars($row['image']) ?>" class="service-img">

                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <p><strong>Harga:</strong> <?= htmlspecialchars($row['price']) ?></p>

                        <!-- TOMBOL ADMIN -->
                        <div class="admin-action">
                        <a href="edit_service.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>

                        <a href="delete_service.php?id=<?= $row['id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Yakin mau hapus service ini?')">
                            Delete
                        </a>
                        </div>

                    </div>
                    <?php endwhile; ?>

                    <div class="button-container">
                        <a class="btn-solid-reg page-scroll" href="add_service.php">TAMBAH</a>
                    </div> <!-- end of button-container -->

                    <!-- end of card -->
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of cards-2 -->
    <!-- end of services -->
    

    <!-- Details 1 -->
	<div id="details" class="accordion">
		<div class="area-1">
		</div><!-- end of area-1 on same line and no space between comments to eliminate margin white space --><div class="area-2">
            
            <!-- Accordion -->
            <div class="accordion-container" id="accordionOne">
                <h2>QnA session is here!</h2>
                <div class="item">
                    <div id="headingOne">
                        <span data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" role="button">
                            <span class="circle-numbering">1</span><span class="accordion-title">Berapa HTM di Wana Wisata Pijar Park?</span>
                        </span>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionOne">
                        <div class="accordion-body">
                            (jawaban mohon isi disini)
                        </div>
                    </div>
                </div> <!-- end of item -->
            
                <div class="item">
                    <div id="headingTwo">
                        <span class="collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" role="button">
                            <span class="circle-numbering">2</span><span class="accordion-title">Kapan jam kerja di Wana Wisata Pijar Park?</span>
                        </span>
                    </div>
                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionOne">
                        <div class="accordion-body">
                            (jawaban mohon isi disini)
                        </div>
                    </div>
                </div> <!-- end of item -->
            
                <div class="item">
                    <div id="headingThree">
                        <span class="collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" role="button">
                            <span class="circle-numbering">3</span><span class="accordion-title">Apakah harus membayar lagi jika ingin menaiki semua wahananya?</span>
                        </span>
                    </div>
                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionOne">
                        <div class="accordion-body">
                            (jawaban mohon isi disini)
                        </div>
                    </div>
                </div> <!-- end of item -->
            </div> <!-- end of accordion-container -->
            <!-- end of accordion -->

		</div> <!-- end of area-2 -->
    </div> <!-- end of accordion -->
    <!-- end of details 1 -->


    <!-- Details 2 -->
	<div class="tabs">
        <div class="area-1">
            <div class="tabs-container">
                
                <!-- Tabs Links -->
                <ul class="nav nav-tabs" id="ariaTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="nav-tab-1" data-toggle="tab" href="#tab-1" role="tab" aria-controls="tab-1" aria-selected="true"><i class="fas fa-th"></i> HTM</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="nav-tab-2" data-toggle="tab" href="#tab-2" role="tab" aria-controls="tab-2" aria-selected="false"><i class="fas fa-th"></i> Jam Kerja</a>
                    </li>
                </ul>
                <!-- end of tabs links -->
                
                <!-- Tabs Content -->
                <div class="tab-content" id="ariaTabsContent">

                    <!-- Tab -->
                    <div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="tab-1">
                        <h4>HARGA TIKET MASUK WANA WISATA PIJAR PARK</h4>
                        <p>Harga tiket masuk bisa tergolong stabil. Mulai dari <b>20.000/orang.</b> Harga tersebut sudah termasuk biaya parkir. Spot wisata apa saja bisa anda lihat di <a class="green page-scroll" href="#services">Services</a>.</p>
                        <p>Spesial harga dapat anda dapat ketika memesan tiket masuk melalui website. Cukup masukkaan nama dan email, anda sudah berhasil memesan tiket yang dapat anda unduh secara gratis.
                        Selain harga spesial, anda dapat menggunakan tiket ini untuk mendapatkan akses berikut:<p>
                        <p> 1. Tiket Masuk dan Parkir </p>
                        <p> 2. Pijar Waterpark </p>
                        <p> 3. Pijar Jeep </p>
                        <p> 4. Pijar berkuda</p>
                        <p> 5. ATV atau Mini Trail <i>(pilih salah satu)</i></p>
                        <p> 6. Mandi Bola atau Istana Balon <i>(pilih salah satu)</i></p>
                        <p> 7. Berkeliling Wana Wisata Pijar Park dengan Sepeda Listrik sepuasnya</p>
                        <p> AYO PESAN SEKARANG! </p>

                    <!-- Tab -->
                    <div class="tab-pane fade" id="tab-2" role="tabpanel" aria-labelledby="tab-2">
                        <ul class="list-unstyled li-space-lg first">
                            <li class="media">
                                <div class="media-bullet">1</div>
                                <div class="media-body"><strong>High quality</strong> is on top of our list when it comes to the way we deliver the services</div>
                            </li>
                            <li class="media">
                                <div class="media-bullet">2</div>
                                <div class="media-body"><strong>Maximum impact</strong> is what we look for in our actions</div>
                            </li>
                            <li class="media">
                                <div class="media-bullet">3</div>
                                <div class="media-body"><strong>Quality standards</strong> are important but meant to be exceeded</div>
                            </li>
                        </ul>
                        <ul class="list-unstyled li-space-lg last">
                            <li class="media">
                                <div class="media-bullet">4</div>
                                <div class="media-body"><strong>We're always looking</strong> for industry leaders to help them win their market position</div>
                            </li>
                            <li class="media">
                                <div class="media-bullet">5</div>
                                <div class="media-body"><strong>Evaluation</strong> is a key aspect of this business and important</div>
                            </li>
                            <li class="media">
                                <div class="media-bullet">6</div>
                                <div class="media-body"><strong>Ethic</strong> procedures ar alwasy at the base of everything we do</div>
                            </li>
                        </ul>
                    </div> <!-- end of tab-pane -->
                    <!-- end of tab -->

                    <!-- Tab -->
                    <div class="tab-pane fade" id="tab-3" role="tabpanel" aria-labelledby="tab-3">
                        <p><strong>We strive to achieve</strong> 100% customer satisfaction for both types of customers: hiring companies and job seekers. Types of customers: <a class="green" href="#your-link">with huge potential</a></p>
                        <p><strong>Our goal is to help</strong> your company achieve its full potential and establish long term stability for <a class="green" href="#your-link">the stakeholders</a></p>
                        <ul class="list-unstyled li-space-lg">
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">It's easy to get a quotation, just call our office anytime</div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">We'll get back to you with an initial estimate soon</div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Get ready to see results even after only 30 days</div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Ask for a quote and start improving your business</div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Just fill out the form and we'll call you right away</div>
                            </li>
                        </ul>
                    </div> <!-- end of tab-pane -->
                    <!-- end of tab -->

                </div> <!-- end of tab-content -->
                <!-- end of tabs content -->

            </div> <!-- end of tabs-container -->
        </div><!-- end of area-1 on same line and no space between comments to eliminate margin white space --><div class="area-2"></div> <!-- end of area-2 -->
    </div> <!-- end of tabs -->
    <!-- end of details 2 -->
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

    <!-- Souvenir -->
    <div id="souvenir" class="slider">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>SOUVENIR WANA WISATA PIJAR PARK</h2>
                    <p class="p-heading">Our clients are our partners and we can not imagine a better future for our company without helping them reach their objectives</p>
                </div> <!-- end of col -->
            </div> <!-- end of row -->
            <div class="row">
                <div class="col-lg-12">

                    <!-- Card Slider -->
                    <div class="slider-container">
                        <div class="swiper-container card-slider">
                            <div class="swiper-wrapper">
                                
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/9.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Kaos Pijar</div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/9.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Topi </div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>        
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/9.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Gantungan Kunci</div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>        
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/3.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Aneka Jajanan</div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/7.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Kopi Tjolo</div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>        
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
        
                                <!-- Slide -->
                                <div class="swiper-slide">
                                    <div class="card">
                                        <img class="card-image" src="souvenir/5.jpg" alt="alternative">
                                        <div class="card-body">
                                            <div class="testimonial-text">Kopi Tjolo</div>
                                            <div class="testimonial-author">Wana Wisata Pijar Park</div>
                                        </div>
                                    </div>        
                                </div> <!-- end of swiper-slide -->
                                <!-- end of slide -->
                            
                            </div> <!-- end of swiper-wrapper -->
        
                            <!-- Add Arrows -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <!-- end of add arrows -->
        
                        </div> <!-- end of swiper-container -->
                    </div> <!-- end of sliedr-container -->
                    <!-- end of card slider -->

                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of slider -->
    <!-- end of souvenir -->

   <!-- Projects -->
	<div id="events" class="filter">
		<div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">Events That We're Proud Of</div>
                    <h2>PIJARFEST</h2>
                </div> <!-- end of col -->
            </div> <!-- end of row -->
            <div class="row">
                <div class="col-lg-12">
                    <!-- Filter -->
                    <div class="button-group filters-button-group">
                        <a class="button is-checked" data-filter="*"><span>SHOW ALL</span></a>
                        <a class="button" data-filter=".design"><span>OM LORENZA & DJ SUPERMEN GEMOY</span></a>
                        <a class="button" data-filter=".development"><span>DENNY CAKNAN</span></a>
                        <a class="button" data-filter=".marketing"><span>GILGA HAPPY</span></a>
                        <a class="button" data-filter=".seo"><span>NDXAKA</span></a>
                    </div> <!-- end of button group -->
                    <div class="grid">
                        <div class="element-item development">
                            <a class="popup-with-move-anim" href="#project-1"><div class="element-item-overlay"><span>Deny Caknan</span></div><img src="img/DenyCaknan.webp" alt="alternative"></a>
                        </div>
                        <div class="element-item design">
                            <a class="popup-with-move-anim" href="#project-2"><div class="element-item-overlay"><span>Om Lorenza</span></div><img src="img/OmLorenza.webp" alt="alternative"></a>
                        </div>
                        <div class="element-item marketing">
                            <a class="popup-with-move-anim" href="#project-3"><div class="element-item-overlay"><span>Gilga Happy</span></div><img src="img/GilgaHappy.webp" alt="alternative"></a>
                        </div>
                        <div class="element-item seo">
                            <a class="popup-with-move-anim" href="#project-4"><div class="element-item-overlay"><span>NDXAKA</span></div><img src="img/NDX.webp" alt="alternative"></a>
                        </div>
                    </div> <!-- end of grid -->
                    <!-- end of filter -->
                    
                </div> <!-- end of col -->
            </div> <!-- end of row -->
		</div> <!-- end of container -->
    </div> <!-- end of filter -->
    <!-- end of projects -->


    <!-- Project Lightboxes -->
    <!-- Lightbox -->
    <div id="project-1" class="lightbox-basic zoom-anim-dialog mfp-hide">
        <div class="row">
            <button title="Close (Esc)" type="button" class="mfp-close x-button">×</button>
            <div class="col-lg-8">
                <img class="img-fluid" src="img/DenyCaknan.webp" alt="alternative">
            </div> <!-- end of col -->
            <div class="col-lg-4">
                <h3>DENY CAKNAN</h3>
                <hr class="line-heading">
                <h6>Happy Staycation</h6>
                <p> Rasakan kebahagiaan staycation yang sesungguhnya di Pijar Resort! 
                    Nikmati kenyamanan tak tertandingi dengan fasilitas lengkap, suasana alam yang menenangkan, dan layanan yang ramah. 
                    Baik untuk bersantai bersama keluarga, teman, atau pasangan, 
                    Pijar Resort adalah tempat sempurna untuk melarikan diri sejenak dari rutinitas harian. 
                    Dengan berbagai aktivitas seru dan pemandangan indah, staycation Anda akan menjadi pengalaman yang tak terlupakan, penuh keceriaan dan relaksasi.</p>
                <p>Dengan pelayanan yang ramah dah harga yang terjangkau!</p>
                <div class="testimonial-container">
                    <p class="testimonial-text">Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current requirements.</p>
                    <p class="testimonial-author">General Manager</p>
                </div>
                <a class="btn-solid-reg" href="#your-link">DETAILS</a> <a class="btn-outline-reg mfp-close as-button" href="#projects">BACK</a> 
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of lightbox-basic -->
    <!-- end of lightbox -->

    <!-- Lightbox -->
    <div id="project-2" class="lightbox-basic zoom-anim-dialog mfp-hide">
        <div class="row">
            <button title="Close (Esc)" type="button" class="mfp-close x-button">×</button>
            <div class="col-lg-8">
                <img class="img-fluid" src="img/OmLorenza.webp" alt="alternative">
            </div> <!-- end of col -->
            <div class="col-lg-4">
                <h3>OM Lorenza</h3>
                <hr class="line-heading">
                <h6>Strategy Development</h6>
                <p>Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current needs</p>
                <p>By offering the best professional services and quality products in the market. Don't hesitate and get in touch with us.</p>
                <div class="testimonial-container">
                    <p class="testimonial-text">Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current requirements.</p>
                    <p class="testimonial-author">General Manager</p>
                </div>
                <a class="btn-solid-reg" href="#your-link">DETAILS</a> <a class="btn-outline-reg mfp-close as-button" href="#projects">BACK</a> 
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of lightbox-basic -->
    <!-- end of lightbox -->

    <!-- Lightbox -->
    <div id="project-3" class="lightbox-basic zoom-anim-dialog mfp-hide">
        <div class="row">
            <button title="Close (Esc)" type="button" class="mfp-close x-button">×</button>
            <div class="col-lg-8">
                <img class="img-fluid" src="img/GilgaHappy.webp" alt="alternative">
            </div> <!-- end of col -->
            <div class="col-lg-4">
                <h3>GILGA HAPPY</h3>
                <hr class="line-heading">
                <h6>Strategy Development</h6>
                <p>Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current needs</p>
                <p>By offering the best professional services and quality products in the market. Don't hesitate and get in touch with us.</p>
                <div class="testimonial-container">
                    <p class="testimonial-text">Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current requirements.</p>
                    <p class="testimonial-author">General Manager</p>
                </div>
                <a class="btn-solid-reg" href="#your-link">DETAILS</a> <a class="btn-outline-reg mfp-close as-button" href="#projects">BACK</a> 
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of lightbox-basic -->
    <!-- end of lightbox -->

    <!-- Lightbox -->
    <div id="project-4" class="lightbox-basic zoom-anim-dialog mfp-hide">
        <div class="row">
            <button title="Close (Esc)" type="button" class="mfp-close x-button">×</button>
            <div class="col-lg-8">
                <img class="img-fluid" src="img/NDX.webp" alt="alternative">
            </div> <!-- end of col -->
            <div class="col-lg-4">
                <h3>NDXAKA</h3>
                <hr class="line-heading">
                <h6>Tentang</h6>
                <p> Selamat datang di Berpijar Coffee, Café & Resto, tempat di mana setiap cangkir kopi dan hidangan lezat menghadirkan kehangatan dan kenikmatan. 
                    Nikmati suasana nyaman dengan aroma kopi yang menggoda, sambil mencicipi berbagai hidangan khas yang memanjakan lidah. 
                    Baik untuk bersantai sejenak atau berkumpul bersama teman-teman, Berpijar adalah pilihan sempurna untuk menikmati momen yang penuh rasa dan kebahagiaan.
                </p>
                <div class="testimonial-container">
                    <p class="testimonial-text">Need a solid foundation for your business growth plans? Aria will help you manage sales and meet your current requirements.</p>
                    <p class="testimonial-author">General Manager</p>
                </div>
                <a class="btn-solid-reg" href="cafeandresto.php">DETAILS</a> <a class="btn-outline-reg mfp-close as-button" href="#projects">BACK</a> 
            </div> <!-- end of col -->
        </div> <!-- end of row -->
    </div> <!-- end of lightbox-basic -->
    <!-- end of lightbox -->

    <!-- Tampilan Cuaca -->
    <div id="weather" class="counter">
       <div class="container">
           <div class="row">
               <div class="col-lg-5 col-xl-6">
                   <div class="image-container">
                       <canvas id="weatherChart" width="500" height="500"></canvas>
                   </div>
               </div>
               <div class="col-lg-7 col-xl-6">
                   <div class="text-container">
                       <div class="section-title" style="font-size: 32px; font-weight: bold;">LIVE WEATHER</div>
                       <h2 style="font-size: 36px; font-weight: bold;">Real-Time Weather Information</h2>
                       <p style="font-size: 18px;">Stay updated with live weather conditions and navigate efficiently.</p>
                       <ul class="list-unstyled li-space-lg">
                           <li class="media" style="font-size: 18px;">
                               <i class="fas fa-map-marker-alt"></i>
                               <div class="media-body">Live weather updates based on real-time data</div>
                           </li>
                           <li class="media" style="font-size: 18px;">
                               <i class="fas fa-route"></i>
                               <div class="media-body">Plan your journey with accurate weather insights</div>
                           </li>
                       </ul>

                       <!-- Bagian Cuaca -->
                       <div class="section-title" style="font-size: 28px; font-weight: bold;">Live Weather - Kudus</div>
                       <div style="font-size: 20px;">
                           <p>Suhu: <strong><?php echo $temperature; ?>°C</strong></p>
                           <p>Cuaca: <strong><?php echo $weatherCondition; ?></strong></p>
                           <p>Kelembaban: <strong><?php echo $humidity; ?>%</strong></p>
                           <p>Kecepatan Angin: <strong><?php echo $windSpeed; ?> m/s</strong></p>
                       </div>

                       <!-- Grafik Cuaca -->
                       <canvas id="weatherChart" width="600" height="400"></canvas>
                       <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                       <script>
                           document.addEventListener("DOMContentLoaded", function() {
                               var ctx = document.getElementById('weatherChart').getContext('2d');
                               new Chart(ctx, {
                                   type: 'bar',
                                   data: {
                                       labels: ['Suhu (°C)', 'Kelembaban (%)', 'Kecepatan Angin (m/s)'],
                                       datasets: [{
                                           label: 'Data Cuaca',
                                           data: [<?php echo is_numeric($temperature) ? $temperature : 0; ?>, <?php echo is_numeric($humidity) ? $humidity : 0; ?>, <?php echo is_numeric($windSpeed) ? $windSpeed : 0; ?>],
                                           backgroundColor: ['rgba(255, 99, 132, 0.2)', 'rgba(54, 162, 235, 0.2)', 'rgba(255, 159, 64, 0.2)'],
                                           borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 159, 64, 1)'],
                                           borderWidth: 1
                                       }]
                                   },
                                   options: {
                                       responsive: true,
                                       scales: {
                                           y: { beginAtZero: true },
                                       }
                                   }
                               });
                           });
                       </script>
                   </div>
               </div>
           </div>
       </div>
   </div>


    <!-- Contact -->
    <div id="contact" class="form-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-container">
                        <div class="section-title">CONTACT</div>
                        <h2>Get In Touch Using The Form</h2>
                        <p>You can stop by our office for a cup of coffee and just use the contact form below for any questions and inquiries</p>
                        <ul class="list-unstyled li-space-lg">
                            <li class="address"><a class="fas fa-map-marker-alt"></a><a href="https://maps.app.goo.gl/o5qCevFKQKpBdpSj8">Lokasi Wana Wisata Pijar Park</a></li>
                            <li><i class="fas fa-phone"></i><a href="tel:+62811290644">+62811290644</a></li>
                            <li><i class="fas fa-envelope"></i><a href="mailto:pijarpark@gmail.com">pijarpark@gmail.com</a></li>
                        </ul>
                        <h3>Follow Our Social Media</h3>

                        <span class="fa-stack">
                            <a href="https://www.facebook.com/wanawisatapijarpark">
                                <span class="hexagon"></span>
                                <i class="fab fa-facebook-f fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <span class="hexagon"></span>
                                <i class="fab fa-twitter fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="https://www.instagram.com/pijarpark?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="">
                                <span class="hexagon></span>
                                <i class="fab fa-instagram fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <span class="hexagon"></span>
                                <i class="fab fa-linkedin-in fa-stack-1x"></i>
                            </a>
                        </span>
                    </div> <!-- end of text-container -->
                </div> <!-- end of col -->
                <div class="col-lg-6">
                    
                <!-- Contact Form -->
                <form id="contactForm">
                    <div class="form-group">
                        <input type="text" class="form-control-input" id="cname" name="name" required>
                        <label class="label-control" for="cname">Name</label>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control-input" id="cemail" name="email" required>
                        <label class="label-control" for="cemail">Email</label>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control-textarea" id="cmessage" name="message" required></textarea>
                        <label class="label-control" for="cmessage">Your message</label>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group checkbox">
                        <input type="checkbox" id="cterms" value="Agreed-to-Terms" required>
                        I agree with Aria's stated <a href="privacy-policy.php">Privacy Policy</a> and 
                        <a href="terms-conditions.php">Terms & Conditions</a> 
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="form-group">
                        <button type="submit" id="sendButton" class="form-control-submit-button">SUBMIT MESSAGE</button>
                    </div>
                    <div class="form-message">
                        <div id="cmsgSubmit" class="h3 text-center hidden"></div>
                    </div>
                </form>
                
                <script>
                document.getElementById("contactForm").addEventListener("submit", function (event) {
                    event.preventDefault(); // Mencegah pengiriman form bawaan
                
                    const name = document.getElementById("cname").value;
                    const email = document.getElementById("cemail").value;
                    const message = document.getElementById("cmessage").value;
                
                    if (!name || !email || !message) {
                        alert("Please fill in all fields before sending.");
                        return;
                    }
                
                    // Ganti dengan email tujuan
                    const recipientEmail = "pijarpark@gmail.com";
                
                    const mailtoURL = `mailto:${recipientEmail}?subject=New Message from ${encodeURIComponent(name)}&body=Name: ${encodeURIComponent(name)}%0AEmail: ${encodeURIComponent(email)}%0AMessage: ${encodeURIComponent(message)}`;
                
                    window.location.href = mailtoURL;
                });
                </script>                
                <!-- end of contact form -->


                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of form-2 -->
    <!-- end of contact -->

    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p class="p-small">Copyright Viche Dewayanti © 202251230</p>
                </div> <!-- end of col -->
            </div> <!-- enf of row -->
        </div> <!-- end of container -->
    </div> <!-- end of copyright --> 
    <!-- end of copyright -->
    
    	
    <!-- Scripts -->
    <script src="js/jquery.min.js"></script> <!-- jQuery for Bootstrap's JavaScript plugins -->
    <script src="js/popper.min.js"></script> <!-- Popper tooltip library for Bootstrap -->
    <script src="js/bootstrap.min.js"></script> <!-- Bootstrap framework -->
    <script src="js/jquery.easing.min.js"></script> <!-- jQuery Easing for smooth scrolling between anchors -->
    <script src="js/swiper.min.js"></script> <!-- Swiper for image and text sliders -->
    <script src="js/jquery.magnific-popup.js"></script> <!-- Magnific Popup for lightboxes -->
    <script src="js/morphext.min.js"></script> <!-- Morphtext rotating text in the header -->
    <script src="js/isotope.pkgd.min.js"></script> <!-- Isotope for filter -->
    <script src="js/validator.min.js"></script> <!-- Validator.js - Bootstrap plugin that validates forms -->
    <script src="js/scripts.js"></script> <!-- Custom scripts -->
</body>
</html>