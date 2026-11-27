<?php

require_once __DIR__ . '/vendor/autoload.php';

$vista = new VistaArena();
$controlador = new controladorArena($vista);
$controlador->demostrar();