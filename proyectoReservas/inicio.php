<?php
session_start();

$proxima = proxima_reserva($_SESSION['usuario']);
$salas = catalogo_salas();

cabecera('Inicio');
?>
    <main>
        <p>Hola, <?= esc(nombre_usuario()) ?></p>
        <p>¿Qué quieres hacer?</p>
        <a href="salas.php"><button type="button">Consultar salas disponibles</button></a>
        <a href="mis_reservas.php"><button type="button">Ver mis reservas</button></a>
        <br><br>
        <?php if ($proxima) { ?>
            <p>Próxima reserva: <?= esc($salas[$proxima['sala_id']]['nombre'] ?? $proxima['sala_id']) ?>
                · <?= fmt_fecha($proxima['fecha']) ?> · <?= fmt_horario($proxima) ?></p>
        <?php } else { ?>
            <p>No tienes reservas próximas.</p>
        <?php } ?>
        <p>Aviso: las reservas de esta demo se conservan solo mientras dura la sesión.</p>
    </main>
<?php pie();
