<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de City Fresko (La Comer, Fresko, City Market).
 *
 * AMECE 7.1 con orden de compra, lugar de entrega y artículos.
 */
final class CityFresko extends Addenda
{
    protected string $Name = 'CITY-FRESKO';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor. Hasta 35 caracteres.
     * @param string $GlnProveedor GLN del proveedor. 13 caracteres.
     * @param string $GlnReceptor GLN de City Fresko. 13 caracteres.
     * @param string $ContactoCompras Contacto o departamento de compras. Hasta 35 caracteres.
     * @param string $Pedido Orden de compra. Hasta 35 caracteres.
     * @param \DateTimeInterface|string $FechaPedido Fecha de la orden de compra.
     * @param string $DiasCredito Días de crédito. Hasta 15 caracteres.
     * @param string $GlnDestino GLN del lugar de entrega. 13 caracteres.
     * @param string $NombreDestino Nombre del lugar de entrega. Hasta 35 caracteres.
     * @param string $CiudadDestino Ciudad del lugar de entrega. Hasta 35 caracteres.
     * @param string $CodigoPostalDestino Código postal del lugar de entrega. Hasta 9 caracteres.
     * @param CityFreskoConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $Recepcion Folio de recibo de la mercancía. Hasta 30 caracteres.
     * @param \DateTimeInterface|string|null $FechaRecepcion Fecha del folio de recibo.
     * @param string|null $CalleDestino Calle y número del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $FolioFactura Serie y folio de la factura. Hasta 17 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $GlnProveedor, string $GlnReceptor, string $ContactoCompras, string $Pedido,
        \DateTimeInterface|string $FechaPedido, string $DiasCredito, string $GlnDestino, string $NombreDestino, string $CiudadDestino, string $CodigoPostalDestino,
        ?CityFreskoConcepts $Conceptos = null, ?string $Recepcion = null, \DateTimeInterface|string|null $FechaRecepcion = null, ?string $CalleDestino = null,
        ?string $FolioFactura = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('GlnProveedor', Check::Text($GlnProveedor, 'GlnProveedor'));
        $this->Set('GlnReceptor', Check::Text($GlnReceptor, 'GlnReceptor'));
        $this->Set('ContactoCompras', Check::Text($ContactoCompras, 'ContactoCompras'));
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('FechaPedido', Check::Day($FechaPedido, 'FechaPedido'));
        $this->Set('Recepcion', $Recepcion);
        $this->Set('FechaRecepcion', Check::DayOrNull($FechaRecepcion, 'FechaRecepcion'));
        $this->Set('DiasCredito', Check::Text($DiasCredito, 'DiasCredito'));
        $this->Set('GlnDestino', Check::Text($GlnDestino, 'GlnDestino'));
        $this->Set('NombreDestino', Check::Text($NombreDestino, 'NombreDestino'));
        $this->Set('CalleDestino', $CalleDestino);
        $this->Set('CiudadDestino', Check::Text($CiudadDestino, 'CiudadDestino'));
        $this->Set('CodigoPostalDestino', Check::Text($CodigoPostalDestino, 'CodigoPostalDestino'));
        $this->Set('FolioFactura', $FolioFactura);
    }
}
