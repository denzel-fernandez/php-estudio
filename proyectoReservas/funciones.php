<?php
// ===== Configuración (un único lugar) =====
date_default_timezone_set('Europe/Madrid');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const HORA_APERTURA = 8;
const HORA_CIERRE   = 21;
const DIAS_MAXIMOS  = 30;
const MAX_MOTIVO    = 100;
const DURACIONES    = [1, 2, 3];

// ===== Datos fijos =====
function usuarios() {
    return [
        'ana'  => ['nombre' => 'Ana',  'password' => '1234'],
        'luis' => ['nombre' => 'Luis', 'password' => 'abcd'],
    ];
}

function catalogo_salas() {
    return [
        'norte'   => ['nombre' => 'Sala Norte',       'capacidad' => 8,  'equipamiento' => ['proyector', 'pizarra']],
        'estudio' => ['nombre' => 'Sala de estudio',  'capacidad' => 4,  'equipamiento' => ['pizarra']],
        'aula2'   => ['nombre' => 'Aula 2',           'capacidad' => 20, 'equipamiento' => ['proyector']],
        'taller'  => ['nombre' => 'Sala taller',      'capacidad' => 12, 'equipamiento' => ['pizarra', 'enchufes en mesa', 'impresora']],
        'silencio'=> ['nombre' => 'Sala de silencio', 'capacidad' => 2,  'equipamiento' => []],
    ];
}

// ===== Utilidades =====
function esc($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function requerir_sesion() {
    if (empty($_SESSION['usuario'])) {
        header('Location: login.php');
        exit();
    }
    if (!isset($_SESSION['reservas']) || !is_array($_SESSION['reservas'])) {
        $_SESSION['reservas'] = [];
    }
}

function nombre_usuario() {
    $u = usuarios();
    return $u[$_SESSION['usuario']]['nombre'] ?? $_SESSION['usuario'];
}

function poner_mensaje($texto, $tipo = 'ok') {
    $_SESSION['mensaje'] = ['texto' => $texto, 'tipo' => $tipo];
}

function tomar_mensaje() {
    $m = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $m;
}

// ===== Reservas =====
function inicio_ts($r) { return strtotime($r['fecha'] . ' ' . $r['hora_inicio']); }
function fin_ts($r)    { return inicio_ts($r) + $r['duracion'] * 3600; }

function fmt_fecha($f) { return date('d/m/Y', strtotime($f)); }
function fmt_horario($r) { return date('H:i', inicio_ts($r)) . '–' . date('H:i', fin_ts($r)); }

function estado_reserva($r) {
    if ($r['estado'] === 'cancelada') return 'cancelada';
    if (fin_ts($r) < time())          return 'finalizada';
    return 'activa';
}

function reservas_usuario($usuario) {
    $propias = [];
    foreach ($_SESSION['reservas'] as $r) {
        if ($r['usuario'] === $usuario) {
            $propias[] = $r;
        }
    }
    usort($propias, function ($a, $b) { return inicio_ts($a) <=> inicio_ts($b); });
    return $propias;
}

function proxima_reserva($usuario) {
    foreach (reservas_usuario($usuario) as $r) { // ya ordenadas
        if (estado_reserva($r) === 'activa') {
            return $r;
        }
    }
    return null;
}

// Valida fecha, hora y duración. Devuelve array de errores (vacío si todo OK).
function validar_franja($fecha, $hora, $duracion) {
    $errores = [];

    $d = DateTime::createFromFormat('Y-m-d', (string)$fecha);
    $fecha_ok = $d && $d->format('Y-m-d') === $fecha;
    if (!$fecha_ok) {
        $errores[] = 'La fecha no es válida (formato AAAA-MM-DD).';
    }

    $hora_ok = preg_match('/^(\d{2}):00$/', (string)$hora, $m)
        && (int)$m[1] >= HORA_APERTURA && (int)$m[1] <= HORA_CIERRE - 1;
    if (!$hora_ok) {
        $errores[] = 'La hora de inicio debe ser en punto, entre las 08:00 y las 20:00.';
    }

    $dur = filter_var($duracion, FILTER_VALIDATE_INT);
    $dur_ok = $dur !== false && in_array($dur, DURACIONES, true);
    if (!$dur_ok) {
        $errores[] = 'La duración debe ser de ' . implode(', ', DURACIONES) . ' horas.';
    }

    if ($fecha_ok && $hora_ok && $dur_ok) {
        $inicio = strtotime("$fecha $hora");
        if ((int)$m[1] + $dur > HORA_CIERRE) {
            $errores[] = 'La reserva debe terminar como máximo a las ' . HORA_CIERRE . ':00.';
        }
        if ($inicio <= time()) {
            $errores[] = 'La fecha y hora deben ser posteriores al momento actual.';
        }
        if ($fecha > date('Y-m-d', strtotime('+' . DIAS_MAXIMOS . ' days'))) {
            $errores[] = 'Solo se puede reservar con un máximo de ' . DIAS_MAXIMOS . ' días de antelación.';
        }
    }
    return $errores;
}

// true si la sala ya tiene una reserva ACTIVA que se solapa con la franja
function hay_solape($reservas, $sala_id, $fecha, $hora, $duracion) {
    $ini = strtotime("$fecha $hora");
    $fin = $ini + (int)$duracion * 3600;
    foreach ($reservas as $r) {
        if ($r['estado'] === 'activa' && $r['sala_id'] === $sala_id) {
            if ($ini < fin_ts($r) && $fin > inicio_ts($r)) {
                return true;
            }
        }
    }
    return false;
}

function crear_reservas_ejemplo() {
    $_SESSION['reservas'] = [
        ['id' => 'r1', 'usuario' => $_SESSION['usuario'], 'sala_id' => 'norte',
         'fecha' => date('Y-m-d', strtotime('-7 days')), 'hora_inicio' => '10:00',
         'duracion' => 1, 'motivo' => 'Reunión (ejemplo pasado)', 'estado' => 'activa'],
        ['id' => 'r2', 'usuario' => $_SESSION['usuario'], 'sala_id' => 'estudio',
         'fecha' => date('Y-m-d', strtotime('+2 days')), 'hora_inicio' => '17:00',
         'duracion' => 2, 'motivo' => 'Repaso (ejemplo)', 'estado' => 'activa'],
    ];
    $_SESSION['siguiente_id'] = 3;
}

// ===== Plantilla =====
function cabecera($titulo, $interno = true) {
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title><?= esc($titulo) ?> · AulaReservas</title>
</head>
<body>
<?php if ($interno) { ?>
    <header>
        <nav>
            <h3>AulaReservas</h3>
            <span>
                <a href="inicio.php">Inicio</a> |
                <a href="salas.php">Salas disponibles</a> |
                <a href="mis_reservas.php">Mis reservas</a>
            </span>
            <span>Sesión: <?= esc($_SESSION['usuario']) ?> · <a href="logout.php">Cerrar sesión</a></span>
        </nav>
    </header>
<?php }
}

function pie() {
    echo "</body>\n</html>";
}
