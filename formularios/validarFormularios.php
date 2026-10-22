<?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (empty($_POST["name"])){
            $nameErr = "* Nombre es obligatorio";
        } else {
            $name = validarDato($_POST["name"]);
        }

        if (empty($_POST["apellido"])){
            $apellidoErr = "* El apellido es obligatorio";
        } else {
            $apellido = validarDato($_POST["apellido"]);
        }

        if (empty($_POST["telefono"])){
            $phoneErr = "* El número telefónico es obligatorio";
        } else if(strlen(validarNumero($_POST["telefono"])) !== 9){
            $phoneErr = "* Formato inválido";
        }
        else {
            $phone = validarDato($_POST["telefono"]);
            
        }

        if (empty($_POST["email"])){
            $emailErr = "* El correo es obligatorio";
        } else {
            $email = validarDato($_POST["email"]);
        }

        if (empty($_POST["contrasenya"])){
            $passErr = "* La contraseña es obligatoria";
        } else {
            $pass = validarDato($_POST["name"]);
        }

        if (empty($_POST["validacion"])){
            $validErr = "* Repita la contraseña";
        }else if(($_POST["contrasenya"]) !== ($_POST["validacion"])) {
        $validErr = "* Las contraseñas deben coincidir";
        }else {
            $valid = validarDato($_POST["name"]);
        }
    }
echo "Hola $name $apellido, tu número es el $phone, te enviaremos un correo a <b>$email</b> para terminar la verificación de tu cuenta.";
function validarDato($dato){
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}
function validarNumero ($numero){
    $numero = implode("" , explode(" " ,$numero));

    if(strlen($numero) != 9){
        return "Numero invalido";
    }
    if ((str_starts_with($numero,"6")|| str_starts_with($numero,"7")|| str_starts_with($numero,"9")) && ctype_digit($numero)){
            return $numero;
        } 
    else {
        return "numero invalido";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index formularios</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">

        <input type="text" name="name" id="nombre" placeholder="Nombre">
        <span class="error"><?php echo $nameErr;?> </span><br><br>
        <input type="text" name="apellido" id="apellido" placeholder="Apellidos"> 
        <span class="error"><?php echo $apellidoErr;?> </span><br><br>
        <input type="text" name="telefono" id="telefono" placeholder="Número telefónico"> 
        <span class="error"><?php echo $phoneErr;?> </span><br><br>


        <input type="email" name="email" placeholder="Correo electrónico"> 
        <span class="error"><?php echo $emailErr;?> </span><br><br>


        <input type="password" name="contrasenya" placeholder="Contraseña">
        <span class="error"><?php echo $passErr;?> </span> <br>
        <input type="password" name="validacion" placeholder="Repita la contraseña">
        <span class="error"><?php echo $validErr;?> </span><br><br>


        <input type="radio" name="genero"> Hombre
        <input type="radio" name="genero"> Mujer 
        <input type="radio" name="genero"> Prefiero no decirlo<br> <br>


        <input type="checkbox" name="destrezas" id=""> PHP
        <input type="checkbox" name="destrezas" id=""> CSS
        <input type="checkbox" name="destrezas" id=""> JS
        <input type="checkbox" name="destrezas" id=""> SQL <br><br>


        <button type="submit">Registarse</button>
    </form>
</body>
</html>


<style>
    .error{
        color:red;
    }
</style>