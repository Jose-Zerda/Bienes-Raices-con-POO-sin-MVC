<?php

use App\Propiedad;
use App\Vendedor;

require '../../includes/app.php';

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager as Image;

estaAutenticado();

incluirTemplate('header');

// Validar la URl por ID válido
$id = $_GET['id']; // Asigna a la var $id el valor de GET en su posición ['id']
$id = filter_var($id, FILTER_VALIDATE_INT); // Verifica si $id es un entero (int)

if (!$id) { // Si $id no es un entero lo redirecciona a /admin
    header('Location: /admin');
}

// Obtener los datos de la propiedad
$propiedad = Propiedad::find($id);

// Consultar para obtener los vendedores de la BD.
$vendedores = Vendedor::all();

// Array con los datos traídos de la propiedad de la BD
$errores = Propiedad::getErrores();

// Ejecuta el código después que el usuario envía el formulario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // SERVER es un array que contiene toda la información del servidor.

    // Asignar los atributos
    $args = $_POST['propiedad']; // Asigna los datos de propiedad

    $propiedad->sincronizar($args); // Sincroniza los datos de propiedad pasados a args[] y los guarda en $propiedad.

    // Validar
    $errores = $propiedad->validar();

    // Subida de archivos de imagen
    // Generar un nombre único
    $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

    if ($_FILES['propiedad']['tmp_name']['imagen']) { // Si existe la imagen, ejecuta el siguiente código de Intervention Image (II).
        $manager = new Image(Driver::class); // Al instanciarse toma el driver nativo de Gd
        $imagen = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600, 'center'); //read método de II que lee la imagen. cover método que aplica una transformación: en forma combinada corta y redimensiona la imagen (width y height)
        $propiedad->setImagen($nombreImagen);
    }

    // Revisa si el array de errores está vacío para guardar el registro en la BD.
    if (empty($errores)) {
        if ($_FILES['propiedad']['tmp_name']['imagen']) {
            // Almacenar la imagen
            $imagen->save(CARPETA_IMAGENES . $nombreImagen);
        }

        $propiedad->guardar();
    }
}
?>

<main class="contenedor seccion">
    <h1>Actualizar Propiedad</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <?php include '../../includes/templates/formulario_propiedades.php'; ?>

        <input type="submit" value="Actualizar Propiedad" class="boton boton-verde">
    </form>
</main>

<?php
incluirTemplate('footer');
?>