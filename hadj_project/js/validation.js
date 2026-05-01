
'use strict';


 
function setError(input, msg) {
  input.classList.remove('input--valid');
  if (msg) {
    input.classList.add('input--error');
  } else {
    input.classList.remove('input--error');
  }

  // Cherche ou crée le span d'erreur juste après le champ
  let errSpan = input.parentElement.querySelector('.form-error');
  if (!errSpan) {
    errSpan = document.createElement('span');
    errSpan.className = 'form-error';
    input.insertAdjacentElement('afterend', errSpan);
  }
  errSpan.textContent = msg;
  errSpan.style.display = msg ? 'block' : 'none';
}

/**
 * Marque un champ comme valide.
 * @param {HTMLElement} input
 */
function setValid(input) {
  input.classList.remove('input--error');
  input.classList.add('input--valid');
  const errSpan = input.parentElement.querySelector('.form-error');
  if (errSpan) {
    errSpan.textContent = '';
    errSpan.style.display = 'none';
  }
}

/** Injecte les styles CSS nécessaires pour les états valide/erreur */
function injectStyles() {
  if (document.getElementById('hadj-validation-styles')) return;
  const style = document.createElement('style');
  style.id = 'hadj-validation-styles';
  style.textContent = `
    .form-error {
      display: none;
      color: var(--error, #b00020);
      font-size: 0.78rem;
      margin-top: 0.25rem;
      font-family: var(--font-sans, sans-serif);
    }
    .input--error {
      border-color: var(--error, #b00020) !important;
      background: #fff8f8 !important;
    }
    .input--valid {
      border-color: var(--primary, #1a6b4a) !important;
    }
    .form-toast {
      position: fixed;
      top: 1.2rem;
      right: 1.2rem;
      z-index: 9999;
      padding: 0.9rem 1.4rem;
      border-radius: 0.7rem;
      font-size: 0.9rem;
      font-family: var(--font-sans, sans-serif);
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      display: flex;
      align-items: center;
      gap: 0.6rem;
      animation: toastIn 0.3s ease;
    }
    .form-toast--error   { background: #fdecea; color: #b00020; border-left: 4px solid #b00020; }
    .form-toast--success { background: #e8f5e9; color: #1a6b4a; border-left: 4px solid #1a6b4a; }
    @keyframes toastIn {
      from { opacity:0; transform: translateY(-12px); }
      to   { opacity:1; transform: translateY(0); }
    }
  `;
  document.head.appendChild(style);
}

/**
 * Affiche un toast en haut à droite.
 * @param {string} msg
 * @param {'error'|'success'} type
 */
function showToast(msg, type) {
  const toast = document.createElement('div');
  toast.className = 'form-toast form-toast--' + type;
  const icon = type === 'error' ? '✗' : '✓';
  toast.innerHTML = '<strong>' + icon + '</strong> ' + msg;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3800);
}


/* ============================================================
   REGEX & RÈGLES MÉTIER
   ============================================================ */
const REGEX = {
  email      : /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
  telephone  : /^(0[567]\d{8}|0\d{8})$/,          // 10 chiffres, commence par 05/06/07
  nin        : /^\d{18,19}$/,                       // 18 ou 19 chiffres numériques
  nom        : /^[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,50}$/,   // lettres, espaces, tirets, apostrophes
  motdepasse : /^.{8,}$/,                           // minimum 8 caractères
};

/**
 * Calcule l'âge en années à une date de référence.
 * @param {string} ddn  - Date de naissance format YYYY-MM-DD
 * @param {Date}   ref  - Date de référence (défaut : aujourd'hui)
 * @returns {number}
 */
function calculerAge(ddn, ref) {
  ref = ref || new Date();
  const naissance = new Date(ddn);
  if (isNaN(naissance.getTime())) return -1;
  let age = ref.getFullYear() - naissance.getFullYear();
  const moisDiff = ref.getMonth() - naissance.getMonth();
  if (moisDiff < 0 || (moisDiff === 0 && ref.getDate() < naissance.getDate())) age--;
  return age;
}


/* ============================================================
   1. FORMULAIRE CONNEXION  (#form-connexion)
   ============================================================ */
