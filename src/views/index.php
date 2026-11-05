<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Volteta</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <!-- Carreguem Bootstrap i els CSS que utilitzem a la pàgina principal -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/header.css">
  <link rel="stylesheet" href="/css/index.css">
  <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

  <!-- Incloem el header que compartim amb totes les pàgines -->
  <?php include __DIR__ . '/components/header.php'; ?>

  <main>

    <!-- Carrusel de la portada amb les imatges que van canviant automàticament -->
    <section class="portada">

        <div id="sliderVolteta"
            class="carousel slide carousel-fade"
            data-bs-ride="carousel"
            data-bs-interval="4000"
            data-bs-pause="false">

            <div class="carousel-inner">

                <!-- Recorrem les imatges que ens passa el controlador -->
                <?php foreach ($slider as $index => $slide) { ?>

                    <!-- La primera imatge queda activa perquè sigui la que es mostra al principi -->
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                        <img
                            src="/Images/<?= htmlspecialchars($slide['imatge']) ?>"
                            alt="<?= htmlspecialchars($slide['alt']) ?>"
                        >
                    </div>
                <?php } ?>
            </div>

            <!-- Caixa d'info sobre la imatge-->
            <div class="portada-contingut">

                <div class="portada-caixa">

                    <h1>Descobreix la teva propera aventura sobre rodes</h1>

                    <p>
                        Lloguer de bicicletes sostenible, fàcil i flexible
                        perquè gaudeixis de la natura al teu ritme.
                    </p>

                    <div class="portada-botons">
                        <a href="/?r=bicycle" class="boto-llogar">
                            Lloga una bicicleta
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Mostrem les característiques principals de Volteta -->
    <section class="caracteristiques">

      <!-- Recorrem les dades i creem un bloc per cada característica -->
      <?php foreach ($images as $image) { ?>

        <div class="caracteristica">

          <img src="/Images/icon/<?php echo ($image['icon']); ?>"
               alt="<?php echo ($image['alt']); ?>">

          <p><?php echo ($image['text']); ?></p>

        </div>

      <?php } ?>

    </section>

    <section>
        <div id = 'map'>
        </div>
    </section>
  </main>

  <!-- Incloem el footer que fem servir a tota la web -->
  <?php include __DIR__ . '/components/footer.php'; ?>

  <!-- Carreguem el JavaScript de Bootstrap perquè funcioni el carrusel -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const points = <?= json_encode($points, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<script src="/js/index.js"></script>


</body>
</html>
