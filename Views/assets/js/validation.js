
document.addEventListener("DOMContentLoaded", function () {

    const forms = document.querySelectorAll("form[id]");

    forms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            const champs = form.querySelectorAll("[required]");
            let valide = true;

            champs.forEach(function (champ) {

                if (!champ.value.trim()) {
                    valide = false;
                    champ.style.border = "2px solid red";
                } else {
                    champ.style.border = "1px solid #ccd4dd";
                }

                if (!champ.checkValidity()) {
                    valide = false;
                }
            });

            if (!valide) {
                event.preventDefault();
                alert("Veuillez vérifier les champs du formulaire.");
            }
        });
    });
});
