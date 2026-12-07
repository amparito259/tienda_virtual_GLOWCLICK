<?php
require_once __DIR__ . "/../config/Database.php";

class Producto {
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->connect();
    }

    public function getAll()
    {
        try {
            $sql = "SELECT id_producto, nombre, precio, stock, id_categoria, id_proveedor FROM producto";
            $consulta = $this->connection->query($sql);
            return $consulta->fetchAll();
        } catch (PDOException $e) {
            echo "Error mostrando productos: " . $e->getMessage();
            return [];
        }
    }

    public function guardar($nombre, $precio, $stock, $id_categoria, $id_proveedor)
    {
        try {
            $sql = "INSERT INTO producto (nombre, precio, stock, id_categoria, id_proveedor) 
                    VALUES (:nombre, :precio, :stock, :id_categoria, :id_proveedor)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":precio", $precio);
            $consulta->bindParam(":stock", $stock);
            $consulta->bindParam(":id_categoria", $id_categoria);
            $consulta->bindParam(":id_proveedor", $id_proveedor);
            $consulta->execute();

            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            echo "Error guardando producto: " . $e->getMessage();
            return false;
        }
    }

    public function getById($idProducto)
    {
        try {
            $sql = "SELECT * FROM producto WHERE id_producto = :idProducto";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":idProducto", $idProducto, PDO::PARAM_INT);
            $consulta->execute();

            return $consulta->fetch();
        } catch (PDOException $e) {
            error_log("Error en getById de Producto: " . $e->getMessage());
            return false;
        }
    }
//<-- Agregando el método actualizar 19/10/2026 -->
    public function actualizar($id_producto,$nombre, $precio, $stock, $id_categoria, $id_proveedor){
      try {
            $sql = "UPDATE producto 
                    SET nombre=:nombre, 
                        precio=:precio, 
                        stock=:stock, 
                        id_categoria=:id_categoria, 
                        id_proveedor=:id_proveedor
                    WHERE id_producto=:id_producto";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_producto", $id_producto);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":precio", $precio);
            $consulta->bindParam(":stock", $stock);
            $consulta->bindParam(":id_categoria", $id_categoria);
            $consulta->bindParam(":id_proveedor", $id_proveedor);
            
            return $consulta->execute();;
        } catch (PDOException $e) {
            echo "Error actualizar producto: " . $e->getMessage();
            return false;
        }
     
    }


    //<-- agregamos el metodo eliminar 12/11/2026 -->
    public function eliminar($producto) {
    try {
        $sql = "DELETE FROM producto
         WHERE id_producto = :id_producto";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id_producto", $producto);
        
        return $consulta->execute();
    } catch (PDOException $e) {
        return "Error al eliminar: " . $e->getMessage();
    }
}

// 26/11/2026//
public function listarjson(){
    $sql ="SELET * FROM producto";
    return json_decode($sql);
}


}


































// class Animal
// {
//     private string $nombre;
//     private string $especie;
//     private string $raza;
//     private int $edad;
//     private string $color;

//     public function __construct(string $nombre, string $especie, string $raza, int $edad, string $color)
//     {
//         $this->nombre = $nombre;
//         $this->especie = $especie;
//         $this->raza = $raza;
//         $this->edad = $edad;
//         $this->color = $color;
//     }

//     public function mostrar(): string
//     {
//         return "{$this->nombre} | Especie: {$this->especie} | Raza: {$this->raza} | Edad: {$this->edad} años | Color: {$this->color}";
//     }
// }