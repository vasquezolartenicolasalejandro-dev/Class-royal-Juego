<?php

namespace App\Controller;

use App\Model\ArqueroMagico;
use App\Model\Caballero;
use App\Model\Mago;
use App\View\VistaArena;

class controladorArena {
    private VistaArena $vista;

    public function __construct(VistaArena $vista) {
        $this->vista = $vista;
    }

    public function demostrar(): void {
        $personajes = [
            new Caballero("Oscar", 100, 25, 40, "Acero"),
            new Mago("Mauricio", 90, 35, 15, "Fuego"),
            new ArqueroMagico("Sosa", 110, 30, 20, "Arco magico de luz"),
        ];

        $this->vista->mostrarTitulo("Arena de Batalla");

        foreach ($personajes as $personaje) {
            $this->vista->mostrarSeparador();
            $this->vista->mostrarPersonaje($personaje);
        }

        $this->vista->mostrarSeparador();
    }
}