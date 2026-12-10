
<?php 

session_start();
if($_SESSION["usuario"] != "profe") {
    header("Location: login.php");
    exit();
}
    $pesos = [
        'Unidad 1' => 10,
        'Unidad 2' => 20,
        'Unidad 3' => 20,
        'Unidad 4' => 30,
        'Unidad 5' => 20
    ];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pesos</title>
</head>

<body>
    <h1>Pesos de cada unidad</h1>
    <table>
        <tr>
            <th>Unidad</th>
            <th>Peso</th>
        </tr>
        <?php foreach($pesos as $clave => $valor){ ?>
        <tr>
            <td><?php echo $clave?></td>
            <td><?php echo $valor?>%</td>
        </tr>
        <?php } ?>
    </table>
    <p><a href="menu.php">Volver al menú</a></p>
</body>

</html>