<?php
require_once __DIR__ . '/../modelos/Medicamento.php';

class MedicamentoController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Medicamento();
    }

    public function index()
    {
        return $this->modelo->listar();
    }

    public function guardar($datos)
    {
        return $this->modelo->registrar($datos);
    }

    public function actualizar($id, $datos)
    {
        return $this->modelo->actualizar($id, $datos);
    }
}