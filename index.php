<?php

$pageTitle = "Puthagakadai";

/* Page Specific CSS */
$pageCss = [
    "style.css"
];

/* Page Specific JS */
$pageJs = [
    "script.js"
];

include "layouts/header.php";

?>

<!-- =========================
     HERO SECTION
========================= -->

<section class="hero">

    <div class="hero-slider">

        <!-- SLIDE 1 -->

        <div class="hero-slide active">

            <img src="images/hero1.jpg" alt="Banner">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <span class="hero-tag">
                    Explore Tamil Literature
                </span>

                <h1>
                    Discover The World Of Tamil Books
                </h1>

                <p>
                    Best novels, literature, spirituality, history and modern Tamil collections.
                </p>

                <div class="hero-buttons">

                    <a href="#" class="btn-primary">
                        Shop Now
                    </a>

                    <a href="#" class="btn-outline">
                        Explore Books
                    </a>

                </div>

            </div>

        </div>

        <!-- SLIDE 2 -->

        <div class="hero-slide">

            <img src="images/hero2.jpg" alt="Banner">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <span class="hero-tag">
                    New Arrivals
                </span>

                <h1>
                    Latest Tamil Book Collections
                </h1>

                <p>
                    Trending authors, reader favourites and newly released books.
                </p>

                <div class="hero-buttons">

                    <a href="#" class="btn-primary">
                        View Collection
                    </a>

                    <a href="#" class="btn-outline">
                        Read More
                    </a>

                </div>

            </div>

        </div>

        <!-- SLIDE 3 -->

        <div class="hero-slide">

            <img src="images/hero3.jpg" alt="Banner">

            <div class="hero-overlay"></div>

            <div class="hero-content">

                <span class="hero-tag">
                    Reading Community
                </span>

                <h1>
                    Join Tamil Readers Everywhere
                </h1>

                <p>
                    Build your reading habit with inspiring Tamil books and stories.
                </p>

                <div class="hero-buttons">

                    <a href="#" class="btn-primary">
                        Join Now
                    </a>

                    <a href="#" class="btn-outline">
                        Browse Books
                    </a>

                </div>

            </div>

        </div>

        <!-- ARROWS -->

        <button class="hero-arrow prev">
            ❮
        </button>

        <button class="hero-arrow next">
            ❯
        </button>

        <!-- DOTS -->

        <div class="hero-dots">

            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>

        </div>

    </div>

</section>


<!-- section 1 -->
 <!-- SEARCH & DISCOVER SECTION -->
 
    <section class="search-discover py-5">
 
        <div class="container">
 
            <div class="text-center mb-5">
 
                <span class="section-subtitle">
                    Search & Discover
                </span>
 
                <h2 class="mt-3">
                    Find Your Next Great Read
                </h2>
 
                <p>
                    Search books by title, author, category, or keywords.
                </p>
 
            </div>
 
            <!-- SEARCH BOX -->
 
            <div class="row justify-content-center">
 
                <div class="col-lg-8">
 
                    <div class="search-wrapper">
 
                        <input
                            type="text"
                            id="searchInput"
                            class="form-control search-input"
                            placeholder="Search books, authors, categories...">
 
                        <button class="btn btn-search">
 
                            <i class="fas fa-search"></i>
 
                        </button>
 
                    </div>
 
                </div>
 
            </div>
                        <div class="genre-filters text-center mt-4">
 
                <button class="filter-btn active" data-category="all">
                    All
                </button>
 
                <button class="filter-btn" data-category="Literature">
                    Literature
                </button>
 
                <button class="filter-btn" data-category="Education">
                    Education
                </button>
 
                <button class="filter-btn" data-category="Competitive">
                    Competitive
                </button>
 
                <button class="filter-btn" data-category="Children">
                    Children
                </button>
 
            </div>
 
            <!-- FILTER BUTTONS -->
 
 
 
            <!-- RESULTS -->
 
            <div class="row g-4 mt-5" id="bookResults">
 
            </div>
 
        </div>
 
    </section>

    <!-- section 2 -->
     <!-- ===================================
     FEATURED CATEGORIES SECTION
