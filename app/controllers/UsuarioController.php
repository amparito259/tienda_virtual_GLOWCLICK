<?php

require_once __DIR__ . "/../../models/Usuario.php";

class UsuarioController {

    public function listar(){
        try {
            $modelUsuario = new Usuario();
            $usuarios = $modelUsuario->getAll();

            require_once __DIR__ . '/../../views/usuarios/index.php';
        } catch (Exception $e) {
            echo "Error en el controlador de Usuario: " . $e->getMessage();
        }
    }

    public function crear(){
        require_once __DIR__ . '/../../views/usuarios/crear.php';
    }

  public function guardar(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_persona     = filter_input(INPUT_POST, 'id_persona', FILTER_VALIDATE_INT);
            $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
            $clave          = $_POST['clave'] ?? '';
            $activo         = filter_input(INPUT_POST, 'activo', FILTER_VALIDATE_INT);

            if (empty($id_persona) || empty($nombre_usuario) || empty($clave) || $activo === false || $activo === null) {
                echo "Persona, nombre de usuario, clave y estado son obligatorios.";
                return;
            }

            // Agregando password_hash() 03/12/026 // 
            $modelUsuario = new Usuario();
            $resultado = $modelUsuario->guardar($id_persona, $nombre_usuario, $clave, $activo);

            if ($resultado) {
                header("Location: /usuario");
                exit();
            } else {
                echo "Error al guardar el usuario.";
            }
        }
    }

     //<-- Agregando el método editar 19/10/2026 -->
   public function editar(){
    $modelusuarios = new Usuario();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
        $nombre     = filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT);
        $correo     = filter_input(INPUT_POST, 'correo', FILTER_DEFAULT); // <-- Cambiado
        $contrasena = filter_input(INPUT_POST, 'contrasena', FILTER_DEFAULT); // <-- Cambiado sin tilde y FILTER_DEFAULT
        $estado     = filter_input(INPUT_POST, 'estado', FILTER_DEFAULT);     // <-- Cambiado a FILTER_DEFAULT

        if (empty($nombre)) {
            echo "El nombre del usuario es obligatorio.";
            return;
        }


        $actualizado = $modelusuarios->actualizar($id_usuario, $nombre, $correo, $contrasena, $estado);

        if ($actualizado) {
            header("Location: /usuario");
            exit();
        } else {
            echo "Error al actualizar el usuario.";
        }
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $usuario = $modelusuarios->getById($id); 
    require_once __DIR__ . '/../../views/usuarios/editar.php';
    } 


       //<-- agregando el metodo eliminar 12/11/2026 -->
     public function eliminar() {
     $id_usuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);
     echo $id_usuario;

    if ($id_usuario) {
        $modelo = new usuario();
        $resultado=$modelo->eliminar($id_usuario);
        var_dump($resultado);
       
    } else {
        echo"Ocurrio un error eliminando en usuario";
    }
    return $this->listar();
}
}