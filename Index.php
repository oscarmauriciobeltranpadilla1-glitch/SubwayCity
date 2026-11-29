<?php

use controller\Subway;
use view\vistaSubwayCity;

spl_autoload_register(function (string $class) {
    $patch = str_replace("\\","/", $class) .'.php';
    $patch = 'src/' . $patch;
    require $patch;

});

$vista = new vistaSubwayCity();
$controller = new Subway();
$controller -> demostrar();

