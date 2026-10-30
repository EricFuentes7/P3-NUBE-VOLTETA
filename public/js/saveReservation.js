document.querySelectorAll(".boton-pdf").forEach(boton => {

    boton.addEventListener("click", function () {

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        const id = boton.dataset.id;
        const usuari = boton.dataset.usuari;
        const bicicleta = boton.dataset.bicicleta;
        const inici = boton.dataset.inici;
        const final = boton.dataset.final;
        const tarifa = boton.dataset.tarifa;
        const total = boton.dataset.total;

        doc.setFontSize(24);
        doc.setTextColor(14, 113, 66);
        doc.text("Volteta", 20, 25);

        doc.setFontSize(14);
        doc.setTextColor(0, 0, 0);
        doc.text("Confirmació de reserva", 20, 38);

        doc.setFontSize(12);
        doc.text(`Reserva núm.: ${id}`, 20, 55);
        doc.text(`Client: ${usuari}`, 20, 65);
        doc.text(`Bicicleta: ${bicicleta}`, 20, 75);
        doc.text(`Inici: ${inici}`, 20, 85);
        doc.text(`Final: ${final}`, 20, 95);
        doc.text(`Tarifa: ${tarifa}`, 20, 105);
        doc.text(`Import: ${total} EUR`, 20, 115);

        doc.save(`reserva-volteta-${id}.pdf`);
    });
});