  // Agregando 07/12/2026 //
  <?php
class SesionPruebaController
{
    public function mostrar()
    {
        $nombre = $_SESSION['nombre'] ?? 'Sin nombre';
        require __DIR__ . '/../views/sesion/index.php';
    }

    public function guardar()
    {
        $_SESSION['nombre'] = 'Carlos';
        header('Location: /sesion', true, 303);
        exit;
    }
// Agregando 07/12/2026 //
public function modificar()
    {
        $_SESSION['nombre'] = 'Ana';
        header('Location: /sesion', true, 303);
        exit;
    }

    public function eliminar()
    {
        if (isset($_SESSION['nombre'])) {
            unset($_SESSION['nombre']);
        }
        header('Location: /sesion', true, 303);
        exit;
    }
    }