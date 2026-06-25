/* =========================
   HERO SLIDER
========================= */

const slides = document.querySelectorAll(".hero-slide");
const dots = document.querySelectorAll(".dot");

const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");

let currentSlide = 0;

/* =========================
   SHOW SLIDE
========================= */

function showSlide(index){

    slides.forEach((slide) => {
        slide.classList.remove("active");
    });

    dots.forEach((dot) => {
        dot.classList.remove("active");
    });

    slides[index].classList.add("active");
    dots[index].classList.add("active");
}

/* =========================
   NEXT SLIDE
========================= */

function nextSlide(){

    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide = 0;
    }

    showSlide(currentSlide);
}

/* =========================
   PREV SLIDE
========================= */

function prevSlide(){

    currentSlide--;

    if(currentSlide < 0){
        currentSlide = slides.length - 1;
    }

    showSlide(currentSlide);
}

/* =========================
   BUTTON EVENTS
========================= */

nextBtn.addEventListener("click", nextSlide);

prevBtn.addEventListener("click", prevSlide);

/* =========================
   DOT EVENTS
========================= */

dots.forEach((dot,index)=>{

    dot.addEventListener("click",()=>{

        currentSlide = index;

        showSlide(currentSlide);
    });

});

/* =========================
   AUTO SLIDE
========================= */

setInterval(()=>{

    nextSlide();

},5000);


//section 1


/* ===================================
   BOOK DATA
=================================== */

const books = [

{
    title:"Modern Literature",
    category:"Literature",
    desc:"Explore timeless literature and storytelling classics from renowned authors."
},

{
    title:"Competitive Exam Guide",
    category:"Competitive",
    desc:"Prepare for government and entrance exams with expert curated books."
},

{
    title:"Kids Learning World",
    category:"Children",
    desc:"Fun educational books specially designed for children and young readers."
},

{
    title:"Advanced Science",
    category:"Education",
    desc:"Academic books for schools, colleges, and higher education students."
},

{
    title:"English Grammar Mastery",
    category:"Education",
    desc:"Improve your grammar and communication skills with practical lessons."
},

{
    title:"Tamil Classics",
    category:"Literature",
    desc:"Discover traditional and modern Tamil literary masterpieces."
}

];


/* ===================================
   ELEMENTS
=================================== */

const resultContainer =
document.getElementById("bookResults");

const filterButtons =
document.querySelectorAll(".filter-btn");

const searchInput =
document.getElementById("searchInput");


/* ===================================
   CURRENT CATEGORY
=================================== */

let currentCategory = "all";


/* ===================================
   DISPLAY BOOKS
=================================== */

function displayBooks(){

    const keyword =
    searchInput.value.toLowerCase();

    resultContainer.innerHTML = "";

    const filteredBooks = books.filter(book => {

        const matchCategory =
            currentCategory === "all" ||
            book.category === currentCategory;

        const matchSearch =
            book.title.toLowerCase().includes(keyword) ||
            book.category.toLowerCase().includes(keyword) ||
            book.desc.toLowerCase().includes(keyword);

        return matchCategory && matchSearch;
    });

    /* NO RESULTS */

    if(filteredBooks.length === 0){

        resultContainer.innerHTML = `

        <div class="col-12 text-center">

            <div class="book-result-card">

                <h5>No Books Found</h5>

                <p>
                    Try searching with another keyword.
                </p>

            </div>

        </div>

        `;

        return;
    }

    /* SHOW BOOKS */

    filteredBooks.forEach(book => {

        resultContainer.innerHTML += `

        <div class="col-lg-4 col-md-6">

            <div class="book-result-card">

                <span class="book-category">
                    ${book.category}
                </span>

                <h5>
                    ${book.title}
                </h5>

                <p>
                    ${book.desc}
                </p>

            </div>

        </div>

        `;
    });
}


/* ===================================
   FILTER BUTTONS
=================================== */

filterButtons.forEach(button => {

    button.addEventListener("click", () => {

        currentCategory =
        button.dataset.category;

        displayBooks();
    });
});


/* ===================================
   SEARCH FUNCTION
=================================== */

searchInput.addEventListener("keyup", () => {

    displayBooks();

});


/* ===================================
   INITIAL LOAD
=================================== */

displayBooks();


//section 2


/* ===================================
   CATEGORY SLIDER
=================================== */

const marquee =
document.querySelector(".category-marquee");

const track =
document.querySelector(".category-track");

const leftBtn =
document.querySelector(".left-arrow");

const rightBtn =
document.querySelector(".right-arrow");

/* ===================================
   PAUSE ON HOVER
=================================== */

marquee.addEventListener("mouseenter",()=>{

    track.style.animationPlayState = "paused";

});

