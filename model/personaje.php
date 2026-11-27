<?php

namespace App\Model;

class personaje {
    private string $nombre;
    private int $puntosDeVida;
    private int $Ataque;
    private int $defensa;

    public function __construct(string $nombre, int $puntosDeVida, int $Ataque, int $defensa) {
        $this->nombre = $nombre;
        $this->puntosDeVida = $puntosDeVida;
        $this->Ataque = $Ataque;
        $this->defensa = $defensa;
    
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getpuntosDeVida(): int {
        return $this->puntosDeVida;
    }

    public function getAtaque(): int {
        return $this->Ataque;
    }
    
    public function getdefensa(): int {
        return $this->defensa;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    } 

    public function setpuntosDeVida(int $puntosDeVida): void {
        $this->puntosDeVida = $puntosDeVida;
    }

    public function setAtaque(int $Ataque): void {
        $this->Ataque = $Ataque;
    }

    public function setdefensa(int $defensa): void {
        $this->defensa = $defensa;
    }

    public function mostrarInfo(): string {
        return "Nombre: {$this->nombre} ! Vida:
         {$this->puntosDeVida} ! Ataque: {$this->Ataque} ! Defensa: {$this->defensa}";
    }

    public function atacar(): string{
    return "{$this->nombre} hace un ataque con {$this->Ataque} de daño.";
}
}