<?php

namespace App\View;

use App\Model\personaje;

class VistaArena {
    /**
     * @param personaje $personaje
     */
    public function mostrarPersonaje(personaje $personaje): void {
        echo $personaje->mostrarInfo() . PHP_EOL;
        echo $personaje->atacar() . PHP_EOL;
    }

    public function mostrarSeparador(): void {
        echo str_repeat("", 60) . PHP_EOL;
    }

    /**
     * @param string $titulo
     */
    public function mostrarTitulo(string $titulo): void {
        echo "<pre>" . PHP_EOL . "{$titulo}" . PHP_EOL;
    }
}