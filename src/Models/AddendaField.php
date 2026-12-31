<?php

namespace tagcode\Sdk\Addendas\Models;

use tagcode\Sdk\Addendas\Internal\Data;

/** Dato de una addenda. */
final class AddendaField
{
    /** Nombre del dato. */
    public string $Name;

    /** Qué es. */
    public string $Description;

    /** Tipo: Text, Digits (conserva los ceros a la izquierda), Integer, Decimal, Date, Email o Base64. */
    public string $Type;

    /** Es obligatorio. Si tiene $Default, no hace falta indicarlo. */
    public bool $Required;

    /** Cuándo es obligatorio según otro dato, por ejemplo TipoProveedor=01|02; null si no depende de otro. */
    public ?string $RequiredIf;

    /** Longitud mínima; null si no tiene. */
    public ?int $MinLength;

    /** Longitud máxima; null si no tiene. */
    public ?int $MaxLength;

    /** @var string[] Valores permitidos; vacía si admite cualquiera. */
    public array $Values;

    /** De dónde sale si no lo indicas; null si no tiene. */
    public ?string $Default;

    /** @internal */
    public function __construct(Data $x)
    {
        $this->Name = $x->Text('Name');
        $this->Description = $x->Text('Description');
        $this->Type = $x->Text('Type');
        $this->Required = $x->Bool('Required');
        $this->RequiredIf = $x->TextOrNull('RequiredIf');
        $this->MinLength = $x->IntOrNull('MinLength');
        $this->MaxLength = $x->IntOrNull('MaxLength');
        $this->Values = $x->Texts('Values');
        $this->Default = $x->TextOrNull('Default');
    }
}
