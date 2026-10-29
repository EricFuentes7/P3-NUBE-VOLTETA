<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/gallery.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>
<body>

    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="galeria">

        <h1>Galeria</h1>
        <p>Descobreix les nostres bicicletes i el nostre entorn</p>

        <section class="photos">

            <div id="carouselGaleria"
                 class="carousel slide carousel-fade"
                 data-bs-ride="carousel"
                 data-bs-interval="4000">

                <!-- Indicadors -->
                <div class="carousel-indicators">

                    <?php foreach ($images as $index => $image) { ?>

                        <button
                            type="button"
                            data-bs-target="#carouselGaleria"
                            data-bs-slide-to="<?= $index ?>"
                            class="<?= $index === 0 ? 'active' : '' ?>"
                            aria-label="Imatge <?= $index + 1 ?>"
                            <?= $index === 0 ? 'aria-current="true"' : '' ?>>
                        </button>

                    <?php } ?>

                </div>

                <!-- Fotografies -->
                <div class="carousel-inner">

                    <?php foreach ($images as $index => $image) { ?>

                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                            <img
                                src="/Images/ambient/<?= htmlspecialchars($image['ambient']) ?>"
                                alt="<?= htmlspecialchars($image['alt']) ?>"
                                class="d-block w-100"
                            >

                        </div>

                    <?php } ?>

                </div>

                <!-- Fletxa esquerra -->
                <button class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselGaleria"
                        data-bs-slide="prev">

                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Anterior</span>

                </button>

                <!-- Fletxa dreta -->
                <button class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselGaleria"
                        data-bs-slide="next">

                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Següent</span>

                </button>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
