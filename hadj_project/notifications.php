<?php
/* =====================================================
   PAGE : Notifications utilisateur
   ===================================================== */

// Simulation — sera remplacé par requête BDD
$notifications = [
    ['type'=>'inscriptions', 'msg'=>'Les inscriptions pour le tirage Hadj 2025 sont maintenant ouvertes.',      'date'=>'10/04/2025 09:15', 'lu'=>false],
    ['type'=>'tirage',       'msg'=>'La date du tirage au sort a été fixée au 15 avril 2025.',                  'date'=>'07/04/2025 14:30', 'lu'=>false],
    ['type'=>'compte',       'msg'=>'Votre compte a été validé par l\'administration. Vous pouvez vous inscrire.','date'=>'05/04/2025 11:00', 'lu'=>true ],
];

$icon_map = [
    'inscriptions' => 'how_to_reg',
    'tirage'       => 'event',
    'compte'       => 'verified_user',
    'resultat'     => 'emoji_events',
];
$color_map = [
    'inscriptions' => 'notif-icon--green',
    'tirage'       => 'notif-icon--gold',
    'compte'       => 'notif-icon--blue',
    'resultat'     => 'notif-icon--green',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Notifications</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body>

  <nav class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span class="material-symbols-outlined">mosque</span>
        Sacred Journey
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
    <div class="dashboard-layout">
      <aside class="sidebar">
        <div class="sidebar__profile">
          <div class="sidebar__avatar"><span class="material-symbols-outlined">person</span></div>
          <div class="sidebar__name">Mohamed Benali</div>
          <div class="sidebar__status"><span class="sidebar__status-dot"></span> Compte validé</div>
        </div>
        <nav class="sidebar__nav">
          <a href="dashboard.php"  class="sidebar__nav-item"><span class="material-symbols-outlined">dashboard</span> Tableau de bord</a>
          <a href="utilisateur.php" class="sidebar__nav-item"><span class="material-symbols-outlined">person</span> Mon profil</a>
          <a href="utilisateur.php#inscription" class="sidebar__nav-item"><span class="material-symbols-outlined">how_to_reg</span> Participer au tirage</a>
          <a href="notifications.php" class="sidebar__nav-item active">
            <span class="material-symbols-outlined">notifications</span> Notifications
            <span style="margin-left:auto;background:var(--primary);color:var(--on-primary);border-radius:999px;font-size:0.72rem;padding:0.1rem 0.5rem;font-weight:700;">
              <?php echo count(array_filter($notifications, fn($n) => !$n['lu'])); ?>
            </span>
          </a>
          <a href="resultats.php" class="sidebar__nav-item"><span class="material-symbols-outlined">casino</span> Résultats</a>
        </nav>
        <div class="sidebar__logout"><a href="connexion.php"><span class="material-symbols-outlined">logout</span> Se déconnecter</a></div>
      </aside>

      <main class="dash-main">
        <div class="dash-header">
          <h1>Notifications</h1>
          <p>Vos alertes et informations importantes.</p>
        </div>

        <div class="admin-card">
          <div class="admin-card__head">
            <div class="admin-card__title">
              <span class="material-symbols-outlined">notifications</span>
              Toutes les notifications
            </div>
          </div>
          <div style="padding:1rem 1.75rem;">
            <?php if (empty($notifications)): ?>
              <p style="color:var(--on-surface-variant);text-align:center;padding:2rem;">Aucune notification.</p>
            <?php else: ?>
              <div class="notif-list">
                <?php foreach ($notifications as $notif): ?>
                  <div class="notif-item" style="<?php echo !$notif['lu'] ? 'background:rgba(0,82,59,0.03);padding:0.75rem;border-radius:var(--radius-lg);' : ''; ?>">
                    <div class="notif-icon <?php echo $color_map[$notif['type']]; ?>">
                      <span class="material-symbols-outlined" style="font-size:1rem;">
                        <?php echo $icon_map[$notif['type']]; ?>
                      </span>
                    </div>
                    <div style="flex:1;">
                      <div class="notif-item__text">
                        <?php if (!$notif['lu']): ?>
                          <strong><?php echo htmlspecialchars($notif['msg']); ?></strong>
                        <?php else: ?>
                          <?php echo htmlspecialchars($notif['msg']); ?>
                        <?php endif; ?>
                      </div>
                      <div class="notif-item__time"><?php echo $notif['date']; ?></div>
                    </div>
                    <?php if (!$notif['lu']): ?>
                      <span style="width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;margin-top:0.4rem;"></span>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </main>
    </div>
  </div>

  <footer class="footer">
    <div class="footer__inner">
      <div class="footer__logo">Sacred Journey</div>
      <div class="footer__sep"></div>
      <p class="footer__copy">© 2025 Ministère des Affaires Religieuses et du Waqf.</p>
    </div>
  </footer>
  <script src="js/validation.js"></script>
</body>
</html>
