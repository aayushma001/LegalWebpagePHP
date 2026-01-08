const hamburger = document.getElementById('hamburger');
const dashboard = document.querySelector('.dashboard-container');

hamburger.addEventListener('click', () => {
  dashboard.classList.toggle('sidebar-closed');
});
