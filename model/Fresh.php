<?php

require_once __DIR__ . '/SubwayCity.php';

class Fresh extends SubwayCity
{
    private string $surfistaCostumbre;
    private string $surfistaPrimera;
    private string $poderEstelar;

    public function __construct(
        string $nivel,
        string $atuendo,
        string $poderes,
        string $obtencion,
        string $surfistaCostumbre,
        string $surfistaPrimera,
        string $poderEstelar
    ) {
        parent::__construct($nivel, $atuendo, $poderes, $obtencion);
        $this->surfistaCostumbre = $surfistaCostumbre;
        $this->surfistaPrimera = $surfistaPrimera;
        $this->poderEstelar = $poderEstelar;
    }

    public function getSurfistaCostumbre(): string
    {
        return $this->surfistaCostumbre;
    }

    public function setSurfistaCostumbre(string $surfistaCostumbre): void
    {
        $this->surfistaCostumbre = $surfistaCostumbre;
    }

    public function getSurfistaPrimera(): string
    {
        return $this->surfistaPrimera;
    }

    public function setSurfistaPrimera(string $surfistaPrimera): void
    {
        $this->surfistaPrimera = $surfistaPrimera;
    }

    public function getPoderEstelar(): string
    {
        return $this->poderEstelar;
    }

    public function setPoderEstelar(string $poderEstelar): void
    {
        $this->poderEstelar = $poderEstelar;
    }

    public function atacar(): string
    {
        return "Fresh activa {$this->poderEstelar} con estilo {$this->surfistaPrimera} y desata una onda rítmica.";
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo()
            . " | Surfista Costumbre: {$this->surfistaCostumbre}"
            . " | Surfista Primera: {$this->surfistaPrimera}"
            . " | Poder Estelar: {$this->poderEstelar}";
    }
}