
const loadData = async () => {
  const urlParams = new URLSearchParams(window.location.search);
  const id = urlParams.get('id') || 1; // Par défaut, id=1 si absent

  const response = await fetch(`/api/recipes/detail.php?id=${id}`);
  const data = await response.json();

  const container = document.querySelector('recette-container');

  const title = document.createElement('h2');
  title.textContent = data.title;
  container.appendChild(title);

  const img = document.createElement('img');
  img.src = `/assets/img/save/${data.thumbnail}`;
  img.alt = data.title;
  img.style.maxWidth = '100%';
  container.insertAdjacentElement('beforeend', img);

  const desc = document.createElement('p');
  desc.textContent = data.description;
  container.appendChild(desc);

  
};

loadData();
