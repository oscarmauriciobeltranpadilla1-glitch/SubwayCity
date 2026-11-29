<?php 

namespace view;
use Model\SubwayCity;

class vistaSubwayCity{
    /**
     * @param SubwayCity $subwayCity
    */
    public function mostrarSubwayCity(SubwayCity $subwayCity ){
        echo $subwayCity -> mostrarInfo() . "<br>";
    } 

    public function mostrarSeparador(){
    echo str_repeat('-', 60). "<br>";
    }
    /**
     *  @param string $titulo
     */
    public function mostrarTitulo($tutulo){
        echo "<br>" . "==={$tutulo} ===" . PHP_EOL;
    }

}


