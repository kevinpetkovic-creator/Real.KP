let klick = 0;

document.getElementById("bild").addEventListener("click", function() {
    klick++;
    this.classList.add("klickad");

    setTimeout(function() {
        document.getElementById("bild").classList.remove("klickad");
    }, 100);

    document.getElementById("klick").textContent = klick;
    document.getElementById("ljud").currentTime = 0
     document.getElementById("ljud").play();
});

    