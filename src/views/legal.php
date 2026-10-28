
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Avís legal </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/legal.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="legal-main">

        <div class="legal-hero">
            <h1>Avís legal</h1>
            <p>
                Informació legal i condicions d'ús
                de la plataforma Volteta.
            </p>
        </div>

        <div class="legal-content">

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

            <section class="legal-card">
                <span class="legal-number">06</span>
                <h2>Protecció de dades</h2>
                <p>
                    Pots consultar com es tracten
                    les dades personals a la nostra
                    Política de privacitat.
                </p>
                <a href="/public/?r=privacy"
                   class="legal-link">
                    Consultar la política de privacitat →
                </a>
            </section>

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

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>
</html>
