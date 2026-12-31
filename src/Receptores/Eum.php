<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opEumTipoFactura;
use tagcode\Sdk\Addendas\Enums\opEumTipoTransaccion;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Envases Universales de México.
 *
 * Pedidos y albaranes de entrada al almacén.
 */
final class Eum extends Addenda
{
    protected string $Name = 'ENVASES-UNIVERSALES';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Transaccion Dato de la transacción; con pedido, el número de la nota de entrega del proveedor.
     * @param EumConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $TipoFactura Tipo de documento. Si falta, sale del CFDI. Un valor de opEumTipoFactura.
     * @param string|null $TipoTransaccion Tipo de transacción. Si falta, sale del CFDI. Un valor de opEumTipoTransaccion.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Pedido Pedido de todas las partidas. 10 caracteres.
     * @param string|null $Albaran Folio de entrada al almacén de todas las partidas. 10 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Transaccion, ?EumConcepts $Conceptos = null, ?string $TipoFactura = null, ?string $TipoTransaccion = null,
        ?string $Moneda = null, ?string $Pedido = null, ?string $Albaran = null): void
    {
        $this->Start($Conceptos);
        $this->Set('TipoFactura', Check::EnumOrNull($TipoFactura, opEumTipoFactura::class, 'TipoFactura'));
        $this->Set('TipoTransaccion', Check::EnumOrNull($TipoTransaccion, opEumTipoTransaccion::class, 'TipoTransaccion'));
        $this->Set('Transaccion', Check::Text($Transaccion, 'Transaccion'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Pedido', $Pedido);
        $this->Set('Albaran', $Albaran);
    }
}
