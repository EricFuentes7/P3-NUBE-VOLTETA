<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valora el servei - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <link rel="stylesheet" href="/css/rating.css">
</head>
<body>

    <!-- Incloem el header que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="rating-main">
        <div class="rating-card">

            <h1>Valora el servei</h1>
            <p class="subtitle">La teva opinió ens ajuda a millorar</p>

            <!-- Formulari per enviar la valoració d'una reserva -->
            <form action="/?r=rating&id=<?php echo $reserva_id; ?>" method="POST" class="rating-form">

                <!-- Mostrem les cinc estrelles perquè l'usuari pugui escollir la puntuació -->
                <div class="stars-container">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                </div>

                <!-- Mostrem la puntuació seleccionada -->
                <p class="rating-value">5/5</p>

                <!-- Guardem la puntuació per enviar-la al controlador -->
                <input type="hidden" name="puntuacio" id="puntuacio" value="4">

                <!-- L'usuari també pot deixar un comentari si vol -->
                <div class="form-group">
                    <label for="comentari"><strong>Comentari (opcional)</strong></label>
                    <textarea id="comentari" name="comentari" rows="3" placeholder="Explica la teva experiència..."></textarea>
                </div>

                <!-- Enviem la valoració i el comentari amb POST -->
                <button type="submit" class="btn-enviar">Enviar valoració</button>

            </form>
        </div>
    </main>

    <!-- Incloem el footer que utilitzem a tota la web -->
    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- Carreguem el JavaScript que controla la selecció de les estrelles -->
    <script src="/js/rating.js"></script>

</body>
</html>
