<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Política de privacitat - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem en aquesta pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/policy.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

    <!-- Incloem el header que compartim amb les altres pàgines -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="privacitat">

        <!-- Títol i introducció de la política de privacitat -->
        <h1>Política de privacitat</h1>
        <p class="intro">
            A Volteta ens comprometem a protegir
            les dades personals dels nostres usuaris.
        </p>

        <!-- Expliquem qui és el responsable de les dades -->
        <section>
            <h2>1. Responsable del tractament</h2>
            <p>
                Aquesta aplicació forma part del projecte
                educatiu Volteta, desenvolupat per
                estudiants de 2n de DAW.
            </p>
        </section>

        <!-- Indiquem quines dades personals podem recollir -->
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

        <!-- Expliquem per a què utilitzem les dades dels usuaris -->
        <section>
            <h2>3. Finalitat del tractament</h2>
            <p>
                Utilitzem les dades per gestionar
                el registre, l'inici de sessió,
                les reserves, l'historial de lloguers
                i les valoracions del servei.
            </p>
        </section>

        <!-- Informem sobre les mesures de seguretat de les dades -->
        <section>
            <h2>4. Seguretat de les dades</h2>
            <p>
                Apliquem mesures de seguretat per
                protegir les dades personals i
                restringir-ne l'accés a les persones
                autoritzades.
            </p>
        </section>

        <!-- Expliquem durant quant de temps es conserven les dades -->
        <section>
            <h2>5. Conservació de les dades</h2>
            <p>
                Les dades es conservaran durant
                el temps necessari per a les finalitats
                indicades i, quan correspongui,
                durant els terminis legals aplicables.
            </p>
        </section>

        <!-- Expliquem els drets que tenen els usuaris sobre les seves dades -->
        <section>
            <h2>6. Drets dels usuaris</h2>
            <p>
                Els usuaris poden sol·licitar l'accés,
                la rectificació, la supressió,
                la limitació i la portabilitat
                de les seves dades, així com
                oposar-se a determinats tractaments.
            </p>

            <!-- Correu per contactar i demanar canvis o informació de les dades -->
            <p>
                Per exercir aquests drets,
                poden contactar amb:
                [correu electrònic de contacte].
            </p>
        </section>
    </main>

    <!-- Incloem el footer que utilitzem a tota la web -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
