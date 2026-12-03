<?php

session_start();
require_once("config.php");
require_once ("bd.php");

$error= "";
// Ejercicio 1.a: comentario explicativo (RA1).
/*
El navegador envia una peticion solicitando index.php al servidor web.
Al ser un archivo php, apache se lo pasa al interprete de php que ejecuta en el servidor.
php entrega al servidor apache un archivo HTML puro y este envia ese html al navegador cliente. 
*/

// Ejercicio 1.c: lógica de acceso (validación, consulta preparada, sesión y redirección).

        if (isset($_POST['entrar'])) {
            $login = $_POST["login"];
            $clave = $_POST["clave"];

            if(!empty($login) && !empty($clave)){
                    $pdo= conectar();
                    $resultado = validarUsuario($pdo,$login,$clave);
                    $pdo=null;
                if ($resultado) {
                    $_SESSION['login'] =  $resultado['login'];
                    $_SESSION['nombre'] = $resultado['nombre'];
                    header("Location: jugar.php");
                    exit();
                } else {
                    $error = "Credenciales incorrectas.";
                }
              }else{
                $error= "Debe rellenar todos los campos";
              }
              
        }
            

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Tragaperras – Acceso</h1>
    <form method="post" action="index.php">
        <p><label for="login">Login:</label> <input type="text" name="login" id="login"></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave"></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
   
    <p><span style="color:red;"><?php echo $error;?></span><p>
</body>
</html>
