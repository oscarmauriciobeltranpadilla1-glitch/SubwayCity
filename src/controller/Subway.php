<?php

namespace Controller;
use view\vistaSubwayCity;
use Model\SubwayCity;
use Model\Fresh;
use Model\Jake;
Use Model\Tricky;


class Subway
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

    public function demostrar(): void
    {
        $personajes = $this->obtenerPersonajes();
        $vista = new vistaSubwayCity();

        foreach ($personajes as $personaje) {
            $vista -> mostrarSubwayCity($personaje);
            $vista -> mostrarSeparador();
        }
    }
}