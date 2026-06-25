<?php

$pageTitle = "Puthagakadai";

/* Page Specific CSS */
$pageCss = [
    "authors.css"
];

/* Page Specific JS */
$pageJs = [
    "authors.js"
];

include "layouts/header.php";

?>


    <!-- =========================
         AUTHORS HERO SECTION
    ========================= -->

    <section class="authors-hero">

        <div class="container">

            <div class="authors-hero-content">

                <span class="hero-tag">
                    Discover Legendary Writers
                </span>

                <h1>
                    Explore Tamil Authors & Their Masterpieces
                </h1>

                <p>
                    Discover famous Tamil writers, explore their literary journey,
                    popular works, and timeless book collections.
                </p>

            </div>

        </div>

    </section>

    <!-- =========================
         AUTHOR LISTING SECTION
    ========================= -->

    <section class="authors-listing">

        <div class="container">

            <!-- TOP FILTERS -->

            <div class="authors-filter-wrapper">

                <!-- SEARCH -->

                <div class="author-search-box">

                    <i class="fas fa-search"></i>

                    <input type="text"
                        id="authorSearch"
                        placeholder="Search authors...">

                </div>

                <!-- CATEGORY FILTER -->

                <select id="authorCategory">

                    <option value="all">
                        All Categories
                    </option>

                    <option value="Historical">
                        Historical
                    </option>

                    <option value="Poetry">
                        Poetry
                    </option>

                    <option value="Science">
                        Science Fiction
                    </option>

                </select>

            </div>

            <!-- ALPHABET FILTER -->

            <div class="alphabet-filter"
                id="alphabetFilter">

            </div>

            <!-- AUTHORS GRID -->

            <div class="row g-4 mt-2"
                id="authorsGrid">

                <!-- AUTHOR -->

                <div class="col-lg-4 col-md-6 author-item"
                    data-name="Kalki Krishnamurthy"
                    data-category="Historical">

                    <div class="author-card">

                        <div class="author-image">

                            <img src="https://placehold.co/500x600"
                                alt="Author">

                        </div>

                        <div class="author-content">

                            <span class="author-category">
                                Historical
                            </span>

                            <h3>
                                Kalki Krishnamurthy
                            </h3>

                            <p>
                                Famous Tamil historical novelist and journalist.
                            </p>

                            <button class="view-profile-btn"
                                onclick="openAuthorProfile('kalki')">

                                View Profile

                            </button>

                        </div>

                    </div>

                </div>

                <!-- AUTHOR -->

                <div class="col-lg-4 col-md-6 author-item"
                    data-name="Subramania Bharati"
                    data-category="Poetry">

                    <div class="author-card">

                        <div class="author-image">

                            <img src="https://placehold.co/500x600"
                                alt="Author">

                        </div>

                        <div class="author-content">

                            <span class="author-category">
                                Poetry
                            </span>

                            <h3>
                                Subramania Bharati
                            </h3>

                            <p>
                                Revolutionary Tamil poet and freedom thinker.
                            </p>

                            <button class="view-profile-btn"
                                onclick="openAuthorProfile('bharathi')">

                                View Profile

                            </button>

                        </div>

                    </div>

                </div>

                <!-- AUTHOR -->

                <div class="col-lg-4 col-md-6 author-item"
                    data-name="Sujatha Rangarajan"
                    data-category="Science">

                    <div class="author-card">

                        <div class="author-image">

                            <img src="https://placehold.co/500x600"
                                alt="Author">

                        </div>

                        <div class="author-content">

                            <span class="author-category">
                                Science Fiction
                            </span>

                            <h3>
                                Sujatha Rangarajan
                            </h3>

                            <p>
                                Modern Tamil science fiction and thriller writer.
                            </p>

                            <button class="view-profile-btn"
                                onclick="openAuthorProfile('sujatha')">

                                View Profile

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =========================
         AUTHOR POPUP
    ========================= -->

    <div class="author-popup"
        id="authorPopup">

        <div class="popup-overlay"
            onclick="closePopup()"></div>

        <div class="popup-content">

            <!-- CLOSE -->

            <button class="close-popup"
                onclick="closePopup()">

                <i class="fas fa-times"></i>

            </button>

            <!-- TOP -->

            <div class="popup-top">

                <div class="popup-author-image">

                    <img id="popupImage"
                        src="https://placehold.co/500x650"
                        alt="Author">

                </div>

                <div class="popup-author-content">

                    <span class="popup-tag">
                        Author Biography
                    </span>

                    <h2 id="popupName">
                        Kalki Krishnamurthy
                    </h2>

                    <span class="popup-role"
                        id="popupRole">

                        Historical Novelist

                    </span>

                    <p id="popupDescription">
                        Famous Tamil writer known for historical novels and literary excellence.
                    </p>

                </div>

            </div>

            <!-- POPULAR WORKS -->

            <div class="popup-books-section">

                <div class="popup-books-header">

                    <h3>
                        Popular Works
                    </h3>

                </div>

                <div class="popup-books-grid"
                    id="popupBooks">

                </div>

            </div>

        </div>

    </div>

    


<?php include "layouts/footer.php"; ?>