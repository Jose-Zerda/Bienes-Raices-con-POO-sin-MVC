<?php
require 'includes/app.php';
incluirTemplate('header');
?>

<main class="contenedor seccion">
    <h1>Conoce sobre Nosotros</h1>

    <div class="contenido-nosotros">
        <div class="imagen">
            <picture>
                <source srcset="build/img/nosotros.webp" type="image/webp">
                <source srcset="build/img/nosotros.jpg" type="image/jpeg">
                <img loading="lazy" src="build/img/nosotros.jpg" alt="Imagen Nosotros">
            </picture>
        </div>

        <div class="texto-nosotros">
            <blockquote>Más de 25 años de experiencia</blockquote>
            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sequi aut incidunt blanditiis quas ea
                beatae saepe quisquam, eum aliquid facilis reiciendis neque magnam deserunt odit itaque praesentium
                fuga impedit porro!</p>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sed quibusdam tempore numquam quod, ad
                deleniti. Impedit rem dolorum, accusamus architecto, laudantium dicta sed fugit incidunt quaerat
                sapiente quia tempore asperiores?</p>
        </div>

    </div>
</main>

<section class="contenedor seccion">
    <h1>Más Sobre Nosotros</h1>

    <div class="iconos-nosotros">
        <div class="icono">
            <img src="build/img/icono1.svg" alt="Icono seguridad" loading="lazy">
            <h3>Seguridad</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum, quae voluptate laudantium placeat
                adipisci incidunt fugiat delectus atque iusto necessitatibus esse repellendus quibusdam possimus
                aliquid quidem nobis laborum nulla nostrum.</p>
        </div>
        <div class="icono">
            <img src="build/img/icono2.svg" alt="Icono precio" loading="lazy">
            <h3>Precio</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum, quae voluptate laudantium placeat
                adipisci incidunt fugiat delectus atque iusto necessitatibus esse repellendus quibusdam possimus
                aliquid quidem nobis laborum nulla nostrum.</p>
        </div>
        <div class="icono">
            <img src="build/img/icono3.svg" alt="Icono tiempo" loading="lazy">
            <h3>A Tiempo</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum, quae voluptate laudantium placeat
                adipisci incidunt fugiat delectus atque iusto necessitatibus esse repellendus quibusdam possimus
                aliquid quidem nobis laborum nulla nostrum.</p>
        </div>
    </div>
</section>

<?php
incluirTemplate('footer');
?>