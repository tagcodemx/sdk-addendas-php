<?php

namespace tagcode\Sdk\Addendas\Models;

use tagcode\Sdk\Addendas\Internal\Data;

/** Una addenda con los datos que pide. */
final class AddendaDetail extends AddendaInfo
{
    /** @var AddendaField[] Datos generales. */
    public array $Fields;

    /** @var AddendaField[] Datos por concepto; vacía si no pide. */
    public array $ItemFields;

    /** Datos de ejemplo, en JSON. */
    public string $Example;

    /** @internal */
    public function __construct(Data $x)
    {
        parent::__construct($x);
        $this->Fields = array_map(fn (Data $f) => new AddendaField($f), $x->Nodes('Fields'));
        $this->ItemFields = array_map(fn (Data $f) => new AddendaField($f), $x->Nodes('ItemFields'));
        $this->Example = $x->Text('Example');
    }
}
