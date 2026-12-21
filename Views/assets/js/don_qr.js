// page front : mon QR code (dessin du QR + bouton telecharger)
const zoneQr = document.getElementById("qrcode-don");
const lienTelecharger = document.getElementById("qr-telecharger");

if (zoneQr && typeof QRCode !== "undefined") {
    new QRCode(zoneQr, { text: zoneQr.dataset.contenu, width: 240, height: 240 });

    // la librairie dessine un <canvas> (et parfois une <img>) : on en tire un PNG a telecharger
    if (lienTelecharger) {
        lienTelecharger.addEventListener("click", function (e) {
            const canvas = zoneQr.querySelector("canvas");
            const img = zoneQr.querySelector("img");
            const src = canvas ? canvas.toDataURL("image/png") : (img ? img.src : "");
            if (src === "") {
                e.preventDefault();
                return;
            }
            lienTelecharger.href = src;
        });
    }
} else if (zoneQr) {
    // librairie non chargee (pas de connexion internet) : le code reste affiche sous la zone
    zoneQr.innerHTML = '<div class="alert alert-warning">Le QR code n\'a pas pu être affiché. Donnez le code ci-dessous à l\'accueil.</div>';
}
