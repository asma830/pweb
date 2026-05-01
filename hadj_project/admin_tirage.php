<?php
/* =====================================================
   PAGE : Administration — Lancement du tirage
   Règle : ne peut être lancé qu'à la date fixée
   ===================================================== */

$date_tirage  = '2025-04-15';
$aujourd_hui  = date('Y-m-d');
$peut_lancer  = ($aujourd_hui === $date_tirage); // règle métier stricte
$tirage_lance = false; // true après lancement réel (en BDD)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Lancement Tirage</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body>

  <nav class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span class="material-symbols-outlined">mosque</span>
        Sacred Journey
        <span style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:0.7rem;padding:0.15rem 0.6rem;border-radius:999px;font-family:var(--font-sans);font-weight:700;margin-left:0.5rem;">ADMIN</span>
      </a>
      <div class="navbar__actions">
        <a href="connexion.php" class="btn btn--ghost" style="color:var(--error);">
          <span class="material-symbols-outlined">logout</span> Déconnexion
        </a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <div class="dashboard-page">
    <div class="admin-layout">
      <aside class="admin-sidebar">
        <div class="admin-sidebar__logo">
          <span class="material-symbols-outlined">admin_panel_settings</span> Administration
        </div>
        <div class="admin-sidebar__section-title">Gestion</div>
        <a href="admin.php"          class="admin-nav-item"><span class="material-symbols-outlined">dashboard</span> Tableau de bord</a>
        <a href="admin_comptes.php"  class="admin-nav-item"><span class="material-symbols-outlined">manage_accounts</span> Comptes utilisateurs</a>
        <div class="admin-sidebar__section-title">Tirage au Sort</div>
        <a href="admin_parametrage.php" class="admin-nav-item"><span class="material-symbols-outlined">tune</span> Paramétrage</a>
        <a href="admin_tirage.php"   class="admin-nav-item active"><span class="material-symbols-outlined">casino</span> Lancer le tirage</a>
        <a href="admin_resultats.php" class="admin-nav-item"><span class="material-symbols-outlined">emoji_events</span> Résultats</a>
        <div class="admin-sidebar__logout">
          <a href="connexion.php"><span class="material-symbols-outlined">logout</span> Déconnexion</a>
        </div>
      </aside>

      <main class="admin-main">
        <div class="admin-header">
          <h1>Lancement du Tirage</h1>
          <p>Le tirage ne peut être exécuté qu'à la date officielle fixée.</p>
        </div>

        <!-- Statut -->
        <div class="draw-status-card" style="margin-bottom:2rem;">
          <div class="draw-status__info">
            <h3>Tirage au Sort — Hadj 2025</h3>
            <p style="color:var(--primary-fixed);">
              Date officielle :
              <strong><?php echo date('d/m/Y', strtotime($date_tirage)); ?></strong>
              &nbsp;|&nbsp;
              Aujourd'hui : <strong><?php echo date('d/m/Y'); ?></strong>
            </p>
          </div>
          <div class="draw-status__meta">
            <div class="draw-meta-item">
              <span class="draw-meta-item__value">1 850</span>
              <span class="draw-meta-item__label">Inscrits</span>
            </div>
            <div class="draw-meta-item">
              <span class="draw-meta-item__value">250</span>
              <span class="draw-meta-item__label">Places</span>
            </div>
          </div>
        </div>

        <?php if ($tirage_lance): ?>
          <div class="alert alert--success">
            <span class="material-symbols-outlined">check_circle</span>
            Le tirage a été effectué avec succès. Consultez les résultats.
            <a href="admin_resultats.php" class="btn btn--primary" style="margin-left:auto;padding:0.4rem 1rem;font-size:0.9rem;">Voir les résultats →</a>
          </div>

        <?php elseif (!$peut_lancer): ?>
          <div class="alert alert--warning">
            <span class="material-symbols-outlined">schedule</span>
            Le tirage ne peut être lancé que le <strong><?php echo date('d/m/Y', strtotime($date_tirage)); ?></strong>.
            Il reste encore <strong><?php echo max(0, (strtotime($date_tirage) - strtotime($aujourd_hui)) / 86400); ?> jour(s)</strong>.
          </div>
          <div class="admin-card" style="margin-top:1.5rem;">
            <div class="admin-card__body" style="text-align:center;padding:3rem;">
              <span class="material-symbols-outlined" style="font-size:4rem;color:var(--outline);display:block;margin-bottom:1rem;">lock_clock</span>
              <p style="color:var(--on-surface-variant);max-width:28rem;margin:0 auto;">
                Le bouton de lancement sera activé automatiquement le jour du tirage.
                Assurez-vous d'être connecté ce jour-là.
              </p>
            </div>
          </div>

        <?php else: ?>
          <!-- Bouton de lancement — uniquement si c'est la bonne date -->
          <div class="admin-card">
            <div class="admin-card__body" style="text-align:center;padding:3rem;">
              <span class="material-symbols-outlined" style="font-size:4rem;color:var(--secondary);display:block;margin-bottom:1rem;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">casino</span>
              <h3 style="font-family:var(--font-serif);font-size:1.5rem;color:var(--primary);margin-bottom:0.75rem;">C'est aujourd'hui le jour du tirage !</h3>
              <p style="color:var(--on-surface-variant);max-width:30rem;margin:0 auto 2rem;">
                En cliquant sur le bouton ci-dessous, le système sélectionnera aléatoirement
                <strong>250 gagnants</strong> parmi les <strong>1 850 inscrits</strong>,
                en tenant compte des chances cumulatives.
              </p>
              <form action="traitement_admin.php" method="post"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir lancer le tirage ? Cette action est irréversible.')">
                <input type="hidden" name="action" value="lancer_tirage"/>
                <button type="submit" class="btn btn--secondary-lg">
                  <span class="material-symbols-outlined">casino</span>
                  Lancer le Tirage au Sort
                </button>
              </form>
            </div>
          </div>
        <?php endif; ?>

      </main>
    </div>
  </div>
  <script src="js/validation.js"></script>
</body>
</html>
