<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sacred Journey – Mon Espace Pèlerin</title>
  <link rel="stylesheet" href="css/style.css" />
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
        <a href="connexion.php" class="btn btn--ghost" style="color:var(--error);">
          <span class="material-symbols-outlined">logout</span>
          Déconnexion
        </a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <!-- ===== DASHBOARD ===== -->
  <div class="dashboard-page">
    <div class="dashboard-layout">

      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="sidebar__profile">
          <div class="sidebar__avatar">
            <span class="material-symbols-outlined">person</span>
          </div>
          <div class="sidebar__name">Mohamed Benali</div>
          <div class="sidebar__id">NIN : 198507•••••</div>
          <div class="sidebar__status">
            <span class="sidebar__status-dot"></span>
            Compte validé
          </div>
        </div>

        <nav class="sidebar__nav" aria-label="Navigation du tableau de bord">
          <a href="#" class="sidebar__nav-item active">
            <span class="material-symbols-outlined">dashboard</span>
            Tableau de bord
          </a>
          <a href="#" class="sidebar__nav-item">
            <span class="material-symbols-outlined">person</span>
            Mon profil
          </a>
          <a href="#" class="sidebar__nav-item">
            <span class="material-symbols-outlined">how_to_reg</span>
            Participer au tirage
          </a>
          <a href="#" class="sidebar__nav-item">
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

      <!-- MAIN CONTENT -->
      <main class="dash-main">

        <div class="dash-header">
          <h1>Bonjour, Mohamed&nbsp;👋</h1>
          <p>Voici un aperçu de votre participation au tirage au sort du Hadj.</p>
        </div>

        <!-- Statut du tirage -->
        <div class="draw-status-card">
          <div class="draw-status__info">
            <h3>Tirage au Sort Hadj 2025</h3>
            <p>Les inscriptions sont actuellement <strong>ouvertes</strong>. N'attendez pas pour vous inscrire !</p>
            <div style="margin-top:1rem;">
              <a href="#" class="btn btn--secondary" style="font-size:0.9rem;">
                <span class="material-symbols-outlined">how_to_reg</span>
                Confirmer ma participation
              </a>
            </div>
          </div>
          <div class="draw-status__meta">
            <div class="draw-meta-item">
              <span class="draw-meta-item__value">12</span>
              <span class="draw-meta-item__label">Jours restants</span>
            </div>
            <div class="draw-meta-item">
              <span class="draw-meta-item__value">15 avr.</span>
              <span class="draw-meta-item__label">Date du tirage</span>
            </div>
            <div class="draw-meta-item">
              <span class="draw-meta-item__value">3×</span>
              <span class="draw-meta-item__label">Mes chances</span>
            </div>
          </div>
        </div>

        <!-- Grille cartes -->
        <div class="dash-grid">

          <!-- Notifications -->
          <div class="dash-card">
            <div class="dash-card__title">
              <span class="material-symbols-outlined">notifications</span>
              Notifications récentes
            </div>
            <div class="notif-list">
              <div class="notif-item">
                <div class="notif-icon notif-icon--green">
                  <span class="material-symbols-outlined" style="font-size:1rem;">how_to_reg</span>
                </div>
                <div>
                  <div class="notif-item__text">Les inscriptions pour le tirage Hadj 2025 sont maintenant ouvertes.</div>
                  <div class="notif-item__time">Il y a 2 heures</div>
                </div>
              </div>
              <div class="notif-item">
                <div class="notif-icon notif-icon--gold">
                  <span class="material-symbols-outlined" style="font-size:1rem;">event</span>
                </div>
                <div>
                  <div class="notif-item__text">Date du tirage fixée au 15 avril 2025.</div>
                  <div class="notif-item__time">Il y a 3 jours</div>
                </div>
              </div>
              <div class="notif-item">
                <div class="notif-icon notif-icon--blue">
                  <span class="material-symbols-outlined" style="font-size:1rem;">verified_user</span>
                </div>
                <div>
                  <div class="notif-item__text">Votre compte a été validé par l'administration.</div>
                  <div class="notif-item__time">Il y a 5 jours</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Profil résumé -->
          <div class="dash-card">
            <div class="dash-card__title">
              <span class="material-symbols-outlined">person</span>
              Mes informations
            </div>
            <div class="profile-info">
              <div class="profile-row">
                <span class="profile-row__label">Nom complet</span>
                <span class="profile-row__value">BENALI Mohamed</span>
              </div>
              <div class="profile-row">
                <span class="profile-row__label">Prénom du père</span>
                <span class="profile-row__value">Ahmed</span>
              </div>
              <div class="profile-row">
                <span class="profile-row__label">Date de naissance</span>
                <span class="profile-row__value">12/05/1985</span>
              </div>
              <div class="profile-row">
                <span class="profile-row__label">Email</span>
                <span class="profile-row__value">m.benali@email.com</span>
              </div>
              <div class="profile-row">
                <span class="profile-row__label">Téléphone</span>
                <span class="profile-row__value">0551 23 45 67</span>
              </div>
              <div class="profile-row">
                <span class="profile-row__label">Statut compte</span>
                <span class="profile-row__value" style="color:var(--primary);font-weight:700;">✓ Validé</span>
              </div>
            </div>
          </div>

        </div>

        <!-- CTA inscription tirage -->
        <div class="register-cta">
          <div class="register-cta__text">
            <h3>Vous n'êtes pas encore inscrit à ce tirage</h3>
            <p>Les inscriptions ferment dans 12 jours — ne manquez pas cette opportunité.</p>
          </div>
          <a href="#" class="btn btn--secondary">
            <span class="material-symbols-outlined">how_to_reg</span>
            S'inscrire maintenant
          </a>
        </div>

      </main>

    </div><!-- fin dashboard-layout -->
  </div><!-- fin dashboard-page -->

  <script src="js/validation.js"></script>
</body>
</html>
