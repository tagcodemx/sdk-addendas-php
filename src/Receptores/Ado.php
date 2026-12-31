<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opAdoTipoPedido;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Autobuses de Oriente (ADO).
 *
 * Tipo y número del pedido.
 */
final class Ado extends Addenda
{
    protected string $Name = 'ADO';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $TipoPedido Tipo de pedido de ADO. Un valor de opAdoTipoPedido.
     * @param string $Pedido Número del pedido, sin las tres letras del inicio.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $TipoPedido, string $Pedido): void
    {
        $this->Start(null);
        $this->Set('TipoPedido', Check::Enum($TipoPedido, opAdoTipoPedido::class, 'TipoPedido'));
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
    }
}
