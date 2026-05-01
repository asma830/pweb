<?php
/* =====================================================
   PAGE : Administration — Résultats du tirage
   ===================================================== */

$gagnants = [
    ['rang'=>1,  'nin'=>'197001654321098', 'nom'=>'BENSAID Abdelkader',    'wilaya'=>'16 – Alger',      'nb_participations'=>5],
    ['rang'=>2,  'nin'=>'197203456789012', 'nom'=>'KHELIFI Samira',        'wilaya'=>'31 – Oran',       'nb_participations'=>3],
    ['rang'=>3,  'nin'=>'198912111222333', 'nom'=>'HAMDI Mohamed Lamine',  'wilaya'=>'25 – Constantine','nb_participations'=>2],
    ['rang'=>4,  'nin'=>'197601222333444', 'nom'=>'BOUKHALFA Nassima',     'wilaya'=>'09 – Blida',      'nb_participations'=>4],
    ['rang'=>5,  'nin'=>'196811333444555', 'nom'=>'ZIANI Rachid',          'wilaya'=>'06 – Béjaïa',     'nb_participations'=>1],
    ['rang'=>6,  'nin'=>'197408444555666', 'nom'=>'MEBARKI Houria',        'wilaya'=>'16 – Alger',      'nb_participations'=>3],
    ['rang'=>7,  'nin'=>'198004555666777', 'nom'=>'OUKIL Djamel',          'wilaya'=>'31 – Oran',       'nb_participations'=>2],
    ['rang'=>8,  'nin'=>'197209666777888', 'nom'=>'BOUDALI Fatima Zohra',  'wilaya'=>'25 – Constantine','nb_participations'=>6],
    ['rang'=>9,  'nin'=>'196506777888999', 'nom'=>'AMARI Tahar',           'wilaya'=>'09 – Blida',      'nb_participations'=>1],
    ['rang'=>10, 'nin'=>'198103888999000', 'nom'=>'LOUNIS Djamila',        'wilaya'=>'06 – Béjaïa',     'nb_participations'=>2],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Résultats Admin</title>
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
        <a href="admin_tirage.php"   class="admin-nav-item"><span class="material-symbols-outlined">casino</span> Lancer le tirage</a>
        <a href="admin_resultats.php" class="admin-nav-item active"><span class="material-symbols-outlined">emoji_events</span> Résultats</a>
        <div class="admin-sidebar__logout">
          <a href="connexion.php"><span class="material-symbols-outlined">logout</span> Déconnexion</a>
        </div>
      </aside>

      <main class="admin-main">
        <div class="admin-header">
          <h1>Résultats du Tirage 2025</h1>
          <p>Liste complète des gagnants sélectionnés — NIN complets visibles (accès admin).</p>
        </div>

        <!-- Stats -->
        <div class="admin-stats" style="grid-template-columns:repeat(3,1fr);">
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--green"><span class="material-symbols-outlined">emoji_events</span></div>
            <div><div class="admin-stat__val">250</div><div class="admin-stat__label">Gagnants</div></div>
          </div>
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--blue"><span class="material-symbols-outlined">group</span></div>
            <div><div class="admin-stat__val">1 850</div><div class="admin-stat__label">Inscrits au tirage</div></div>
          </div>
          <div class="admin-stat">
            <div class="admin-stat__icon admin-stat__icon--gold"><span class="material-symbols-outlined">event</span></div>
            <div><div class="admin-stat__val">15/04/2025</div><div class="admin-stat__label">Date du tirage</div></div>
          </div>
        </div>

        <!-- Export -->
        <div style="display:flex;justify-content:flex-end;margin-bottom:1rem;gap:0.75rem;">
          <button class="btn-action btn-action--view" onclick="window.print()">
            <span class="material-symbols-outlined" style="font-size:0.85rem;">print</span> Imprimer
          </button>
          <a href="traitement_admin.php?action=export_csv" class="btn-action btn-action--validate">
            <span class="material-symbols-outlined" style="font-size:0.85rem;">download</span> Exporter CSV
          </a>
          <!-- Notifications -->
          <form action="traitement_admin.php" method="post" style="display:inline;">
            <input type="hidden" name="action" value="notifier_gagnants"/>
            <button type="submit" class="btn-action btn-action--block"
                    onclick="return confirm('Envoyer les notifications par email à tous les gagnants ?')">
              <span class="material-symbols-outlined" style="font-size:0.85rem;">mark_email_read</span> Notifier les gagnants
            </button>
          </form>
        </div>

        <div class="admin-card">
          <div style="overflow-x:auto;">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Rang</th>
                  <th>NIN</th>
                  <th>Nom &amp; Prénom</th>
                  <th>Wilaya</th>
                  <th>Participations cumulées</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($gagnants as $g): ?>
                <tr>
                  <td><strong>#<?php echo $g['rang']; ?></strong></td>
                  <td style="font-family:monospace;font-size:0.82rem;"><?php echo htmlspecialchars(substr($g['nin'],0,6).'•••••••••'); ?></td>
                  <td><?php echo htmlspecialchars($g['nom']); ?></td>
                  <td><?php echo htmlspecialchars($g['wilaya']); ?></td>
                  <td style="text-align:center;"><?php echo $g['nb_participations']; ?>×</td>
                  <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <p style="font-size:0.82rem;color:var(--on-surface-variant);text-align:center;margin-top:1rem;">
          Affichage des 10 premiers résultats (sur 250). Exportez le CSV pour la liste complète.
        </p>
      </main>
    </div>
  </div>
  <script src="js/validation.js"></script>
</body>
</html>
