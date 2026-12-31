<?php

namespace tagcode\Sdk\Addendas;

/** Datos por concepto de una addenda. Cada receptor que los pide tiene su clase, por ejemplo OxxoConcepts. */
abstract class AddendaConcepts implements \Countable
{
    protected array $Items = [];

    /** Número de conceptos agregados. */
    public function count(): int
    {
        return count($this->Items);
    }

    // Regresa el lugar del concepto nuevo en Items.
    protected function New(int $Numero): int
    {
        if ($Numero < 1) throw AddendaException::Invalid('Numero es el lugar del concepto en el CFDI, desde 1.');
        foreach ($this->Items as $Item) if ($Item['Numero'] === $Numero) throw AddendaException::Invalid("El concepto $Numero ya está agregado.");
        $this->Items[] = ['Numero' => $Numero];
        return count($this->Items) - 1;
    }

    protected function Set(int $Index, string $Name, mixed $Value): void
    {
        $Value = Addenda::Convert($Value);
        if ($Value !== null) $this->Items[$Index][$Name] = $Value;
    }

    /** @internal */
    public function Build(): array
    {
        return $this->Items;
    }
}
