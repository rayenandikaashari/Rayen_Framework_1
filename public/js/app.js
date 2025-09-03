document.addEventListener("DOMContentLoaded", function () {
    let pageTitle = document.title;
    if (pageTitle.includes("Home")) {
        alert("Selamat datang di halaman Home!");
    } 
    else if (pageTitle.includes("Laravel")) {
        alert("Ini halaman Laravel!");
    }

    let title = document.getElementById("judul");
    if (title) {
        title.style.transition = "opacity 1s ease-in-out";
        let visible = true;

        setInterval(() => {
            if (visible) {
                title.style.opacity = "0";
            } else {
                title.style.opacity = "1";
            }
            visible = !visible;
        }, 1500);
    }
});
