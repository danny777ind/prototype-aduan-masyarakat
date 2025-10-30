
const fabToggle = document.getElementById('fab-toggle');
const fabContainer = document.getElementById('fab-container');

if (fabToggle && fabContainer) {
  fabToggle.addEventListener('click', () => {
    fabContainer.classList.toggle('active');
  });
}