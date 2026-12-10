
const themeToggle = document.getElementById('themeToggle');

// Recuperar el tema guardado
const savedTheme = localStorage.getItem('theme');

// Aplicar el tema inicial
if (savedTheme === 'light') {
  document.body.classList.add('light');
} else {
  document.body.classList.remove('light');
}

// Actualizar el botón según el tema
function updateThemeButton() {
  const isLight = document.body.classList.contains('light');

  themeToggle.setAttribute(
    'aria-label',
    isLight ? 'Cambiar a modo oscuro' : 'Cambiar a modo claro'
  );
}

// Configurar el estado inicial
updateThemeButton();

// Escuchar el clic
themeToggle.addEventListener('click', () => {

  // Alternar tema
  document.body.classList.toggle('light');

  // Comprobar tema actual
  const isLight = document.body.classList.contains('light');

  // Guardar preferencia
  localStorage.setItem('theme', isLight ? 'light' : 'dark');

  // Actualizar botón
  updateThemeButton();
});

// Inicializar iconos Lucide
/*
document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) lucide.createIcons();
});
*/

function inicializarIconos() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
}