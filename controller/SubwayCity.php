<?php

require_once __DIR__ . '/../model/Fresh.php';
require_once __DIR__ . '/../model/Jake.php';
require_once __DIR__ . '/../model/Tricky.php';

class SubwayCityController
{
    public function obtenerPersonajes(): array
    {
        return [
            new Fresh(
                "Nivel 12",
                "Sudadera Urbana",
                "Impulso Sonoro",
                "Pase de Temporada",
                "Surfeo Clásico",
                "Estilo Fresh",
                "Onda Estelar"
            ),
            new Jake(
                "Nivel 15",
                "Chaqueta Clásica",
                "Atraer Monedas",
                "Desbloqueo Inicial",
                "Imán de Alta Potencia",
                "Patineta Turbo",
                "Listo para Correr"
            ),
            new Tricky(
                "Nivel 18",
                "Gorro de Invierno",
                "Salto Acrobático",
                "Recompensa de Evento",
                "Acrobacia Callejera",
                "Chicle Propulsor",
                "Botín Dorado"
            ),
        ];
    }

    public function mostrarVista(): void
    {
        $personajes = $this->obtenerPersonajes();
        require_once __DIR__ . '/../view/vistaSubwayCity.php';
    }
}