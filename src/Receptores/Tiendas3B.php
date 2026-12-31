<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Tiendas 3B.
 *
 * AMECE 7.1 con orden de compra, contrarrecibo, lugar de entrega y artículos.
 */
final class Tiendas3B extends Addenda
{
    protected string $Name = 'TIENDAS-3B';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor. Hasta 35 caracteres.
     * @param string $GlnProveedor GLN del proveedor. 13 caracteres.
     * @param string $Pedido Orden de compra. Hasta 35 caracteres.
     * @param \DateTimeInterface|string $FechaPedido Fecha de la orden de compra.
     * @param string $Recepcion Número de contrarrecibo (hoja de recibo). Hasta 35 caracteres.
     * @param \DateTimeInterface|string $FechaRecepcion Fecha del contrarrecibo.
     * @param \DateTimeInterface|string $FechaEntrega Fecha de entrega.
     * @param string $GlnDestino GLN del lugar de entrega. 13 caracteres.
     * @param string $NombreDestino Nombre del lugar de entrega. Hasta 35 caracteres.
     * @param string $CalleDestino Calle y número del lugar de entrega. Hasta 35 caracteres.
     * @param string $CiudadDestino Ciudad del lugar de entrega. Hasta 35 caracteres.
     * @param string $CodigoPostalDestino Código postal del lugar de entrega. Hasta 9 caracteres.
     * @param Tiendas3BConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $GlnReceptor GLN de Tiendas 3B. 13 caracteres. Si falta: 7502200000000.
     * @param string|null $ContactoCompras Contacto o departamento de compras. Hasta 35 caracteres.
     * @param string|null $FolioFactura Serie y folio de la factura. Hasta 17 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $GlnProveedor, string $Pedido, \DateTimeInterface|string $FechaPedido, string $Recepcion,
        \DateTimeInterface|string $FechaRecepcion, \DateTimeInterface|string $FechaEntrega, string $GlnDestino, string $NombreDestino, string $CalleDestino,
        string $CiudadDestino, string $CodigoPostalDestino, ?Tiendas3BConcepts $Conceptos = null, ?string $GlnReceptor = null, ?string $ContactoCompras = null,
        ?string $FolioFactura = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('GlnProveedor', Check::Text($GlnProveedor, 'GlnProveedor'));
        $this->Set('GlnReceptor', $GlnReceptor);
        $this->Set('ContactoCompras', $ContactoCompras);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('FechaPedido', Check::Day($FechaPedido, 'FechaPedido'));
        $this->Set('Recepcion', Check::Text($Recepcion, 'Recepcion'));
        $this->Set('FechaRecepcion', Check::Day($FechaRecepcion, 'FechaRecepcion'));
        $this->Set('FechaEntrega', Check::Day($FechaEntrega, 'FechaEntrega'));
        $this->Set('GlnDestino', Check::Text($GlnDestino, 'GlnDestino'));
        $this->Set('NombreDestino', Check::Text($NombreDestino, 'NombreDestino'));
        $this->Set('CalleDestino', Check::Text($CalleDestino, 'CalleDestino'));
        $this->Set('CiudadDestino', Check::Text($CiudadDestino, 'CiudadDestino'));
        $this->Set('CodigoPostalDestino', Check::Text($CodigoPostalDestino, 'CodigoPostalDestino'));
        $this->Set('FolioFactura', $FolioFactura);
    }
}
