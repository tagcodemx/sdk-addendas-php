<?php

namespace tagcode\Sdk\Addendas\Models;

use tagcode\Sdk\Addendas\Internal\Data;

/** Addenda disponible en la API. */
class AddendaInfo
{
    /** Nombre en la API, por ejemplo OXXO. */
    public string $Name;

    /** Receptor. */
    public string $Title;

    /** Para qué son sus datos. */
    public string $Description;

    /** Si un receptor ya confirmó un comprobante con ella. Mientras esté en validación, revisa con tu cliente una primera factura. Un valor de opAddendaStatus. */
    public string $Status;

    /** @var string[] Tipos de comprobante que la admiten: I ingreso, E egreso. */
    public array $Documents;

    /** @internal */
    public function __construct(Data $x)
    {
        $this->Name = $x->Text('Name');
        $this->Title = $x->Text('Title');
        $this->Description = $x->Text('Description');
        $this->Status = $x->TextOrNull('Status') ?? 'InValidation';
        $this->Documents = $x->Texts('Documents');
    }
}