=================================== -->

<section class="featured-categories">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-subtitle">
                Featured Categories
            </span>

            <h2>
                Explore Books by Category
            </h2>

            <p>
                Discover thousands of books across literature, education,
                competitive exams, children’s reading, spirituality,
                business, and more.
            </p>

        </div>

        <!-- CATEGORY SLIDER -->

        <div class="category-slider-wrapper">

            <!-- LEFT ARROW -->

            <button class="category-arrow left-arrow">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- MARQUEE -->

            <div class="category-marquee">

                <div class="category-track">

                    <!-- CARD 1 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <h4>Tamil Literature</h4>

                        <p>
                            Classical novels, poetry, short stories,
                            and modern Tamil masterpieces.
                        </p>

                        <span class="book-count">
                            1,250+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- CARD 2 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <h4>Educational Books</h4>

                        <p>
                            School, college, academic references,
                            guides, and learning resources.
                        </p>

                        <span class="book-count">
                            2,000+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- CARD 3 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-medal"></i>
                        </div>

                        <h4>Competitive Exams</h4>

                        <p>
                            TNPSC, UPSC, SSC, Banking, Railway,
                            Defence, and other exam guides.
                        </p>

                        <span class="book-count">
                            950+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- CARD 4 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-child"></i>
                        </div>

                        <h4>Children's Books</h4>

                        <p>
                            Stories, activities, learning books,
                            and fun educational content.
                        </p>

                        <span class="book-count">
                            800+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- CARD 5 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-om"></i>
                        </div>

                        <h4>Spiritual Books</h4>

                        <p>
                            Religious teachings, philosophy,
                            devotion, and meditation guides.
                        </p>

                        <span class="book-count">
                            650+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- CARD 6 -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>

                        <h4>Business & Economics</h4>

                        <p>
                            Entrepreneurship, finance,
                            management, and leadership resources.
                        </p>

                        <span class="book-count">
                            720+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <!-- DUPLICATE FOR INFINITE LOOP -->

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <h4>Tamil Literature</h4>

                        <p>
                            Classical novels, poetry, short stories,
                            and modern Tamil masterpieces.
                        </p>

                        <span class="book-count">
                            1,250+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                    <div class="category-card">

                        <div class="category-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <h4>Educational Books</h4>

                        <p>
                            School, college, academic references,
                            guides, and learning resources.
                        </p>

                        <span class="book-count">
                            2,000+ Books
                        </span>

                        <a href="#" class="category-btn">
                            Explore Books
                        </a>

                    </div>

                </div>

            </div>

            <!-- RIGHT ARROW -->

            <button class="category-arrow right-arrow">
                <i class="fas fa-chevron-right"></i>
            </button>

        </div>

    </div>

</section>
    <!-- section 3 -->
     <!-- ===================================
     NEW ARRIVALS SECTION
=================================== -->

