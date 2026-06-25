/* =========================
   CONTACT FORM
========================= */

const contactForm = document.getElementById("contactForm");
const successMessage = document.getElementById("successMessage");

contactForm.addEventListener("submit", function(e){

    e.preventDefault();

    successMessage.style.display = "block";

    setTimeout(() => {

        successMessage.style.display = "none";

    }, 4000);

    contactForm.reset();

});

/* =========================
   SCROLL REVEAL
========================= */

const cards = document.querySelectorAll(
    ".info-card, .contact-form-card"
);

const observer = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";

        }

    });

},{
    threshold:0.2
});

cards.forEach((card)=>{

    card.style.opacity = "0";
    card.style.transform = "translateY(40px)";
    card.style.transition = "0.8s ease";

    observer.observe(card);

});