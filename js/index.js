const info = document.querySelector("#infoIcone");
var bool = true;

info.addEventListener("click", displayInfo);

function displayInfo() {

    if (bool) {
        document.querySelector(".information").classList.toggle("slide");
        setTimeout(() => {
            document.querySelector(".information").classList.toggle("scale");
        }, 100);

        bool = false;
    }
    else {
        document.querySelector(".information").classList.toggle("scale");
        setTimeout(() => {
            document.querySelector(".information").classList.toggle("slide");
        }, 100);

        bool = true;
    }
}