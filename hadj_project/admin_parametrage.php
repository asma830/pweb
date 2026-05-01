<?php
/* =====================================================
   PAGE : Administration — Paramétrage du tirage
   Règle métier : ordre obligatoire
   1. Nombre de gagnants
   2. Date du tirage  (seulement si 1 fait)
   3. Dates d'inscription (seulement si 2 fait)
   ===================================================== */

// Simulation de l'état actuel du paramétrage
$param = [
    'nb_gagnants'      => 250,          // null = pas encore fixé
    'date_tirage'      => '2025-04-15', // null = pas encore fixé
    'date_ouv_inscr'   => null,         // null = pas encore fixé
    'date_ferm_inscr'  => null,
];

$etape1_done = $param['nb_gagnants'] !== null;
$etape2_done = $param['date_tirage'] !== null;
$etape3_done = $param['date_ouv_inscr'] !== null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sacred Journey – Paramétrage Tirage</title>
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
        <a href="admin_parametrage.php" class="admin-nav-item active"><span class="material-symbols-outlined">tune</span> Paramétrage</a>
        <a href="admin_tirage.php"   class="admin-nav-item"><span class="material-symbols-outlined">casino</span> Lancer le tirage</a>
        <a href="admin_resultats.php" class="admin-nav-item"><span class="material-symbols-outlined">emoji_events</span> Résultats</a>
        <div class="admin-sidebar__logout">
          <a href="connexion.php"><span class="material-symbols-outlined">logout</span> Déconnexion</a>
        </div>
      </aside>

      <main class="admin-main">
        <div class="admin-header">
          <h1>Paramétrage du Tirage</h1>
          <p>Suivez les étapes dans l'ordre. Chaque étape déverrouille la suivante.</p>
        </div>

        <div class="param-steps">

          <!-- ÉTAPE 1 : Nombre de gagnants -->
          <div class="param-step <?php echo $etape1_done ? '' : ''; ?>">
            <div class="param-step__head">
              <div class="param-step__num <?php echo $etape1_done ? 'param-step__num--done' : ''; ?>">
                <?php echo $etape1_done ? '✓' : '1'; ?>
              </div>
              <div>
                <div class="param-step__title">Nombre de gagnants</div>
                <div class="param-step__subtitle">
                  <?php echo $etape1_done ? 'Fixé à <strong>'.$param['nb_gagnants'].'</strong> gagnants' : 'À définir en premier'; ?>
                </div>
              </div>
              <?php if ($etape1_done): ?>
                <span class="badge badge--winner" style="margin-left:auto;">Complété</span>
              <?php endif; ?>
            </div>
            <div class="param-step__body">
              <form action="traitement_admin.php" method="post" class="form" style="max-width:28rem;">
                <input type="hidden" name="action" value="set_nb_gagnants"/>
                <div class="form-group">
                  <label class="form-label" for="nb_gagnants">Nombre de places (gagnants)</label>
                  <input class="form-input" type="number" id="nb_gagnants" name="nb_gagnants"
                         min="1" max="10000" required
                         value="<?php echo htmlspecialchars($param['nb_gagnants'] ?? ''); ?>"
                         placeholder="Ex : 250"/>
                </div>
                <button type="submit" class="btn btn--primary" style="margin-top:0.75rem;">
                  <span class="material-symbols-outlined">save</span>
                  <?php echo $etape1_done ? 'Modifier' : 'Enregistrer'; ?>
                </button>
              </form>
            </div>
          </div>

          <!-- ÉTAPE 2 : Date du tirage -->
          <div class="param-step <?php echo !$etape1_done ? 'param-step--locked' : ''; ?>">
            <div class="param-step__head">
              <div class="param-step__num <?php echo $etape2_done ? 'param-step__num--done' : (!$etape1_done ? 'param-step__num--locked' : ''); ?>">
                <?php echo $etape2_done ? '✓' : '2'; ?>
              </div>
              <div>
                <div class="param-step__title">Date du tirage au sort</div>
                <div class="param-step__subtitle">
                  <?php if ($etape2_done): ?>
                    Fixée au <strong><?php echo date('d/m/Y', strtotime($param['date_tirage'])); ?></strong>
                  <?php elseif (!$etape1_done): ?>
                    Déverrouillé après l'étape 1
                  <?php else: ?>
                    Doit être postérieure à aujourd'hui
                  <?php endif; ?>
                </div>
              </div>
              <?php if ($etape2_done): ?>
                <span class="badge badge--winner" style="margin-left:auto;">Complété</span>
              <?php endif; ?>
            </div>
            <div class="param-step__body">
              <form action="traitement_admin.php" method="post" class="form" style="max-width:28rem;">
                <input type="hidden" name="action" value="set_date_tirage"/>
                <div class="form-group">
                  <label class="form-label" for="date_tirage">Date du tirage</label>
                  <input class="form-input" type="date" id="date_tirage" name="date_tirage" required
                         min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                         value="<?php echo htmlspecialchars($param['date_tirage'] ?? ''); ?>"/>
                </div>
                <button type="submit" class="btn btn--primary" style="margin-top:0.75rem;">
                  <span class="material-symbols-outlined">save</span>
                  <?php echo $etape2_done ? 'Modifier' : 'Enregistrer'; ?>
                </button>
              </form>
            </div>
          </div>

          <!-- ÉTAPE 3 : Dates d'inscription -->
          <div class="param-step <?php echo !$etape2_done ? 'param-step--locked' : ''; ?>">
            <div class="param-step__head">
              <div class="param-step__num <?php echo $etape3_done ? 'param-step__num--done' : (!$etape2_done ? 'param-step__num--locked' : ''); ?>">
                <?php echo $etape3_done ? '✓' : '3'; ?>
              </div>
              <div>
                <div class="param-step__title">Dates d'ouverture et fermeture des inscriptions</div>
                <div class="param-step__subtitle">
                  <?php if ($etape3_done): ?>
                    Du <?php echo date('d/m/Y', strtotime($param['date_ouv_inscr'])); ?>
                    au <?php echo date('d/m/Y', strtotime($param['date_ferm_inscr'])); ?>
                  <?php elseif (!$etape2_done): ?>
                    Déverrouillé après l'étape 2
                  <?php else: ?>
                    La fermeture doit être avant la date du tirage
                  <?php endif; ?>
                </div>
              </div>
              <?php if ($etape3_done): ?>
                <span class="badge badge--winner" style="margin-left:auto;">Complété</span>
              <?php endif; ?>
            </div>
            <div class="param-step__body">
              <form action="traitement_admin.php" method="post" class="form" style="max-width:28rem;">
                <input type="hidden" name="action" value="set_dates_inscriptions"/>
                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label" for="date_ouv">Ouverture des inscriptions</label>
                    <input class="form-input" type="date" id="date_ouv" name="date_ouverture" required
                           min="<?php echo date('Y-m-d'); ?>"
                           max="<?php echo $param['date_tirage'] ?? ''; ?>"
                           value="<?php echo htmlspecialchars($param['date_ouv_inscr'] ?? ''); ?>"/>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="date_ferm">Fermeture des inscriptions</label>
                    <input class="form-input" type="date" id="date_ferm" name="date_fermeture" required
                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                           max="<?php echo $param['date_tirage'] ?? ''; ?>"
                           value="<?php echo htmlspecialchars($param['date_ferm_inscr'] ?? ''); ?>"/>
                  </div>
                </div>
                <div class="alert alert--info" style="margin-top:0.75rem;font-size:0.85rem;">
                  <span class="material-symbols-outlined">info</span>
                  Les deux dates doivent être antérieures au tirage fixé le
                  <strong><?php echo $param['date_tirage'] ? date('d/m/Y', strtotime($param['date_tirage'])) : '—'; ?></strong>.
                </div>
                <button type="submit" class="btn btn--primary" style="margin-top:0.75rem;">
                  <span class="material-symbols-outlined">save</span>
                  <?php echo $etape3_done ? 'Modifier' : 'Enregistrer'; ?>
                </button>
              </form>
            </div>
          </div>

        </div><!-- fin param-steps -->

        <!-- Bouton vers lancement -->
        <?php if ($etape1_done && $etape2_done && $etape3_done): ?>
          <div class="alert alert--success" style="margin-top:1.5rem;">
            <span class="material-symbols-outlined">check_circle</span>
            Paramétrage complet ! Vous pouvez maintenant lancer le tirage à la date fixée.
            <a href="admin_tirage.php" class="btn btn--primary" style="margin-left:auto;padding:0.4rem 1rem;font-size:0.9rem;">
              Aller au lancement →
            </a>
          </div>
        <?php endif; ?>

      </main>
    </div>
  </div>
  <script src="js/validation.js"></script>
</body>
</html>
