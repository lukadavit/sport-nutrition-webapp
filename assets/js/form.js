// form.js : validation JS pour les formulaires de création de recette

const form = document.querySelector('form');
if (form) {
  form.addEventListener('submit', function (e) {
    let hasError = false;
    e.preventDefault();

    const title = document.getElementById('title');
    const description = document.getElementById('description');

    // Réinitialise les erreurs
    [title, description].forEach(input => {
      input.classList.remove('error');
      if (input.nextElementSibling) input.nextElementSibling.innerText = '';
    });

    // Vérification du titre
    if (!title.value.trim() || title.value.length > 100) {
      hasError = true;
      title.classList.add('error');
      title.nextElementSibling.innerText = 'Le titre doit faire entre 1 et 100 caractères';
    }

    // Vérification de la description
    if (!description.value.trim()) {
      hasError = true;
      description.classList.add('error');
      description.nextElementSibling.innerText = 'La description est obligatoire';
    }

    if (!hasError) {
      this.submit();
    }
  });
}
