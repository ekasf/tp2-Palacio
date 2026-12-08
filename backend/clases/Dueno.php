<?php
require_once __DIR__ . '/Persona.php';

class Dueno extends Persona
{
    private int $dueno_id;
    private string $telefono;
    private string $direccion;

    public function __construct(int $dueno_id, string $nombre, string $apellido, string $email,
                                string $telefono, string $direccion)
    {
        parent::__construct($nombre, $apellido, $email);
        $this->dueno_id = $dueno_id;
        $this->setTelefono($telefono);
        $this->setDireccion($direccion);
    }

    public function getDueno_id(): int { return $this->dueno_id; }
    public function getTelefono(): string { return $this->telefono; }
    public function getDireccion(): string { return $this->direccion; }

    public function setDueno_id(int $dueno_id): void { $this->dueno_id = $dueno_id; }

    public function setTelefono(string $telefono): void
    {
        if (!preg_match('/^[0-9]+$/', $telefono)) {
            throw new Exception('El teléfono solo puede contener números.');
        }
        $this->telefono = $telefono;
    }

    public function setDireccion(string $direccion): void
    {
        if (trim($direccion) === '') {
            throw new Exception('La dirección no puede estar vacía.');
        }
        $this->direccion = trim($direccion);
    }

    public function describir(): string
    {
        return "Dueño #{$this->dueno_id}: {$this->nombre} {$this->apellido} — Tel: {$this->telefono} — {$this->email}";
    }
}
?>