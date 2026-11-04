let myMapVolteta = L.map('map').setView([42.2737031, 2.9646698], 11);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(myMapVolteta);

// Recorrem tots els punts d'interès de la base de dades
points.forEach(function(point) {

    let latitud = parseFloat(point.latitud);
    let longitud = parseFloat(point.longitud);

    // Comprovem que les coordenades siguin vàlides
    if (!Number.isFinite(latitud) || !Number.isFinite(longitud)) {
        return;
    }

    // Creem el marcador
    let marker = L.marker([latitud, longitud]).addTo(myMapVolteta);

    // Creem el popup amb les dades del punt
    let popup = document.createElement('div');

    let title = document.createElement('h3');
    title.textContent = point.nom;

    let type = document.createElement('strong');
    type.textContent = point.tipus;

    let description = document.createElement('p');
    description.textContent = point.descripcio || '';

    popup.append(title, type, description);

    marker.bindPopup(popup);

    var newIcon = L.icon({
    iconUrl: '/Images/icon/ecoBike.png',
    iconSize:50
});

marker.setIcon(newIcon);
});
