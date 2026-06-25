<?php

$pageTitle = "Puthagakadai";

/* Page Specific CSS */
$pageCss = [
    "sign.css"
];

/* Page Specific JS */
$pageJs = [
    "sign.js"
];

include "layouts/header.php";

?>

<!-- =========================
     LOGIN REGISTER SECTION
========================= -->

<section class="auth-section">

    <div class="auth-container" id="authContainer">

        <!-- LEFT PANEL -->

        <div class="auth-info-panel">

            <div class="auth-overlay"></div>

            <div class="auth-info-content">

                <span class="auth-tag">
                    Welcome To Puthagakadai
                </span>

                <h2>
                    Discover The World Of Tamil Books
                </h2>

                <p>
                    Explore premium Tamil literature, educational books, spiritual collections, novels, children stories, and bestsellers from trusted publishers across Tamil Nadu.
                </p>

                <!-- <div class="auth-features">

                    <div class="feature-item">

                        <i class="fa-solid fa-book-open"></i>

                        <span>
                            10,000+ Tamil Books
                        </span>

                    </div>

                    <div class="feature-item">

                        <i class="fa-solid fa-truck-fast"></i>

                        <span>
                            Fast Delivery Across India
                        </span>

                    </div>

                    <div class="feature-item">

                        <i class="fa-solid fa-award"></i>

                        <span>
                            Trusted Tamil Publishers
                        </span>

                    </div>

                </div>
 -->
                <div class="auth-image">

                    <img src="https://placehold.co/500x350/png" alt="Books">

                </div>

            </div>

        </div>

        <!-- RIGHT PANEL -->

        <div class="auth-form-panel">

            <!-- TAB BUTTONS -->

            <div class="auth-tabs">

                <button class="tab-btn active" id="loginTab">
                    Sign In
                </button>

                <button class="tab-btn" id="registerTab">
                    Sign Up
                </button>

            </div>

            <!-- LOGIN FORM -->

            <div class="auth-form active-form" id="loginForm">

                <span class="form-subtitle">
                    Welcome Back
                </span>

                <h3>
                    Sign In To Continue
                </h3>

                <form>

                    <div class="input-group">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            placeholder="Email Address"
                            required>

                    </div>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            placeholder="Password"
                            required>

                    </div>

                    <div class="form-options">

                        <label>

                            <input type="checkbox">

                            Remember Me

                        </label>

                        <a href="#">
                            Forgot Password?
                        </a>

                    </div>

                    <button type="submit" class="auth-btn">

                        Sign In

                    </button>

                </form>

            </div>

            <!-- REGISTER FORM -->

            <div class="auth-form" id="registerForm">

                <span class="form-subtitle">
                    Create Account
                </span>

                <h3>
                    Join Puthagakadai
                </h3>

                <form>

                    <div class="input-group">

                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            placeholder="Full Name"
                            required>

                    </div>

                    <div class="input-group">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            placeholder="Email Address"
                            required>

                    </div>

                    <div class="input-group">

                        <i class="fa-solid fa-phone"></i>

                        <input
                            type="tel"
                            placeholder="Phone Number">

                    </div>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            placeholder="Create Password"
                            required>

                    </div>

                    <button type="submit" class="auth-btn">

                        Create Account

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>






<?php include "layouts/footer.php"; ?>