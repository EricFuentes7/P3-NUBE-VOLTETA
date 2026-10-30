<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Petjada de carboni - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/carbonFootprint.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="paginaCarboni">


    <section class="introCarboni">
        <h1>La teva petjada de carboni</h1>

        <p>
            A Volteta volem fomentar una mobilitat més sostenible.
            Utilitzar la bicicleta en lloc del cotxe pot ajudar
            a reduir les emissions de CO2.
        </p>

    </section>

    <section class="calculadoraCarboni">

        <h2>La nostra petjada de carboni</h2>

        <p>
           Segons la pàgina web oficial de Web carbon el resultat ha estat el següent:
        </p>
        <h2>A+</h2>
    </section>

    <section class="beneficisCarboni">

        <h2>Per què moure's en bicicleta?</h2>

        <div class="targetesCarboni">

            <article class="targetaCarboni">
                <span>🌍</span>
                <h3>Menys contaminació</h3>
                <p>
                    Fer trajectes en bicicleta ajuda a reduir
                    les emissions contaminants del transport.
                </p>
            </article>

            <article class="targetaCarboni">
                <span>🚲</span>
                <h3>Mobilitat sostenible</h3>
                <p>
                    La bicicleta és una alternativa
                    pràctica per als trajectes del dia a dia.
                </p>
            </article>

            <article class="targetaCarboni">
                <span>💚</span>
                <h3>Més salut</h3>
                <p>
                    Pedalar també ens ajuda a mantenir-nos actius
                    i millorar el nostre benestar.
                </p>
            </article>

        </div>

    </section>
</main>

<?php include __DIR__ . '/components/footer.php'; ?>