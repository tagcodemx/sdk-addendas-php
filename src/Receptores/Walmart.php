<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Walmart de México (EDIFACT).
 *
 * Mensaje INVOIC con orden de compra, lugar de entrega y artículos.
 */
final class Walmart extends Addenda
{
    protected string $Name = 'WALMART';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Walmart.
     * @param string $GlnProveedor GLN del proveedor. 13 caracteres.
     * @param string $Pedido Orden de compra. Hasta 35 caracteres.
     * @param \DateTimeInterface|string $FechaPedido Fecha de la orden de compra.
     * @param string $DiasCredito Días de crédito. Hasta 3 caracteres.
     * @param string $GlnDestino GLN del lugar de entrega. 13 caracteres.
     * @param string $NombreDestino Nombre del lugar de entrega. Hasta 35 caracteres.
     * @param string $CalleDestino Calle y número del lugar de entrega. Hasta 35 caracteres.
     * @param string $ColoniaDestino Colonia del lugar de entrega. Hasta 35 caracteres.
     * @param string $CiudadDestino Ciudad o municipio del lugar de entrega. Hasta 35 caracteres.
     * @param string $EstadoDestino Estado del lugar de entrega. Hasta 9 caracteres.
     * @param string $CodigoPostalDestino Código postal del lugar de entrega. 5 caracteres.
     * @param string $CalleProveedor Calle y número del proveedor. Hasta 35 caracteres.
     * @param string $ColoniaProveedor Colonia del proveedor. Hasta 35 caracteres.
     * @param string $CiudadProveedor Ciudad o municipio del proveedor. Hasta 35 caracteres.
     * @param string $EstadoProveedor Estado del proveedor. Hasta 9 caracteres.
     * @param string $CalleReceptor Calle y número del domicilio fiscal de Walmart. Hasta 35 caracteres.
     * @param string $ColoniaReceptor Colonia del domicilio fiscal de Walmart. Hasta 35 caracteres.
     * @param string $CiudadReceptor Ciudad o municipio del domicilio fiscal de Walmart. Hasta 35 caracteres.
     * @param string $EstadoReceptor Estado del domicilio fiscal de Walmart. Hasta 9 caracteres.
     * @param WalmartConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $IdProveedor Identificador del proveedor en el buzón de Walmart. Hasta 35 caracteres. Si falta, sale del CFDI.
     * @param string|null $GlnReceptor GLN de Walmart. 13 caracteres. Si falta: 7507003100001.
     * @param string|null $CodigoPostalProveedor Código postal del proveedor. 5 caracteres. Si falta, sale del CFDI.
     * @param string|null $CodigoPostalReceptor Código postal del domicilio fiscal de Walmart. 5 caracteres. Si falta, sale del CFDI.
     * @param string|null $NombreProveedor Nombre del proveedor. Hasta 35 caracteres. Si falta, sale del CFDI.
     * @param string|null $Moneda Moneda. Admite MXN o USD. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $FolioFactura Folio de la factura. Hasta 14 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $GlnProveedor, string $Pedido, \DateTimeInterface|string $FechaPedido, string $DiasCredito,
        string $GlnDestino, string $NombreDestino, string $CalleDestino, string $ColoniaDestino, string $CiudadDestino, string $EstadoDestino, string $CodigoPostalDestino,
        string $CalleProveedor, string $ColoniaProveedor, string $CiudadProveedor, string $EstadoProveedor, string $CalleReceptor, string $ColoniaReceptor,
        string $CiudadReceptor, string $EstadoReceptor, ?WalmartConcepts $Conceptos = null, ?string $IdProveedor = null, ?string $GlnReceptor = null,
        ?string $CodigoPostalProveedor = null, ?string $CodigoPostalReceptor = null, ?string $NombreProveedor = null, ?string $Moneda = null, ?string $FolioFactura = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('IdProveedor', $IdProveedor);
        $this->Set('GlnProveedor', Check::Text($GlnProveedor, 'GlnProveedor'));
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('FechaPedido', Check::Day($FechaPedido, 'FechaPedido'));
        $this->Set('DiasCredito', Check::Text($DiasCredito, 'DiasCredito'));
        $this->Set('GlnReceptor', $GlnReceptor);
        $this->Set('GlnDestino', Check::Text($GlnDestino, 'GlnDestino'));
        $this->Set('NombreDestino', Check::Text($NombreDestino, 'NombreDestino'));
        $this->Set('CalleDestino', Check::Text($CalleDestino, 'CalleDestino'));
        $this->Set('ColoniaDestino', Check::Text($ColoniaDestino, 'ColoniaDestino'));
        $this->Set('CiudadDestino', Check::Text($CiudadDestino, 'CiudadDestino'));
        $this->Set('EstadoDestino', Check::Text($EstadoDestino, 'EstadoDestino'));
        $this->Set('CodigoPostalDestino', Check::Text($CodigoPostalDestino, 'CodigoPostalDestino'));
        $this->Set('CalleProveedor', Check::Text($CalleProveedor, 'CalleProveedor'));
        $this->Set('ColoniaProveedor', Check::Text($ColoniaProveedor, 'ColoniaProveedor'));
        $this->Set('CiudadProveedor', Check::Text($CiudadProveedor, 'CiudadProveedor'));
        $this->Set('EstadoProveedor', Check::Text($EstadoProveedor, 'EstadoProveedor'));
        $this->Set('CodigoPostalProveedor', $CodigoPostalProveedor);
        $this->Set('CalleReceptor', Check::Text($CalleReceptor, 'CalleReceptor'));
        $this->Set('ColoniaReceptor', Check::Text($ColoniaReceptor, 'ColoniaReceptor'));
        $this->Set('CiudadReceptor', Check::Text($CiudadReceptor, 'CiudadReceptor'));
        $this->Set('EstadoReceptor', Check::Text($EstadoReceptor, 'EstadoReceptor'));
        $this->Set('CodigoPostalReceptor', $CodigoPostalReceptor);
        $this->Set('NombreProveedor', $NombreProveedor);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('FolioFactura', $FolioFactura);
    }
}
