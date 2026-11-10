const botoIniciar = document.querySelector('#iniciar');
const botoAturar = document.querySelector('#aturar');
const botoCapturar = document.querySelector('#capturar');

// Seleccionem la icona de la càmera apagada
const iconaCamera = document.querySelector('#cameraPlaceholder');
const video = document.querySelector('#videoLocal');
const canvas = document.createElement('canvas');
const context = canvas.getContext('2d');

const campFoto = document.querySelector('#nova_foto');
const missatgeCamera = document.querySelector('#missatgeCamera');

let transmissio;

// Obrim la càmera
botoIniciar.addEventListener("click", async () => {

    try {
        transmissio = await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 1280 },
                height: { ideal: 720 }
            }
        });

        video.srcObject = transmissio;
        await video.play();
        // Amaguem la icona quan la càmera està oberta
        iconaCamera.style.display = "none";

        botoAturar.disabled = false;
        botoIniciar.disabled = true;
        botoCapturar.disabled = false;

    } catch (error) {
        missatgeCamera.textContent =
            "No s'ha pogut obrir la càmera. Comprova els permisos.";
    }
});

// Tanquem la càmera
botoAturar.addEventListener("click", () => {

    if (transmissio) {
        transmissio.getTracks().forEach(pista => pista.stop());
    }

    video.srcObject = null;
    // Tornem a mostrar la icona quan tanquem la càmera
    iconaCamera.style.display = "flex";

    botoCapturar.disabled = true;
    botoAturar.disabled = true;
    botoIniciar.disabled = false;
});

// Fem la fotografia
botoCapturar.addEventListener("click", () => {

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    // Convertim la fotografia en un fitxer
    canvas.toBlob(function(fitxerTemporal) {

        if (!fitxerTemporal) {
            missatgeCamera.textContent =
                "No s'ha pogut capturar la fotografia.";
            return;
        }

        const fotografia = new File(
            [fitxerTemporal],
            "foto_perfil.png",
            { type: "image/png" }
        );

        // Posem la fotografia al formulari del perfil
        const fitxers = new DataTransfer();
        fitxers.items.add(fotografia);

        campFoto.files = fitxers.files;

        missatgeCamera.textContent =
            "Fotografia capturada! Ja pots desar-la al perfil.";

    }, "image/png");
});
