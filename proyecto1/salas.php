<?php 
session_start();
date_default_timezone_set('Europe/Madrid');
if(!isset($_SESSION['reservas'])){
    $_SESSION["reservas"] = [];
}
$reservas = $_SESSION['reservas'];

if (!isset($_SESSION["salas"])){
    $_SESSION["salas"] = [
        'norte' => [
        'nombre' => 'Sala Norte',
        'capacidad' => 8,
        'equipamiento' => ['proyector', 'pizarra'],
        ],
        'estudio' => [
        'nombre' => 'Sala de estudio',
        'capacidad' => 4,
        'equipamiento' => ['pizarra'],
        ],
        'aula2' => [
        'nombre' => 'Aula 2',
        'capacidad' => 20,
        'equipamiento' => ['proyector'],
        ],
        'taller' => [
        'nombre' => 'Sala taller',
        'capacidad' => 12,
        'equipamiento' => ['pizarra', 'enchufes en mesa', 'impresora'],
        ],
        'silencio' => [
        'nombre' => 'Sala de silencio',
        'capacidad' => 2,
        'equipamiento' => [],
        ],
    ];
}

$buscado = [
    'estado' => false,
];


$salas = $_SESSION["salas"];

if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["accion"])){
    $limpio = true;
    if(!($_GET["hora"] + $_GET["duracion"]*100 > 2100)){
        foreach ($reservas as $reserva) {
            if($reserva["sala_id"] == $_GET["sala_id"]){
                if($reserva["dia"] == $_GET["dia"]){
                    $horamax = $reserva["hora"] + $reserva["duracion"]*100;
                    if($reserva["hora"] < $_GET["hora"] && $horamax > $_GET["hora"]){
                        $limpio = false;
                        break;
                    }
                }
            }
        }
        $buscado['capacidad']= $_GET['capacidad'];
        $buscado['estado'] = true;
        $buscado["hora_inicio"] = $_GET["hora"];
        $buscado["hora_fin"] = $_GET["hora"] + $_GET["duracion"]*100;
        $buscado["fecha"] = $_GET["fecha"];
        
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva de salas</title>
</head>
<body>
    <header>
        <nav id="navegador">
            <h3>AulaReservas</h3>
            <h3 class="margen">Sesión: <?php echo $_SESSION["usuario"]?>  <a href="login.php">Cerrar sesión</a></h3>
        </nav>
    

    </header>


    <main>
        <h3>Reserva de salas</h3>
        <section id="formulario-busqueda">
            <form method="get" id="buscador">
                <label for="fecha">Fecha: </label>
                <input type="date" name="fecha" required>   

                <label for="hora">Inicio:</label>
                <select id="hora" name="hora" required>
                    <option value="" disabled selected>--:--</option>
                    <option value="800">8:00</option>
                    <option value="900">9:00</option>
                    <option value="1000">10:00</option>
                    <option value="1100">11:00</option>
                    <option value="1200">12:00</option>
                    <option value="1300">13:00</option>
                    <option value="1400">14:00</option>
                    <option value="1500">15:00</option>
                    <option value="1600">16:00</option>
                    <option value="1700">17:00</option>
                    <option value="1800">18:00</option>
                    <option value="1900">19:00</option>
                    <option value="2000">20:00</option>
                </select>

                <p>Duracion (horas): </p>
                <input type="radio" name="duracion" value="1" required>1
                <input type="radio" name="duracion" value="2">2 
                <input type="radio" name="duracion" value="3">3<br>
                <p>Capacidad mínima: </p>
                <input type="number" name="capacidad" min="1" required>
                <input type="hidden" name="accion" value="search">
                <button type="submit" class="boton-basico">Buscar</button>
            </form>
        </section>
        <?php
        if($buscado["estado"] == true){?>
        <table>
            <tr>
                <th>Sala</th>
                <th>Capacidad</th>
                <th>Equipamiento</th>
                <th>Accion</th>
            </tr>
            <?php 
            foreach ($salas as $sala) { if($sala['capacidad'] >= $buscado['capacidad']){?>
            <tr>
                <td><?php echo $sala["nombre"];?></td>
                <td><?php echo $sala["capacidad"]?></td>
                <td> <?php foreach($sala["equipamiento"] as $e){echo "| $e ";}?></td>
                <td>
                    <form method="get" action="reserva.php">
                        <input type="hidden" name="sala" value="<?php echo $sala["nombre"]?>">
                        <input type="hidden" name="usuario" value="<?php echo $_SESSION["usuario"]?>">
                        <input type="hidden" name="fecha" value="<?php echo $buscado["fecha"]?>">
                        <input type="hidden" name="hora_inicio" value="<?php echo $buscado["hora_inicio"]?>">
                        <input type="hidden" name="hora_fin" value="<?php echo $buscado["hora_fin"]?>">
                        <input type="hidden" name="accion" value="reservar">
                        <button type="submit">Reservar</button>
                    </form>
                </td>
            </tr>
            <?php }}}; $buscado = false;?>
        </table>
        
    </main>


    <footer>

    </footer>
</body>
</html>