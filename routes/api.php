<?php

// require_once __DIR__ . '/../services/consult_schedules_service.php'; // con esta linea puedo acceder a los metodos del servicio
// $conn = require __DIR__ . '/../database/connection.php'; // variable que contiene la conexion a la base ed datos

// $schedulesService = new SchedulesService($conn);


// $controller = new AppointmentSchedulesController($schedulesService);

// $router = new Router($container); // Esta instancia ya existe en index.php no se debe de volver a declarar aqui

$router->post('/api/login', [
    LoginController::class,
    'singIn'
]);

?>