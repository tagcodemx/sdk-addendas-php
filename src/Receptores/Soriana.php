<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opSorianaMoneda;
use tagcode\Sdk\Addendas\Enums\opSorianaTipoBulto;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Soriana (mercancía).
 *
 * Remisión, pedidos y artículos de la mercancía, con cita (Reverse) o con folio de nota de entrada (pie de camión y extemporánea).
 */
final class Soriana extends Addenda
{
    protected string $Name = 'SORIANA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Soriana.
     * @param string $Tienda Determinante de la tienda o CEDIS de destino. Una factura lleva una sola tienda.
     * @param string $EntregaMercancia 1 = directo a tienda, o el número del CEDIS donde se entrega.
     * @param \DateTimeInterface|string $FechaEntrega Día de la entrega.
     * @param string $TipoBulto Tipo de bulto de Soriana. Un valor de opSorianaTipoBulto.
     * @param int $CantidadBultos Total de bultos que ampara la factura.
     * @param SorianaConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $Cita Folio de la cita para entregar en CEDIS. Si viene, no se usa FolioNotaEntrada.
     * @param string|null $FolioNotaEntrada Folio del recibo de Soriana, si la mercancía ya se entregó.
     * @param bool|null $PedidoEmitidoProveedor Si el pedido lo emitió el proveedor (solo en la extemporánea).
     * @param string|null $Remision Serie y folio de la factura. Si falta, sale del CFDI.
     * @param string|null $Moneda Moneda, con las claves de Soriana. Si falta, sale del CFDI. Un valor de opSorianaMoneda.
     * @param string|null $Pedido Orden de compra de todos los artículos.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Tienda, string $EntregaMercancia, \DateTimeInterface|string $FechaEntrega, string $TipoBulto,
        int $CantidadBultos, ?SorianaConcepts $Conceptos = null, ?string $Cita = null, ?string $FolioNotaEntrada = null, ?bool $PedidoEmitidoProveedor = null,
        ?string $Remision = null, ?string $Moneda = null, ?string $Pedido = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Tienda', Check::Text($Tienda, 'Tienda'));
        $this->Set('EntregaMercancia', Check::Text($EntregaMercancia, 'EntregaMercancia'));
        $this->Set('FechaEntrega', Check::Day($FechaEntrega, 'FechaEntrega'));
        $this->Set('TipoBulto', Check::Enum($TipoBulto, opSorianaTipoBulto::class, 'TipoBulto'));
        $this->Set('CantidadBultos', $CantidadBultos);
        $this->Set('Cita', $Cita);
        $this->Set('FolioNotaEntrada', $FolioNotaEntrada);
        $this->Set('PedidoEmitidoProveedor', $PedidoEmitidoProveedor);
        $this->Set('Remision', $Remision);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opSorianaMoneda::class, 'Moneda'));
        $this->Set('Pedido', $Pedido);
    }
}
