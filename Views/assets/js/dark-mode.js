
const btn = document.getElementById('btn-theme');
const icone = document.getElementById('icone-theme');

function majBouton(theme){
    if (theme === "dark"){
        icone.className = 'bi bi-sun-fill';
        btn.setAttribute('aria-label', 'Activer le mode clair');
    }else{
        icone.className = 'bi bi-moon-fill';
        btn.setAttribute('aria-label', 'Activer le mode sombre');
    }
}

btn.addEventListener('click', function () {
    let nouv_theme;
    const actuel = page.getAttribute('data-bs-theme');
    if (actuel === "dark"){
        nouv_theme = "light";
    }else{
        nouv_theme = "dark";
    }
    page.setAttribute('data-bs-theme', nouv_theme);
    localStorage.setItem('theme-front', nouv_theme);
    majBouton(nouv_theme);
});

majBouton(page.getAttribute('data-bs-theme'));

