<?php
namespace app\controllers;

class HomeController {

    public function index() {
        $data = [
            'titulo' => 'Caja de credito',
            'mensaje' => 'Hola desde el controlador'
        ];
        return $this->view('home', $data);
    }

    public function credito() {
        $data = [
            'mensaje' => 'Esta es la vista de credito'
        ];
        return $this->view('credito', $data);
    }

    private function view($vista, $data = []) {
        extract($data);
        $rutaVista = "../app/views/$vista.php";

        if(file_exists($rutaVista)) {
            ob_start();
            include $rutaVista;
            return ob_get_clean();
        }
        return "Vista no encontrada: $rutaVista";
    }
}
?>