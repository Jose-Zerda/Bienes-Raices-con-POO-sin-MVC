<?php
require '../../includes/app.php';

use App\Propiedad;
use App\Vendedor;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager as Image;

estaAutenticado(); // Le pasa True o False si está autenticado

$propiedad = new Propiedad;

// Consulta para obtener todos los vendedores
$vendedores = Vendedor::all();

// Array con mensajes de errores (cuando al usuario le faltó rellenar un campo).
$errores = Propiedad::getErrores();

// Ejecuta el código después que el usuario envía el formulario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // SERVER es un array que contiene toda la información del servidor.

    // Crea una nueva instancia
    $propiedad = new Propiedad($_POST['propiedad']);

    //debuguear($propiedad);

    // Generar un nombre único
    $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

    if ($_FILES['propiedad']['tmp_name']['imagen']) { // Si existe la imagen, ejecuta el siguiente código de Intervention Image (II).
        $manager = new Image(Driver::class); // Al instanciarse toma el driver nativo de Gd
        $imagen = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600, 'center'); //read método de II que lee la imagen. cover método que aplica una transformación: en forma combinada corta y redimensiona la imagen (width y height)
        $propiedad->setImagen($nombreImagen);
    }

    $errores = $propiedad->validar(); // Llama al método validar y en caso de errores los guarda en $errores.

    // Revisa si el array de errores está vacío para guardar el registro en la BD.
    if (empty($errores)) {

        // Crea la carpeta para subir imagenes
        if (!is_dir(CARPETA_IMAGENES)) { // Si no existe $carpetaImagenes:
            mkdir(CARPETA_IMAGENES); // la crea.
        }

        // Subir la imagen

        // Guarda la imagen en el servidor
        $imagen->save(CARPETA_IMAGENES . $nombreImagen); // save método de II que almacena la imagen en el sistema. 

        $propiedad->guardar();
    }
}

incluirTemplate('header');
?>


<main class="contenedor seccion">
    <h1>Crear Propiedad</h1>

    <a href="/admin" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="/admin/propiedades/crear.php" enctype="multipart/form-data">
        <!-- action se usa para procesar la información, en este caso, en el mismo archivo. 
        enctype permite la subida de archivos (ver el contenido de los archivos)
        POST maneja los datos internamente. Se usa para inicio de sesión o información más segura. 
        GET expone los datos en la URL, se usa cuando se quiere pasar datos de una pantalla hacia otra o leer algo de la URL -->

        <?php include '../../includes/templates/formulario_propiedades.php'; ?>

        <input type="submit" value="Crear Propiedad" class="boton boton-verde">
    </form>
</main>

<?php
incluirTemplate('footer');
?>