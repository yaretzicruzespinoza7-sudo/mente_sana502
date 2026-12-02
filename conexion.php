<?php
declare(strict_types=1);

/**
 * Establece la conexión con la base de datos usando PDO.
 * Autor: Melissa Yaretzi Cruz Espinoza
 *
 * @param string $servidor Nombre o dirección del host de MySQL.
 * @param string $usuario Usuario para conectarse a la base de datos.
 * @param string $contrasena Contraseña del usuario de la base de datos.
 * @param string $base_datos Nombre de la base de datos a utilizar.
 */

// Datos de la  base de datos 
$servidor = "localhost"; // Nombre o dirección del servidor de base de datos
$usuario = "root"; // Usuario con el que se inicia sesión en MySQL
$contrasena = ""; // Contraseña del usuario de la base de datos
$base_datos = "mente_sana"; // Nombre de la base de datos a la que nos conectamos

try {
    // Crea la conexión 
    $conexion = new PDO( // Guarda el objeto de conexión activo para hacer consultas
        "mysql:host={$servidor};dbname={$base_datos};charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $error) { // optiene el error si falla la conexión y lo  guarda 
    error_log($error->getMessage());
    http_response_code(500);
    exit("No se pudo conectar con la base de datos. Verifica que MySQL esté activo y que los datos sean correctos.");
}