<?php

// Sirve para crear un usuario:


// Importar la conexión
require 'includes/app.php';
$db = conectarDB();


// Crear un email y password
$email = "correo@correo.com";
$password = "123456";

// Se hashea el password para evitar que el administrador pueda ver el password.
$passwordHash = password_hash($password, PASSWORD_BCRYPT);
// Se define en la BD como char(60) xq siempre va a tener esa longitud. varchar ocupa solo lo que se le ingresa, idependiente// de la longitud que le definamos.
// Se le puede asignar tb PASSWORD_BCRYPT en lugar de PASSWORD_DEFAULT


// Query para crear el usuario
$query = "INSERT INTO usuarios (email, password) VALUES ('{$email}', '{$passwordHash}');";

//echo $query;

// Agregarlo a la BD
mysqli_query($db, $query);
