<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Coppel (muebles).
 *
 * Pedido, bodegas, transporte y artículos con su código y modelo de Coppel.
 */
final class Coppel extends Addenda
{
    protected string $Name = 'COPPEL-MUEBLES';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Coppel. Hasta 5 caracteres.
     * @param string $Pedido Número de pedido de Coppel. Hasta 6 caracteres.
     * @param \DateTimeInterface|string $FechaPedido Fecha del pedido.
     * @param \DateTimeInterface|string $FechaEntrega Fecha promesa de entrega.
     * @param string $BodegaDestino Bodega final de la mercancía (por ejemplo 30001, Culiacán).
     * @param string $BodegaReceptora Bodega de Coppel donde se entrega.
     * @param string $Transportista Empresa que transporta la mercancía, en caja del proveedor.
     * @param CoppelConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $GlnProveedor GLN del proveedor. 13 caracteres.
     * @param string|null $GlnDestino GLN del lugar de entrega. 13 caracteres.
     * @param string|null $NombreDestino Nombre del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CalleDestino Calle y número del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CiudadDestino Ciudad del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CodigoPostalDestino Código postal del lugar de entrega. Hasta 9 caracteres.
     * @param string|null $FolioFactura Serie y folio de la factura. Hasta 17 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Pedido, \DateTimeInterface|string $FechaPedido, \DateTimeInterface|string $FechaEntrega,
        string $BodegaDestino, string $BodegaReceptora, string $Transportista, ?CoppelConcepts $Conceptos = null, ?string $GlnProveedor = null, ?string $GlnDestino = null,
        ?string $NombreDestino = null, ?string $CalleDestino = null, ?string $CiudadDestino = null, ?string $CodigoPostalDestino = null, ?string $FolioFactura = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('GlnProveedor', $GlnProveedor);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('FechaPedido', Check::Day($FechaPedido, 'FechaPedido'));
        $this->Set('FechaEntrega', Check::Day($FechaEntrega, 'FechaEntrega'));
        $this->Set('BodegaDestino', Check::Text($BodegaDestino, 'BodegaDestino'));
        $this->Set('BodegaReceptora', Check::Text($BodegaReceptora, 'BodegaReceptora'));
        $this->Set('Transportista', Check::Text($Transportista, 'Transportista'));
        $this->Set('GlnDestino', $GlnDestino);
        $this->Set('NombreDestino', $NombreDestino);
        $this->Set('CalleDestino', $CalleDestino);
        $this->Set('CiudadDestino', $CiudadDestino);
        $this->Set('CodigoPostalDestino', $CodigoPostalDestino);
        $this->Set('FolioFactura', $FolioFactura);
    }
}
