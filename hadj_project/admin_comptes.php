<?php
/* =====================================================
   PAGE : Administration — Gestion des comptes
   ===================================================== */

// Simulation — sera remplacé par requêtes SQL (S5)
$comptes = [
    ['nin'=>'200201123456789', 'nom'=>'KHALFI',     'prenom'=>'Amina',       'ddn'=>'15/03/2002', 'email'=>'a.khalfi@email.com',  'telephone'=>'0550111222', 'statut'=>'en_attente'],
    ['nin'=>'198811987654321', 'nom'=>'MESSAOUDI',  'prenom'=>'Omar',        'ddn'=>'20/11/1988', 'email'=>'o.mess@email.com',    'telephone'=>'0661333444', 'statut'=>'en_attente'],
    ['nin'=>'197605456789012', 'nom'=>'BOUKHALFA',  'prenom'=>'Nassima',     'ddn'=>'05/05/1976', 'email'=>'n.bouk@email.com',    'telephone'=>'0770555666', 'statut'=>'valide'    ],
    ['nin'=>'199003321654987', 'nom'=>'ZIANI',      'prenom'=>'Rachid',      'ddn'=>'12/03/1990', 'email'=>'r.ziani@email.com',   'telephone'=>'0550777888', 'statut'=>'bloque'    ],
    ['nin'=>'198207789012345', 'nom'=>'HAMDI',      'prenom'=>'Mohamed L.',  'ddn'=>'25/07/1982', 'email'=>'ml.hamdi@email.com',  'telephone'=>'0661999000', 'statut'=>'valide'    ],
    ['nin'=>'197001654321098', 'nom'=>'BENSAID',    'prenom'=>'Abdelkader',  'ddn'=>'10/01/1970', 'email'=>'ab.bensaid@email.com','telephone'=>'0770111333', 'statut'=>'valide'    ],
    ['nin'=>'198507123456789', 'nom'=>'BENALI',     'prenom'=>'Mohamed',     'ddn'=>'12/05/1985', 'email'=>'m.benali@email.com',  'telephone'=>'0551234567', 'statut'=>'valide'    ],
];

