<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controller\controladorArena;
use App\View\VistaArena;

$vista = new VistaArena();
$controlador = new controladorArena($vista);
$controlador->demostrar();