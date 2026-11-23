<?php

require_once __DIR__ . '/SubwayCity.php';

class Jake extends SubwayCity
{
    private string $magnetismo;
    private string $sobreRuedas;
    private string $todoListo;

    public function __construct(
        string $nivel,
        string $atuendo,
        string $poderes,
        string $obtencion,
        string $magnetismo,
        string $sobreRuedas,
        string $todoListo
    ) {
        parent::__construct($nivel, $atuendo, $poderes, $obtencion);
        $this->magnetismo = $magnetismo;
        $this->sobreRuedas = $sobreRuedas;
        $this->todoListo = $todoListo;
    }

    public function getMagnetismo(): string
    {
        return $this->magnetismo;
    }

    public function setMagnetismo(string $magnetismo): void
    {
        $this->magnetismo = $magnetismo;
    }

    public function getSobreRuedas(): string
    {
        return $this->sobreRuedas;
    }

    public function setSobreRuedas(string $sobreRuedas): void
    {
        $this->sobreRuedas = $sobreRuedas;
    }

    public function getTodoListo(): string
    {
        return $this->todoListo;
    }

    public function setTodoListo(string $todoListo): void
    {
        $this->todoListo = $todoListo;
    }

    public function atacar(): string
    {
        return "Jake usa {$this->magnetismo} y embiste {$this->sobreRuedas} ({$this->todoListo}) a toda velocidad.";
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo()
            . " | Magnetismo: {$this->magnetismo}"
            . " | Sobre Ruedas: {$this->sobreRuedas}"
            . " | Estado: {$this->todoListo}";
    }
}