<section class="new-arrivals">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-tag">
                Fresh Collection
            </span>

            <h2>
                New Arrivals
            </h2>

            <p>
                Discover the latest Tamil books, trending novels,
                and newly released collections.
            </p>

        </div>

        <!-- SLIDER WRAPPER -->

        <div class="arrival-slider-wrapper">

            <!-- LEFT BUTTON -->

            <button class="arrival-arrow left-arrival">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- BOOK SLIDER -->

            <div class="book-slider">

                <div class="book-track">

                    <!-- BOOK 1 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/237/500/700" alt="Book">

                            <span class="book-badge">
                                New
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                Tamil Novel
                            </span>

                            <h3>
                                Ponniyin Selvan
                            </h3>

                            <p class="book-author">
                                By Kalki
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹499
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- BOOK 2 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/1015/500/700" alt="Book">

                            <span class="book-badge">
                                Bestseller
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                History
                            </span>

                            <h3>
                                Tamil History
                            </h3>

                            <p class="book-author">
                                By Scholar Publications
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹350
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- BOOK 3 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/1025/500/700" alt="Book">

                            <span class="book-badge">
                                Trending
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                Spiritual
                            </span>

                            <h3>
                                Bhagavad Gita
                            </h3>

                            <p class="book-author">
                                By Gita Press
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹299
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- BOOK 4 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/1040/500/700" alt="Book">

                            <span class="book-badge">
                                Popular
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                Poetry
                            </span>

                            <h3>
                                Bharathiyar Poems
                            </h3>

                            <p class="book-author">
                                By Subramania Bharathi
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹275
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- BOOK 5 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/1060/500/700" alt="Book">

                            <span class="book-badge">
                                Editor Choice
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                Children Books
                            </span>

                            <h3>
                                Kids Story World
                            </h3>

                            <p class="book-author">
                                By Tamil Kids Publications
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹320
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- BOOK 6 -->

                    <div class="book-card">

                        <div class="book-image">

                            <img src="https://picsum.photos/id/1074/500/700" alt="Book">

                            <span class="book-badge">
                                Latest
                            </span>

                            <div class="book-overlay">

                                <a href="#" class="quick-view">
                                    Quick View
                                </a>

                            </div>

                        </div>

                        <div class="book-content">

                            <span class="book-category">
                                Self Development
                            </span>

                            <h3>
                                Think Positive
                            </h3>

                            <p class="book-author">
                                By Success Books
                            </p>

                            <div class="book-footer">

                                <div class="book-price">
                                    ₹420
                                </div>

                                <button class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT BUTTON -->

            <button class="arrival-arrow right-arrival">
                <i class="fas fa-chevron-right"></i>
            </button>

        </div>

    </div>

</section>
<!-- section 4 -->
 <!-- ===================================
     BEST SELLERS SECTION
=================================== -->

<section class="best-sellers">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-subtitle">
                Best Sellers
            </span>

            <h2>
                Books Readers Love Most
            </h2>

            <p>
                Explore our most purchased and highly rated books
                from top authors and publishers.
            </p>

        </div>

        <!-- BOOK GRID -->

        <div class="best-books-grid">

            <!-- BOOK 1 -->

            <div class="best-book-card">

                <div class="best-seller-badge">
                    Bestseller
                </div>

                <div class="book-image">

                    <img src="https://placehold.co/600x800"
                        alt="Book">

                    <div class="book-overlay">

                        <a href="#" class="view-btn">
                            View Details
                        </a>

                    </div>

                </div>

                <div class="book-content">

                    <span class="book-category">
                        Tamil Historical
                    </span>

                    <h5>
                        Ponniyin Selvan
                    </h5>

                    <p class="author-name">
                        By Kalki Krishnamurthy
                    </p>

                    <div class="book-rating">

                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>

                        <span>
                            (4.8)
                        </span>

                    </div>

                    <div class="book-footer">

                        <div class="book-price">
                            ₹499
                        </div>

                        <button class="cart-btn">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </button>

                    </div>

                </div>

            </div>

            <!-- BOOK 2

            <div class="best-book-card">

                <div class="book-image">

                    <img src="https://placehold.co/600x800"
                        alt="Book">

                    <div class="book-overlay">

                        <a href="#" class="view-btn">
                            View Details
                        </a>

                    </div>

                </div>

                <div class="book-content">

                    <span class="book-category">
                        Self Development
                    </span>

                    <h5>
                        Atomic Habits
                    </h5>

                    <p class="author-name">
                        By James Clear
                    </p>

                    <div class="book-rating">

                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>

                        <span>
                            (5.0)
                        </span>

                    </div>

                    <div class="book-footer">

                        <div class="book-price">
                            ₹599
                        </div>

                        <button class="cart-btn">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </button>

                    </div>

                </div>

            </div> -->

            <!-- BOOK 3 -->

            <div class="best-book-card">

                <div class="book-image">

                    <img src="https://placehold.co/600x800"
                        alt="Book">

                    <div class="book-overlay">

                        <a href="#" class="view-btn">
                            View Details
                        </a>

                    </div>

                </div>

                <div class="book-content">

                    <span class="book-category">
                        Finance
                    </span>

                    <h5>
                        Rich Dad Poor Dad
                    </h5>

                    <p class="author-name">
                        By Robert Kiyosaki
                    </p>

                    <div class="book-rating">

                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>

                        <span>
                            (4.9)
                        </span>

                    </div>

                    <div class="book-footer">

                        <div class="book-price">
                            ₹450
                        </div>

                        <button class="cart-btn">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </button>

                    </div>

                </div>

            </div>

            <!-- BOOK 4 -->

            <div class="best-book-card">

                <div class="best-seller-badge">
                    Trending
                </div>

                <div class="book-image">

                    <img src="https://placehold.co/600x800"
                        alt="Book">

                    <div class="book-overlay">

                        <a href="#" class="view-btn">
                            View Details
                        </a>

                    </div>

                </div>

                <div class="book-content">

                    <span class="book-category">
                        Competitive Exam
                    </span>

                    <h5>
                        TNPSC Group 2 Guide
                    </h5>

                    <p class="author-name">
                        By Sakthi Publications
                    </p>

                    <div class="book-rating">

                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>

                        <span>
                            (4.2)
                        </span>

                    </div>

                    <div class="book-footer">

                        <div class="book-price">
                            ₹799
                        </div>

                        <button class="cart-btn">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
 <!-- section 5 -->
 <!-- =========================
     PUBLISHER SPOTLIGHT
