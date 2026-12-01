fecha de inicio 17 de noviembre

/*
instalaciones:

npm install tailwindcss @tailwindcss/cli

se creo dentro de src el archivo input.css con este texto dentro: @import "tailwindcss";

npx @tailwindcss/cli -i ./src/input.css -o ./public/css/output.css --watch

despues se agrego: <link rel="stylesheet" href="/public/css/output.css"> en mi archivo index.php
*/

/*

Whatsapp

¿Qué necesitas para implementarlo?
1. Una cuenta de desarrollador de Meta.
2. Crear una aplicación en Meta Developers.
3. Configurar WhatsApp Business Platform.
4. Obtener un número de teléfono habilitado para la API.
5. Obtener el identificador del número y un token de acceso.
6. Conectar tu backend PHP con la API mediante peticiones HTTP.

*/

link de meta:
https://developers.facebook.com/apps/

enrutamiento:

// Navegación
function navigateTo(route) {

    history.pushState({}, '', route);

    renderPage(route);
}


// Renderizado
function renderPage(route) {

    const routes = {
        '/': '/views/information.php',
        '/login': '/views/login.php',
        '/dashboard': '/views/dashboard.php'
    };

    const view = routes[route] ?? '/views/404.php';

    $.ajax({
        url: view,
        method: 'GET',
        dataType: 'html',

        success: function(response) {
            $('#renderPage').html(response);
        },

        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });
}


// Atrás y adelante del navegador
window.addEventListener('popstate', function() {

    renderPage(window.location.pathname);

});


// Carga inicial
$(function() {

    renderPage(window.location.pathname);

});