<?php
if (!isset($currentPage)) {
    $currentPage = '';
}

function navActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>

<aside class="app-sidebar shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="./index.php" class="brand-link">
      <!--begin::Brand Image-->
      <img src="../assets/img/logo carthage sante.jpeg" alt="carthage Logo" class="brand-image  shadow" />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="brand-text fw-light">Carthage Sante</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  <!--begin::Sidebar Search-->
    <div class="sidebar-search" role="search">
      <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
      <input type="search" id="sidebar-search-input" class="form-control form-control-sm" placeholder="Filter menu…"
        autocomplete="off" data-lte-toggle="sidebar-search" data-lte-target="#navigation" />
      <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
        Aucune page trouver.
      </p> 
    </div>
  <!--end::Sidebar Search-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">
      <!--begin::Sidebar Menu-->
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
        <!--begin: dashboard-->
          <li class="nav-item">
            <a href="index.php" class="nav-link <?= navActive('index', $currentPage) ?>">
              <i class="nav-icon bi bi-speedometer"></i>
              <p>
                Tableau de bord
              </p>
            </a>
          </li>
        <li class="nav-header">PAGES</li>
          <!--begin: users-->
            <li class="nav-item <?= in_array($currentPage, ['liste_user', 'add_user', 'demnd_pro']) ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-people"></i>
                <p>Utilisateurs
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="liste_user.php" class="nav-link <?= navActive('liste_user', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des utilisateurs</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="add_user.php" class="nav-link <?= navActive('add_user', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Ajouter un Utilisateur</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="demnd_pro.php" class="nav-link <?= navActive('demnd_pro', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Demande comptes pro</p>
                  </a>
                </li>
              </ul>
            </li>
          <!--begin: Medecin (rendez-vous, consultations, documents, ordonnances + metiers admin) -->
            <li class="nav-item <?= in_array($currentPage, ['liste_rdv', 'liste_consultations', 'liste_documents', 'liste_ordonnances', 'stats_rdv', 'historique_rdv', 'patients_bloques', 'anomalies_rdv']) ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-calendar-check"></i>
                <p>Medecin
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="liste_rdv.php" class="nav-link <?= navActive('liste_rdv', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des rendez-vous</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_consultations.php" class="nav-link <?= navActive('liste_consultations', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des consultations</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_documents.php" class="nav-link <?= navActive('liste_documents', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des documents</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_ordonnances.php" class="nav-link <?= navActive('liste_ordonnances', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des ordonnances</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="stats_rdv.php" class="nav-link <?= navActive('stats_rdv', $currentPage) ?>">
                    <i class="nav-icon bi bi-bar-chart"></i>
                    <p>Statistiques</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="historique_rdv.php" class="nav-link <?= navActive('historique_rdv', $currentPage) ?>">
                    <i class="nav-icon bi bi-clock-history"></i>
                    <p>Historique des rdv</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="patients_bloques.php" class="nav-link <?= navActive('patients_bloques', $currentPage) ?>">
                    <i class="nav-icon bi bi-person-slash"></i>
                    <p>Patients bloqués</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="anomalies_rdv.php" class="nav-link <?= navActive('anomalies_rdv', $currentPage) ?>">
                    <i class="nav-icon bi bi-exclamation-triangle"></i>
                    <p>Anomalies</p>
                  </a>
                </li>
              </ul>
            </li>
          <!--begin: pharmacie-->
            <li class="nav-item <?= in_array($currentPage, ['liste_med', 'liste_cat_med', 'liste_reservation']) ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link">
                <i class="bi bi-capsule" aria-hidden="true"></i>
                <p> Pharmacie
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="liste_med.php" class="nav-link <?= navActive('liste_med', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des medicaments</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_cat_med.php" class="nav-link <?= navActive('liste_cat_med', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des categories</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_reservation.php" class="nav-link <?= navActive('liste_reservation', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Liste des reservations</p>
                  </a>
                </li>
              </ul>
            </li>
          <!--begin: don de sang-->
            <li class="nav-item <?= in_array($currentPage, ['liste_campagnes', 'liste_inscriptions_don', 'historique_don', 'verif_qr']) ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-droplet"></i>
                <p>Don de sang
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="liste_campagnes.php" class="nav-link <?= navActive('liste_campagnes', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Campagnes</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="liste_inscriptions_don.php" class="nav-link <?= navActive('liste_inscriptions_don', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Inscriptions</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="historique_don.php" class="nav-link <?= navActive('historique_don', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Historique et statistiques</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="verif_qr.php" class="nav-link <?= navActive('verif_qr', $currentPage) ?>">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Vérifier un QR code</p>
                  </a>
                </li>
              </ul>
            </li>
          <!-- module bechir -->
           <li class="nav-item <?= in_array($currentPage, ['alertes', 'reclamations', 'medecins']) ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link">
              <i class="nav-icon bi bi-person-check"></i>
              <p>Equipement
                <i class="nav-arrow bi bi-chevron-right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="alertes.php" class="nav-link <?= navActive('alertes', $currentPage) ?>">
                  <i class="nav-icon bi bi-exclamation-triangle"></i><p>Urgences & équipements</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="reclamations.php" class="nav-link <?= navActive('reclamations', $currentPage) ?>">
                  <i class="nav-icon bi bi-chat-left-text"></i><p>Réclamations & réponses</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="medecins.php" class="nav-link <?= navActive('medecins', $currentPage) ?>">
                  <i class="nav-icon bi bi-person-check"></i><p>Disponibilité médecins</p>
                </a>
              </li>
            </ul>
           </li>
          <!--Reclamation support-->
            <li class="nav-item">
              <a href="liste_tickets.php" class="nav-link <?= navActive('liste_tickets', $currentPage) ?>">
                <i class="nav-icon bi bi-headset"></i><p>Demandes support</p>
              </a>
            </li>
          <!--chatbot-->
            <li class="nav-item">
              <a href="liste_questions_chatbot.php" class="nav-link <?= navActive('liste_questions_chatbot', $currentPage) ?>">
                <i class="nav-icon bi bi-robot"></i><p>Questions du chatbot</p>
              </a>
            </li>
          <!--begin: forum-->
          <li class="nav-item">
            <a href="stats_forum.php" class="nav-link <?= navActive('stats_forum', $currentPage) ?>">
              <i class="nav-icon bi bi-circle"></i>
              <p>Stat forum</p>
            </a>
          </li>
      </nav>
  </div>
  <!--end::Sidebar Wrapper-->

</aside>
