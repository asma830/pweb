<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sacred Journey – Résultats des Tirages</title>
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
        <li><a href="resultats.php" class="active">Résultats</a></li>
      </ul>
      <div class="navbar__actions">
        <a href="connexion.php" class="btn btn--ghost">Connexion</a>
        <a href="connexion.php#inscription" class="btn btn--primary">S'inscrire</a>
      </div>
    </div>
    <div class="navbar__separator"></div>
  </nav>

  <!-- ===== RESULTS PAGE ===== -->
  <div class="results-page">

    <!-- Hero résultats -->
    <div class="results-hero">
      <div class="container">
        <div class="results-hero__tag">
          <span class="material-symbols-outlined" style="font-size:0.95rem;">casino</span>
          Tirages Officiels
        </div>
        <h1 class="results-hero__title">Résultats des Tirages</h1>
        <p class="results-hero__sub">Consultez la liste officielle des lauréats de chaque session du tirage au sort du Hadj.</p>
      </div>
    </div>

    <!-- Contenu résultats -->
    <section class="results-section">
      <div class="container">

        <!-- Filtre -->
        <div class="results-filter">
          <label for="select-annee">Année du tirage :</label>
          <select id="select-annee" onchange="filterResults(this.value)">
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
          </select>
          <label for="select-wilaya" style="margin-left:1.5rem;">Wilaya :</label>
          <select id="select-wilaya">
            <option value="">Toutes les wilayas</option>
            <option value="16">16 – Alger</option>
            <option value="31">31 – Oran</option>
            <option value="25">25 – Constantine</option>
            <option value="09">09 – Blida</option>
            <option value="06">06 – Béjaïa</option>
          </select>
        </div>

        <!-- Stats -->
        <div class="results-stats">
          <div class="stat-card">
            <span class="stat-card__value">1 850</span>
            <div class="stat-card__label">Participants inscrits</div>
          </div>
          <div class="stat-card">
            <span class="stat-card__value">250</span>
            <div class="stat-card__label">Gagnants sélectionnés</div>
          </div>
          <div class="stat-card">
            <span class="stat-card__value">15 avr. 2025</span>
            <div class="stat-card__label">Date du tirage</div>
          </div>
        </div>

        <!-- Tableau des résultats -->
        <div class="results-table-wrap">
          <table class="results-table" aria-label="Résultats du tirage au sort Hadj 2025">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Nom &amp; Prénom</th>
                <th scope="col">NIN</th>
                <th scope="col">Wilaya</th>
                <th scope="col">Statut</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>BENSAID Abdelkader</td>
                <td>198507•••••••••••</td>
                <td>16 – Alger</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>KHELIFI Samira</td>
                <td>197203•••••••••••</td>
                <td>31 – Oran</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>HAMDI Mohamed Lamine</td>
                <td>198912•••••••••••</td>
                <td>25 – Constantine</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>4</td>
                <td>BOUKHALFA Nassima</td>
                <td>197601•••••••••••</td>
                <td>09 – Blida</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>5</td>
                <td>ZIANI Rachid</td>
                <td>196811•••••••••••</td>
                <td>06 – Béjaïa</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>6</td>
                <td>MEBARKI Houria</td>
                <td>197408•••••••••••</td>
                <td>16 – Alger</td>
                <td><span class="badge badge--reserve"><span class="badge--dot"></span> Réserve</span></td>
              </tr>
              <tr>
                <td>7</td>
                <td>OUKIL Djamel</td>
                <td>198004•••••••••••</td>
                <td>31 – Oran</td>
                <td><span class="badge badge--reserve"><span class="badge--dot"></span> Réserve</span></td>
              </tr>
              <tr>
                <td>8</td>
                <td>BOUDALI Fatima Zohra</td>
                <td>197209•••••••••••</td>
                <td>25 – Constantine</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>9</td>
                <td>AMARI Tahar</td>
                <td>196506•••••••••••</td>
                <td>09 – Blida</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
              <tr>
                <td>10</td>
                <td>LOUNIS Djamila</td>
                <td>198103•••••••••••</td>
                <td>06 – Béjaïa</td>
                <td><span class="badge badge--winner"><span class="badge--dot"></span> Gagnant</span></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Note de confidentialité -->
        <p style="margin-top:1.25rem;font-size:0.82rem;color:var(--on-surface-variant);text-align:center;">
          <span class="material-symbols-outlined" style="font-size:0.9rem;vertical-align:middle;">info</span>
          Les numéros d'identification sont partiellement masqués conformément à la réglementation sur la protection des données personnelles.
        </p>

      </div>
    </section>

  </div>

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
    function filterResults(annee) {
      /* Simulation : dans la version PHP, ceci déclenchera un rechargement de page avec paramètre GET */
      console.log('Filtrer par année :', annee);
    }
  </script>

  <script src="js/validation.js"></script>
</body>
</html>
