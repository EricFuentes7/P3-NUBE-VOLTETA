document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const optionsHeader = document.getElementById('optionsHeader');

    // if the elements of page not exists nothing
    if (!menuToggle || !optionsHeader) return;

    // open and close btn
    menuToggle.addEventListener('click', function () {
        optionsHeader.classList.toggle('open');
        menuToggle.classList.toggle('active');
    });

    // Cerrar el menú al pulsar cualquier enlace (útil en móvil)
    optionsHeader.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function () {
            optionsHeader.classList.remove('open');
            menuToggle.classList.remove('active');
        });
    });
});