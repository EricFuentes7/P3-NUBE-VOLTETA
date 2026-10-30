<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tarifes - Volteta</title>

  <!-- Carreguem Bootstrap i els CSS que utilitzem a la pàgina de tarifes -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/header.css">
  <link rel="stylesheet" href="/css/rates.css">
  <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

  <!-- Incloem el header que compartim amb la resta de pàgines -->
  <?php include __DIR__ . '/components/header.php'; ?>

  <main class="rates">

    <!-- Títol i petita introducció de la pàgina de tarifes -->
    <section class="rates-intro" aria-labelledby="rates-title">
      <h1 id="rates-title">Tarifes</h1>
      <p>Preus clars i sense sorpreses</p>
    </section>

    <!-- Mostrem les diferents tarifes que ens passa el controlador -->
    <section class="rates-list" aria-label="Llista de tarifes">

      <?php foreach ($rates as $rate) { ?>

        <!-- Creem una targeta per cada tarifa amb el seu preu i descripció -->
        <article class="rate-card">

          <h2><?php echo ($rate['nom']); ?></h2>

          <p class="rate-price">
            <?php echo (float) $rate['preu']; ?> €
          </p>

          <img src="/Images/icon/ecoBike.png"
               alt="Icona de bicicleta per al lloguer de <?php echo ($rate['nom']); ?>">

          <p class="rate-description">
            <?php echo ($rate['descripcio']); ?>
          </p>

          <!-- Enllacem amb el catàleg perquè l'usuari pugui escollir una bicicleta -->
          <a href="/?r=bicycle" class="rate-button">Reserva</a>

        </article>

      <?php } ?>

    </section>

    <!-- Informem que el preu final pot variar segons la bicicleta -->
    <aside class="rates-note">

      <img src="/Images/icon/money.png" alt="Icona de preus">

      <div>
        <p class="rates-note-title">
          Els preus poden variar segons el tipus de bicicleta
        </p>

        <p>
          Consulta les condicions de lloguer a la secció de
          <a href="/?r=about">Sobre Nosaltres</a>.
        </p>
      </div>

    </aside>
  </main>

  <!-- Incloem el footer que utilitzem a tota la web -->
  <?php include __DIR__ . '/components/footer.php'; ?>

  <!-- Carreguem el JavaScript de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

</body>
</html>
