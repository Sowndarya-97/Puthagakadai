/* =========================
   ALPHABET FILTER
========================= */

const alphabetContainer = document.getElementById("alphabetFilter");

const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("");

letters.forEach(letter => {

    const btn = document.createElement("button");

    btn.classList.add("alphabet-btn");

    btn.innerText = letter;

    btn.addEventListener("click", () => {

        document.querySelectorAll(".alphabet-btn")
        .forEach(item => item.classList.remove("active"));

        btn.classList.add("active");

        filterAuthors(letter);

    });

    alphabetContainer.appendChild(btn);

});

/* =========================
   SEARCH FILTER
========================= */

const searchInput = document.getElementById("authorSearch");

searchInput.addEventListener("keyup", () => {

    const value = searchInput.value.toLowerCase();

    document.querySelectorAll(".author-item")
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

document.getElementById("authorCategory")
.addEventListener("change", function(){

    const value = this.value;

    document.querySelectorAll(".author-item")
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
   ALPHABET FILTER FUNCTION
========================= */

function filterAuthors(letter){

    document.querySelectorAll(".author-item")
    .forEach(card => {

        const name = card.dataset.name;

        if(name.startsWith(letter)){
            card.style.display = "block";
        }else{
            card.style.display = "none";
        }

    });
}

/* =========================
   AUTHOR DATA
========================= */

const authorData = {

    kalki: {

        name: "Kalki Krishnamurthy",

        role: "Historical Novelist",

        image: "https://placehold.co/500x650",

        description:
        "Kalki Krishnamurthy was one of the greatest Tamil writers known for timeless historical novels like Ponniyin Selvan and Sivagamiyin Sabatham.",

        books: [

            {
                title:"Ponniyin Selvan",
                image:"https://placehold.co/400x500",
                desc:"Epic Chola dynasty historical fiction."
            },

            {
                title:"Sivagamiyin Sabatham",
                image:"https://placehold.co/400x500",
                desc:"Classic Pallava era historical novel."
            },

            {
                title:"Parthiban Kanavu",
                image:"https://placehold.co/400x500",
                desc:"Inspirational Tamil literary masterpiece."
            }

        ]

    },

    bharathi: {

        name: "Subramania Bharati",

        role: "Poet & Freedom Thinker",

        image: "https://placehold.co/500x650",

        description:
        "Subramania Bharati inspired generations through revolutionary poems and patriotic writings.",

        books: [

            {
                title:"Kuyil Pattu",
                image:"https://placehold.co/400x500",
                desc:"Beautiful Tamil poetic collection."
            },

            {
                title:"Panchali Sabatham",
                image:"https://placehold.co/400x500",
                desc:"Powerful literary poetic work."
            },

            {
                title:"Sudesa Geethangal",
                image:"https://placehold.co/400x500",
                desc:"Patriotic songs and writings."
            }

        ]

    },

    sujatha: {

        name: "Sujatha Rangarajan",

        role: "Science Fiction Writer",

        image: "https://placehold.co/500x650",

        description:
        "Sujatha modernized Tamil literature with science fiction and technological imagination.",

        books: [

            {
                title:"En Iniya Iyanthira",
                image:"https://placehold.co/400x500",
                desc:"Tamil futuristic science fiction novel."
            },

            {
                title:"Meendum Jeano",
                image:"https://placehold.co/400x500",
                desc:"Classic AI and robotic fiction."
            },

            {
                title:"Kolaiyuthir Kaalam",
                image:"https://placehold.co/400x500",
                desc:"Popular Tamil thriller mystery."
            }

        ]

    }

};

/* =========================
   OPEN POPUP
========================= */

function openAuthorProfile(author){

    const popup = document.getElementById("authorPopup");

    popup.classList.add("active");

    document.body.style.overflow = "hidden";

    const data = authorData[author];

    document.getElementById("popupName").innerText = data.name;

    document.getElementById("popupRole").innerText = data.role;

    document.getElementById("popupImage").src = data.image;

    document.getElementById("popupDescription").innerText = data.description;

    const booksContainer = document.getElementById("popupBooks");

    booksContainer.innerHTML = "";

    data.books.forEach(book => {

        booksContainer.innerHTML += `

        <div class="popup-book-card">

            <img src="${book.image}" alt="Book">

            <div class="popup-book-content">

                <h4>${book.title}</h4>

                <p>${book.desc}</p>

                <button class="add-cart-btn">
                    Add To Cart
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

    document.getElementById("authorPopup")
    .classList.remove("active");

    document.body.style.overflow = "auto";

}