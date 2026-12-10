<?php
session_start();

$usuario = $_SESSION['usuario'];
$salas = catalogo_salas();

// ---- Cancelar (POST -> Redirect -> GET) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';

    if (($_POST['accion'] ?? '') !== 'cancelar') {
        poner_mensaje('Acción desconocida.', 'error');
    } else {
        $pos = null;
        foreach ($_SESSION['reservas'] as $i => $r) {
            if ($r['id'] === $id && $r['usuario'] === $usuario) {
                $pos = $i;
                break;
            }
        }
        if ($pos === null) {
            poner_mensaje('La reserva no existe.', 'error');
        } else {
            $r = $_SESSION['reservas'][$pos];
            if (estado_reserva($r) !== 'activa' || inicio_ts($r) <= time()) {
                poner_mensaje('Solo se pueden cancelar reservas activas que aún no hayan comenzado.', 'error');
            } else {
                $_SESSION['reservas'][$pos]['estado'] = 'cancelada';
                poner_mensaje('Reserva cancelada: ' . ($salas[$r['sala_id']]['nombre'] ?? $r['sala_id'])
                    . ', ' . fmt_fecha($r['fecha']) . ', ' . fmt_horario($r));
            }
        }
    }
    header('Location: mis_reservas.php');
    exit();
}

// ---- Listado ----
$ver = (($_GET['ver'] ?? 'proximas') === 'todas') ? 'todas' : 'proximas';
$lista = [];
foreach (reservas_usuario($usuario) as $r) {      // ya vienen ordenadas
    if ($ver === 'todas' || estado_reserva($r) === 'activa') {
        $lista[] = $r;
    }
}
$mensaje = tomar_mensaje();

cabecera('Mis reservas');
?>
    <main>
        <h3>Mis reservas</h3>
        <a href="mis_reservas.php?ver=proximas"><button type="button">Próximas</button></a>
        <a href="mis_reservas.php?ver=todas"><button type="button">Todas</button></a>

        <?php if ($mensaje) { ?>
            <p><?= $mensaje['tipo'] === 'error' ? 'Error: ' : '' ?><?= esc($mensaje['texto']) ?></p>
        <?php } ?>

        <?php if (!$lista) { ?>
            <p>No tienes reservas.</p>
        <?php } else { ?>
            <table>
                <tr><th>Fecha</th><th>Horario</th><th>Sala</th><th>Motivo</th><th>Estado</th><th>Acción</th></tr>
                <?php foreach ($lista as $r) {
                    $estado = estado_reserva($r); ?>
                    <tr>
                        <td><?= fmt_fecha($r['fecha']) ?></td>
                        <td><?= fmt_horario($r) ?></td>
                        <td><?= esc($salas[$r['sala_id']]['nombre'] ?? $r['sala_id']) ?></td>
                        <td><?= esc($r['motivo']) ?></td>
                        <td><?= esc(ucfirst($estado)) ?></td>
                        <td>
                            <?php if ($estado === 'activa' && inicio_ts($r) > time()) { ?>
                                <form method="post" action="mis_reservas.php">
                                    <input type="hidden" name="accion" value="cancelar">
                                    <input type="hidden" name="id" value="<?= esc($r['id']) ?>">
                                    <button type="submit">Cancelar</button>
                                </form>
                            <?php } else { ?>—<?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </main>
<?php pie();
