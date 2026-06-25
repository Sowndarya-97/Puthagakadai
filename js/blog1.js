/* =========================================
COMMON BLOG JS
File : js/blog1.js
Use same for blog2.js also
========================================= */

document.addEventListener("DOMContentLoaded",()=>{

    const cards = document.querySelectorAll(
        ".related-card,.blog-main-content,.blog-newsletter"
    );

    cards.forEach((card,index)=>{

        card.style.opacity="0";
        card.style.transform="translateY(40px)";
        card.style.transition="0.6s ease";

        setTimeout(()=>{

            card.style.opacity="1";
            card.style.transform="translateY(0)";

        },200 * index);

    });

});