<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Avís legal </title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/legal.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

    <!-- Incloem el header que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="legal-main">

        <!-- Títol i petita introducció de l'avís legal -->
        <div class="legal-hero">
            <h1>Avís legal</h1>
            <p>
                Informació legal i condicions d'ús
                de la plataforma Volteta.
            </p>
        </div>

        <!-- Agrupem els diferents apartats de l'avís legal -->
        <div class="legal-content">

            <!-- Informació sobre el projecte i els seus responsables -->
            <section class="legal-card">
                <span class="legal-number">01</span>
                <h2>Informació general</h2>
                <p>
                    Volteta és un projecte educatiu
                    desenvolupat per estudiants de
                    segon curs de Desenvolupament
                    d'Aplicacions Web (DAW).
                </p>
                <p>
                    Titular o responsable:
                    [identificació del responsable]
                </p>
                <p>
                    Correu de contacte:
                    [correu de contacte]
                </p>
            </section>

            <!-- Expliquem per a què serveix Volteta -->
            <section class="legal-card">
                <span class="legal-number">02</span>
                <h2>Objectiu de la plataforma</h2>
                <p>
                    Volteta és una aplicació web
                    orientada a la gestió de reserves
                    de bicicletes i a la promoció
                    de la mobilitat sostenible.
                </p>
                <p>
                    Les funcionalitats disponibles
                    depenen de l'estat de desenvolupament
                    del projecte.
                </p>
            </section>

            <!-- Condicions que han de respectar els usuaris -->
            <section class="legal-card">
                <span class="legal-number">03</span>
                <h2>Condicions d'ús</h2>
                <p>
                    Els usuaris es comprometen a
                    utilitzar la plataforma de manera
                    responsable, respectant els altres
                    usuaris i evitant qualsevol activitat
                    que pugui perjudicar el servei.
                </p>
            </section>

            <!-- Informem sobre els drets del codi, imatges i altres recursos -->
            <section class="legal-card">
                <span class="legal-number">04</span>
                <h2>Propietat intel·lectual</h2>
                <p>
                    Els continguts propis de Volteta,
                    incloent-hi el disseny, el codi
                    i els elements gràfics originals,
                    estan subjectes als drets que
                    corresponguin als seus titulars.
                </p>
                <p>
                    Les imatges, biblioteques i altres
                    recursos de tercers mantenen
                    les seves respectives llicències.
                </p>
            </section>

            <!-- Avisem que poden haver-hi errors perquè és un projecte en desenvolupament -->
            <section class="legal-card">
                <span class="legal-number">05</span>
                <h2>Responsabilitat</h2>
                <p>
                    En tractar-se d'un projecte en
                    desenvolupament, algunes funcionalitats
                    poden experimentar incidències
                    o interrupcions temporals.
                </p>
                <p>
                    Qualsevol limitació de responsabilitat
                    s'aplicarà únicament en els termes
                    permesos per la legislació vigent.
                </p>
            </section>

            <!-- Indiquem on es pot consultar la informació sobre les dades personals -->
            <section class="legal-card">
                <span class="legal-number">06</span>
                <h2>Protecció de dades</h2>
                <p>
                    Pots consultar com es tracten
                    les dades personals a la nostra
                    Política de privacitat.
                </p>
            </section>

            <!-- Expliquem que el contingut de l'avís legal es pot actualitzar -->
            <section class="legal-card">
                <span class="legal-number">07</span>
                <h2>Actualitzacions</h2>
                <p>
                    Aquest avís legal es podrà
                    actualitzar per reflectir
                    modificacions del projecte,
                    del servei o de la normativa aplicable.
                </p>
            </section>

        </div>
    </main>

    <!-- Incloem el footer que utilitzem a tota la web -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
