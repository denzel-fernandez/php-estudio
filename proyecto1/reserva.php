<?php
session_start();
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $_SESSION["reservas"][] = [
        'usuario'=> $_POST["usuario"],
        "sala_id" => $_POST["sala_id"],
        "dia" => $_POST["fecha"],
        "hora" => $_POST["hora_inicio"],
        "horamax" => $_POST["hora_fin"],
        "motivo" => $_POST["motivo"]
    ];
    header("Location: inicio.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Confirmar reserva</title>
</head>
<body>
    <header>
        <nav id="navegador">
            <h3>AulaReservas</h3>
            <h3 class="margen">Sesión: <?php echo $_SESSION["usuario"]?>  <a href="login.php">Cerrar sesión</a></h3>
        </nav>
    </header>

    <main>
        <h3>Confirma tu reserva</h3>
        <section class="reserva">
            <form action="reserva.php" method="post" class="formulario-reserva">
                <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($_SESSION["usuario"])?>">
                <input type="hidden" name="sala_id" value="<?php echo htmlspecialchars($_GET["sala"])?>">
                <input type="hidden" name="fecha" value="<?php echo htmlspecialchars($_GET["fecha"])?>">
                <input type="hidden" name="hora_inicio" value="<?php echo htmlspecialchars($_GET["hora_inicio"])?>">
                <input type="hidden" name="hora_fin" value="<?php echo htmlspecialchars($_GET["hora_fin"])?>">

                <dl class="datos-reserva">
                    <div>
                        <dt>A nombre de</dt>
                        <dd><?php echo htmlspecialchars(ucwords($_SESSION["usuario"]))?></dd>
                    </div>
                    <div>
                        <dt>Sala</dt>
                        <dd><?php echo htmlspecialchars($_GET["sala"])?></dd>
                    </div>
                    <div>
                        <dt>Fecha</dt>
                        <dd><?php echo htmlspecialchars($_GET["fecha"])?></dd>
                    </div>
                    <div>
                        <dt>Hora</dt>
                        <dd><?php echo substr($_GET["hora_inicio"], 0, 2) . ":" . substr($_GET["hora_inicio"], -2)?> - <?php echo substr($_GET["hora_fin"], 0, 2) . ":" . substr($_GET["hora_fin"], -2)?></dd>
                    </div>
                </dl>

                <label for="motivo">Motivo de la reserva</label>
                <textarea id="motivo" name="motivo" rows="5" required placeholder="Describe brevemente el motivo"></textarea>
                <button type="submit">Confirmar reserva</button>
            </form>
        </section>
    </main>


    <footer>

    </footer>

</body>
</html>