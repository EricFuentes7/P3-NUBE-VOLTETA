<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Reserves - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS de la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<!-- Incloem el header que compartim amb la resta de pàgines -->
<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió de reserves</h1>
    <p>Consulta i filtra les reserves, i envia les cancel·lacions.</p>

    <!-- Mostrem el menú de l'administrador i marquem l'apartat de reserves -->
    <?php $pagina = 'reservations'; include __DIR__ . '/components/adminNav.php'; ?>

    <!-- Si hi ha algun missatge, el mostrem a l'administrador -->
    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <?php
        // Guardem els noms que volem mostrar per cada estat de la reserva
        $etiquetes = [
            'confirmada'         => 'Confirmada',
            'pendent_cancelacio' => 'Cancel·lació pendent',
            'cancelada'          => 'Cancel·lada',
        ];
    ?>

    <!-- Formulari per filtrar les reserves per estat o buscar un usuari -->
    <form method="GET" action="/" class="admin-filtres">
        <input type="hidden" name="r" value="adminReservations">

        <select name="estat">
            <option value="">Tots els estats</option>

            <!-- Recorrem els estats i deixem seleccionat el filtre actual -->
            <?php foreach ($etiquetes as $valor => $text) { ?>
                <option value="<?= $valor ?>" <?= $estat == $valor ? 'selected' : '' ?>>
                    <?= $text ?>
                </option>
            <?php } ?>
        </select>

        <!-- Mantenim el text de la cerca quan s'aplica un filtre -->
        <input type="text" name="cerca" placeholder="Cerca per usuari" value="<?= htmlspecialchars($cerca) ?>">

        <button type="submit" class="admin-btn">Filtrar</button>
        <a href="/?r=adminReservations" class="admin-btn admin-btn-gris">Netejar</a>
    </form>

    <!-- Taula on mostrem les reserves -->
    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table class="admin-taula">

                <thead>
                    <tr>
                        <th>Usuari</th>
                        <th>Bicicleta</th>
                        <th>Inici</th>
                        <th>Final</th>
                        <th>Preu</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>

                <!-- Si no hi ha reserves amb el filtre seleccionat, mostrem aquest missatge -->
                <?php if (empty($reserves)) { ?>
                    <tr>
                        <td colspan="7" class="admin-buit">
                            No hi ha reserves amb aquest filtre.
                        </td>
                    </tr>
                <?php } ?>

                <!-- Recorrem les reserves i mostrem les dades de cadascuna -->
                <?php foreach ($reserves as $r) { ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($r['usuari_nom']) ?>
                            <small>(<?= htmlspecialchars($r['nomUsuari']) ?>)</small>
                        </td>

                        <td><?= htmlspecialchars($r['bici_nom']) ?></td>

                        <!-- Donem format a les dates perquè siguin més fàcils de llegir -->
                        <td><?= date('d/m/Y H:i', strtotime($r['data_inici'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['data_final'])) ?></td>

                        <!-- Mostrem el preu amb dos decimals -->
                        <td><?= number_format($r['preu_total'], 2, ',', '.') ?> €</td>

                        <!-- Mostrem l'estat de la reserva amb el text corresponent -->
                        <td>
                            <span class="admin-badge estat-<?= htmlspecialchars($r['estat']) ?>">
                                <?= htmlspecialchars($etiquetes[$r['estat']] ?? $r['estat']) ?>
                            </span>
                        </td>

                        <td class="admin-accions">

                            <!-- Només mostrem les accions si la cancel·lació està pendent -->
                            <?php if ($r['estat'] == 'pendent_cancelacio') { ?>

                                <!-- Formulari per acceptar la cancel·lació -->
                                <form method="POST" action="/?r=adminReservationsAction">
                                    <input type="hidden" name="accio" value="acceptar">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">

                                    <button type="submit" class="admin-btn admin-btn-petit">
                                        Acceptar
                                    </button>
                                </form>

                                <!-- Formulari per rebutjar la cancel·lació -->
                                <form method="POST" action="/?r=adminReservationsAction">
                                    <input type="hidden" name="accio" value="rebutjar">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">

                                    <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">
                                        Rebutjar
                                    </button>
                                </form>

                            <?php } else { ?>

                                <!-- Si no hi ha cap cancel·lació pendent, no mostrem accions -->
                                -

                            <?php } ?>

                        </td>
                    </tr>
                <?php } ?>

                </tbody>

            </table>
        </div>
    </section>

</main>

<!-- Incloem el footer de la web -->
<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>