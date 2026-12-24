fecha de inicio 17 de noviembre

/*
instalaciones:

npm install tailwindcss @tailwindcss/cli

se creo dentro de src el archivo input.css con este texto dentro: @import "tailwindcss";

npx @tailwindcss/cli -i ./src/input.css -o ./public/css/output.css --watch

despues se agrego: <link rel="stylesheet" href="/public/css/output.css"> en mi archivo index.php

instalar jquery:
npm install jquery

instalar lucide:
npm install lucide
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

lo primero fue hacer una prueba desde la propia pagina
Despues esa prueba se repitio, pero desde el proyecto
ahora se esta creando una plantilla con la ayuda visual de meta

*/

link de meta:
// menu de administrador
https://developers.facebook.com/apps/

// crear plantilla:
https://business.facebook.com/latest/whatsapp_manager/overview/?asset_id=1832619271409829&ir_qe_exposed=1&business_id=1864369991382935&nav_id=2171238314&redirect_session_id=534e66c7-ffc3-425a-8962-39a652cca155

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

/*
Base de datos

CREATE TABLE Users (
	Id INT IDENTITY (1, 1),
	Username VARCHAR (20),
	[Password] VARCHAR (100),
	LastEditBy VARCHAR (100),
	LastEditDt DATETIME
)

INSERT INTO Users (Username, Password, LastEditBy, LastEditDt)
VALUES ('miguel', 'ovretiv', 'miguel.vitervo', GETDATE())

*/