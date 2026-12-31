<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Sanmina.
 *
 * Orden de compra y datos de la razón social de Sanmina.
 */
final class Sanmina extends Addenda
{
    protected string $Name = 'SANMINA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Pedido Orden de compra (PO).
     * @param string $Proveedor Número de proveedor que asigna Sanmina.
     * @param string $CorreoProveedor Correo del área de cobranza del proveedor.
     * @param string|null $RazonSocial Razón social de Sanmina, con su régimen (SA DE CV). Sale del RFC del receptor. Si falta, sale del CFDI.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $FolioFactura Serie y folio de la factura. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Pedido, string $Proveedor, string $CorreoProveedor, ?string $RazonSocial = null, ?string $Moneda = null,
        ?string $FolioFactura = null): void
    {
        $this->Start(null);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('CorreoProveedor', Check::Text($CorreoProveedor, 'CorreoProveedor'));
        $this->Set('RazonSocial', $RazonSocial);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('FolioFactura', $FolioFactura);
    }
}
