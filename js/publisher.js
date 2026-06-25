/* =========================
   SEARCH FILTER
========================= */

const searchInput = document.getElementById("publisherSearch");

searchInput.addEventListener("keyup", () => {

    const value = searchInput.value.toLowerCase();

    document.querySelectorAll(".publisher-item")
    .forEach(card => {

        const name = card.dataset.name.toLowerCase();

        if(name.includes(value)){
            card.style.display = "block";
        }else{
            card.style.display = "none";
        }

    });

});

/* =========================
   CATEGORY FILTER
========================= */

document.getElementById("publisherFilter")
.addEventListener("change", function(){

    const value = this.value;

    document.querySelectorAll(".publisher-item")
    .forEach(card => {

        if(
            value === "all" ||
            card.dataset.category === value
        ){
            card.style.display = "block";
        }else{
            card.style.display = "none";
        }

    });

});

/* =========================
   PUBLISHER DATA
========================= */

const publishers = {

    vikatan: {

        title: "Vikatan Publications",

        founded: "Founded in 1928",

        logo: "https://placehold.co/500x500",

        description:
        "Vikatan Publications is one of the most trusted Tamil publishers known for novels, magazines, short stories and literary collections loved by generations of Tamil readers.",

        books: [

            {
                title:"Tamil Classics",
                image:"https://placehold.co/400x500",
                desc:"Popular literary masterpieces and classic collections."
            },

            {
                title:"Modern Tamil Stories",
                image:"https://placehold.co/400x500",
                desc:"Contemporary fiction and bestselling Tamil books."
            },

            {
                title:"Reader Favorites",
                image:"https://placehold.co/400x500",
                desc:"Most loved books from Tamil readers."
            }

        ]

    },

    newcentury: {

        title: "New Century Book House",

        founded: "Founded in 1967",

        logo: "https://placehold.co/500x500",

        description:
        "New Century Book House is a leading educational and academic Tamil publisher offering school, college and social awareness publications.",

        books: [

            {
                title:"Educational Guides",
                image:"https://placehold.co/400x500",
                desc:"Academic resources and study materials."
            },

            {
                title:"Social Awareness Books",
                image:"https://placehold.co/400x500",
                desc:"Books focusing on society and knowledge."
            },

            {
                title:"Reference Collections",
                image:"https://placehold.co/400x500",
                desc:"Useful books for students and researchers."
            }

        ]

    },

    gitapress: {

        title: "Gita Press",

        founded: "Founded in 1923",

        logo: "https://placehold.co/500x500",

        description:
        "Gita Press is widely known for spiritual, devotional and philosophical publications that inspire readers worldwide.",

        books: [

            {
                title:"Bhagavad Gita",
                image:"https://placehold.co/400x500",
                desc:"Popular spiritual scripture and teachings."
            },

            {
                title:"Devotional Literature",
                image:"https://placehold.co/400x500",
                desc:"Books focused on devotion and spirituality."
            },

            {
                title:"Philosophy Collections",
                image:"https://placehold.co/400x500",
                desc:"Wisdom and traditional Indian philosophy."
            }

        ]

    }

};

/* =========================
   OPEN POPUP
========================= */

function openPublisher(name){

    const popup = document.getElementById("publisherPopup");

    popup.classList.add("active");

    document.body.style.overflow = "hidden";

    const data = publishers[name];

    document.getElementById("popupTitle").innerText = data.title;

    document.getElementById("popupFounded").innerText = data.founded;

    document.getElementById("popupDescription").innerText = data.description;

    document.getElementById("popupLogo").src = data.logo;

    const booksContainer = document.getElementById("popupBooks");

    booksContainer.innerHTML = "";

    data.books.forEach(book => {

        booksContainer.innerHTML += `

        <div class="book-card">

            <img src="${book.image}" alt="Book">

            <div class="book-content">

                <h4>${book.title}</h4>

                <p>${book.desc}</p>

                <button class="release-btn">
                    View Release
                </button>

            </div>

        </div>

        `;

    });

}

/* =========================
   CLOSE POPUP
========================= */

function closePopup(){

    document.getElementById("publisherPopup")
    .classList.remove("active");

    document.body.style.overflow = "auto";

}