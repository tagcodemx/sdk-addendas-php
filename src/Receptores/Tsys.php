<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de TSYS (Total System Services de México).
 *
 * Orden de compra.
 */
final class Tsys extends Addenda
{
    protected string $Name = 'TSYS';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Pedido Orden de compra, con las letras OC: OC1234567.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Pedido): void
    {
        $this->Start(null);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
    }
}
