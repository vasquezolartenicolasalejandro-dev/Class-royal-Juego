<?php

namespace App\Model;

class Mago extends personaje {

    private string $poderMagico;


    public function __construct(string $nombre, int $puntosDeVida, int $Ataque, int $defensa, string $poderMagico) {
        parent::__construct($nombre, $puntosDeVida, $Ataque, $defensa);
        $this->poderMagico = $poderMagico;
    }

    public function getPoderMagico(): string {
        return $this->poderMagico;
    }


    public function setPoderMagico(string $poderMagico): void {
        $this->poderMagico = $poderMagico;
    }

    public function mostrarInfo(): string {
        return "Nombre: {$this->getNombre()} | Vida: {$this->getpuntosDeVida()}
         | Ataque: {$this->getAtaque()} | Defensa: {$this->getdefensa()} 
         | Poder mágico: {$this->poderMagico}";
    }

    public function atacar(): string {
        return "{$this->getNombre()} lanza hechizo de {$this->poderMagico} con
         {$this->getAtaque()} de ataque.";
    }
}