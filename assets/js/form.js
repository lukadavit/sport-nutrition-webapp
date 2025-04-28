// form.js : validation JS pour les formulaires de création de recette

const form = document.querySelector('form');
if (form) {
  form.addEventListener('submit', function (e) {
    let hasError = false;
    e.preventDefault();

    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const thumbnail = document.getElementById('thumbnail');

    // Réinitialise les erreurs uniquement si les éléments existent
    [title, description].forEach(input => {
      if (input) {
        input.classList.remove('error');
        if (input.nextElementSibling) input.nextElementSibling.innerText = '';
      }
    });

    if (title && (!title.value.trim() || title.value.length > 100)) {
      hasError = true;
      title.classList.add('error');
      title.nextElementSibling.innerText = 'Le titre doit faire entre 1 et 100 caractères';
    }

    if (description && !description.value.trim()) {
      hasError = true;
      description.classList.add('error');
      description.nextElementSibling.innerText = 'La description est obligatoire';
    }

    if (!hasError) {
      this.submit();
    }
  });
}
