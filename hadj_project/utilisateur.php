<?php
/* =====================================================
   PAGE : Espace Utilisateur — Profil & Tirage
   À connecter à PHP/MySQL en S4-S5
   ===================================================== */

// --- Variables de simulation (seront remplacées par PHP/BDD) ---
$utilisateur = [
    'nom'          => 'BENALI',
    'prenom'       => 'Mohamed',
    'nin'          => '198507123456789',
    'prenom_pere'  => 'Ahmed',
    'prenom_gp'    => 'Hassan',
    'mere'         => 'CHERIF Fatima',
    'ddn'          => '12/05/1985',
    'adresse'      => '12 rue des Roses, Alger',
    'email'        => 'm.benali@email.com',
    'telephone'    => '0551 23 45 67',
    'statut'       => 'valide',   // valide | en_attente | bloque
];

$tirage = [
    'ouvert'          => true,
    'date_tirage'     => '15/04/2025',
    'date_fin_inscr'  => '03/04/2025',
    'nb_gagnants'     => 250,
    'nb_inscrits'     => 1850,
    'deja_inscrit'    => false,  // l'utilisateur est-il déjà inscrit à CE tirage ?
    'nb_participations' => 3,    // fois inscrit sans gagner = multiplicateur de chances
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sacred Journey – Mon Espace</title>
  <link rel="stylesheet" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body>

  <!-- ===== NAVIGATION ===== -->
  <nav class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span class="material-symbols-outlined">mosque</span>
        Sacred Journey
      </a>
      <ul class="navbar__links">
        <li><a href="index.php">Accueil</a></li>
        <li><a href="resultats.php">Résultats</a></li>
      </ul>
      <div class="navbar__actions">
        <span style="font-size:0.9rem;color:var(--on-surface-variant);margin-right:0.5rem;">
          <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
        </span>
        <a href="connexion.php" class="btn btn--ghost" style="color:var(--error);">
          <span class="material-symbols-outlined">logout</span>
          Déconnexion
        </a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <!-- ===== DASHBOARD LAYOUT ===== -->
  <div class="dashboard-page">
    <div class="dashboard-layout">

      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="sidebar__profile">
          <div class="sidebar__avatar">
            <span class="material-symbols-outlined">person</span>
          </div>
          <div class="sidebar__name">
            <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
          </div>
          <div class="sidebar__id">NIN : <?php echo substr(htmlspecialchars($utilisateur['nin']), 0, 6) . '•••••••••'; ?></div>
          <div class="sidebar__status">
            <span class="sidebar__status-dot"></span>
            <?php echo $utilisateur['statut'] === 'valide' ? 'Compte validé' : 'En attente'; ?>
          </div>
        </div>

        <nav class="sidebar__nav">
          <a href="dashboard.php" class="sidebar__nav-item">
            <span class="material-symbols-outlined">dashboard</span>
            Tableau de bord
          </a>
          <a href="utilisateur.php" class="sidebar__nav-item active">
            <span class="material-symbols-outlined">person</span>
            Mon profil
          </a>
          <a href="utilisateur.php#inscription" class="sidebar__nav-item">
            <span class="material-symbols-outlined">how_to_reg</span>
            Participer au tirage
          </a>
          <a href="notifications.php" class="sidebar__nav-item">
            <span class="material-symbols-outlined">notifications</span>
            Notifications
            <span style="margin-left:auto;background:var(--primary);color:var(--on-primary);border-radius:999px;font-size:0.72rem;padding:0.1rem 0.5rem;font-weight:700;">3</span>
          </a>
          <a href="resultats.php" class="sidebar__nav-item">
            <span class="material-symbols-outlined">casino</span>
            Résultats
          </a>
        </nav>

        <div class="sidebar__logout">
          <a href="connexion.php">
            <span class="material-symbols-outlined">logout</span>
            Se déconnecter
          </a>
        </div>
      </aside>

      <!-- MAIN -->
      <main class="dash-main">
        <div class="dash-header">
          <h1>Mon Profil</h1>
          <p>Consultez et vérifiez vos informations personnelles.</p>
        </div>

        <!-- ===== FICHE PROFIL ===== -->
        <div class="profile-card">
          <div class="profile-card__header">
            <div class="profile-card__avatar">
              <span class="material-symbols-outlined">person</span>
            </div>
            <div>
              <div class="profile-card__name">
                <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
              </div>
              <div class="profile-card__sub">
                NIN : <?php echo htmlspecialchars($utilisateur['nin']); ?>
              </div>
            </div>
            <?php if ($utilisateur['statut'] === 'valide'): ?>
              <span class="badge badge--winner" style="margin-left:auto;">
                <span class="badge--dot"></span> Compte validé
              </span>
            <?php elseif ($utilisateur['statut'] === 'en_attente'): ?>
              <span class="badge badge--reserve" style="margin-left:auto;">
                <span class="badge--dot"></span> En attente de validation
              </span>
            <?php else: ?>
              <span class="badge" style="background:var(--error-container);color:var(--on-error-container);margin-left:auto;">
                <span class="badge--dot"></span> Compte bloqué
              </span>
            <?php endif; ?>
          </div>

          <div class="profile-card__body">
            <div class="info-grid">
              <div class="info-item">
                <div class="info-item__label">Nom</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['nom']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Prénom</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['prenom']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Prénom du père</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['prenom_pere']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Prénom du grand-père</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['prenom_gp']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Nom et prénom de la mère</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['mere']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Date de naissance</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['ddn']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Adresse</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['adresse']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Email</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['email']); ?></div>
              </div>
              <div class="info-item">
                <div class="info-item__label">Téléphone</div>
                <div class="info-item__value"><?php echo htmlspecialchars($utilisateur['telephone']); ?></div>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== INSCRIPTION AU TIRAGE ===== -->
        <div class="inscription-card" id="inscription">
          <div class="inscription-card__title">
            <span class="material-symbols-outlined">casino</span>
            Tirage au Sort — Hadj 2025
          </div>

          <!-- Infos du tirage -->
          <div class="tirage-info-grid">
            <div class="tirage-info-item">
              <span class="tirage-info-item__val"><?php echo $tirage['date_tirage']; ?></span>
              <div class="tirage-info-item__label">Date du tirage</div>
            </div>
            <div class="tirage-info-item">
              <span class="tirage-info-item__val"><?php echo $tirage['nb_gagnants']; ?></span>
              <div class="tirage-info-item__label">Places disponibles</div>
            </div>
            <div class="tirage-info-item">
              <span class="tirage-info-item__val"><?php echo $tirage['nb_participations']; ?>×</span>
              <div class="tirage-info-item__label">Mes chances (cumul)</div>
            </div>
          </div>

          <?php if ($utilisateur['statut'] === 'bloque'): ?>
            <div class="alert alert--error">
              <span class="material-symbols-outlined">block</span>
              Votre compte est bloqué. Vous ne pouvez pas participer au tirage.
            </div>

          <?php elseif (!$tirage['ouvert']): ?>
            <div class="alert alert--warning">
              <span class="material-symbols-outlined">schedule</span>
              Les inscriptions ne sont pas encore ouvertes. Vous serez notifié par email à l'ouverture.
            </div>

          <?php elseif ($tirage['deja_inscrit']): ?>
            <div class="alert alert--success">
              <span class="material-symbols-outlined">check_circle</span>
              Vous êtes déjà inscrit à ce tirage au sort. Bonne chance !
            </div>

          <?php else: ?>
            <div class="alert alert--info">
              <span class="material-symbols-outlined">info</span>
              Les inscriptions sont ouvertes jusqu'au <strong><?php echo $tirage['date_fin_inscr']; ?></strong>.
              Grâce à vos participations précédentes, vous apparaissez <strong><?php echo $tirage['nb_participations']; ?> fois</strong> dans le tirage.
            </div>

            <form action="traitement_inscription_tirage.php" method="post">
              <!-- Token CSRF (à implémenter en PHP S4) -->
              <input type="hidden" name="action" value="inscrire_tirage" />

              <div class="form-checkbox" style="margin-bottom:1.25rem;">
                <label>
                  <input type="checkbox" name="confirmation" required />
                  Je confirme vouloir participer au tirage au sort du Hadj 2025 et atteste que mes informations sont exactes.
                </label>
              </div>

              <button type="submit" class="btn btn--primary">
                <span class="material-symbols-outlined">how_to_reg</span>
                Confirmer ma participation
              </button>
            </form>
          <?php endif; ?>
        </div>

      </main>
    </div>
  </div>

  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div class="footer__inner">
      <div class="footer__logo">Sacred Journey</div>
      <ul class="footer__links">
        <li><a href="#">Contact</a></li>
        <li><a href="#">Mentions Légales</a></li>
      </ul>
      <div class="footer__sep"></div>
      <p class="footer__copy">© 2025 Ministère des Affaires Religieuses et du Waqf.</p>
    </div>
  </footer>

  <script src="js/validation.js"></script>
</body>
</html>
