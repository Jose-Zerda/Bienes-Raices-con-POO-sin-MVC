document.addEventListener('DOMContentLoaded', function () {

    eventListeners();

    darkMode();

});

function darkMode() {

    // Lee las preferencias de usuario del sistema operativo
    const prefiereDarkMode = window.matchMedia("(prefers-color-scheme: dark)");// Para ver las preferencias del usuario en el sistema operativo (tema oscuro o no).

    if (prefiereDarkMode.matches) {
        document.body.classList.add('dark-mode'); // Si el usuario tiene el modo oscuro como preferencia le aplica al sitio el mismo modo.
    } else {
        document.body.classList.remove('dark-mode'); // Caso contrario la remueve.
    }

    prefiereDarkMode.addEventListener('change', function () { // Si se cambia atomaticamente el modo (modo automatico), ejecuta la función y cambia el modo.
        if (prefiereDarkMode.matches) {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    });


    const botonDarkMode = document.querySelector('.dark-mode-boton');
    botonDarkMode.addEventListener('click', function () {
        document.body.classList.toggle('dark-mode')
    });
}

function eventListeners() {
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenu.addEventListener('click', navegacionResponsive);
}

function navegacionResponsive() {
    const navegacion = document.querySelector('.navegacion');

    navegacion.classList.toggle('mostrar');
}