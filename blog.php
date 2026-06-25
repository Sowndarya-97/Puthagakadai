<?php

// =====================================
// GET BLOG PARAMETER
// =====================================

$blog = $_GET['blog'] ?? '';


// =====================================
// LOAD CSS & JS
// =====================================

if ($blog) {

    $pageCss = [
        "blog{$blog}.css"
    ];

    $pageJs = [
        "blog{$blog}.js"
    ];

} else {

    $pageCss = [
        "blog.css"
    ];

    $pageJs = [
        "blog.js"
    ];

}


// =====================================
// HEADER
// =====================================

include 'layouts/header.php';

$currentPage = "Blogs";


// =====================================
// LOAD BLOG FILE
// =====================================

if ($blog) {

    $file = "Blog/blog{$blog}.php";

    if (file_exists($file)) {

        require $file;

    } else {

        echo '
        <section style="padding:100px 20px;text-align:center;">
            <h2>Blog Not Found</h2>
            <p>The requested blog does not exist.</p>
        </section>';

    }

} else {

    require 'blog-list.php';

}


// =====================================
// FOOTER
// =====================================

include 'layouts/footer.php';

?>