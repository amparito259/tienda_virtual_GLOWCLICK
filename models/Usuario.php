<?php
require_once __DIR__ . "/../config/Database.php";

class Usuario {
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->connect();
    }

   public function getAll()
    {
        try {
            $sql = "SELECT id_usuario, id_persona, nombre_usuario, password_hash, activo, creado_en FROM usuarios";
            $consulta = $this->connection->query($sql);
            return $consulta->fetchAll();
        } catch (PDOException $e) {
            echo "Error mostrando usuarios: " . $e->getMessage();
            return [];
        }
    }

  public function guardar($id_persona, $nombre_usuario, $clave, $activo)
    {
        try {
            $sql = "INSERT INTO usuarios (id_persona, nombre_usuario, password_hash, activo) 
                    VALUES (:id_persona, :nombre_usuario, :password_hash, :activo)";

            $consulta = $this->connection->prepare($sql);

            // Agregando password_hash() 03/12/026 // 
            $consulta->execute([
                ":id_persona"     => $id_persona,
                ":nombre_usuario" => $nombre_usuario,
                ":password_hash"  => password_hash($clave, PASSWORD_BCRYPT),
                ":activo"         => $activo
            ]);

            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            echo "Error guardando usuario: " . $e->getMessage();
            return false;
        }
    }

    public function getById($idUsuario)
    {
        try {
            $sql = "SELECT * FROM usuario WHERE id_usuario = :idUsuario";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
            $consulta->execute();

            return $consulta->fetch();
        } catch (PDOException $e) {
            error_log("Error en getById de Usuario: " . $e->getMessage());
            return false;
        }
    }

    //<-- Agregando el método actualizar 22/10/2026 -->
    public function actualizar($id_usuario, $nombre, $correo, $contrasena, $estado){
      try {
            $sql = "UPDATE usuario
                    SET nombre=:nombre, 
                        correo=:correo, 
                        contrasena=:contrasena, 
                        estado=:estado 
                    WHERE id_usuario=:id_usuario";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_usuario", $id_usuario);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":correo", $correo);
           $consulta->bindParam(":contrasena", $contrasena);
            $consulta->bindParam(":estado", $estado);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error actualizar usuario: " . $e->getMessage();
            return false;
        }
     
    }


     //<-- agregamos el metodo eliminar 12/11/2026 -->
    public function eliminar($usuario) {
    try {
        $sql = "DELETE FROM usuario
         WHERE id_usuario = :id_usuario";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id_usuario", $usuario);
        
        return $consulta->execute();
    } catch (PDOException $e) {
        return "Error al eliminar: " . $e->getMessage();
    }
}
}