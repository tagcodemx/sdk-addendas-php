<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opAudiCodigoImpuesto;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Audi México (servicios).
 *
 * Facturas de servicios a Audi México, con la orden de compra en cada partida.
 */
final class Audi extends Addenda
{
    protected string $Name = 'AUDI-S';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Audi. 10 caracteres.
     * @param string $CorreoProveedor Correo del proveedor. Hasta 80 caracteres.
     * @param AudiConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $CorreoSolicitante Correo de quien solicitó el servicio en Audi. Hasta 80 caracteres.
     * @param string|null $UnidadNegocio Unidad de negocio de Audi; viene en la orden de compra.
     * @param string|null $CodigoImpuesto Código de impuesto de Audi. Si falta, sale del CFDI. Un valor de opAudiCodigoImpuesto.
     * @param string|null $Moneda Moneda de la factura. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Pedido Orden de compra de todas las partidas. 10 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $CorreoProveedor, ?AudiConcepts $Conceptos = null, ?string $CorreoSolicitante = null,
        ?string $UnidadNegocio = null, ?string $CodigoImpuesto = null, ?string $Moneda = null, ?string $Pedido = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('CorreoProveedor', Check::Text($CorreoProveedor, 'CorreoProveedor'));
        $this->Set('CorreoSolicitante', $CorreoSolicitante);
        $this->Set('UnidadNegocio', $UnidadNegocio);
        $this->Set('CodigoImpuesto', Check::EnumOrNull($CodigoImpuesto, opAudiCodigoImpuesto::class, 'CodigoImpuesto'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Pedido', $Pedido);
    }
}
