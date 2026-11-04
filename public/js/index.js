let myMapVolteta = L.map('map').setView([42.2737031, 2.9646698], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(myMapVolteta);

let marker = L.marker([42.2737031, 2.9646698]).addTo(myMapVolteta);

/* Llibreria  */
marker.bindPopup(` 
    <div class="popup-volteta">
        <h3>Volteta</h3>
        <img src="/Images/mapa/volteta.jpg" alt="Volteta" style="width:100%; border-radius:10px; margin-bottom:10px;">
        <p>Punt principal de recollida de bicicletes.</p>
        <a href="/?r=bicycle">Veure bicicletes</a>
    </div>
`);