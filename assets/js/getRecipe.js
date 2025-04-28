const loadData = async () => {
  const urlParams = new URLSearchParams(window.location.search);
  const id = urlParams.get('id');

  const response = await fetch(`/api/recipes/detail.php${id ? '?id=' + id : ''}`);
  const data = await response.json();

  const container = document.querySelector('#recette-container');
  if (!container) return;

  container.innerHTML = '';

  if (Array.isArray(data)) {
    // Plusieurs recettes
    data.forEach(recipe => {
      const article = document.createElement('article');

      const title = document.createElement('h2');
      title.textContent = recipe.title;
      article.appendChild(title);

      const img = document.createElement('img');
      img.src = `/assets/img/save/${recipe.thumbnail}`;
      img.alt = recipe.title;
      img.style.maxWidth = '100%';
      article.appendChild(img);

      const desc = document.createElement('p');
      desc.textContent = recipe.description;
      article.appendChild(desc);

      container.appendChild(article);
    });
  } else if (data && data.title) {
    // Une seule recette
    const title = document.createElement('h2');
    title.textContent = data.title;
    container.appendChild(title);

    const img = document.createElement('img');
    img.src = `/assets/img/save/${data.thumbnail}`;
    img.alt = data.title;
    img.style.maxWidth = '100%';
    container.appendChild(img);

    const desc = document.createElement('p');
    desc.textContent = data.description;
    container.appendChild(desc);
  } else {
    // Erreur
    const errorMsg = document.createElement('p');
    errorMsg.textContent = 'Recette introuvable.';
    container.appendChild(errorMsg);
  }
};

loadData();
