<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $pageTitle ?? 'Website'; ?></title>

<!-- GOOGLE FONTS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
 
<!-- FONT AWESOME -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<!-- PAGE CSS -->
<?php

if (!empty($pageCss)) {

    foreach ($pageCss as $css) {

        echo '<link rel="stylesheet" href="css/' . $css . '">';
    }
}

?>

</head>

<body>
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f8f6ff;
}

/* =========================
   NAVBAR
========================= */

.navbar{
    width:100%;
    background:#ffffff;
    padding:18px 6%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:sticky;
    top:0;
    z-index:999;
    box-shadow:0 2px 15px rgba(0,0,0,0.05);
}

/* =========================
   LOGO
========================= */

.logo{
    font-size:28px;
    font-weight:700;
    color:#6A0DAD;
    text-decoration:none;
    letter-spacing:0.5px;
}

.logo span{
    color:#4B0082;
}

/* =========================
   NAV LINKS
========================= */

.nav-links{
    display:flex;
    align-items:center;
    gap:28px;
}

.nav-links a{
    text-decoration:none;
    color:#222;
    font-size:15px;
    font-weight:500;
    position:relative;
    transition:0.3s ease;
}

/* Hover Underline */

.nav-links a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-6px;
    width:0%;
    height:2px;
    background:#6A0DAD;
    transition:0.3s ease;
}

.nav-links a:hover{
    color:#6A0DAD;
}

.nav-links a:hover::after{
    width:100%;
}

/* =========================
   RIGHT ACTIONS
========================= */

.nav-actions{
    display:flex;
    align-items:center;
    gap:18px;
}

/* Search */

.search-btn{
    width:42px;
    height:42px;
    border-radius:50%;
    border:none;
    background:#f1ebff;
    color:#6A0DAD;
    font-size:16px;
    cursor:pointer;
    transition:0.3s ease;
}

.search-btn:hover{
    background:#6A0DAD;
    color:#fff;
}

/* Login Button */

.login-btn{
    padding:11px 22px;
    border:2px solid #6A0DAD;
    border-radius:30px;
    text-decoration:none;
    color:#6A0DAD;
    font-weight:600;
    transition:0.3s ease;
}

.login-btn:hover{
    background:#6A0DAD;
    color:#fff;
}

/* Cart Button */

.cart-btn{
    position:relative;
    width:46px;
    height:46px;
    border-radius:50%;
    background:#6A0DAD;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:18px;
    transition:0.3s ease;
}

.cart-btn:hover{
    background:#4B0082;
}

.cart-count{
    position:absolute;
    top:-4px;
    right:-2px;
    width:20px;
    height:20px;
    border-radius:50%;
    background:#ff4d6d;
    color:#fff;
    font-size:11px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:600;
}

/* =========================
   MOBILE MENU
========================= */

.menu-toggle{
    display:none;
    font-size:24px;
    color:#6A0DAD;
    cursor:pointer;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:1100px){

    .nav-links{
        position:absolute;
        top:100%;
        left:0;
        width:100%;
        background:#fff;
        flex-direction:column;
        padding:25px 0;
        display:none;
        box-shadow:0 10px 20px rgba(0,0,0,0.05);
    }

    .nav-links.active{
        display:flex;
    }

    .menu-toggle{
        display:block;
    }

    .nav-actions{
        gap:10px;
    }

    .login-btn{
        display:none;
    }
}

</style>
</head>
<body>

<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">

    <!-- Logo -->

    <a href="#" class="logo">
        <img src="images/logo_pk.png" alt="">
    </a>

    <!-- Nav Links -->

    <div class="nav-links" id="navLinks">

        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="#">Book Categories</a>
        <a href="authors.php">Authors</a>
        <a href="publisher.php">Publishers</a>
        <a href="#">Collections</a>
        <a href="#">Events</a>
        <a href="gallery.php">Gallery</a>
        <a href="blog.php">Blog</a>
        <a href="#">Community</a>
        <a href="contact.php">Contact</a>


    </div>

    <!-- Right Actions -->

    <div class="nav-actions">

        <button class="search-btn">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <a href="sign.php" class="login-btn">
            Sign In / Up
        </a>

        <a href="#" class="cart-btn">

            <i class="fa-solid fa-cart-shopping"></i>

            <span class="cart-count">2</span>

        </a>

        <!-- Mobile Toggle -->

        <div class="menu-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </div>

    </div>

</nav>

<script>

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("active");
});

</script>

</body>
</html>