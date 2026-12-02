<?php
declare(strict_types=1);

/**
 * Valida y guarda un registro emocional enviado por POST en la base de datos.
 * Autora: Melissa Yaretzi Cruz Espinoza
 *
 * @param string $_POST["token"] Token CSRF enviado desde el formulario para validar la sesión.
 * @param string $_POST["emocion"] Emoción seleccionada por el usuario.
 * @param int|string $_POST["intensidad"] Nivel de intensidad de la emoción (del 1 al 5).
 */

session_start(); // Inicia o reanuda la sesión para validar el token de seguridad
require_once __DIR__ . "/conexion.php"; // Incluye la conexión PDO a la base de datos

// Verifica que la petición venga por POST; si no, redirige al inicio
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$token = $_POST["token"] ?? ""; // Guarda el token recibido o un texto vacío si no viene

// Valida que el token exista en sesión y coincida de forma segura con el enviado
if (
    !isset($_SESSION["token"]) ||
    !is_string($_SESSION["token"]) ||
    !hash_equals($_SESSION["token"], $token)
) {
    http_response_code(403);
    exit("Solicitud no válida. Regresa a la página principal.");
}

$emocionesPermitidas = [ // Lista cerrada de emociones válidas que el sistema acepta
    "Feliz",
    "Tranquilo/a",
    "Triste",
    "Estresado/a",
    "Preocupado/a",
    "Enojado/a",
];

$emocion = $_POST["emocion"] ?? ""; // Guarda la emoción elegida o cadena vacía si no se envió
$intensidad = filter_var( // Convierte y valida que la intensidad sea un número entero
    $_POST["intensidad"] ?? null,
    FILTER_VALIDATE_INT
);

// Comprueba que la emoción elegida esté dentro de las permitidas
if (!in_array($emocion, $emocionesPermitidas, true)) {
    exit("Selecciona una emoción válida.");
}

// Comprueba que la intensidad sea un entero válido dentro del rango de 1 a 5
if ($intensidad === false || $intensidad < 1 || $intensidad > 5) {
    exit("La intensidad debe estar entre 1 y 5.");
}

try {
    // Prepara y ejecuta la inserción segura usando parámetros en la consulta SQL
    $sql = "INSERT INTO emociones (emocion, intensidad) VALUES (:emocion, :intensidad)"; // Consulta SQL para insertar el registro
    $consulta = $conexion->prepare($sql); // Prepara la sentencia SQL en PDO
    $consulta->execute([
        ":emocion" => $emocion,
        ":intensidad" => $intensidad,
    ]);

    header("Location: index.php?registro=exito#emociones");
    exit;
} catch (PDOException $error) { // Captura errores de base de datos, los registra y muestra mensaje amigable
    error_log($error->getMessage());
    http_response_code(500);
    exit("No se pudo guardar el registro. Inténtalo nuevamente.");
}