function initFormConnexion() {
  const form = document.getElementById('form-connexion');
  if (!form) return;

  const emailInput = document.getElementById('login-email');
  const passInput  = document.getElementById('login-password');

  /** Valide un champ et renvoie true si ok */
  function validateEmail() {
    const v = emailInput.value.trim();
    if (!v)                          { setError(emailInput, 'L\'adresse email est obligatoire.'); return false; }
    if (!REGEX.email.test(v))        { setError(emailInput, 'Format email invalide (ex: nom@domaine.com).'); return false; }
    setValid(emailInput); return true;
  }
  function validatePass() {
    const v = passInput.value;
    if (!v)    { setError(passInput, 'Le mot de passe est obligatoire.'); return false; }
    if (v.length < 8) { setError(passInput, 'Le mot de passe doit contenir au moins 8 caractères.'); return false; }
    setValid(passInput); return true;
  }

  // Validation en temps réel (après que l'utilisateur quitte le champ)
  emailInput.addEventListener('blur', validateEmail);
  passInput.addEventListener('blur', validatePass);
  // Nettoyer l'erreur dès que l'utilisateur tape
  emailInput.addEventListener('input', () => { if (emailInput.classList.contains('input--error')) validateEmail(); });
  passInput.addEventListener('input',  () => { if (passInput.classList.contains('input--error'))  validatePass();  });

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const ok = validateEmail() & validatePass(); // & intentionnel (évalue les deux)
    if (ok) {
      showToast('Connexion en cours…', 'success');
      // TODO (S4) : soumettre via PHP — form.submit() ou fetch
    } else {
      showToast('Veuillez corriger les erreurs avant de continuer.', 'error');
    }
  });
}


/* ============================================================
   2. FORMULAIRE INSCRIPTION  (#form-inscription)
   ============================================================ */
