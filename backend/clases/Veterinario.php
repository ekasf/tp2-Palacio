<?php
require_once __DIR__ . '/Persona.php';

class Veterinario extends Persona
{
    private int $veterinario_id;
    private string $matricula;
    private string $especialidad;

    public function __construct(int $veterinario_id, string $nombre, string $apellido, string $email,
                                string $matricula, string $especialidad)
    {
        parent::__construct($nombre, $apellido, $email);
        $this->veterinario_id = $veterinario_id;
        $this->setMatricula($matricula);
        $this->setEspecialidad($especialidad);
    }

    public function getVeterinario_id(): int { return $this->veterinario_id; }
    public function getMatricula(): string { return $this->matricula; }
    public function getEspecialidad(): string { return $this->especialidad; }

    public function setVeterinario_id(int $veterinario_id): void { $this->veterinario_id = $veterinario_id; }

    public function setMatricula(string $matricula): void
    {
        if (trim($matricula) === '') {
            throw new Exception('La matrícula no puede estar vacía.');
        }
        $this->matricula = trim($matricula);
    }

    public function setEspecialidad(string $especialidad): void
    {
        if (trim($especialidad) === '') {
            throw new Exception('La especialidad no puede estar vacía.');
        }
        $this->especialidad = trim($especialidad);
    }

    public function calcularCostoConsulta(string $especie): float
    {
        $costos = [
            'perro'   => 8000,
            'gato'    => 7000,
            'ave'     => 6000,
            'exotico' => 12000,
        ];

        $especie = strtolower(trim($especie));

        if (!array_key_exists($especie, $costos)) {
            throw new Exception("Especie no válida: '{$especie}'. Debe ser perro, gato, ave o exotico.");
        }

        return (float) $costos[$especie];
    }

    public function describir(): string
    {
        return "Veterinario #{$this->veterinario_id}: {$this->nombre} {$this->apellido} — Matrícula {$this->matricula} — {$this->especialidad}";
    }
}
?>