const boutton = document.querySelector(".menuOuvrant");
const sectionMenu = document.querySelector(".sectionRuche");

boutton.addEventListener("click", menu);

function menu(){
    sectionMenu.classList.toggle("closed");
    boutton.classList.toggle("closed");
}