function initFormInscription() {
  const form = document.getElementById('form-inscription');
  if (!form) return;

  /* Récupération des champs */
  const champs = {
    nom         : document.getElementById('reg-nom'),
    prenom      : document.getElementById('reg-prenom'),
    nin         : document.getElementById('reg-nin'),
    prenomPere  : document.getElementById('reg-prenom-pere'),
    prenomGp    : document.getElementById('reg-prenom-gp'),
    mere        : document.getElementById('reg-mere'),
    ddn         : document.getElementById('reg-ddn'),
    adresse     : document.getElementById('reg-adresse'),
    email       : document.getElementById('reg-email'),
    tel         : document.getElementById('reg-tel'),
    password    : document.getElementById('reg-password'),
    password2   : document.getElementById('reg-password2'),
  };

  /* ---- Fonctions de validation individuelles ---- */
  function valNom() {
    const v = champs.nom.value.trim();
    if (!v)                       { setError(champs.nom, 'Le nom est obligatoire.'); return false; }
    if (!REGEX.nom.test(v))       { setError(champs.nom, 'Nom invalide (lettres uniquement, 2–50 car.).'); return false; }
    setValid(champs.nom); return true;
  }
  function valPrenom() {
    const v = champs.prenom.value.trim();
    if (!v)                       { setError(champs.prenom, 'Le prénom est obligatoire.'); return false; }
    if (!REGEX.nom.test(v))       { setError(champs.prenom, 'Prénom invalide (lettres uniquement, 2–50 car.).'); return false; }
    setValid(champs.prenom); return true;
  }
  function valNIN() {
    const v = champs.nin.value.replace(/\s/g, '');
    if (!v)                       { setError(champs.nin, 'Le NIN est obligatoire.'); return false; }
    if (!REGEX.nin.test(v))       { setError(champs.nin, 'NIN invalide : doit contenir 18 ou 19 chiffres.'); return false; }
    setValid(champs.nin); return true;
  }
  function valPrenomPere() {
    const v = champs.prenomPere.value.trim();
    if (!v)                       { setError(champs.prenomPere, 'Le prénom du père est obligatoire.'); return false; }
    if (!REGEX.nom.test(v))       { setError(champs.prenomPere, 'Prénom invalide.'); return false; }
    setValid(champs.prenomPere); return true;
  }
  function valPrenomGp() {
    const v = champs.prenomGp.value.trim();
    if (!v)                       { setError(champs.prenomGp, 'Le prénom du grand-père est obligatoire.'); return false; }
    if (!REGEX.nom.test(v))       { setError(champs.prenomGp, 'Prénom invalide.'); return false; }
    setValid(champs.prenomGp); return true;
  }
  function valMere() {
    const v = champs.mere.value.trim();
    if (!v)                       { setError(champs.mere, 'Le nom et prénom de la mère sont obligatoires.'); return false; }
    if (v.length < 3)             { setError(champs.mere, 'Doit contenir au moins 3 caractères.'); return false; }
    setValid(champs.mere); return true;
  }
  function valDdn() {
    const v = champs.ddn.value;
    if (!v)                       { setError(champs.ddn, 'La date de naissance est obligatoire.'); return false; }
    const age = calculerAge(v);
    if (age < 0)                  { setError(champs.ddn, 'Date invalide.'); return false; }
    if (age < 18)                 { setError(champs.ddn, 'Vous devez avoir au moins 18 ans le jour du tirage.'); return false; }
    if (age > 120)                { setError(champs.ddn, 'Date de naissance incohérente.'); return false; }
    setValid(champs.ddn); return true;
  }
  function valAdresse() {
    const v = champs.adresse.value.trim();
    if (!v)                       { setError(champs.adresse, 'L\'adresse est obligatoire.'); return false; }
    if (v.length < 5)             { setError(champs.adresse, 'Adresse trop courte.'); return false; }
    setValid(champs.adresse); return true;
  }
  function valEmail() {
    const v = champs.email.value.trim();
    if (!v)                       { setError(champs.email, 'L\'adresse email est obligatoire.'); return false; }
    if (!REGEX.email.test(v))     { setError(champs.email, 'Format email invalide (ex: nom@domaine.com).'); return false; }
    setValid(champs.email); return true;
  }
  function valTel() {
    const v = champs.tel.value.replace(/\s/g, '');
    if (!v)                       { setError(champs.tel, 'Le numéro de téléphone est obligatoire.'); return false; }
    if (!REGEX.telephone.test(v)) { setError(champs.tel, 'Numéro invalide. Format : 05XX XX XX XX (10 chiffres).'); return false; }
    setValid(champs.tel); return true;
  }
  function valPassword() {
    const v = champs.password.value;
    if (!v)                        { setError(champs.password, 'Le mot de passe est obligatoire.'); return false; }
    if (!REGEX.motdepasse.test(v)) { setError(champs.password, 'Le mot de passe doit contenir au moins 8 caractères.'); return false; }
    setValid(champs.password);
    // Revalider la confirmation si elle a déjà été touchée
    if (champs.password2.value) valPassword2();
    return true;
  }
  function valPassword2() {
    const v  = champs.password2.value;
    const v1 = champs.password.value;
    if (!v)          { setError(champs.password2, 'Veuillez confirmer votre mot de passe.'); return false; }
    if (v !== v1)    { setError(champs.password2, 'Les deux mots de passe ne correspondent pas.'); return false; }
    setValid(champs.password2); return true;
  }

  /* --- Force du mot de passe (indicateur visuel) --- */
  function updatePasswordStrength(input) {
    const v = input.value;
    let score = 0;
    if (v.length >= 8)  score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    let meter = input.parentElement.querySelector('.pwd-strength');
    if (!meter) {
      meter = document.createElement('div');
      meter.className = 'pwd-strength';
      meter.style.cssText = 'height:3px;border-radius:3px;margin-top:4px;transition:width .3s,background .3s;';
      input.insertAdjacentElement('afterend', meter);
    }
    const colors = ['#e53935','#ff9800','#fdd835','#43a047'];
    const widths  = ['25%','50%','75%','100%'];
    meter.style.width      = score > 0 ? widths[score - 1] : '0';
    meter.style.background = score > 0 ? colors[score - 1] : 'transparent';
  }
  champs.password.addEventListener('input', () => updatePasswordStrength(champs.password));

  /* --- Liaison validation temps réel --- */
  const rules = [
    [champs.nom,        valNom],
    [champs.prenom,     valPrenom],
    [champs.nin,        valNIN],
    [champs.prenomPere, valPrenomPere],
    [champs.prenomGp,   valPrenomGp],
    [champs.mere,       valMere],
    [champs.ddn,        valDdn],
    [champs.adresse,    valAdresse],
    [champs.email,      valEmail],
    [champs.tel,        valTel],
    [champs.password,   valPassword],
    [champs.password2,  valPassword2],
  ];
  rules.forEach(([input, fn]) => {
    input.addEventListener('blur',  fn);
    input.addEventListener('input', () => { if (input.classList.contains('input--error')) fn(); });
  });

  /* --- Soumission --- */
  form.addEventListener('submit', function(e) {
    e.preventDefault();

    // Valider tous les champs
    const results = rules.map(([, fn]) => fn());
    const allOk   = results.every(Boolean);

    // Vérifier la checkbox CGU
    const cgu = form.querySelector('input[name="cgu"]');
    if (cgu && !cgu.checked) {
      let errCgu = cgu.parentElement.parentElement.querySelector('.form-error');
      if (!errCgu) {
        errCgu = document.createElement('span');
        errCgu.className = 'form-error';
        cgu.parentElement.parentElement.appendChild(errCgu);
      }
      errCgu.textContent = 'Vous devez accepter les conditions générales d\'utilisation.';
      errCgu.style.display = 'block';
      if (allOk) { showToast('Veuillez accepter les CGU.', 'error'); return; }
    } else if (cgu) {
      const errCgu = cgu.parentElement.parentElement.querySelector('.form-error');
      if (errCgu) { errCgu.textContent = ''; errCgu.style.display = 'none'; }
    }

    if (!allOk) {
      showToast('Veuillez corriger les erreurs dans le formulaire.', 'error');
      // Scroll vers le premier champ en erreur
      const firstErr = form.querySelector('.input--error');
      if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    showToast('Compte créé avec succès ! En attente de validation.', 'success');
    // TODO (S4) : form.submit() pour envoi PHP
  });
}


/* ============================================================
   3. FORMULAIRE ADMIN — PARAMÉTRAGE  (admin_parametrage.php)
   ============================================================ */
function initFormAdminParametrage() {

  /* ---------- Étape 1 : Nombre de gagnants ---------- */
  const formNbGagnants = document.querySelector('form [name="action"][value="set_nb_gagnants"]');
  if (formNbGagnants) {
    const parentForm = formNbGagnants.closest('form');
    const input      = parentForm.querySelector('#nb_gagnants');
    if (input) {
      parentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const v = parseInt(input.value, 10);
        if (!input.value.trim() || isNaN(v)) { setError(input, 'Ce champ est obligatoire.'); return; }
        if (v < 1)     { setError(input, 'Le nombre de gagnants doit être au moins 1.'); return; }
        if (v > 10000) { setError(input, 'Le nombre de gagnants ne peut pas dépasser 10 000.'); return; }
        setValid(input);
        showToast('Nombre de gagnants enregistré.', 'success');
        // TODO (S4) : parentForm.submit()
      });
      input.addEventListener('blur', function() {
        const v = parseInt(input.value, 10);
        if (!input.value.trim() || isNaN(v)) { setError(input, 'Ce champ est obligatoire.'); }
        else if (v < 1 || v > 10000)          { setError(input, 'Valeur entre 1 et 10 000.'); }
        else                                   { setValid(input); }
      });
    }
  }

  /* ---------- Étape 2 : Date du tirage ---------- */
  const formDateTirage = document.querySelector('form [name="action"][value="set_date_tirage"]');
  if (formDateTirage) {
    const parentForm   = formDateTirage.closest('form');
    const inputDate    = parentForm.querySelector('#date_tirage');
    if (inputDate) {
      parentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const v = inputDate.value;
        if (!v) { setError(inputDate, 'La date du tirage est obligatoire.'); return; }
        const dateTirage = new Date(v);
        const today      = new Date();
        today.setHours(0, 0, 0, 0);
        if (dateTirage <= today) { setError(inputDate, 'La date du tirage doit être postérieure à aujourd\'hui.'); return; }
        setValid(inputDate);
        showToast('Date du tirage enregistrée.', 'success');
        // TODO (S4) : parentForm.submit()
      });
      inputDate.addEventListener('change', function() {
        const dateTirage = new Date(inputDate.value);
        const today      = new Date();
        today.setHours(0, 0, 0, 0);
        if (!inputDate.value)           { setError(inputDate, 'Date obligatoire.'); }
        else if (dateTirage <= today)   { setError(inputDate, 'La date doit être dans le futur.'); }
        else                             { setValid(inputDate); }
      });
    }
  }

  /* ---------- Étape 3 : Dates d'inscription ---------- */
  const formDatesInscr = document.querySelector('form [name="action"][value="set_dates_inscriptions"]');
  if (formDatesInscr) {
    const parentForm  = formDatesInscr.closest('form');
    const inputOuv    = parentForm.querySelector('#date_ouv');
    const inputFerm   = parentForm.querySelector('#date_ferm');

    // Récupère la date du tirage depuis le max des inputs (mis par PHP)
    const maxDateStr  = inputOuv ? inputOuv.getAttribute('max') : null;

    function valOuverture() {
      if (!inputOuv) return true;
      const v = inputOuv.value;
      if (!v) { setError(inputOuv, 'La date d\'ouverture est obligatoire.'); return false; }
      const dOuv  = new Date(v);
      const today = new Date(); today.setHours(0,0,0,0);
      if (dOuv < today) { setError(inputOuv, 'La date d\'ouverture ne peut pas être dans le passé.'); return false; }
      if (maxDateStr) {
        const dTirage = new Date(maxDateStr);
        if (dOuv >= dTirage) { setError(inputOuv, 'L\'ouverture doit être avant le tirage.'); return false; }
      }
      setValid(inputOuv); return true;
    }
    function valFermeture() {
      if (!inputFerm) return true;
      const v = inputFerm.value;
      if (!v) { setError(inputFerm, 'La date de fermeture est obligatoire.'); return false; }
      const dFerm = new Date(v);
      if (inputOuv && inputOuv.value) {
        const dOuv = new Date(inputOuv.value);
        if (dFerm <= dOuv) { setError(inputFerm, 'La fermeture doit être après l\'ouverture des inscriptions.'); return false; }
      }
      if (maxDateStr) {
        const dTirage = new Date(maxDateStr);
        if (dFerm >= dTirage) { setError(inputFerm, 'La fermeture doit être avant le tirage.'); return false; }
      }
      setValid(inputFerm); return true;
    }

    if (inputOuv)  inputOuv.addEventListener('change',  valOuverture);
    if (inputFerm) inputFerm.addEventListener('change',  valFermeture);

    parentForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const ok = valOuverture() & valFermeture();
      if (!ok) { showToast('Veuillez corriger les dates.', 'error'); return; }
      showToast('Dates d\'inscription enregistrées.', 'success');
      // TODO (S4) : parentForm.submit()
    });
  }
}


