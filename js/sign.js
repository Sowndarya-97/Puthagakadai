/* =========================
   TAB SWITCHING
========================= */

const loginTab = document.getElementById("loginTab");
const registerTab = document.getElementById("registerTab");

const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");

const authContainer = document.getElementById("authContainer");

/* =========================
   LOGIN TAB
========================= */

loginTab.addEventListener("click", ()=>{

    loginTab.classList.add("active");
    registerTab.classList.remove("active");

    loginForm.classList.add("active-form");
    registerForm.classList.remove("active-form");

    authContainer.classList.remove("signup-mode");

});

/* =========================
   REGISTER TAB
========================= */

registerTab.addEventListener("click", ()=>{

    registerTab.classList.add("active");
    loginTab.classList.remove("active");

    registerForm.classList.add("active-form");
    loginForm.classList.remove("active-form");

    authContainer.classList.add("signup-mode");

});