// Filtre statut (simulé)
$filtre = $_GET['statut'] ?? 'tous';
$comptes_affiches = ($filtre === 'tous') ? $comptes : array_filter($comptes, fn($c) => $c['statut'] === $filtre);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Gestion Comptes</title>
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

      <!-- SIDEBAR -->
      <aside class="admin-sidebar">
        <div class="admin-sidebar__logo">
          <span class="material-symbols-outlined">admin_panel_settings</span>
          Administration
        </div>
        <div class="admin-sidebar__section-title">Gestion</div>
        <a href="admin.php"           class="admin-nav-item"><span class="material-symbols-outlined">dashboard</span> Tableau de bord</a>
        <a href="admin_comptes.php"   class="admin-nav-item active"><span class="material-symbols-outlined">manage_accounts</span> Comptes utilisateurs</a>
        <div class="admin-sidebar__section-title">Tirage au Sort</div>
        <a href="admin_parametrage.php" class="admin-nav-item"><span class="material-symbols-outlined">tune</span> Paramétrage</a>
        <a href="admin_tirage.php"    class="admin-nav-item"><span class="material-symbols-outlined">casino</span> Lancer le tirage</a>
        <a href="admin_resultats.php" class="admin-nav-item"><span class="material-symbols-outlined">emoji_events</span> Résultats</a>
        <div class="admin-sidebar__logout">
          <a href="connexion.php"><span class="material-symbols-outlined">logout</span> Déconnexion</a>
        </div>
      </aside>

      <!-- MAIN -->
      <main class="admin-main">
        <div class="admin-header">
          <h1>Gestion des Comptes</h1>
          <p>Validez, bloquez ou supprimez les comptes utilisateurs.</p>
        </div>

        <!-- Filtre -->
        <div class="results-filter" style="margin-bottom:1.5rem;">
          <label>Filtrer par statut :</label>
          <a href="admin_comptes.php?statut=tous"        class="btn-action <?php echo $filtre==='tous'        ? 'btn-action--validate' : 'btn-action--view'; ?>">Tous</a>
          <a href="admin_comptes.php?statut=en_attente"  class="btn-action <?php echo $filtre==='en_attente'  ? 'btn-action--validate' : 'btn-action--view'; ?>">En attente</a>
          <a href="admin_comptes.php?statut=valide"      class="btn-action <?php echo $filtre==='valide'      ? 'btn-action--validate' : 'btn-action--view'; ?>">Validés</a>
          <a href="admin_comptes.php?statut=bloque"      class="btn-action <?php echo $filtre==='bloque'      ? 'btn-action--validate' : 'btn-action--view'; ?>">Bloqués</a>
        </div>

        <div class="admin-card">
          <div class="admin-card__head">
            <div class="admin-card__title">
              <span class="material-symbols-outlined">group</span>
              Liste des comptes (<?php echo count($comptes_affiches); ?>)
            </div>
          </div>
          <div style="overflow-x:auto;">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>NIN</th>
                  <th>Nom &amp; Prénom</th>
                  <th>Date naissance</th>
                  <th>Email</th>
                  <th>Téléphone</th>
                  <th>Statut</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($comptes_affiches as $c): ?>
                <tr>
                  <td style="font-size:0.82rem;font-family:monospace;"><?php echo htmlspecialchars(substr($c['nin'],0,6).'•••••••••'); ?></td>
                  <td><strong><?php echo htmlspecialchars($c['nom'].' '.$c['prenom']); ?></strong></td>
                  <td><?php echo htmlspecialchars($c['ddn']); ?></td>
                  <td style="font-size:0.85rem;"><?php echo htmlspecialchars($c['email']); ?></td>
                  <td><?php echo htmlspecialchars($c['telephone']); ?></td>
                  <td>
                    <?php if ($c['statut'] === 'valide'): ?>
                      <span class="badge badge--winner"><span class="badge--dot"></span> Validé</span>
                    <?php elseif ($c['statut'] === 'en_attente'): ?>
                      <span class="badge badge--reserve"><span class="badge--dot"></span> En attente</span>
                    <?php else: ?>
                      <span class="badge" style="background:var(--error-container);color:var(--on-error-container);"><span class="badge--dot"></span> Bloqué</span>
                    <?php endif; ?>
                  </td>
                  <td style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                    <?php if ($c['statut'] === 'en_attente'): ?>
                      <a href="traitement_admin.php?action=valider&nin=<?php echo urlencode($c['nin']); ?>"
                         class="btn-action btn-action--validate"
                         onclick="return confirm('Valider le compte de <?php echo htmlspecialchars($c['prenom'].' '.$c['nom']); ?> ?')">
                        <span class="material-symbols-outlined" style="font-size:0.85rem;">check</span> Valider
                      </a>
                    <?php endif; ?>
                    <?php if ($c['statut'] !== 'bloque'): ?>
                      <a href="traitement_admin.php?action=bloquer&nin=<?php echo urlencode($c['nin']); ?>"
                         class="btn-action btn-action--block"
                         onclick="return confirm('Bloquer le compte de <?php echo htmlspecialchars($c['prenom'].' '.$c['nom']); ?> ?')">
                        <span class="material-symbols-outlined" style="font-size:0.85rem;">block</span> Bloquer
                      </a>
                    <?php else: ?>
                      <a href="traitement_admin.php?action=debloquer&nin=<?php echo urlencode($c['nin']); ?>"
                         class="btn-action btn-action--validate">
                        <span class="material-symbols-outlined" style="font-size:0.85rem;">lock_open</span> Débloquer
                      </a>
                    <?php endif; ?>
                    <a href="traitement_admin.php?action=supprimer&nin=<?php echo urlencode($c['nin']); ?>"
                       class="btn-action btn-action--delete"
                       onclick="return confirm('Supprimer définitivement ce compte ?')">
                      <span class="material-symbols-outlined" style="font-size:0.85rem;">delete</span> Supprimer
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>
  <script src="js/validation.js"></script>
</body>
</html>