marquee.addEventListener("mouseleave",()=>{

    track.style.animationPlayState = "running";

});

/* ===================================
   LEFT BUTTON
=================================== */

leftBtn.addEventListener("click",()=>{

    track.style.animationPlayState = "paused";

    marquee.scrollBy({
        left:-350,
        behavior:"smooth"
    });

});

/* ===================================
   RIGHT BUTTON
=================================== */

rightBtn.addEventListener("click",()=>{

    track.style.animationPlayState = "paused";

    marquee.scrollBy({
        left:350,
        behavior:"smooth"
    });

});


//section 3


/* ===================================
   BOOK SLIDER
=================================== */

const bookTrack =
document.querySelector(".book-track");

const leftArrival =
document.querySelector(".left-arrival");

const rightArrival =
document.querySelector(".right-arrival");

/* ===================================
   RIGHT MOVE
=================================== */

rightArrival.addEventListener("click",()=>{

    document.querySelector(".book-slider")
    .scrollBy({
        left:350,
        behavior:"smooth"
    });

});

/* ===================================
   LEFT MOVE
=================================== */

leftArrival.addEventListener("click",()=>{

    document.querySelector(".book-slider")
    .scrollBy({
        left:-350,
        behavior:"smooth"
    });

});


//section 4


/* ===================================
   CARD HOVER EFFECT
=================================== */

const bestSellerCards =
document.querySelectorAll(".best-book-card");

bestSellerCards.forEach(card=>{

    card.addEventListener("mouseenter",()=>{

        card.style.transition = ".4s ease";

    });

});


//section 5


/* ===================================
   PUBLISHER CARD ANIMATION
=================================== */

const publisherCards =
document.querySelectorAll(".publisher-card");

publisherCards.forEach(card=>{

    card.addEventListener("mouseenter",()=>{

        card.style.transition = ".4s ease";

    });

});

//section 6
/* =========================
   AUTHOR CARD ANIMATION
========================= */

const authorCards = document.querySelectorAll(".author-card");

authorCards.forEach((card, index) => {

    card.style.opacity = "0";
    card.style.transform = "translateY(60px)";

    setTimeout(() => {

        card.style.transition = "0.8s ease";

        card.style.opacity = "1";
        card.style.transform = "translateY(0)";

    }, index * 200);

});


//section 7
/* =========================
   VIDEO CARD ANIMATION
========================= */

const videoCards = document.querySelectorAll(".video-card");

videoCards.forEach((card, index) => {

    card.style.opacity = "0";
    card.style.transform = "translateY(60px)";

    setTimeout(() => {

        card.style.transition = "0.8s ease";

        card.style.opacity = "1";
        card.style.transform = "translateY(0)";

    }, index * 250);

});

/* =========================
   PLAY BUTTON EFFECT
========================= */

const playButtons = document.querySelectorAll(".play-btn");

playButtons.forEach((button) => {

    button.addEventListener("click", () => {

        button.innerHTML = '<i class="fas fa-pause"></i>';

        setTimeout(() => {

            button.innerHTML = '<i class="fas fa-play"></i>';

        }, 1200);

    });

});





// section 9
/* =========================
   TESTIMONIAL AUTO SLIDER
========================= */

const testimonialCards = document.querySelectorAll(".testimonial-card");
const testimonialDots = document.querySelectorAll(".testimonial-dot");

let testimonialIndex = 0;

/* SHOW TESTIMONIAL */

function showTestimonial(index){

    testimonialCards.forEach((card) => {
        card.classList.remove("active-testimonial");
    });

    testimonialDots.forEach((dot) => {
        dot.classList.remove("active-dot");
    });

    testimonialCards[index].classList.add("active-testimonial");
    testimonialDots[index].classList.add("active-dot");
}

/* AUTO SLIDE */

function autoSlideTestimonials(){

    testimonialIndex++;

    if(testimonialIndex >= testimonialCards.length){
        testimonialIndex = 0;
    }

    showTestimonial(testimonialIndex);
}

/* AUTO PLAY */

setInterval(autoSlideTestimonials, 4000);

/* DOT CLICK */

testimonialDots.forEach((dot, index) => {

    dot.addEventListener("click", () => {

        testimonialIndex = index;

        showTestimonial(testimonialIndex);

    });

});


//section 10
/* =========================
   NEWSLETTER FORM
========================= */

const newsletterForm = document.getElementById("newsletterForm");

const successMessage = document.querySelector(".success-message");

newsletterForm.addEventListener("submit", function(e){

    e.preventDefault();

    successMessage.style.display = "block";

    newsletterForm.reset();

    setTimeout(() => {

        successMessage.style.display = "none";

    },3000);

});