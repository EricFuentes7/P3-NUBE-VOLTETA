<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tarifes - Volteta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/public/css/header.css">
  <link rel="stylesheet" href="/public/css/rates.css">
  <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
  <?php include __DIR__ . '/components/header.php'; ?>

  <main class="rates">
    <section class="rates-intro" aria-labelledby="rates-title">
      <h1 id="rates-title">Tarifes</h1>
      <p>Preus clars i sense sorpreses</p>
    </section>

    <section class="rates-list" aria-label="Llista de tarifes">
      <?php foreach ($rates as $rate) { ?>
        <article class="rate-card">
          <h2><?php echo ($rate['nom']); ?></h2>
          <p class="rate-price"><?php echo (float) $rate['preu']; ?> €</p>
          <img src="/public/Images/icon/ecoBike.png"
               alt="Icona de bicicleta per al lloguer de <?php echo ($rate['nom']); ?>">
          <p class="rate-description"><?php echo ($rate['descripcio']); ?></p>
          <a href="/public/?r=bicycle" class="rate-button">Reserva</a>
        </article>
      <?php } ?>
    </section>

    <aside class="rates-note">
      <img src="/public/Images/icon/money.png" alt="Icona de preus">
      <div>
        <p class="rates-note-title">Els preus poden variar segons el tipus de bicicleta</p>
        <p>Consulta les condicions de lloguer a la secció de <a href="/public/?r=about">Sobre Nosaltres</a>.</p>
      </div>
    </aside>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</body>
</html>