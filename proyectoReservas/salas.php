<?php
session_start();

$salas = catalogo_salas();
$buscado = false;
$errores = [];
$resultados = [];

$fecha     = is_string($_GET['fecha'] ?? null) ? $_GET['fecha'] : '';
$hora      = is_string($_GET['hora'] ?? null) ? $_GET['hora'] : '';
$duracion  = is_string($_GET['duracion'] ?? null) ? $_GET['duracion'] : '1';
$capacidad = is_string($_GET['capacidad'] ?? null) ? trim($_GET['capacidad']) : '';

if (($_GET['accion'] ?? '') === 'search') {
    $buscado = true;
    $errores = validar_franja($fecha, $hora, $duracion);

    $cap_min = 0;
    if ($capacidad !== '') {
        $c = filter_var($capacidad, FILTER_VALIDATE_INT);
        if ($c === false || $c < 1) {
            $errores[] = 'La capacidad mínima debe ser un número entero mayor o igual que 1.';
        } else {
            $cap_min = $c;
        }
    }

    if (!$errores) {
        foreach ($salas as $id => $sala) {
            if ($sala['capacidad'] >= $cap_min) {
                $sala['id'] = $id;
                $sala['libre'] = !hay_solape($_SESSION['reservas'], $id, $fecha, $hora, (int)$duracion);
                $resultados[] = $sala;
            }
        }
    }
}

cabecera('Salas disponibles');
?>
    <main>
        <h3>Reserva de salas</h3>
        <section id="formulario-busqueda">
            <form method="get" action="salas.php" id="buscador">
                <label for="fecha">Fecha: </label>
                <input type="date" name="fecha" id="fecha" value="<?= esc($fecha) ?>">

                <label for="hora">Inicio:</label>
                <input type="time" name="hora" id="hora" step="3600" min="08:00" max="20:00" value="<?= esc($hora) ?>">

                <p>Duración (horas):</p>
                <?php foreach (DURACIONES as $d) { ?>
                    <label><input type="radio" name="duracion" value="<?= $d ?>" <?= ((string)$d === $duracion) ? 'checked' : '' ?>><?= $d ?></label>
                <?php } ?>

                <label for="capacidad">Capacidad mínima:</label>
                <input type="number" name="capacidad" id="capacidad" min="1" value="<?= esc($capacidad) ?>">

                <input type="hidden" name="accion" value="search">
                <button type="submit" class="boton-basico">Buscar</button>
            </form>
        </section>

        <?php if (!$buscado) { ?>
            <p>Elige fecha y hora para comprobar la disponibilidad.</p>
            <table>
                <tr><th>Sala</th><th>Capacidad</th><th>Equipamiento</th></tr>
                <?php foreach ($salas as $sala) { ?>
                    <tr>
                        <td><?= esc($sala['nombre']) ?></td>
                        <td><?= esc($sala['capacidad']) ?> plazas</td>
                        <td><?= $sala['equipamiento'] ? esc(implode(', ', $sala['equipamiento'])) : '—' ?></td>
                    </tr>
                <?php } ?>
            </table>

        <?php } elseif ($errores) { ?>
            <?php foreach ($errores as $e) { ?><p>Error: <?= esc($e) ?></p><?php } ?>

        <?php } elseif (!$resultados) { ?>
            <p>Ninguna sala cumple los criterios indicados.</p>

        <?php } else { ?>
            <p>Resultados para <?= fmt_fecha($fecha) ?>, <?= esc($hora) ?> (<?= (int)$duracion ?> h)</p>
            <table>
                <tr><th>Sala</th><th>Capacidad</th><th>Equipamiento</th><th>Estado</th><th>Acción</th></tr>
                <?php foreach ($resultados as $sala) { ?>
                    <tr>
                        <td><?= esc($sala['nombre']) ?></td>
                        <td><?= esc($sala['capacidad']) ?> plazas</td>
                        <td><?= $sala['equipamiento'] ? esc(implode(', ', $sala['equipamiento'])) : '—' ?></td>
                        <td><?= $sala['libre'] ? 'Disponible' : 'No disponible' ?></td>
                        <td>
                            <?php if ($sala['libre']) {
                                $url = 'reservar.php?' . http_build_query([
                                    'sala' => $sala['id'], 'fecha' => $fecha,
                                    'hora' => $hora, 'duracion' => $duracion,
                                ]); ?>
                                <a href="<?= esc($url) ?>"><button type="button">Reservar</button></a>
                            <?php } else { ?>
                                No disponible
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>

        <a href="inicio.php"><button type="button">Volver al inicio</button></a>
    </main>
<?php pie();
