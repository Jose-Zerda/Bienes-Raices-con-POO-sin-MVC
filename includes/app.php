<?php

use App\ActiveRecord;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

require 'funciones.php';
require 'config/database.php';

// Conexión a la BD
$db = conectarDB();

ActiveRecord::setDB($db);