========================= -->

<!-- ===================================
     PUBLISHER SPOTLIGHT
=================================== -->

<section class="publisher-spotlight">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-tag">
                Trusted Publishers
            </span>

            <h2>
                Publisher Spotlight
            </h2>

            <p>
                Explore books from leading Tamil publishers
                and discover premium literary collections.
            </p>

        </div>

        <!-- PUBLISHER GRID -->

        <div class="publisher-grid">

            <!-- CARD 1 -->

            <div class="publisher-card">

                <div class="publisher-logo">

                    <img src="https://placehold.co/220x220/png"
                        alt="Publisher Logo">

                </div>

                <div class="publisher-content">

                    <span class="publisher-label">
                        Tamil Literature
                    </span>

                    <h3>
                        Vikatan Publications
                    </h3>

                    <p>
                        Popular Tamil novels, magazines,
                        weekly editions and literary collections.
                    </p>

                    <a href="#" class="publisher-btn">
                        View Collection
                    </a>

                </div>

            </div>

            <!-- CARD 2 -->

            <div class="publisher-card">

                <div class="publisher-logo">

                    <img src="https://placehold.co/220x220/png"
                        alt="Publisher Logo">

                </div>

                <div class="publisher-content">

                    <span class="publisher-label">
                        Educational Books
                    </span>

                    <h3>
                        New Century Book House
                    </h3>

                    <p>
                        Educational, historical and awareness
                        publications for modern readers.
                    </p>

                    <a href="#" class="publisher-btn">
                        View Collection
                    </a>

                </div>

            </div>

            <!-- CARD 3 -->

            <div class="publisher-card">

                <div class="publisher-logo">

                    <img src="https://placehold.co/220x220/png"
                        alt="Publisher Logo">

                </div>

                <div class="publisher-content">

                    <span class="publisher-label">
                        Spiritual Collection
                    </span>

                    <h3>
                        Gita Press
                    </h3>

                    <p>
                        Spiritual books, devotional literature
                        and timeless philosophical writings.
                    </p>

                    <a href="#" class="publisher-btn">
                        View Collection
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- section 6 -->
 <!-- =========================
     AUTHOR SPOTLIGHT SECTION
========================= -->

