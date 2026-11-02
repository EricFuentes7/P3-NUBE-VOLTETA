// Busquem els botons de descarregar PDF i els afegim l'esdeveniment de clic
document.querySelectorAll(".boton-pdf").forEach(boton => {

    boton.addEventListener("click", function () {

        // Agafem jsPDF de la llibreria que carreguem a la vista
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Recollim les dades de la reserva que hem guardat al botó
        const id = boton.dataset.id;
        const usuari = boton.dataset.usuari;
        const bicicleta = boton.dataset.bicicleta;
        const inici = boton.dataset.inici;
        const final = boton.dataset.final;
        const tarifa = boton.dataset.tarifa;
        const total = boton.dataset.total;

        // Capçalera del PDF amb el nom de l'aplicació
        doc.setFontSize(24);
        doc.setTextColor(14, 113, 66);
        doc.text("Volteta", 20, 25);

        // Títol del document
        doc.setFontSize(14);
        doc.setTextColor(0, 0, 0);
        doc.text("Confirmació de reserva", 20, 38);

        // Dades de la reserva, cada línia una mica més avall
        doc.setFontSize(12);
        doc.text(`Reserva núm.: ${id}`, 20, 55);
        doc.text(`Client: ${usuari}`, 20, 65);
        doc.text(`Bicicleta: ${bicicleta}`, 20, 75);
        doc.text(`Inici: ${inici}`, 20, 85);
        doc.text(`Final: ${final}`, 20, 95);
        doc.text(`Tarifa: ${tarifa}`, 20, 105);
        doc.text(`Import: ${total} EUR`, 20, 115);

        // Descarreguem el PDF amb el número de reserva al nom
        doc.save(`reserva-volteta-${id}.pdf`);
    });
});