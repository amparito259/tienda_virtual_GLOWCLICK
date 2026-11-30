<?php

require_once __DIR__ . "/../../models/categoria.php";

class CategoriaController
{
    public $modelCategoria;

    public function listar()
    {
        try {
            $modelCategoria = new Categoria();
            $categorias = $modelCategoria->getAll();

            require_once __DIR__ . "/../../views/categorias/index.php";
        } catch (Exception $e) {
            echo "Error en el controlador de categoria: " . $e->getMessage();
        }
    }

    public function crear()
    {
        require_once __DIR__ . '/../../views/categorias/crear.php';
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';

        $modelCategoria = new Categoria();
        $resultado = $modelCategoria->guardar($nombre, $descripcion);

        if ($resultado) {
            header("Location: /categoria");
            exit();
        } else {
            echo "Error al guardar la categoría.";
        }
    }

    // <-- Agregando el método editar 22/10/2026 -->
    public function editar()
    {
        $modelCategoria = new Categoria();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_categoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
            $nombre       = filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT);
            $descripcion  = filter_input(INPUT_POST, 'descripcion', FILTER_DEFAULT);

            if (empty($nombre)) {
                echo "El nombre de la categoría es obligatorio.";
                return;
            }

            $actualizado = $modelCategoria->actualizar($id_categoria, $nombre, $descripcion);

            if ($actualizado) {
                header("Location: /categoria");
                exit();
            } else {
                echo "Error al actualizar la categoría.";
            }
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $categorias = $modelCategoria->getById($id);
        require_once __DIR__ . '/../../views/categorias/editar.php';
    }

    // <-- Agregando el método eliminar 26/10/2026 -->
    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_categoria'] ?? '';
            $modelCategoria = new Categoria();

            try {
                $modelCategoria->eliminar($id);
                header('Location: /categoria?exito=eliminado');
                exit;
            } catch (\PDOException $e) {
                // Código 23000 o 1451 para violación de llave foránea
                if ($e->getCode() == '23000') {
                    header('Location: /categoria?error=fk');
                    exit;
                } else {
                    header('Location: /categoria?error=desconocido');
                    exit;
                }
            }
        }
    }

    // 30/11/2026 - Listar categorías en formato JSON
    public function listarJson()
    {
        header("Content-Type: application/json; charset=utf-8");

        $modelCategoria = new Categoria();

        try {
            $categorias = $modelCategoria->getAll();
            echo json_encode($categorias, JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(
                ["error" => "Error al obtener las categorías"],
                JSON_UNESCAPED_UNICODE
            );
        }
    }

    // 30/11/2026 - Guardar categoría desde JSON
    public function guardarJson()
    {
        header("Content-Type: application/json; charset=utf-8");

        $json = file_get_contents("php://input");
        $datos = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($datos)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "mensaje" => "Error: el JSON enviado no es válido."
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');

        if ($nombre === '' || $descripcion === '') {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "mensaje" => "Error: los datos enviados están incompletos."
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $modelCategoria = new Categoria();
        $resultado = $modelCategoria->guardar($nombre, $descripcion);

        if ($resultado) {
            http_response_code(201);
            echo json_encode([
                "success" => true,
                "mensaje" => "Categoría registrada correctamente",
                "id_categoria" => $resultado
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "mensaje" => "Error al registrar la categoría"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}








