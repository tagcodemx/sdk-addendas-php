<?php

namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/** Datos por concepto de Generica. */
final class GenericaConcepts extends AddendaConcepts
{
    /**
     * Agrega un concepto. Sus datos se agregan con AddField.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @throws AddendaException El número no es válido o ya está agregado.
     */
    public function AddConcept(int $Numero): void
    {
        $this->New($Numero);
    }

    /**
     * Agrega un dato al último concepto.
     *
     * @param string $Nombre Nombre del dato, como está en la documentación.
     * @param mixed $Valor Texto, número, fecha, o verdadero o falso.
     * @throws AddendaException Falta el nombre o no se ha agregado un concepto.
     */
    public function AddField(string $Nombre, mixed $Valor): void
    {
        if ($this->Items === []) throw AddendaException::Invalid('Primero agrega un concepto con AddConcept.');
        $this->Set(count($this->Items) - 1, Check::Text($Nombre, 'Nombre'), $Valor);
    }
}
