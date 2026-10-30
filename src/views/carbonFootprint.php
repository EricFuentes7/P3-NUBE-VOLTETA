<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Petjada de carboni - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem a la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/carbonFootprint.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="paginaCarboni">

    <!-- Expliquem breument què és la petjada de carboni i la relació amb Volteta -->
    <section class="introCarboni">
        <h1>La teva petjada de carboni</h1>

        <p>
            A Volteta volem fomentar una mobilitat més sostenible.
            Utilitzar la bicicleta en lloc del cotxe pot ajudar
            a reduir les emissions de CO2.
        </p>

    </section>

    <!-- Mostrem el resultat que hem obtingut en analitzar la nostra web -->
    <section class="calculadoraCarboni">

        <h2>La nostra petjada de carboni</h2>

        <p>
           Segons la pàgina web oficial de Web carbon el resultat ha estat el següent:
        </p>

        <!-- Qualificació obtinguda al test de petjada de carboni -->
        <h2>A+</h2>

    </section>

    <!-- Mostrem alguns beneficis d'utilitzar la bicicleta -->
    <section class="beneficisCarboni">

        <h2>Per què moure's en bicicleta?</h2>

        <div class="targetesCarboni">

            <!-- Primera targeta: reducció de la contaminació -->
            <article class="targetaCarboni">
                <span>🌍</span>
                <h3>Menys contaminació</h3>
                <p>
                    Fer trajectes en bicicleta ajuda a reduir
                    les emissions contaminants del transport.
                </p>
            </article>

            <!-- Segona targeta: mobilitat sostenible -->
            <article class="targetaCarboni">
                <span>🚲</span>
                <h3>Mobilitat sostenible</h3>
                <p>
                    La bicicleta és una alternativa
                    pràctica per als trajectes del dia a dia.
                </p>
            </article>

            <!-- Tercera targeta: beneficis per a la salut -->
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

<!-- Incloem el footer que utilitzem a tota la web -->
<?php include __DIR__ . '/components/footer.php'; ?>
