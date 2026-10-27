document.addEventListener("DOMContentLoaded", function () {

    const reserva = document.getElementById("reserva");
    if (reserva === null) {
        return;
    }

    const dades = {
        id: reserva.dataset.id,
        usuari: reserva.dataset.usuari,
        bici: reserva.dataset.bici,
        inici: reserva.dataset.inici,
        final: reserva.dataset.final,
        tarifa: reserva.dataset.tarifa,
        preu: reserva.dataset.preu
    };

    document.getElementById("btnPdf").addEventListener("click", function () {
        generarPdf(dades);
    });

    document.getElementById("btnIcs").addEventListener("click", function () {
        generarIcs(dades);
    });
});


function llegirData(text) {
    const parts = text.split(/[- :]/).map(Number);   // [2026, 10, 25, 10, 0, 0]
    return new Date(parts[0], parts[1] - 1, parts[2], parts[3], parts[4], parts[5]);
}

function dosDigits(numero) {
    return String(numero).padStart(2, "0");
}

function formatData(data) {
    return dosDigits(data.getDate()) + "/" + dosDigits(data.getMonth() + 1) + "/" + data.getFullYear();
}

function formatHora(data) {
    return dosDigits(data.getHours()) + ":" + dosDigits(data.getMinutes());
}

function formatIcs(data) {
    return data.getFullYear() + dosDigits(data.getMonth() + 1) + dosDigits(data.getDate())
        + "T" + dosDigits(data.getHours()) + dosDigits(data.getMinutes()) + dosDigits(data.getSeconds());
}

function formatIcsUtc(data) {
    return data.toISOString().replace(/[-:]/g, "").replace(/\.\d{3}/, "");
}

function formatPreu(preu) {
    return Number(preu).toFixed(2).replace(".", ",") + " EUR";
}


function generarPdf(dades) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const inici = llegirData(dades.inici);
    const final = llegirData(dades.final);

    // Capçalera
    doc.setFontSize(24);
    doc.setTextColor(14, 113, 66);
    doc.text("Volteta", 20, 25);

    doc.setFontSize(14);
    doc.setTextColor(0, 0, 0);
    doc.text("Confirmació de reserva", 20, 38);

    const files = [
        ["Reserva núm.:", dades.id],
        ["Client:", dades.usuari],
        ["Bicicleta:", dades.bici],
        ["Data:", formatData(inici)],
        ["Hora d'inici:", formatHora(inici)],
        ["Final:", formatData(final) + " " + formatHora(final)],
        ["Tarifa:", dades.tarifa],
        ["Import:", formatPreu(dades.preu)]
    ];

    doc.setFontSize(12);
    let y = 55;
    files.forEach(function (fila) {
        doc.setFont("helvetica", "bold");
        doc.text(fila[0], 20, y);
        doc.setFont("helvetica", "normal");
        doc.text(String(fila[1]), 65, y);
        y += 10;
    });

    doc.setFontSize(10);
    doc.text("Mou-te millor, cuida el planeta", 20, y + 10);

    doc.save("reserva-volteta-" + dades.id + ".pdf");
}


function escaparIcs(text) {
    return String(text)
        .replace(/\\/g, "\\\\")
        .replace(/;/g, "\\;")
        .replace(/,/g, "\\,")
        .replace(/\n/g, "\\n");
}

function generarIcs(dades) {
    const inici = llegirData(dades.inici);
    const final = llegirData(dades.final);

    const linies = [
        "BEGIN:VCALENDAR",
        "VERSION:2.0",
        "PRODID:-//Volteta//Reserves//CA",
        "BEGIN:VEVENT",
        "UID:reserva-" + dades.id + "@volteta",
        "DTSTAMP:" + formatIcsUtc(new Date()),
        "DTSTART:" + formatIcs(inici),
        "DTEND:" + formatIcs(final),
        "SUMMARY:" + escaparIcs("Reserva Volteta - " + dades.bici),
        "DESCRIPTION:" + escaparIcs("Tarifa: " + dades.tarifa + "\nImport: " + formatPreu(dades.preu)),
        "END:VEVENT",
        "END:VCALENDAR"
    ];

    const contingut = linies.join("\r\n");
    const fitxer = new Blob([contingut], { type: "text/calendar;charset=utf-8" });

    descarregar(fitxer, "reserva-volteta-" + dades.id + ".ics");
}

function descarregar(fitxer, nom) {
    const url = URL.createObjectURL(fitxer);
    const enllac = document.createElement("a");
    enllac.href = url;
    enllac.download = nom;

    document.body.appendChild(enllac);
    enllac.click();
    document.body.removeChild(enllac);

    setTimeout(function () {
        URL.revokeObjectURL(url);
    }, 1000);
}
