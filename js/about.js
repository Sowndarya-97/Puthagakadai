/* =========================
   ABOUT HERO ANIMATION
========================= */

const floatingCards = document.querySelectorAll(".floating-card");

window.addEventListener("mousemove",(e)=>{

    const x = (window.innerWidth / 2 - e.pageX) / 40;
    const y = (window.innerHeight / 2 - e.pageY) / 40;

    floatingCards.forEach((card)=>{

        card.style.transform = `translate(${x}px, ${y}px)`;

    });

});


// section 1
/* =========================
   SCROLL REVEAL EFFECT
========================= */

const founderSection = document.querySelector(".founder-wrapper");

window.addEventListener("scroll", () => {

    const sectionTop = founderSection.getBoundingClientRect().top;

    if(sectionTop < window.innerHeight - 100){

        founderSection.classList.add("show-founder");

    }

});


// section 2
/* =========================
   JOURNEY CARD REVEAL
========================= */

const journeyCards = document.querySelectorAll(".journey-card");

const journeyObserver = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";

        }

    });

},{
    threshold:0.2
});

journeyCards.forEach((card,index)=>{

    card.style.opacity = "0";
    card.style.transform = "translateY(60px)";
    card.style.transition = `0.7s ease ${index * 0.15}s`;

    journeyObserver.observe(card);

});


// section 3
/* =========================
   PROFILE CARD ANIMATION
========================= */

const profileCards = document.querySelectorAll(".profile-card");

const profileObserver = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.classList.add("show-profile");

        }

    });

},{
    threshold:0.2
});

profileCards.forEach((card,index)=>{

    card.style.opacity = "0";
    card.style.transform = "translateY(60px)";
    card.style.transition = `0.8s ease ${index * 0.2}s`;

    profileObserver.observe(card);

});

/* =========================
   SHOW EFFECT
========================= */

document.addEventListener("scroll",()=>{

    profileCards.forEach((card)=>{

        if(card.classList.contains("show-profile")){

            card.style.opacity = "1";
            card.style.transform = "translateY(0)";

        }

    });

});


// section 4
/* =========================
   SCROLL REVEAL ANIMATION
========================= */

const featureCards = document.querySelectorAll(".feature-card");

const featureObserver = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";

        }

    });

},{
    threshold:0.2
});

featureCards.forEach((card,index)=>{

    card.style.opacity = "0";
    card.style.transform = "translateY(60px)";
    card.style.transition = `0.8s ease ${index * 0.15}s`;

    featureObserver.observe(card);

});

// secdtion 5
/* =========================
   SCROLL REVEAL
========================= */

const chooseCards = document.querySelectorAll(".choose-card");
const highlightBoxes = document.querySelectorAll(".highlight-box");

const chooseObserver = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
        }
    });

},{
    threshold:0.2
});

[...chooseCards, ...highlightBoxes].forEach((item)=>{

    item.style.opacity = "0";
    item.style.transform = "translateY(40px)";
    item.style.transition = "0.8s ease";

    chooseObserver.observe(item);

});

// section 6
/* =========================
   STORE CARD REVEAL
========================= */

const storeCards = document.querySelectorAll(".store-card");

const storeObserver = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){

            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
        }
    });

},{
    threshold:0.2
});

storeCards.forEach((card)=>{

    card.style.opacity = "0";
    card.style.transform = "translateY(40px)";
    card.style.transition = "0.8s ease";

    storeObserver.observe(card);

});