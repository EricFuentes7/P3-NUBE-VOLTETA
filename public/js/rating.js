document.addEventListener("DOMContentLoaded", function() {
    const stars = document.querySelectorAll('.star');
    const ratingValueText = document.querySelector('.rating-value');
    const hiddenInput = document.getElementById('puntuacio');

    // Per a cada estrella...
    stars.forEach(star => {
        // Quan es faci clic...
        star.addEventListener('click', function() {
            
            // Agafem el número (1 al 5) de l'atribut data-value
            const value = this.getAttribute('data-value');
            
            // Guardem el número al formulari i actualitzem el text (ex: 3/5)
            hiddenInput.value = value;
            ratingValueText.textContent = value + '/5';

            // Esborrem el color de totes les estrelles
            stars.forEach(s => s.classList.remove('active'));
            
            // Pintem de groc només les estrelles fins al número triat
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('active');
            }
        });
    });

    // En carregar la pàgina, deixem 4 estrelles pintades per defecte
    for (let i = 0; i < 5; i++) {
        stars[i].classList.add('active');
    }
});