<section class="author-spotlight">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-tag">
                Author Spotlight
            </span>

            <h2>
                Celebrating Great Tamil Authors
            </h2>

            <p>
                Discover legendary Tamil writers whose works continue to inspire generations of readers through literature, history, culture, and imagination.
            </p>

        </div>

        <!-- AUTHOR GRID -->

        <div class="author-grid">

            <!-- AUTHOR CARD -->

            <div class="author-card">

                <div class="author-image">

                    <img src="https://placehold.co/600x750"
                        alt="Kalki Krishnamurthy">

                </div>

                <div class="author-content">

                    <span class="author-role">
                        Historical Novelist
                    </span>

                    <h3>
                        Kalki Krishnamurthy
                    </h3>

                    <p class="author-quote">
                        “Literature preserves the soul of a civilization and inspires future generations.”
                    </p>

                    <div class="author-books">
                        <strong>Famous Works:</strong>
                        Ponniyin Selvan, Sivagamiyin Sabatham
                    </div>

                    <div class="author-social">

                        <a href="#">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-instagram"></i>
                        </a>

                    </div>

                </div>

            </div>

            <!-- AUTHOR CARD -->

            <div class="author-card">

                <div class="author-image">

                    <img src="https://placehold.co/600x750"
                        alt="Subramania Bharati">

                </div>

                <div class="author-content">

                    <span class="author-role">
                        Poet & Freedom Thinker
                    </span>

                    <h3>
                        Subramania Bharati
                    </h3>

                    <p class="author-quote">
                        “Knowledge, courage, and unity are the pillars of a progressive society.”
                    </p>

                    <div class="author-books">
                        <strong>Famous Works:</strong>
                        Kuyil Pattu, Panchali Sabatham
                    </div>

                    <div class="author-social">

                        <a href="#">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-instagram"></i>
                        </a>

                    </div>

                </div>

            </div>

            <!-- AUTHOR CARD -->

            <div class="author-card">

                <div class="author-image">

                    <img src="https://placehold.co/600x750"
                        alt="Sujatha Rangarajan">

                </div>

                <div class="author-content">

                    <span class="author-role">
                        Science & Fiction Writer
                    </span>

                    <h3>
                        Sujatha Rangarajan
                    </h3>

                    <p class="author-quote">
                        “Technology and imagination together can transform the future.”
                    </p>

                    <div class="author-books">
                        <strong>Famous Works:</strong>
                        En Iniya Iyanthira, Meendum Jeano
                    </div>

                    <div class="author-social">

                        <a href="#">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-instagram"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- section 7 -->
 <!-- =========================
     VIDEO SECTION
========================= -->

<section class="video-section">

    <div class="container">

        <!-- SECTION HEADER -->

        <div class="section-header">

            <span class="section-tag">
                Video Library
            </span>

            <h2>
                Stories Beyond The Pages
            </h2>

            <p>
                Watch book trailers, author interviews, literary discussions, and exclusive publishing insights.
            </p>

        </div>

        <!-- VIDEO GRID -->

        <div class="video-grid">

            <!-- VIDEO CARD -->

            <div class="video-card">

                <div class="video-wrapper">

                    <img src="https://placehold.co/800x500"
                        alt="Video Thumbnail">

                    <div class="video-overlay">

                        <button class="play-btn">
                            <i class="fas fa-play"></i>
                        </button>

                    </div>

                </div>

                <div class="video-content">

                    <span class="video-tag">
                        Book Trailer
                    </span>

                    <h3>
                        Ponniyin Selvan Book Trailer
                    </h3>

                    <p>
                        Discover the legendary historical masterpiece through an engaging cinematic experience.
                    </p>

                </div>

            </div>

            <!-- VIDEO CARD -->

            <div class="video-card">

                <div class="video-wrapper">

                    <img src="https://placehold.co/800x500"
                        alt="Video Thumbnail">

                    <div class="video-overlay">

                        <button class="play-btn">
                            <i class="fas fa-play"></i>
                        </button>

                    </div>

                </div>

                <div class="video-content">

                    <span class="video-tag">
                        Author Interview
                    </span>

                    <h3>
                        Exclusive Author Conversation
                    </h3>

                    <p>
                        Explore the inspirations, writing journey, and creative process behind bestselling books.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- section 9 -->
 <!-- =========================
     TESTIMONIALS SECTION
========================= -->

