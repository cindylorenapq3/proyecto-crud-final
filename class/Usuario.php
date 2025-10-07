<?php
// Clase que contiene todos los métodos CRUD para gestionar usuarios

require_once './config/conexion.php';

class Usuario {
    private $conexion;
    
    // Constructor que inicializa la conexión
    public function __construct() {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }
    
    // Método INSERTAR: Registra un nuevo usuario en la base de datos
    public function insertar($nombre, $apellido, $email, $telefono) {
        try {
            // Preparar la consulta SQL para prevenir inyección SQL
            $stmt = $this->conexion->prepare(
                "INSERT INTO usuarios (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)"
            );
            
            // Vincular parámetros
            $stmt->bind_param("ssss", $nombre, $apellido, $email, $telefono);
            
            // Ejecutar la consulta
            if ($stmt->execute()) {
                $stmt->close();
                return true;
            } else {
                $stmt->close();
                return false;
            }
            
        } catch (Exception $e) {
            echo "Error al insertar: " . $e->getMessage();
            return false;
        }
    }
    
    // Método LISTAR: Obtiene todos los usuarios de la base de datos
    public function listar() {
        try {
            $query = "SELECT * FROM usuarios ORDER BY id DESC";
            $resultado = $this->conexion->query($query);
            
            $usuarios = array();
            
            if ($resultado->num_rows > 0) {
                while ($fila = $resultado->fetch_assoc()) {
                    $usuarios[] = $fila;
                }
            }
            
            return $usuarios;
            
        } catch (Exception $e) {
            echo "Error al listar: " . $e->getMessage();
            return array();
        }
    }
    
    // Método para obtener un usuario específico por ID
    public function obtenerPorId($id) {
        try {
            $stmt = $this->conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            
            $resultado = $stmt->get_result();
            $usuario = $resultado->fetch_assoc();
            
            $stmt->close();
            return $usuario;
            
        } catch (Exception $e) {
            echo "Error al obtener usuario: " . $e->getMessage();
            return null;
        }
    }
    
    // Método MODIFICAR: Actualiza los datos de un usuario existente
    public function modificar($id, $nombre, $apellido, $email, $telefono) {
        try {
            $stmt = $this->conexion->prepare(
                "UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, telefono = ? WHERE id = ?"
            );
            
            $stmt->bind_param("ssssi", $nombre, $apellido, $email, $telefono, $id);
            
            if ($stmt->execute()) {
                $stmt->close();
                return true;
            } else {
                $stmt->close();
                return false;
            }
            
        } catch (Exception $e) {
            echo "Error al modificar: " . $e->getMessage();
            return false;
        }
    }
    
    // Método ELIMINAR: Elimina un usuario de la base de datos
    public function eliminar($id) {
        try {
            $stmt = $this->conexion->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $stmt->close();
                return true;
            } else {
                $stmt->close();
                return false;
            }
            
        } catch (Exception $e) {
            echo "Error al eliminar: " . $e->getMessage();
            return false;
        }
    }
    
    // Destructor para cerrar la conexión
    public function __destruct() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}
?>