const themeToggle = document.getElementById("themeToggle");
const iconoTema = themeToggle.querySelector("i");

themeToggle.addEventListener("click", () => {
    document.body.classList.toggle("light-mode");

    const modoClaro = document.body.classList.contains("light-mode");

    iconoTema.className = modoClaro
        ? "fa-solid fa-moon"
        : "fa-solid fa-sun";

    localStorage.setItem("temaSabor21", modoClaro ? "claro" : "oscuro");
});

const temaGuardado = localStorage.getItem("temaSabor21");

if (temaGuardado === "claro") {
    document.body.classList.add("light-mode");
    iconoTema.className = "fa-solid fa-moon";
}