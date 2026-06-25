<?php

$pageTitle = "Puthagakadai";

/* Page Specific CSS */
$pageCss = [
    "contact.css"
];

/* Page Specific JS */
$pageJs = [
    "contact.js"
];

include "layouts/header.php";

?>



<!-- =========================
     CONTACT HERO SECTION
========================= -->

<section class="contact-hero">

    <div class="contact-hero-overlay"></div>

    <div class="container">

        <div class="contact-hero-content">

            <span class="contact-tag">
                Get In Touch
            </span>

            <h1>
                Contact Puthagakadai
            </h1>

            <p>
                We'd love to hear from you. Reach out for book inquiries, publisher collaborations, bulk orders, support, or any assistance regarding our Tamil book collections.
            </p>

        </div>

    </div>

</section>

<!-- =========================
     CONTACT INFO SECTION
========================= -->

<section class="contact-info-section">

    <div class="container">

        <div class="contact-grid">

            <!-- LEFT SIDE -->

            <div class="contact-left">

                <div class="section-title">

                    <span>
                        Contact Information
                    </span>

                    <h2>
                        Let’s Start A Conversation
                    </h2>

                    <p>
                        Our team is ready to assist readers, publishers, schools, libraries, and book lovers with complete support and guidance.
                    </p>

                </div>

                <div class="info-wrapper">

                    <!-- ITEM -->

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div class="info-content">

                            <h4>
                                Store Address
                            </h4>

                            <p>
                                24 Anna Salai, T. Nagar,<br>
                                Chennai - 600017, Tamil Nadu
                            </p>

                        </div>

                    </div>

                    <!-- ITEM -->

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div class="info-content">

                            <h4>
                                Phone Number
                            </h4>

                            <p>
                                +91 98765 43210<br>
                                +91 91234 56789
                            </p>

                        </div>

                    </div>

                    <!-- ITEM -->

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div class="info-content">

                            <h4>
                                Email Address
                            </h4>

                            <p>
                                support@puthagakadai.com<br>
                                sales@puthagakadai.com
                            </p>

                        </div>

                    </div>

                    <!-- ITEM -->

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <div class="info-content">

                            <h4>
                                Working Hours
                            </h4>

                            <p>
                                Monday - Saturday : 9:00 AM - 8:00 PM<br>
                                Sunday : 10:00 AM - 5:00 PM
                            </p>

                        </div>

                    </div>

                    <!-- ITEM -->

                    <div class="info-card">

                        <div class="info-icon">
                            <i class="fa-solid fa-calendar-xmark"></i>
                        </div>

                        <div class="info-content">

                            <h4>
                                Holiday Information
                            </h4>

                            <p>
                                Closed on major public holidays and festival occasions.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="contact-right">

                <div class="contact-form-card">

                    <span class="form-tag">
                        Send Message
                    </span>

                    <h3>
                        Contact Form
                    </h3>

                    <form id="contactForm">

                        <div class="form-group">

                            <input type="text" placeholder="Your Name" required>

                        </div>

                        <div class="form-group">

                            <input type="email" placeholder="Email Address" required>

                        </div>

                        <div class="form-group">

                            <input type="tel" placeholder="Phone Number">

                        </div>

                        <div class="form-group">

                            <select required>

                                <option value="">
                                    Select Subject
                                </option>

                                <option>
                                    Book Inquiry
                                </option>

                                <option>
                                    Bulk Order
                                </option>

                                <option>
                                    Publisher Support
                                </option>

                                <option>
                                    Customer Support
                                </option>

                            </select>

                        </div>

                        <div class="form-group">

                            <textarea rows="5" placeholder="Write Your Message..." required></textarea>

                        </div>

                        <button type="submit" class="contact-btn">

                            Send Message

                            <i class="fa-solid fa-paper-plane"></i>

                        </button>

                    </form>

                    <div class="success-message" id="successMessage">

                        Message sent successfully!

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================
     MAP SECTION
========================= -->

<section class="map-section">

    <iframe
        src="https://maps.google.com/maps?q=chennai&t=&z=13&ie=UTF8&iwloc=&output=embed"
        allowfullscreen>
    </iframe>

</section>




<?php include "layouts/footer.php"; ?>