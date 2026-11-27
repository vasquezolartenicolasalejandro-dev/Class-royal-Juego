<?php

namespace App\Model;

class ArqueroMagico extends personaje {
    private string $arco;

    public function __construct(string $nombre, int $puntosDeVida, int $Ataque, int $defensa, string $arco) {
        parent::__construct($nombre, $puntosDeVida, $Ataque, $defensa);
        $this->arco = $arco;
    }


    public function getArco(): string {
        return $this->arco;
    }


    public function setArco(string $arco): void {
        $this->arco = $arco;
    }


    public function mostrarInfo(): string {
        return "Nombre: {$this->getNombre()} | Vida: {$this->getpuntosDeVida()} 
        | Ataque: {$this->getAtaque()} | Defensa: {$this->getdefensa()} | Arco: 
        {$this->arco}";
    }


    public function atacar(): string {
        return "{$this->getNombre()} dispara una flecha mágica con su {$this->arco} 
        ({$this->getAtaque()} de ataque).";
    }
}