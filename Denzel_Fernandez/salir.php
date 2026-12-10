<?php 

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        if(strtolower($_POST["resp"]) === "s"){
            header("Location: despedida.php");
            exit();
        }
        header("Location: menu.php");
    }

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Salir</title>
</head>

<body>
    <h1>¿Seguro que quieres salir?</h1>
    <form action="salir.php" method="post">
        <label for="resp">Responde s o n</label><input id="resp" name="resp" maxlength="1" required>
        <button type="submit">Confirmar</button>
    </form>
</body>

</html>