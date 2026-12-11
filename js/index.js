const info = document.querySelector("#infoIcone");
var bool = true;
var timer = 500;

setTimeout(() => {
    document.querySelector("body").classList.add("active");
    document.querySelector("form").classList.add("active");
}, timer);

document.querySelectorAll(".hive>.container>div").forEach(e => {
    setTimeout(() => {
        e.classList.add("active");
    }, timer);

    timer += 100;
});;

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