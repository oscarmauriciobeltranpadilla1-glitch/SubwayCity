<?php

require_once __DIR__ . '/SubwayCity.php';

class Tricky extends SubwayCity
{
    private string $estiloClase;
    private string $chiclePrimera;
    private string $bolsasDinero;

    public function __construct(
        string $nivel,
        string $atuendo,
        string $poderes,
        string $obtencion,
        string $estiloClase,
        string $chiclePrimera,
        string $bolsasDinero
    ) {
        parent::__construct($nivel, $atuendo, $poderes, $obtencion);
        $this->estiloClase = $estiloClase;
        $this->chiclePrimera = $chiclePrimera;
        $this->bolsasDinero = $bolsasDinero;
    }

    public function getEstiloClase(): string
    {
        return $this->estiloClase;
    }

    public function setEstiloClase(string $estiloClase): void
    {
        $this->estiloClase = $estiloClase;
    }

    public function getChiclePrimera(): string
    {
        return $this->chiclePrimera;
    }

    public function setChiclePrimera(string $chiclePrimera): void
    {
        $this->chiclePrimera = $chiclePrimera;
    }

    public function getBolsasDinero(): string
    {
        return $this->bolsasDinero;
    }

    public function setBolsasDinero(string $bolsasDinero): void
    {
        $this->bolsasDinero = $bolsasDinero;
    }

    public function atacar(): string
    {
        return "Tricky despliega {$this->estiloClase}, lanza un impacto con {$this->chiclePrimera} y acumula {$this->bolsasDinero}.";
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo()
            . " | Estilo Clase: {$this->estiloClase}"
            . " | Chicle Primera: {$this->chiclePrimera}"
            . " | Bolsas Dinero: {$this->bolsasDinero}";
    }
}