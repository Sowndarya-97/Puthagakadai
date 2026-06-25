<?php

$pageTitle = "Puthagakadai";

/* Page Specific CSS */
$pageCss = [
    "publisher.css"
];

/* Page Specific JS */
$pageJs = [
    "publisher.js"
];

include "layouts/header.php";

?>


    <!-- =========================
         HERO SECTION
    ========================= -->

    <section class="publishers-hero">

        <div class="container">

            <div class="publishers-hero-content">

                <span class="hero-tag">
                    Trusted Tamil Publishers
                </span>

                <h1>
                    Explore Leading Tamil Publishing Houses
                </h1>

                <p>
                    Discover renowned publishers, explore featured book collections,
                    literary releases, educational books and timeless Tamil classics.
                </p>

            </div>

        </div>

    </section>

    <!-- =========================
         PUBLISHERS SECTION
    ========================= -->

    <section class="publishers-section">

        <div class="container">

            <!-- FILTERS -->

            <div class="publishers-top-filter">

                <!-- SEARCH -->

                <div class="publisher-search-box">

                    <i class="fas fa-search"></i>

                    <input type="text"
                        id="publisherSearch"
                        placeholder="Search publishers...">

                </div>

                <!-- FILTER -->

                <select id="publisherFilter">

                    <option value="all">
                        All Publishers
                    </option>

                    <option value="Literature">
                        Literature
                    </option>

                    <option value="Education">
                        Education
                    </option>

                    <option value="Spiritual">
                        Spiritual
                    </option>

                </select>

            </div>

            <!-- PUBLISHERS GRID -->

            <div class="row g-4"
                id="publishersGrid">

                <!-- CARD -->

                <div class="col-lg-4 col-md-6 publisher-item"
                    data-category="Literature"
                    data-name="Vikatan Publications">

                    <div class="publisher-card">

                        <div class="publisher-logo">

                            <img src="https://placehold.co/300x300"
                                alt="Publisher">

                        </div>

                        <div class="publisher-content">

                            <span class="publisher-category">
                                Literature
                            </span>

                            <h3>
                                Vikatan Publications
                            </h3>

                            <p>
                                Popular Tamil novels, magazines and literary books.
                            </p>

                            <button class="publisher-btn"
                                onclick="openPublisher('vikatan')">

                                View Publisher

                            </button>

                        </div>

                    </div>

                </div>

                <!-- CARD -->

                <div class="col-lg-4 col-md-6 publisher-item"
                    data-category="Education"
                    data-name="New Century Book House">

                    <div class="publisher-card">

                        <div class="publisher-logo">

                            <img src="https://placehold.co/300x300"
                                alt="Publisher">

                        </div>

                        <div class="publisher-content">

                            <span class="publisher-category">
                                Education
                            </span>

                            <h3>
                                New Century Book House
                            </h3>

                            <p>
                                Educational and academic Tamil publications.
                            </p>

                            <button class="publisher-btn"
                                onclick="openPublisher('newcentury')">

                                View Publisher

                            </button>

                        </div>

                    </div>

                </div>

                <!-- CARD -->

                <div class="col-lg-4 col-md-6 publisher-item"
                    data-category="Spiritual"
                    data-name="Gita Press">

                    <div class="publisher-card">

                        <div class="publisher-logo">

                            <img src="https://placehold.co/300x300"
                                alt="Publisher">

                        </div>

                        <div class="publisher-content">

                            <span class="publisher-category">
                                Spiritual
                            </span>

                            <h3>
                                Gita Press
                            </h3>

                            <p>
                                Spiritual books and devotional Tamil literature.
                            </p>

                            <button class="publisher-btn"
                                onclick="openPublisher('gitapress')">

                                View Publisher

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =========================
         POPUP
    ========================= -->

    <div class="publisher-popup"
        id="publisherPopup">

        <div class="popup-overlay"
            onclick="closePopup()"></div>

        <div class="publisher-popup-content">

            <!-- CLOSE -->

            <button class="popup-close"
                onclick="closePopup()">

                <i class="fas fa-times"></i>

            </button>

            <!-- TOP -->

            <div class="popup-top-section">

                <!-- IMAGE -->

                <div class="popup-left">

                    <img id="popupLogo"
                        src="https://placehold.co/500x500"
                        alt="Publisher">

                </div>

                <!-- CONTENT -->

                <div class="popup-right">

                    <span class="popup-small-tag">
                        Featured Publisher
                    </span>

                    <h2 id="popupTitle">
                        Vikatan Publications
                    </h2>

                    <span class="popup-founded"
                        id="popupFounded">

                        Founded in 1928

                    </span>

                    <p id="popupDescription">
                        Publisher description here.
                    </p>

                    <!-- HIGHLIGHTS -->

                    <div class="publisher-highlights">

                        <div class="highlight-box">

                            <i class="fas fa-book-open"></i>

                            <span>
                                5000+ Books Published
                            </span>

                        </div>

                        <div class="highlight-box">

                            <i class="fas fa-users"></i>

                            <span>
                                Trusted Tamil Readers
                            </span>

                        </div>

                        <div class="highlight-box">

                            <i class="fas fa-star"></i>

                            <span>
                                Bestselling Collections
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- FEATURED RELEASES -->

            <div class="featured-books-section">

                <div class="featured-books-header">

                    <h3>
                        Featured Releases
                    </h3>

                </div>

                <div class="featured-books-grid"
                    id="popupBooks">

                </div>

            </div>

        </div>

    </div>

    


<?php include "layouts/footer.php"; ?>