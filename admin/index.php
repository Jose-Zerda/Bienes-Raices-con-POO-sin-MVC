<?php

require '../includes/app.php';
estaAutenticado();

// Importar las clases
use App\Propiedad;
use App\Vendedor;

// Método para obtener todas las propiedades y vendedores usando Active Record
$propiedades = Propiedad::all(); // all para que sean todos los registros. Es un nombre genérico.
$vendedores = Vendedor::all();


// Muestra mensaje condicional
$resultado = $_GET['resultado'] ?? null; // El placeholder ?? busca el valor de $_GET['resultado'] y si no existe le asigna null.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validar ID
    $id = $_POST['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT); // Valida que el id sea un entero.

    if ($id) {

        $tipo = $_POST['tipo']; // Asigna a la var $tipo lo ingresado por POST en su campo 'tipo' (propiedad o vendedor), que es lo que se va a eliminar.

        if (validarTipoContenido($tipo)) {
            // Compara lo que se va a eliminar
            if ($tipo === 'vendedor') {
                $vendedor = Vendedor::find($id);
                $vendedor->eliminar();
            } else if ($tipo === 'propiedad') {
                $propiedad = Propiedad::find($id);
                $propiedad->eliminar();
            }
        }
    }
}

// Incluye un template
incluirTemplate('header');
?>

<main class="contenedor seccion">
    <h1>Administrador de Bienes Raices</h1>

    <?php
    $mensaje = mostrarNotificacion(intval($resultado)); // intval convierte un string a int
    if ($mensaje) { ?>
        <p class="alerta exito"> <?php echo sani($mensaje) ?> </p>
    <?php } ?>

    <H2>Propiedades</H2>

    <a href="/admin/propiedades/crear.php" class="boton boton-verde">Nueva Propiedad</a>

    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Imagen</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody> <!-- Mostrar los resultados de la consulta a la BD (propiedades) -->

            <?php foreach ($propiedades as $propiedad): ?>
                <tr>
                    <td><?php echo $propiedad->id; // Sintáxis para Objetos. 
                        ?></td>
                    <td><?php echo $propiedad->titulo; ?></td>
                    <td> <img src="/imagenes/<?php echo $propiedad->imagen; ?>" class="imagen-tabla"> </td>
                    <td>$ <?php echo $propiedad->precio; ?></td>
                    <td>

                        <a href="admin/propiedades/actualizar.php?id=<?php echo $propiedad->id ?>" class="boton-amarillo-block">Actualizar</a>
                        <!-- Lleva a actualizar.php y le pasa como parámetro el id de la propiedad seleccionada -->

                        <form method="POST" class="w-100">
                            <input type="hidden" name="id" value="<?php echo $propiedad->id; ?>">
                            <!-- type=hidden permite enviar datos de forma oculta, en este caso el id de la propiedad a eliminar -->
                            <input type="hidden" name="tipo" value="propiedad">
                            <!-- tipo: sirve para identificar si es una propiedad o un vendedor para identificar que es lo que se quiere borrar -->
                            <input type="submit" class="boton-rojo-block" value="Eliminar">
                        </form>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Vendedores</h2>

    <a href="/admin/vendedores/crear.php" class="boton boton-amarillo">Nuevo(a) Vendedor</a>

    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody> <!-- Mostrar los resultados de la consulta a la BD (vendedores) -->

            <?php foreach ($vendedores as $vendedor): ?>
                <tr>
                    <td><?php echo $vendedor->id; ?></td>
                    <td><?php echo $vendedor->nombre . " " . $vendedor->apellido; ?></td>
                    <td><?php echo $vendedor->telefono; ?></td>
                    <td>
                        <a href="admin/vendedores/actualizar.php?id=<?php echo $vendedor->id ?>" class="boton-amarillo-block">Actualizar</a>

                        <form method="POST" class="w-100">
                            <input type="hidden" name="id" value="<?php echo $vendedor->id; ?>">
                            <input type="hidden" name="tipo" value="vendedor">

                            <input type="submit" class="boton-rojo-block" value="Eliminar">
                        </form>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>
<?php
incluirTemplate('footer');
?>