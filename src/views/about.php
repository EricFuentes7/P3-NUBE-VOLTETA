<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre Volteta</title>

  <!-- Carreguem Bootstrap i els CSS que utilitzem en aquesta pàgina -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/header.css">
  <link rel="stylesheet" href="/css/footer.css">
  <link rel="stylesheet" href="/css/about.css">
</head>

<body>

  <!-- Incloem el header que compartim amb la resta de pàgines -->
  <?php include __DIR__ . '/components/header.php'; ?>

  <main class="about">

    <!-- Part principal on expliquem què és Volteta -->
    <section class="about-hero" aria-labelledby="about-title">
      <div class="about-text">
        <h1 id="about-title">Sobre Volteta</h1>
        <p class="about-lead">Volteta neix amb una idea simple: moure's per la ciutat ha de ser fàcil, econòmic i bo per al planeta.</p>
        <p>Som una plataforma de lloguer de bicicletes pensada per fer la ciutat més sostenible, saludable i accessible per a tothom. Oferim bicicletes de qualitat, un procés de reserva senzill i un servei proper.</p>
      </div>

      <img src="/Images/about/about-bike.jpg" alt="Ciclista pedalant per un camí enmig d'un bosc">
    </section>

    <!-- Mostrem els valors de Volteta a partir de les dades que rebem del controlador -->
    <section class="about-values" aria-label="Els nostres valors">

      <?php foreach ($values as $value) { ?>

        <!-- Creem una targeta per cada valor amb la seva icona, títol i descripció -->
        <article class="about-value">
          <img src="/Images/icon/<?php echo htmlspecialchars($value['icon']); ?>"
               alt="<?php echo htmlspecialchars($value['alt']); ?>">

          <h2><?php echo htmlspecialchars($value['title']); ?></h2>
          <p><?php echo htmlspecialchars($value['text']); ?></p>
        </article>

      <?php } ?>

    </section>

  </main>

  <!-- Incloem el footer que utilitzem a tota la web -->
  <?php include __DIR__ . '/components/footer.php'; ?>

  <!-- Carreguem el JavaScript de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

</body>
</html>
