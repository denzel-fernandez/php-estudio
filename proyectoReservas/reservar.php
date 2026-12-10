<?php
session_start();

$salas = catalogo_salas();
$errores = [];
$datos = ['sala' => '', 'fecha' => '', 'hora' => '', 'duracion' => '1', 'motivo' => ''];

$origen = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;
foreach ($datos as $campo => $vacio) {
    if (isset($origen[$campo]) && is_string($origen[$campo])) {
        $datos[$campo] = $origen[$campo];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') !== 'reservar') {
        $errores[] = 'Acción desconocida.';
    } else {
        if (!isset($salas[$datos['sala']])) {
            $errores[] = 'La sala seleccionada no existe.';
        }
        $errores = array_merge($errores, validar_franja($datos['fecha'], $datos['hora'], $datos['duracion']));

        $motivo = trim($datos['motivo']);
        if ($motivo === '') {
            $errores[] = 'El motivo es obligatorio.';
        } elseif (mb_strlen($motivo) > MAX_MOTIVO) {
            $errores[] = 'El motivo no puede superar los ' . MAX_MOTIVO . ' caracteres.';
        }

        if (!$errores && hay_solape($_SESSION['reservas'], $datos['sala'], $datos['fecha'], $datos['hora'], (int)$datos['duracion'])) {
            $errores[] = 'La sala ya está reservada en ese horario.';
        }

        if (!$errores) {
            $n = $_SESSION['siguiente_id'] ?? (count($_SESSION['reservas']) + 1);
            $_SESSION['siguiente_id'] = $n + 1;
            $reserva = [
                'id'          => 'r' . $n,
                'usuario'     => $_SESSION['usuario'],   // nunca de un campo oculto
                'sala_id'     => $datos['sala'],
                'fecha'       => $datos['fecha'],
                'hora_inicio' => $datos['hora'],
                'duracion'    => (int)$datos['duracion'],
                'motivo'      => $motivo,
                'estado'      => 'activa',
            ];
            $_SESSION['reservas'][] = $reserva;
            poner_mensaje('Reserva creada: ' . $salas[$reserva['sala_id']]['nombre'] . ', '
                . fmt_fecha($reserva['fecha']) . ', ' . fmt_horario($reserva));
            header('Location: mis_reservas.php');
            exit();
        }
    }
}

cabecera('Crear reserva');
?>
    <main>
        <h3>Nueva reserva</h3>

        <?php foreach ($errores as $e) { ?>
            <p>Error: <?= esc($e) ?></p>
        <?php } ?>

        <section id="formulario-busqueda">
            <form method="post" action="reservar.php" id="buscador">
                <label for="sala">Sala:</label>
                <select name="sala" id="sala">
                    <option value="">— Elige una sala —</option>
                    <?php foreach ($salas as $id => $sala) { ?>
                        <option value="<?= esc($id) ?>" <?= $id === $datos['sala'] ? 'selected' : '' ?>>
                            <?= esc($sala['nombre']) ?> (<?= esc($sala['capacidad']) ?> plazas)
                        </option>
                    <?php } ?>
                </select>

                <label for="fecha">Fecha:</label>
                <input type="date" name="fecha" id="fecha" value="<?= esc($datos['fecha']) ?>">

                <label for="hora">Hora de inicio:</label>
                <input type="time" name="hora" id="hora" step="3600" min="08:00" max="20:00" value="<?= esc($datos['hora']) ?>">

                <p>Duración (horas):</p>
                <?php foreach (DURACIONES as $d) { ?>
                    <label><input type="radio" name="duracion" value="<?= $d ?>" <?= (string)$d === $datos['duracion'] ? 'checked' : '' ?>><?= $d ?></label>
                <?php } ?>

                <label for="motivo">Motivo:</label>
                <input type="text" name="motivo" id="motivo" maxlength="<?= MAX_MOTIVO ?>" value="<?= esc($datos['motivo']) ?>">

                <input type="hidden" name="accion" value="reservar">
                <button type="submit" class="boton-basico">Confirmar reserva</button>
                <a href="salas.php"><button type="button">Cancelar</button></a>
            </form>
        </section>
    </main>
<?php pie();
