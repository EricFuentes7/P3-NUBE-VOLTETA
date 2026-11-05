const select = document.getElementById("bici-select");
let bicycles = [];

// Demana a l'API les bicicletes disponibles
function loadAvailable() {
    fetch("/?r=api-stock")
        .then(response => {
            if (!response.ok) {
                console.error(`Error HTTP: ${response.status}`);
                return null;
            }
            return response.json();
        })
        .then(data => {
            if (!data) return;

            if (data.status === "ok") {
                bicycles = data.bicycles;
                fillSelect();
            } else {
                console.error("No s'han pogut obtenir les bicicletes:", data);
            }
        })
        .catch(error => {
            console.error("Error en la petició:", error);
        });
}

// Crea una opció al desplegable per cada bicicleta disponible
function fillSelect() {
    const currentId = Number(document.getElementById("id_bici").value);

    bicycles.forEach(bicycle => {
        const option = document.createElement("option");
        option.value = bicycle.id;
        option.textContent = bicycle.nom + " - " + bicycle.tipo;
        option.selected = Number(bicycle.id) === currentId;
        select.appendChild(option);
    });
}

// Canvia la informació de la pàgina amb la bicicleta escollida
function showBicycle(id) {
    const bicycle = bicycles.find(item => Number(item.id) === Number(id));
    if (!bicycle) return;

    const image = document.getElementById("bici-img");
    image.src = "/Images/bicycle/" + (bicycle.imatge || "default.png");
    image.alt = bicycle.nom;

    document.getElementById("bici-nom").textContent = bicycle.nom;
    document.getElementById("bici-preu").textContent = Number(bicycle.preu_hora).toFixed(2).replace(".", ",") + " € / h";
    document.getElementById("bici-descripcio").textContent = bicycle.descripcio;
    document.getElementById("bici-tipo").textContent = bicycle.tipo;
    document.getElementById("bici-talla").textContent = bicycle.talla;
    document.getElementById("bici-color").textContent = bicycle.color;

    // Actualitzem el camp ocult per a que el formulari reservi la bicicleta nova
    document.getElementById("id_bici").value = bicycle.id;
}

select.addEventListener("change", () => showBicycle(select.value));

loadAvailable();