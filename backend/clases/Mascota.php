<?php
class Mascota
{
    private int $mascota_id;
    private string $nombre;
    private string $especie;
    private int $edad;
    private int $dueno_id;

    public function __construct(int $mascota_id, string $nombre, string $especie, int $edad, int $dueno_id)
    {
        $this->mascota_id = $mascota_id;
        $this->setNombre($nombre);
        $this->setEspecie($especie);
        $this->setEdad($edad);
        $this->setDueno_id($dueno_id);
    }

    public function getMascota_id(): int { return $this->mascota_id; }
    public function getNombre(): string { return $this->nombre; }
    public function getEspecie(): string { return $this->especie; }
    public function getEdad(): int { return $this->edad; }
    public function getDueno_id(): int { return $this->dueno_id; }

    public function setMascota_id(int $mascota_id): void { $this->mascota_id = $mascota_id; }

    public function setNombre(string $nombre): void
    {
        if (trim($nombre) === '') {
            throw new Exception('El nombre de la mascota no puede estar vacío.');
        }
        $this->nombre = trim($nombre);
    }

    public function setEspecie(string $especie): void
    {
        $especie = strtolower(trim($especie));
        if (!in_array($especie, ['perro', 'gato', 'ave', 'exotico'], true)) {
            throw new Exception('La especie debe ser perro, gato, ave o exotico.');
        }
        $this->especie = $especie;
    }

    public function setEdad(int $edad): void
    {
        if ($edad < 0 || $edad > 30) {
            throw new Exception('La edad debe ser un número entero entre 0 y 30.');
        }
        $this->edad = $edad;
    }

    public function setDueno_id(int $dueno_id): void
    {
        if ($dueno_id <= 0) {
            throw new Exception('El dueño es obligatorio.');
        }
        $this->dueno_id = $dueno_id;
    }

    public function describir(): string
    {
        return "Mascota #{$this->mascota_id}: {$this->nombre} ({$this->especie}, {$this->edad} años) — Dueño #{$this->dueno_id}";
    }
}
?>