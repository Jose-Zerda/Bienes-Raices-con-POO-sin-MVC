<?php
require 'includes/app.php';
incluirTemplate('header');
?>

<main class="contenedor seccion">
    <h1>Contacto</h1>
    <picture>
        <source srcset="build/img/destacada3.webp" type="image/webp">
        <source srcset="build/img/destacada3.jpg" type="image/jpeg">
        <img loading="lazy" src="build/img/destacada3.jpg" alt="Imagen de Contacto">
    </picture>

    <h2>Complete el formulario de Contacto</h2>

    <form class="formulario">
        <fieldset>
            <legend>Información Personal</legend>

            <!-- Para hacer accesible el sitio usar el for con id para que al hacer click en el label se active el input -->
            <label for="nombre">Nombre</label>
            <input type="text" placeholder="Nombre" id="nombre">

            <label for="email">E-mail</label>
            <!-- Al colocar type=email permite que en un dispositivo móvil se muestre la @ -->
            <input type="email" placeholder="E-mail" id="email">

            <label for="telefono">Teléfono</label>
            <!-- Al colocar type=tel permite que en un dispositivo móvil se muestre solo números -->
            <input type="tel" placeholder="Teléfono" id="telefono">

            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje"></textarea>
        </fieldset>

        <fieldset>
            <legend>Información sobre la Propiedad</legend>

            <label for="opciones">Venta o Compra:</label>
            <select id="opciones">
                <option value="" disabled selected>-- Seleccionar una opción --</option>
                <!-- disabled y selected permite que sea la primera opción que se vea pero no se va a poder seleccionar -->
                <option value="Compra">Compra</option>
                <!-- El value es lo que se envía al servidor -->
                <option value="Venta">Venta</option>
            </select>

            <label for="presupuesto">Precio o Presupuesto</label>
            <input type="number" placeholder="Precio o Presupuesto" id="presupuesto">
        </fieldset>

        <fieldset>
            <legend>Contacto:</legend>

            <p>Cómo desea ser contactado:</p>

            <div class="forma-contacto">
                <label for="contactar-telefono">Teléfono</label>
                <input name="contacto" type="radio" value="telefono" id="contactar-telefono">
                <!-- type=radio (radio button) permite seleccionar solo 1 opción. Las opciones deben tener el mismo name -->

                <label for="contactar-email">E-Mail</label>
                <input name="contacto" type="radio" value="email" id="contactar-email">
            </div>

            <p>Si eligió teléfono, elija la fecha y la hora para ser contactado:</p>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha">

            <label for="hora">Hora:</label>
            <!-- min y max permite establecer un rango de horario (9:00 a 18:00 hs) -->
            <input type="time" id="hora" min="09:00" max="18:00">
        </fieldset>

        <input type="submit" value="Enviar" class="boton-verde">

    </form>

</main>

<?php
incluirTemplate('footer');
?>