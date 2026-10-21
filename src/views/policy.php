
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Política de privacitat - Volteta</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/policy.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="privacitat">
        <h1>Política de privacitat</h1>
        <p class="intro">
            A Volteta ens comprometem a protegir
            les dades personals dels nostres usuaris.
        </p>

        <section>
            <h2>1. Responsable del tractament</h2>
            <p>
                Aquesta aplicació forma part del projecte
                educatiu Volteta, desenvolupat per
                estudiants de 2n de DAW.
            </p>
        </section>

        <section>
            <h2>2. Dades que recollim</h2>
            <p>
                Segons les funcionalitats utilitzades,
                podem tractar les dades següents:
            </p>
            <ul>
                <li>Nom i cognoms.</li>
                <li>Nom d'usuari i correu electrònic.</li>
                <li>Imatge de perfil, si s'afegeix.</li>
                <li>Dades de les reserves de bicicletes.</li>
                <li>Valoracions i comentaris.</li>
            </ul>
        </section>

        <section>
            <h2>3. Finalitat del tractament</h2>
            <p>
                Utilitzem les dades per gestionar
                el registre, l'inici de sessió,
                les reserves, l'historial de lloguers
                i les valoracions del servei.
            </p>
        </section>

        <section>
            <h2>4. Seguretat de les dades</h2>
            <p>
                Apliquem mesures de seguretat per
                protegir les dades personals i
                restringir-ne l'accés a les persones
                autoritzades.
            </p>
        </section>

        <section>
            <h2>5. Conservació de les dades</h2>
            <p>
                Les dades es conservaran durant
                el temps necessari per a les finalitats
                indicades i, quan correspongui,
                durant els terminis legals aplicables.
            </p>
        </section>

        <section>
            <h2>6. Drets dels usuaris</h2>
            <p>
                Els usuaris poden sol·licitar l'accés,
                la rectificació, la supressió,
                la limitació i la portabilitat
                de les seves dades, així com
                oposar-se a determinats tractaments.
            </p>
            <p>
                Per exercir aquests drets,
                poden contactar amb:
                [correu electrònic de contacte].
            </p>
        </section>
    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
