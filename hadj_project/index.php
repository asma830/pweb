<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sacred Journey – Tirage au Sort du Hadj</title>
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
        <li><a href="index.php" class="active">Accueil</a></li>
        <li><a href="#modalites">Modalités</a></li>
        <li><a href="#regles">Règles</a></li>
        <li><a href="resultats.php">Résultats</a></li>
      </ul>
      <div class="navbar__actions">
        <a href="connexion.php" class="btn btn--ghost">Connexion</a>
        <a href="connexion.php#inscription" class="btn btn--primary">S'inscrire</a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <main>

    <!-- ===== HERO ===== -->
    <section class="hero">
      <div class="hero__bg">
        <!-- Illustration de remplacement (dégradé symbolique) -->
        <div style="width:100%;height:100%;background:linear-gradient(135deg,rgba(0,82,59,0.12) 0%,rgba(113,92,37,0.08) 100%);"></div>
        <div class="hero__bg-overlay"></div>
      </div>
      <div class="hero__content">
        <div class="hero__badge">
          <div class="hero__badge-icon">
            <span class="material-symbols-outlined">mosque</span>
          </div>
          <div class="hero__badge-line"></div>
          <span class="hero__badge-text">Ministère des Affaires Religieuses et du Waqf</span>
        </div>
        <h1 class="hero__title">
          Le Chemin vers<br>
          <em>l'Absolu.</em>
        </h1>
        <p class="hero__subtitle">
          Bienvenue sur le portail officiel du tirage au sort pour le Hadj 2025. Une démarche transparente et solennelle pour vous accompagner dans votre voyage spirituel.
        </p>
        <div class="hero__cta">
          <a href="connexion.php#inscription" class="btn btn--primary-lg">
            <span class="material-symbols-outlined">person_add</span>
            Commencer l'inscription
          </a>
          <a href="#modalites" class="btn btn--outline">
            Consulter les modalités
          </a>
        </div>
      </div>
    </section>

    <!-- ===== BENTO MODALITÉS ===== -->
    <section class="bento" id="modalites">
      <div class="container">
        <div class="bento__header">
          <div>
            <h2 class="bento__title">Modalités &amp; Éligibilité</h2>
            <p class="bento__desc">
              Chaque année, le processus de sélection est régi par des critères stricts pour garantir l'équité et le respect des traditions.
            </p>
          </div>
          <div class="bento__header-year">2025</div>
        </div>

        <div class="bento__grid">
          <!-- Critères d'éligibilité -->
          <div class="card card--eligibility">
            <div>
              <div class="card__icon">
                <span class="material-symbols-outlined icon-xl icon-filled">verified_user</span>
              </div>
              <h3 class="card__title">Critères d'Éligibilité</h3>
              <div class="card__criteria-grid">
                <div class="card__criterion">
                  <h4>Âge Minimum</h4>
                  <p>Avoir au moins 18 ans le jour du tirage au sort.</p>
                </div>
                <div class="card__criterion">
                  <h4>Compte Validé</h4>
                  <p>Votre compte doit être préalablement validé par un administrateur.</p>
                </div>
                <div class="card__criterion">
                  <h4>Compte Non Bloqué</h4>
                  <p>Ne pas avoir de compte bloqué ou suspendu sur la plateforme.</p>
                </div>
                <div class="card__criterion">
                  <h4>Fréquence</h4>
                  <p>Ne pas avoir gagné l'un des 5 tirages au sort précédents.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Justificatifs -->
          <div class="card card--documents">
            <div>
              <div class="card__icon">
                <span class="material-symbols-outlined icon-xl">description</span>
              </div>
              <h3 class="card__title">Justificatifs requis</h3>
              <ul class="card__list">
                <li><span class="material-symbols-outlined">check_circle</span> Numéro d'identification national (NIN)</li>
                <li><span class="material-symbols-outlined">check_circle</span> Nom, prénom et prénom du père</li>
                <li><span class="material-symbols-outlined">check_circle</span> Prénom du grand-père et nom de la mère</li>
                <li><span class="material-symbols-outlined">check_circle</span> Date de naissance valide</li>
                <li><span class="material-symbols-outlined">check_circle</span> Coordonnées (adresse, email, téléphone)</li>
              </ul>
            </div>
            <a href="resultats.php" class="btn btn--white" style="margin-top:1.5rem;">
              Consulter les résultats précédents
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== RÈGLES DU TIRAGE ===== -->
    <section class="process" id="regles">
      <div class="container">
        <div class="process__title-block">
          <h2 class="process__title">Un Tirage au Sort Intègre</h2>
          <div class="process__divider"></div>
          <p class="process__desc">
            Notre système de tirage électronique garantit une impartialité totale et une transparence absolue, supervisé par une commission indépendante.
          </p>
        </div>

        <div class="process__grid">
          <!-- Visual -->
          <div class="process__visual">
            <div class="process__visual-hover"></div>
            <div style="width:100%;aspect-ratio:16/9;border-radius:1rem;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-container) 100%);display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow-xl);">
              <span class="material-symbols-outlined" style="font-size:7rem;color:rgba(255,255,255,0.2);font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">casino</span>
            </div>
            <div class="process__quote">
              <p>« La justice et l'équité sont les piliers de notre organisation. »</p>
            </div>
          </div>

          <!-- Features -->
          <div class="process__features">
            <div class="feature">
              <div class="feature__icon">
                <span class="material-symbols-outlined">trending_up</span>
              </div>
              <div>
                <h4>Chances Cumulatives</h4>
                <p>Un candidat non gagnant voit ses chances augmenter : il est inscrit dans le tirage autant de fois qu'il s'est candidaté sans jamais gagner.</p>
              </div>
            </div>
            <div class="feature">
              <div class="feature__icon">
                <span class="material-symbols-outlined">event_available</span>
              </div>
              <div>
                <h4>Dates Contrôlées</h4>
                <p>Le tirage ne peut être lancé qu'à la date officielle fixée par l'administration. Toutes les dates font l'objet de contrôles de validité automatiques.</p>
              </div>
            </div>
            <div class="feature">
              <div class="feature__icon">
                <span class="material-symbols-outlined">mark_email_read</span>
              </div>
              <div>
                <h4>Notifications Automatiques</h4>
                <p>Vous êtes informé par email et sur la plateforme à chaque étape : ouverture des inscriptions, date du tirage, et résultats.</p>
              </div>
            </div>
            <div class="feature">
              <div class="feature__icon">
                <span class="material-symbols-outlined">how_to_reg</span>
              </div>
              <div>
                <h4>Unicité des Gagnants</h4>
                <p>Le système garantit qu'une personne gagnante n'apparaît qu'une seule fois dans la liste des lauréats, même si elle était inscrite plusieurs fois.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== CTA BANNER ===== -->
    <section class="cta-banner">
      <div class="cta-banner__deco">
        <span class="material-symbols-outlined">auto_awesome</span>
      </div>
      <div class="cta-banner__inner">
        <h2 class="cta-banner__title">Prêt pour votre voyage spirituel&nbsp;?</h2>
        <p class="cta-banner__sub">
          Inscrivez-vous dès maintenant pour participer au tirage au sort national du Hadj 2025.
        </p>
        <a href="connexion.php#inscription" class="btn btn--secondary-lg">
          <span class="material-symbols-outlined">person_add</span>
          Créer mon compte de pèlerin
        </a>
      </div>
    </section>

  </main>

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

  <script src="js/validation.js"></script>
</body>
</html>