<section class="testimonials-section">

    <div class="testimonial-container">

        <!-- SECTION HEADER -->

        <div class="testimonial-header">

            <span class="testimonial-tag">
                Reader Feedback
            </span>

            <h2>
                What Readers Say
            </h2>

            <p>
                Genuine feedback from Tamil readers, students and book lovers across different cities.
            </p>

        </div>

        <!-- TESTIMONIAL SLIDER -->

        <div class="testimonial-slider">

            <!-- TESTIMONIAL CARD -->

            <div class="testimonial-card active-testimonial">

                <div class="google-icon">
                    <i class="fa-brands fa-google"></i>
                </div>

                

                <p class="testimonial-text">
                    Excellent Tamil book collections with fast delivery and premium packaging quality.
                </p>

                <div class="testimonial-user">

                    <img src="https://placehold.co/120x120"
                        alt="User">

                    <div>

                        <h4>
                            Kumar
                        </h4>

                        <span>
                            Chennai
                        </span>

                    </div>
                    <div class="testimonial-stars">
                    ★★★★★
                </div>

                </div>

            </div>

            <!-- TESTIMONIAL CARD -->

            <div class="testimonial-card">

                <div class="google-icon">
                    <i class="fa-brands fa-google"></i>
                </div>

                

                <p class="testimonial-text">
                    One of the best platforms to buy Tamil novels and literature books online.
                </p>

                <div class="testimonial-user">

                    <img src="https://placehold.co/120x120"
                        alt="User">

                    <div>

                        <h4>
                            Priya Shankar
                        </h4>

                        <span>
                            Coimbatore
                        </span>

                    </div>
                    <div class="testimonial-stars">
                    ★★★★★
                </div>

                </div>

            </div>

            <!-- TESTIMONIAL CARD -->

            <div class="testimonial-card">

                <div class="google-icon">
                    <i class="fa-brands fa-google"></i>
                </div>

                

                <p class="testimonial-text">
                    Amazing collection of spiritual and historical books with a smooth shopping experience.
                </p>

                <div class="testimonial-user">

                    <img src="https://placehold.co/120x120"
                        alt="User">

                    <div>

                        <h4>
                            Dinesh Raj
                        </h4>

                        <span>
                            Madurai
                        </span>

                    </div>
                    <div class="testimonial-stars">
                    ★★★★★
                </div>

                </div>

            </div>

        </div>

        <!-- DOTS -->

        <div class="testimonial-dots">

            <span class="testimonial-dot active-dot"></span>
            <span class="testimonial-dot"></span>
            <span class="testimonial-dot"></span>

        </div>

    </div>

</section>
<!-- section 10 -->
 <!-- =========================
     CONTACT CTA + NEWSLETTER
========================= -->

<section class="contact-newsletter-section">

    <div class="container">

        <div class="contact-newsletter-wrapper">

            <!-- LEFT CONTENT -->

            <div class="contact-content">

                <span class="contact-tag">
                    Contact Us
                </span>

                <h2>
                    Let’s Build Your Reading Journey Together
                </h2>

                <p>
                    Have questions about books, publishers, orders, or recommendations? 
                    Reach out to our team and stay updated with new arrivals and exclusive offers.
                </p>

                <div class="contact-info">

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>

                        <div>
                            <h5>Call Us</h5>
                            <span>+91 98765 43210</span>
                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>

                        <div>
                            <h5>Email Us</h5>
                            <span>support@bookstore.com</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT FORM -->

            <div class="newsletter-box">

                <span class="newsletter-mini-tag">
                    Newsletter
                </span>

                <h3>
                    Subscribe Now
                </h3>

                <p>
                    Get updates on trending books, offers, and literary events.
                </p>

                <form id="newsletterForm">

                    <div class="input-group-box">

                        <input 
                            type="text" 
                            placeholder="Your Name"
                            required>

                    </div>

                    <div class="input-group-box">

                        <input 
                            type="email" 
                            placeholder="Your Email Address"
                            required>

                    </div>

                    <button type="submit" class="subscribe-btn">

                        Subscribe Now

                    </button>

                    <div class="success-message">
                        Successfully Subscribed!
                    </div>

                </form>

            </div>

        </div>

    </div>

</section>


<?php include "layouts/footer.php"; ?>