console.log('Ça marche');

// 1. Se présenter

// 2. Que va-t-il s'afficher ?

// 3. Le prix du cinéma

// 4. La table de multiplication

// 5. Les notes

// 6. Des fonctions

// 7. Le compteur
const valeur = document.querySelector('#valeur');
let compteur = 0;

function afficher() {
  valeur.textContent = compteur;
  if (compteur >= 10) {
    valeur.style.color = 'red';
  } else {
    valeur.style.color = '';
  }
}

document.querySelector('#plus').addEventListener('click', () => {
  compteur = compteur + 1;
  afficher();
});

document.querySelector('#moins').addEventListener('click', () => {
  if (compteur > 0) {
    compteur = compteur - 1;
  }
  afficher();
});

document.querySelector('#reset').addEventListener('click', () => {
  compteur = 0;
  afficher();
});

// 8. La liste de courses
const formulaire = document.querySelector('#formulaire');
const article = document.querySelector('#article');
const liste = document.querySelector('#liste');

formulaire.addEventListener('submit', (event) => {
  event.preventDefault();

  const texte = article.value.trim();
  if (texte === '') {
    return;
  }

  const ligne = document.createElement('li');
  ligne.textContent = texte;
  ligne.addEventListener('click', () => ligne.remove());
  liste.append(ligne);

  article.value = '';
});
