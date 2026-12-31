<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opElektraTipoProveedor;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Elektra.
 *
 * Orden de compra, RI y tipo de proveedor, por Interfactura.
 */
final class Elektra extends Addenda
{
    protected string $Name = 'ELEKTRA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $RiEmisor Referencia de Interfactura (RI) del proveedor.
     * @param string $RiReceptor Referencia de Interfactura (RI) de la sociedad de Elektra.
     * @param string $TipoProveedor Tipo de proveedor de Elektra. Un valor de opElektraTipoProveedor.
     * @param string $Proveedor Número de proveedor. Hasta 20 caracteres.
     * @param string|null $Pedido Folio de la orden de compra.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $FacturaOriginal Folio de la factura a la que se aplica la nota de crédito. Solo en comprobantes de egreso.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $RiEmisor, string $RiReceptor, string $TipoProveedor, string $Proveedor, ?string $Pedido = null, ?string $Moneda = null,
        ?string $FacturaOriginal = null): void
    {
        $this->Start(null);
        $this->Set('RiEmisor', Check::Text($RiEmisor, 'RiEmisor'));
        $this->Set('RiReceptor', Check::Text($RiReceptor, 'RiReceptor'));
        $this->Set('TipoProveedor', Check::Enum($TipoProveedor, opElektraTipoProveedor::class, 'TipoProveedor'));
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Pedido', $Pedido);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('FacturaOriginal', $FacturaOriginal);
    }
}
