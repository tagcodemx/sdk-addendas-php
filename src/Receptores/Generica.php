<?php

namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Cualquier addenda de la API por su nombre. Úsala para una que todavía no tiene su clase en esta versión.
 *
 * Sus datos están en la documentación y en Builder::Get. Si el receptor ya tiene su clase, usa esa: te guía con cada dato.
 */
final class Generica extends Addenda
{
    /**
     * Elige la addenda. Agrega sus datos con AddField.
     *
     * @param string $Nombre Nombre de la addenda en la API, por ejemplo OXXO.
     * @param GenericaConcepts|null $Conceptos Datos por concepto, si los pide.
     * @throws AddendaException Falta el nombre.
     */
    public function AddAddenda(string $Nombre, ?GenericaConcepts $Conceptos = null): void
    {
        $this->Name = strtoupper(Check::Text($Nombre, 'Nombre'));
        $this->Start($Conceptos);
    }

    /**
     * Agrega un dato.
     *
     * @param string $Nombre Nombre del dato, como está en la documentación.
     * @param mixed $Valor Texto, número, fecha, o verdadero o falso. Un archivo, en base64.
     * @throws AddendaException Falta el nombre o no se ha llamado a AddAddenda.
     */
    public function AddField(string $Nombre, mixed $Valor): void
    {
        if ($this->Name === '') throw AddendaException::Invalid('Primero elige la addenda con AddAddenda.');
        $this->Set(Check::Text($Nombre, 'Nombre'), $Valor);
    }
}
