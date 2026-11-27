<?php

namespace App\Model;

class Caballero extends personaje {
    private string $armadura;

    public function __construct(string $nombre, int $puntosDeVida, int $Ataque, int $defensa, string $armadura) {
        parent::__construct($nombre, $puntosDeVida, $Ataque, $defensa);
        $this->armadura = $armadura;
    }

    public function getArmadura(): string {
        return $this->armadura;
    }

    public function setArmadura(string $armadura): void {
        $this->armadura = $armadura;
    }

    public function mostrarInfo(): string {
        return "Nombre: {$this->getNombre()} | Vida: {$this->getpuntosDeVida()} 
        | Ataque: {$this->getAtaque()} | Defensa: {$this->getdefensa()} 
        | Armadura: {$this->armadura}";
    }

    public function atacar(): string {
        return "{$this->getNombre()} ataca con espada 
        ({$this->getAtaque()} de ataque) y se protege con su armadura de {$this->armadura}.";
    }
}