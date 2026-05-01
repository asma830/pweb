<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sacred Journey – Connexion &amp; Inscription</title>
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
        <li><a href="index.php#modalites">Modalités</a></li>
        <li><a href="resultats.php">Résultats</a></li>
      </ul>
      <div class="navbar__actions">
        <a href="connexion.php" class="btn btn--ghost">Connexion</a>
        <a href="connexion.php#inscription" class="btn btn--primary">S'inscrire</a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <!-- ===== AUTH PAGE ===== -->
  <div class="auth-page" id="top">
    <div class="auth-wrapper">

      <div class="auth-card" id="auth-card">

        <!-- Colonne visuelle -->
        <div class="auth-visual">
          <div style="position:absolute;inset:0;background:linear-gradient(160deg,var(--primary) 0%,var(--primary-container) 60%,#004d37 100%);"></div>
          <!-- Motif décoratif -->
          <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;opacity:0.07;">
            <span class="material-symbols-outlined" style="font-size:22rem;color:#fff;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">mosque</span>
          </div>
          <div class="auth-visual__overlay">
            <h1 class="auth-visual__title">Initiez votre voyage sacré aujourd'hui.</h1>
            <p class="auth-visual__sub">Un espace serein pour gérer votre participation au tirage au sort national du Hadj.</p>
          </div>
        </div>

        <!-- Colonne formulaire -->
        <div class="auth-form-col">
          <div class="auth-form-col__head">
            <h2>Bienvenue</h2>
            <p>Veuillez choisir votre mode d'accès ci-dessous.</p>
          </div>

          <!-- Onglets -->
          <div class="auth-tabs" role="tablist">
            <button class="auth-tab active" id="tab-connexion" role="tab" aria-selected="true" onclick="showTab('connexion')">Connexion</button>
            <button class="auth-tab" id="tab-inscription" role="tab" aria-selected="false" onclick="showTab('inscription')">Créer un compte</button>
          </div>

          <!-- === FORMULAIRE CONNEXION === -->
          <form class="form" id="form-connexion" action="#" method="post" novalidate>

            <div class="form-group">
              <label class="form-label" for="login-email">Adresse Email</label>
              <input class="form-input" type="email" id="login-email" name="email" placeholder="votre@email.com" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="login-password">Mot de passe</label>
              <input class="form-input" type="password" id="login-password" name="password" placeholder="••••••••" required />
            </div>

            <div class="form-checkbox">
              <label>
                <input type="checkbox" name="remember" />
                Se souvenir de moi
              </label>
              <a class="form-link" href="#">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn btn--primary btn--full" style="padding:0.9rem 1.5rem;font-size:1rem;margin-top:0.5rem;">
              <span class="material-symbols-outlined">login</span>
              Se connecter
            </button>

            <div class="form-divider">
              Pas encore inscrit ?
              <a href="#" onclick="showTab('inscription');return false;">Compléter votre dossier</a>
            </div>
          </form>

          <!-- === FORMULAIRE INSCRIPTION === -->
          <form class="form form--hidden" id="form-inscription" action="#" method="post" novalidate>

            <!-- Identité -->
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="reg-nom">Nom</label>
                <input class="form-input" type="text" id="reg-nom" name="nom" placeholder="BENALI" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="reg-prenom">Prénom</label>
                <input class="form-input" type="text" id="reg-prenom" name="prenom" placeholder="Mohamed" required />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="reg-nin">Numéro d'Identification National (NIN)</label>
              <input class="form-input" type="text" id="reg-nin" name="nin" placeholder="1234567890123456789" maxlength="19" required />
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="reg-prenom-pere">Prénom du père</label>
                <input class="form-input" type="text" id="reg-prenom-pere" name="prenom_pere" placeholder="Ahmed" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="reg-prenom-gp">Prénom du grand-père</label>
                <input class="form-input" type="text" id="reg-prenom-gp" name="prenom_gp" placeholder="Hassan" required />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="reg-mere">Nom et prénom de la mère</label>
              <input class="form-input" type="text" id="reg-mere" name="mere" placeholder="CHERIF Fatima" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="reg-ddn">Date de naissance</label>
              <input class="form-input" type="date" id="reg-ddn" name="date_naissance" required />
            </div>

            <!-- Coordonnées -->
            <div class="form-group">
              <label class="form-label" for="reg-adresse">Adresse complète</label>
              <input class="form-input" type="text" id="reg-adresse" name="adresse" placeholder="12 rue des Roses, Alger" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="reg-email">Adresse Email</label>
              <input class="form-input" type="email" id="reg-email" name="email" placeholder="votre@email.com" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="reg-tel">Numéro de téléphone</label>
              <input class="form-input" type="tel" id="reg-tel" name="telephone" placeholder="0551 23 45 67" required />
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="reg-password">Mot de passe</label>
                <input class="form-input" type="password" id="reg-password" name="password" placeholder="Min. 8 caractères" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="reg-password2">Confirmer le mot de passe</label>
                <input class="form-input" type="password" id="reg-password2" name="password_confirm" placeholder="••••••••" required />
              </div>
            </div>

            <div class="form-checkbox" style="margin-top:0.25rem;">
              <label>
                <input type="checkbox" name="cgu" required />
                J'accepte les <a class="form-link" href="#">conditions générales d'utilisation</a>
              </label>
            </div>

            <button type="submit" class="btn btn--primary btn--full" style="padding:0.9rem 1.5rem;font-size:1rem;margin-top:0.5rem;">
              <span class="material-symbols-outlined">person_add</span>
              Créer mon compte
            </button>

            <p style="font-size:0.8rem;color:var(--on-surface-variant);text-align:center;margin-top:0.75rem;">
              Votre compte sera activé après validation par un administrateur.
            </p>

            <div class="form-divider">
              Déjà inscrit ?
              <a href="#" onclick="showTab('connexion');return false;">Se connecter</a>
            </div>
          </form>

        </div><!-- fin auth-form-col -->
      </div><!-- fin auth-card -->

      <!-- Trust badges -->
      <div class="trust-badges">
        <div class="trust-badge">
          <span class="material-symbols-outlined icon-filled">security</span>
          <h3>Données Sécurisées</h3>
          <p>Protocoles de chiffrement pour protéger vos informations personnelles.</p>
        </div>
        <div class="trust-badge">
          <span class="material-symbols-outlined icon-filled">verified</span>
          <h3>Validation Officielle</h3>
          <p>Plateforme certifiée par le Ministère des Affaires Religieuses.</p>
        </div>
        <div class="trust-badge">
          <span class="material-symbols-outlined icon-filled">support_agent</span>
          <h3>Assistance 24/7</h3>
          <p>Une équipe dédiée pour vous accompagner dans vos démarches.</p>
        </div>
      </div>

    </div><!-- fin auth-wrapper -->
  </div><!-- fin auth-page -->

  <!-- ===== FOOTER ===== -->
  <footer class="footer">
    <div class="footer__inner">
      <div class="footer__logo">Sacred Journey</div>
      <ul class="footer__links">
        <li><a href="#">Contact</a></li>
        <li><a href="#">Mentions Légales</a></li>
        <li><a href="#">Guide du Pèlerin</a></li>
        <li><a href="#">Portail Gouvernemental</a></li>
      </ul>
      <div class="footer__sep"></div>
      <p class="footer__copy">© 2025 Ministère des Affaires Religieuses et du Waqf. Tous droits réservés.</p>
    </div>
  </footer>

  <script>
    /* Gestion des onglets Connexion / Inscription */
    function showTab(tab) {
      var tabConn  = document.getElementById('tab-connexion');
      var tabIns   = document.getElementById('tab-inscription');
      var formConn = document.getElementById('form-connexion');
      var formIns  = document.getElementById('form-inscription');

      if (tab === 'connexion') {
        tabConn.classList.add('active');
        tabIns.classList.remove('active');
        formConn.classList.remove('form--hidden');
        formIns.classList.add('form--hidden');
        tabConn.setAttribute('aria-selected', 'true');
        tabIns.setAttribute('aria-selected', 'false');
      } else {
        tabIns.classList.add('active');
        tabConn.classList.remove('active');
        formIns.classList.remove('form--hidden');
        formConn.classList.add('form--hidden');
        tabIns.setAttribute('aria-selected', 'true');
        tabConn.setAttribute('aria-selected', 'false');
      }
    }

    /* Afficher l'onglet inscription si #inscription dans l'URL */
    if (window.location.hash === '#inscription') {
      showTab('inscription');
    }
  </script>

  <script src="js/validation.js"></script>
</body>
</html>
