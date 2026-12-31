<?php

namespace tagcode\Sdk\Addendas;

use tagcode\Sdk\Addendas\Internal\Check;
use tagcode\Sdk\Addendas\Internal\Json;
use tagcode\Sdk\Addendas\Internal\Raw;

/** Addenda de un receptor con sus datos. Cada receptor tiene su clase en Receptores, por ejemplo Oxxo; Generica sirve para cualquiera. */
abstract class Addenda
{
    /** Nombre de la addenda en la API, por ejemplo OXXO. */
    protected string $Name = '';

    private array $Fields = [];
    private array $Items = [];
    private bool $Filled = false;

    // Llamar otra vez a AddAddenda empieza de nuevo: un comprobante lleva una addenda de cada receptor.
    protected function Start(?AddendaConcepts $Concepts): void
    {
        $this->Fields = [];
        // Se copian aquí: los que agregues después no se incluyen.
        $this->Items = $Concepts === null ? [] : $Concepts->Build();
        $this->Filled = true;
    }

    // Lo que no se indica no se envía: la API lo toma del CFDI o avisa si hace falta.
    protected function Set(string $Name, mixed $Value): void
    {
        $Value = self::Convert($Value);
        if ($Value !== null) $this->Fields[$Name] = $Value;
    }

    /** @internal */
    public static function Convert(mixed $Value): mixed
    {
        if ($Value === null || $Value instanceof Raw || is_int($Value)) return $Value;
        if (is_string($Value)) return Check::Optional($Value);
        if (is_bool($Value)) return $Value ? 'SI' : 'NO';
        if (is_float($Value)) return Check::Number($Value, 'Un dato');
        if ($Value instanceof \DateTimeInterface) return $Value->format('Y-m-d');
        throw AddendaException::Invalid('Un dato debe ser texto, número, fecha, o verdadero o falso.');
    }

    /** @internal */
    public function Build(): array
    {
        if (!$this->Filled) throw AddendaException::Invalid('La addenda está vacía: llena sus datos con AddAddenda.');
        $Data = $this->Fields;
        if ($this->Items !== []) $Data['Conceptos'] = $this->Items;
        return ['Name' => $this->Name, 'Data' => $Data === [] ? new \stdClass() : $Data];
    }

    /**
     * El bloque Addenda en JSON, para agregarla al timbrar: StampOptions::AddAddenda($Addenda->ToJson()) de tagcode/sdk-connect, o POST 4.0/stamps.
     *
     * @throws AddendaException Falta llamar a AddAddenda.
     */
    public function ToJson(): string
    {
        return Json::Write($this->Build());
    }
}
