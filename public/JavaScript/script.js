const fabToggle = document.getElementById('fab-toggle');
const fabContainer = document.getElementById('fab-container');

if (fabToggle && fabContainer) {
  fabToggle.addEventListener('click', () => {
    fabContainer.classList.toggle('active');
  });
}

window.switchTab = function (tabName, element) {
  const allStatusItems = document.querySelectorAll('.status-item');
  allStatusItems.forEach(item => {
    item.classList.remove('active');
  });

  if (element) {
    element.classList.add('active');
  }

  const allTabs = document.querySelectorAll('.content-tab');
  allTabs.forEach(tab => {
    tab.style.display = 'none';
    tab.classList.remove('active');
  });

  const selectedTab = document.getElementById(tabName);
  if (selectedTab) {
    selectedTab.style.display = 'block';
    setTimeout(() => {
      selectedTab.classList.add('active');
    }, 10);
  }
};
