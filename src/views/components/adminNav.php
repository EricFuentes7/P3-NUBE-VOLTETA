<?php $pagina = $pagina ?? ''; ?>
<nav class="admin-nav">
    <a href="/?r=adminBicycles" class="<?= $pagina == 'bicycles' ? 'actiu' : '' ?>">Bicicletes</a>
    <a href="/?r=adminReservations" class="<?= $pagina == 'reservations' ? 'actiu' : '' ?>">Reserves</a>
    <a href="/?r=adminComments" class="<?= $pagina == 'comments' ? 'actiu' : '' ?>">Comentaris</a>
    <a href="/?r=adminUsers" class="<?= $pagina == 'users' ? 'actiu' : '' ?>">Usuaris</a>
    <a href="/?r=adminIncidences" class="<?= $pagina == 'incident' ? 'actiu' : '' ?>">Incidències</a>
</nav>

