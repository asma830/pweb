<?php
/* =====================================================
   PAGE : Administration — Tableau de bord
   Accessible uniquement aux administrateurs
   ===================================================== */

// Simulation — sera remplacé par PHP/BDD
$stats = [
    'comptes_en_attente' => 12,
    'comptes_valides'    => 1838,
    'comptes_bloques'    => 5,
    'inscrits_tirage'    => 1850,
];

$derniers_comptes = [
    ['nin'=>'200201•••', 'nom'=>'KHALFI Amina',       'ddn'=>'15/03/2002', 'email'=>'a.khalfi@email.com',  'statut'=>'en_attente'],
    ['nin'=>'198811•••', 'nom'=>'MESSAOUDI Omar',      'ddn'=>'20/11/1988', 'email'=>'o.mess@email.com',    'statut'=>'en_attente'],
    ['nin'=>'197605•••', 'nom'=>'BOUKHALFA Nassima',   'ddn'=>'05/05/1976', 'email'=>'n.bouk@email.com',    'statut'=>'valide'    ],
    ['nin'=>'199003•••', 'nom'=>'ZIANI Rachid',        'ddn'=>'12/03/1990', 'email'=>'r.ziani@email.com',   'statut'=>'bloque'    ],
    ['nin'=>'198207•••', 'nom'=>'HAMDI Mohamed Lamine','ddn'=>'25/07/1982', 'email'=>'ml.hamdi@email.com',  'statut'=>'valide'    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Administration</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar__inner">
      <a href="index.php" class="navbar__logo">
        <span class="material-symbols-outlined">mosque</span>
        Sacred Journey
        <span style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:0.7rem;padding:0.15rem 0.6rem;border-radius:999px;font-family:var(--font-sans);font-weight:700;margin-left:0.5rem;">ADMIN</span>
      </a>
      <div class="navbar__actions">
        <span style="font-size:0.9rem;color:var(--on-surface-variant);">Administrateur</span>
        <a href="connexion.php" class="btn btn--ghost" style="color:var(--error);">
          <span class="material-symbols-outlined">logout</span> Déconnexion
        </a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <div class="dashboard-page">
    <div class="admin-layout">

      <!-- SIDEBAR ADMIN -->
      <aside class="admin-sidebar">
        <div class="admin-sidebar__logo">
          <span class="material-symbols-outlined">admin_panel_settings</span>
          Administration
        </div>

        <div class="admin-sidebar__section-title">Gestion</div>
        <a href="admin.php"          class="admin-nav-item active">
          <span class="material-symbols-outlined">dashboard</span> Tableau de bord
        </a>
        <a href="admin_comptes.php"  class="admin-nav-item">
          <span class="material-symbols-outlined">manage_accounts</span> Comptes utilisateurs
          <?php if ($stats['comptes_en_attente'] > 0): ?>
            <span class="admin-nav-item__badge"><?php echo $stats['comptes_en_attente']; ?></span>
          <?php endif; ?>
        </a>

        <div class="admin-sidebar__section-title">Tirage au Sort</div>
        <a href="admin_parametrage.php" class="admin-nav-item">
          <span class="material-symbols-outlined">tune</span> Paramétrage
        </a>
        <a href="admin_tirage.php"   class="admin-nav-item">
          <span class="material-symbols-outlined">casino</span> Lancer le tirage
        </a>
        <a href="admin_resultats.php" class="admin-nav-item">
          <span class="material-symbols-outlined">emoji_events</span> Résultats
        </a>

        <div class="admin-sidebar__section-title">Système</div>
        <a href="notifications.php"  class="admin-nav-item">
          <span class="material-symbols-outlined">notifications</span> Notifications
        </a>

        <div class="admin-sidebar__logout">
          <a href="connexion.php">
            <span class="material-symbols-outlined">logout</span> Déconnexion
          </a>
        </div>
      </aside>

      <!-- MAIN ADMIN -->
      <main class="admin-main">
        <div class="admin-header">
          <h1>Tableau de bord</h1>
          <p>Vue d'ensemble de la plateforme — Tirage Hadj 2025</p>
        </div>

        <!-- Stats -->
        <div class="admin-stats">
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--gold">
              <span class="material-symbols-outlined">pending</span>
            </div>
            <div>
              <div class="admin-stat__val"><?php echo $stats['comptes_en_attente']; ?></div>
              <div class="admin-stat__label">En attente validation</div>
            </div>
          </div>
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--green">
              <span class="material-symbols-outlined">verified_user</span>
            </div>
            <div>
              <div class="admin-stat__val"><?php echo number_format($stats['comptes_valides']); ?></div>
              <div class="admin-stat__label">Comptes validés</div>
            </div>
          </div>
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--blue">
              <span class="material-symbols-outlined">how_to_reg</span>
            </div>
            <div>
              <div class="admin-stat__val"><?php echo number_format($stats['inscrits_tirage']); ?></div>
              <div class="admin-stat__label">Inscrits au tirage</div>
            </div>
          </div>
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--red">
              <span class="material-symbols-outlined">block</span>
            </div>
            <div>
              <div class="admin-stat__val"><?php echo $stats['comptes_bloques']; ?></div>
              <div class="admin-stat__label">Comptes bloqués</div>
            </div>
          </div>
        </div>

        <!-- Derniers comptes -->
        <div class="admin-card">
          <div class="admin-card__head">
            <div class="admin-card__title">
              <span class="material-symbols-outlined">person_add</span>
              Derniers comptes créés
            </div>
            <a href="admin_comptes.php" class="btn-action btn-action--view">Voir tout</a>
          </div>
          <div style="overflow-x:auto;">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>NIN</th>
                  <th>Nom &amp; Prénom</th>
                  <th>Date de naissance</th>
                  <th>Email</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($derniers_comptes as $c): ?>
                <tr>
                  <td><?php echo htmlspecialchars($c['nin']); ?></td>
                  <td><?php echo htmlspecialchars($c['nom']); ?></td>
                  <td><?php echo htmlspecialchars($c['ddn']); ?></td>
                  <td><?php echo htmlspecialchars($c['email']); ?></td>
                  <td>
                    <?php if ($c['statut'] === 'valide'): ?>
                      <span class="badge badge--winner"><span class="badge--dot"></span> Validé</span>
                    <?php elseif ($c['statut'] === 'en_attente'): ?>
                      <span class="badge badge--reserve"><span class="badge--dot"></span> En attente</span>
                    <?php else: ?>
                      <span class="badge" style="background:var(--error-container);color:var(--on-error-container);"><span class="badge--dot"></span> Bloqué</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($c['statut'] === 'en_attente'): ?>
                      <a href="admin_comptes.php?action=valider&nin=<?php echo urlencode($c['nin']); ?>" class="btn-action btn-action--validate">
                        <span class="material-symbols-outlined" style="font-size:0.85rem;">check</span> Valider
                      </a>
                    <?php endif; ?>
                    <a href="admin_comptes.php?action=bloquer&nin=<?php echo urlencode($c['nin']); ?>" class="btn-action btn-action--block">
                      <span class="material-symbols-outlined" style="font-size:0.85rem;">block</span> Bloquer
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Accès rapides -->
        <div class="dash-grid">
          <a href="admin_parametrage.php" class="admin-card" style="display:block;text-decoration:none;padding:1.75rem;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.boxShadow='var(--shadow-sm)'">
            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.75rem;">
              <div class="admin-stat__icon admin-stat__icon--gold"><span class="material-symbols-outlined">tune</span></div>
              <strong style="font-size:1rem;color:var(--primary);">Paramétrer le tirage</strong>
            </div>
            <p style="font-size:0.88rem;color:var(--on-surface-variant);">Définir le nombre de gagnants, la date du tirage et les dates d'inscription.</p>
          </a>
          <a href="admin_tirage.php" class="admin-card" style="display:block;text-decoration:none;padding:1.75rem;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.boxShadow='var(--shadow-sm)'">
            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:0.75rem;">
              <div class="admin-stat__icon admin-stat__icon--green"><span class="material-symbols-outlined">casino</span></div>
              <strong style="font-size:1rem;color:var(--primary);">Lancer le tirage</strong>
            </div>
            <p style="font-size:0.88rem;color:var(--on-surface-variant);">Exécuter le tirage au sort à la date fixée et consulter les résultats.</p>
          </a>
        </div>

      </main>
    </div>
  </div>

  <script src="js/validation.js"></script>
</body>
</html>
