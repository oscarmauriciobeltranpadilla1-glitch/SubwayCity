<?php

namespace Model;

abstract class SubwayCity
{
    private string $nivel;
    private string $atuendo;
    private string $poderes;
    private string $obtencion;

    public function __construct(string $nivel, string $atuendo, string $poderes, string $obtencion)
    {
        $this->nivel = $nivel;
        $this->atuendo = $atuendo;
        $this->poderes = $poderes;
        $this->obtencion = $obtencion;
    }

    public function getNivel(): string
    {
        return $this->nivel;
    }

    public function setNivel(string $nivel): void
    {
        $this->nivel = $nivel;
    }

    public function getAtuendo(): string
    {
        return $this->atuendo;
    }

    public function setAtuendo(string $atuendo): void
    {
        $this->atuendo = $atuendo;
    }

    public function getPoderes(): string
    {
        return $this->poderes;
    }

    public function setPoderes(string $poderes): void
    {
        $this->poderes = $poderes;
    }

    public function getObtencion(): string
    {
        return $this->obtencion;
    }

    public function setObtencion(string $obtencion): void
    {
        $this->obtencion = $obtencion;
    }

    abstract public function atacar(): string;

    public function mostrarInfo(): string
    {
        return "Nivel: {$this->nivel} | Atuendo: {$this->atuendo} | Poderes: {$this->poderes} | Obtención: {$this->obtencion}";
    }
}