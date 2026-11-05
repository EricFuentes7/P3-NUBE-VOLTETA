const form = document.querySelector(".reserva-formulari form");
const bikeId = Number(document.getElementById("id_bici").value);

// Mostra un missatge d'error a sobre del formulari
function showError(message) {
    let error = document.getElementById("api-error");

    if (!error) {
        error = document.createElement("p");
        error.id = "api-error";
        error.className = "reserva-error";
        form.before(error);
    }

    error.textContent = message;
}

// Abans d'enviar, comprovem amb l'API que la bicicleta encara està disponible
form.addEventListener("submit", event => {
    event.preventDefault();

    fetch("/?r=api-stock")
        .then(response => {
            if (!response.ok) {
                console.error(`Error HTTP: ${response.status}`);
                return null;
            }
            return response.json();
        })
        .then(data => {
            // Si l'API falla, deixem que el servidor validi la reserva
            if (!data || data.status !== "ok") {
                form.submit();
                return;
            }

            const available = data.bicycles.some(bicycle => Number(bicycle.id) === bikeId);

            if (available) {
                form.submit();
            } else {
                showError("Aquesta bicicleta ja no està disponible.");
            }
        })
        .catch(error => {
            console.error("Error en la petició:", error);
            form.submit();
        });
});