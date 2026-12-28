<?php
//el bull ma todhorch fel les page hedhom
$pagesSansChatbot = [
    'login.php',
    'register.php',
    'completer-inscription.php',
    'forgot-password.php',
    'verif-2fa.php',
];

if (in_array(basename($_SERVER['SCRIPT_NAME']), $pagesSansChatbot, true)) {
    return;
}
?>
<!-- assistant Carthage Santé : bulle affichee sur toutes les pages du front -->
<button type="button" id="chatbot-ouvrir" class="chatbot-bouton" aria-label="Ouvrir l'assistant Carthage Santé" aria-expanded="false">
    <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
</button>

<div id="chatbot-fenetre" class="chatbot-fenetre" role="dialog" aria-label="Assistant Carthage Santé" hidden>
    <header class="chatbot-entete">
        <div class="chatbot-avatar"><i class="bi bi-heart-pulse-fill" aria-hidden="true"></i></div>
        <div class="chatbot-titre">
            <strong>Assistant Carthage Santé</strong>
            <small>Pharmacies, médicaments, don de sang</small>
        </div>
        <button type="button" id="chatbot-fermer" class="chatbot-fermer" aria-label="Fermer l'assistant">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </header>

    <div id="chatbot-messages" class="chatbot-messages" aria-live="polite"></div>

    <div id="chatbot-suggestions" class="chatbot-suggestions">
        <button type="button">Pharmacie ouverte</button>
        <button type="button">Posologie du Doliprane</button>
        <button type="button">Don de sang</button>
    </div>

    <form id="chatbot-form" class="chatbot-saisie" autocomplete="off">
        <label class="visually-hidden" for="chatbot-champ">Votre question</label>
        <input type="text" id="chatbot-champ" maxlength="300" placeholder="Posez votre question...">
        <button type="submit" class="chatbot-envoyer" aria-label="Envoyer">
            <i class="bi bi-send-fill" aria-hidden="true"></i>
        </button>
    </form>
    <p class="chatbot-avis">Assistant automatique : il ne remplace pas un avis médical. Urgence : 190.</p>
</div>