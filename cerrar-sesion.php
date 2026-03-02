<?php

session_start(); // Iniciar sesión para tener acceso al array

$_SESSION = []; // Vacío el array de inicio de sesión

header('location: /'); // Redirecciona a la raiz del proyecto
