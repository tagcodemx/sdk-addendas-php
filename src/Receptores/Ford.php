<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Ford México.
 *
 * Aviso de embarque (ASN) y clave GSDB del proveedor.
 */
final class Ford extends Addenda
{
    protected string $Name = 'FORD';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Clave GSDB del proveedor.
     * @param string $ASN Número del aviso de embarque (ASN).
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $ASN): void
    {
        $this->Start(null);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('ASN', Check::Text($ASN, 'ASN'));
    }
}
