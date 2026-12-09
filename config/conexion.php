<?php
// =====================================================================
// CONFIGURACIÓN GENERAL Y CONEXIÓN A LA BASE DE DATOS (PDO)
// =====================================================================

// Iniciar la sesión en todas las páginas que incluyan este archivo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zona horaria de Paraguay
date_default_timezone_set("America/Asuncion");

// Cargar credenciales (config.php no se sube al repositorio)
if (file_exists(__DIR__ . "/config.php")) {
    require_once(__DIR__ . "/config.php");
} else {
    require_once(__DIR__ . "/config.example.php");
}

// Clase encargada de realizar la conexión con la base de datos
class Conectar
{
    protected $dbh;

    // ==========================================
    // CONEXIÓN A LA BASE DE DATOS
    // ==========================================
    protected function Conexion()
    {
        try {
            $this->dbh = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS
            );

            // Configurar PDO para lanzar excepciones ante errores
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Resultados como arreglos asociativos
            $this->dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // MySQL usa la misma hora que PHP (NOW() = hora de Paraguay)
            $this->dbh->exec("SET time_zone = '" . date("P") . "'");

            return $this->dbh;
        } catch (PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            die("No se pudo conectar con la base de datos.");
        }
    }

    // ==========================================
    // CONFIGURAR NOMBRES DE CARACTERES
    // ==========================================
    public function set_names()
    {
        return $this->dbh->query("SET NAMES utf8mb4");
    }
}
