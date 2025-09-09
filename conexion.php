<?php
class Conexion {
    private $host = "localhost";
    private $dbname = "GeneradorObras";
    private $username = "root";
    private $password = "admin123";
    private $conexion;

    // Método para conectar a la base de datos
    public function conectar() {
        try {
            // Establecemos la conexión utilizando PDO
            $this->conexion = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;charset=utf8", 
                $this->username, 
                $this->password
            );
            // Configuración para manejar los errores
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conexion; // Devuelve la conexión
        } catch (PDOException $e) {
            // En caso de error, se muestra el mensaje
            die("Error en la conexión: " . $e->getMessage());
        }
    }

    // Método para obtener la conexión
    public function getConexion() {
        return $this->conexion;
    }
}

// Crear una instancia de la clase y conectar a la base de datos
$conexion = new Conexion();
$conn = $conexion->conectar(); // Guardamos la conexión en la variable $conn
?>

