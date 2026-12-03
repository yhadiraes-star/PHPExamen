<?php

/**
 * bd.php - Funciones de acceso a la base de datos TRAGAPERRAS.
 * Se facilita la función conectar(). El alumno añadirá validarUsuario(),
 * guardarPartida() y obtenerEstadisticas().
 */
require_once("config.php");

/**
 * Abre una conexión con la base de datos usando las constantes de config.php.
 *
 * @return mysqli Conexión abierta con juego de caracteres utf8mb4.
 */
function conectar(): PDO
{
    try{
        $pdo = new PDO(
            "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
            DB_USER,
            DB_PASS
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }catch(PDOException $e){
        die("Error:" . $e->getMessage());
    }
     
}

function validarUsuario($pdo,$login, $clave) {

    $sql= "SELECT * FROM jugadores WHERE login=:login AND clave=:clave";
    $stmt= $pdo->prepare($sql);
    $stmt->execute([
        ':login' => $login,
        ':clave'=> $clave
    ]);

    $pdo=null;
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
