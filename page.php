<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wave Cafe Template</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Open Sans', Arial, sans-serif;
            background-color: #1E5050;
            color: #fff;
        }
        .navbar 
        {
            background-color: transparent;
        }
        .navbar-brand
        {
            color: rgb(255, 186, 47);
            font-weight: bold;
        }
        .navbar-brand img 
        {
            width: 100px;
            border-radius: 50%;
        }
        .hero {
            height: 500px;
            position: relative;
        }
        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(107, 190, 190, 0.5);
        }
        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
        }
        .bling-text {
        color: #FFD700; /* Gold color */
        font-weight: bold;
        background-image: linear-gradient(45deg,rgb(255, 221, 28),rgb(255, 242, 168),rgb(255, 191, 0));
        background-size: 300%;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: bling 3s infinite;
        }

        /* Animation for bling effect */
        @keyframes bling {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .title
        {
            color: #FFD700; /* Gold color */
            font-weight: bold;
            background-image: linear-gradient(45deg,rgb(239, 206, 18),rgb(255, 255, 141),rgb(255, 208, 0));
            background-size: 300%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bling 3s infinite;
            box-shadow: 2px 2px 8px 8px white;
            padding: 15px;
            border-radius: 8px;
        }
        @keyframes bling {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .upa
        {
            text-decoration: none;
            background-color: bisque;
            padding: 25px;
            border-radius: 8px;
            color: cadetblue;
            background-image: linear-gradient(45deg,rgb(239, 206, 18),rgb(255, 255, 141),rgb(255, 208, 0));
            box-shadow: 1px 1px 4px 4px white;
        }
        @keyframes bling {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .row 
        {
            margin-left: 150px;
        }
        .btn-lg 
        {
            background-color: cadetblue;
            box-shadow: 1px 1px 5px 5px white;
        }
        #menu .admindash
        {
            color: transparent;
            -webkit-text-stroke: 1px black;
            background: url(img/go3.png);
            -webkit-background-clip: text;
            background-position: 0 0;
            animation: back 30s linear infinite;
            font-family: Arial, sans-serif;
            font-size: 85px;
        }
        @keyframes back 
        {
            100%
            {
                background-position: 550px 0px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-lg">
    <div class="container">
        <a class="navbar-brand fs-4 bling-text" href="#"><img src="images/Logo.png" class="img-fluid me-3" alt="Wave Cafe Logo">James N³ Foundation</a>    
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero position-relative">
    <video autoplay muted loop playsinline class="w-100 h-100 position-absolute top-0 start-0" style="object-fit: cover;">
        <source src="img/vd6.mp4" type="video/mp4">
    </video>
    <div class="hero-content text-white">
        <h1 class="display-4 fw-bold title">James N³ Foundation</h1>
        
        <a href="login.php" class="btn btn-lg mt-5">Login Here 🧸🩵 </a>
    </div>
</div>


<!-- Menu Section -->
<div id="menu" class="container py-5">
    <h2 class="text-center mb-4 admindash">Our Work</h2>
    <div class="row g-4 p-5">
        <div class="col-lg-4 col-md-6"> 
            <a href="uploadexcel.php" class="upa fs-3"> Upload ⬆️ </a>     
        </div>
        <div class="col-lg-4 col-md-6">   
            <a href="CDinfo.php" class="upa fs-3">Table List 📋 </a>
        </div>
        <div class="col-lg-4 col-md-6">
            <a href="uploadexcel.php" class="upa fs-3">Report 📝 </a>
        </div>
    </div>
</div>

    <div class="container gy-5">
        <h2 class="p-3 fs-4 hdpassage"><i class="bi bi-shop"></i> &nbsp; EASY ONLINE MEDICINE ORDERS AT MARIO PHARMACY </h2>
        <p class="ps-5 lip"> &nbsp; &nbsp;Ordering medicines online should be simple and stress-free, and at Mario Pharmacy, we make sure it is. Here’s all you need to do is: </p>
            <ul class="ms-5 lipassage">
                <li> Browse our extensive range of products.</li>
                <li>Add your chosen items to the cart and proceed with the payment. That’s it!</li>
                <li>Your order will be promptly dispatched and delivered to your doorstep.</li>
                <li>Mario Pharmacy is your trusted online store for all your medicinal needs. But we don’t stop there – we also offer a wide selection of personal care,  health and wellness. Discover everything you need for your health at Mario Pharmacy.</li>
            </ul>
    </div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
    <p>&copy; 2024 Wave Cafe. All Rights Reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
