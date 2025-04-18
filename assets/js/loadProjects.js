let offset = 0;
const limit = 3;

const button = document.getElementById('load-more');
const container = document.getElementById('project-list');

const loadProjects = async () => {
  const res = await fetch(`/api/recipes/load.php?offset=${offset}&limit=${limit}`);
  const data = await res.json();

  data.forEach(project => {
    const article = document.createElement('article');
    article.innerHTML = `
      <img src="/assets/img/${project.thumbnail}" alt="Illustration">
      <div class="article-content">
        <h3>${project.title}</h3>
        <p>${project.description}</p>
        <a href="/recette.php?id=${project.id}" class="btn">Voir</a>
      </div>
    `;
    container.appendChild(article);
  });

  offset += limit;

  if (data.length < limit) {
    button.style.display = 'none'; // Plus rien à charger
  }
};

button.addEventListener('click', loadProjects);
loadProjects(); // Charger les premiers au démarrage