/* ============================================================
   4. FORMULAIRE ADMIN — COMPTES UTILISATEURS (admin_comptes.php)
      Validation dynamique des actions (bloquer / supprimer)
   ============================================================ */
function initAdminComptes() {
  // Confirmation avant blocage ou suppression
  document.querySelectorAll('form [name="action"]').forEach(function(hidden) {
    const val  = hidden.value;
    const form = hidden.closest('form');
    if (!form) return;
    if (val === 'bloquer' || val === 'supprimer') {
      form.addEventListener('submit', function(e) {
        const action = val === 'bloquer' ? 'bloquer' : 'supprimer définitivement';
        const ok = window.confirm('Êtes-vous sûr de vouloir ' + action + ' cet utilisateur ?');
        if (!ok) e.preventDefault();
      });
    }
  });
}


/* ============================================================
   5. BARRE DE NAVIGATION — Lien ancre #inscription (connexion.php)
      Ouvre automatiquement l'onglet inscription si présent
   ============================================================ */
function initNavAnchor() {
  // Déjà géré en inline dans connexion.php, mais on s'assure
  // que le bouton "S'inscrire" de la navbar fonctionne aussi
  const hash = window.location.hash;
  if (hash === '#inscription' && typeof showTab === 'function') {
    showTab('inscription');
  }
}


/* ============================================================
   POINT D'ENTRÉE
   ============================================================ */
document.addEventListener('DOMContentLoaded', function() {
  injectStyles();
  initFormConnexion();
  initFormInscription();
  initFormAdminParametrage();
  initAdminComptes();
  initNavAnchor();
});
