<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opVwCodigoImpuesto;
use tagcode\Sdk\Addendas\Enums\opVwDivision;
use tagcode\Sdk\Addendas\Enums\opVwMoneda;
use tagcode\Sdk\Addendas\Enums\opVwPlanta;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Volkswagen de México, materiales (PMT).
 *
 * Facturas de material productivo a Volkswagen, INFODE o VWSP.
 */
final class VwPmt extends Addenda
{
    protected string $Name = 'VW-PMT';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Division Compañía a la que se factura. Un valor de opVwDivision.
     * @param string $Proveedor Número de proveedor que asigna Volkswagen. 10 caracteres.
     * @param string $CodigoImpuesto Código de impuesto de Volkswagen. Confirma con tu comprador cuál te corresponde. Un valor de opVwCodigoImpuesto.
     * @param string $Planta Planta de entrega que marca la orden de compra. Un valor de opVwPlanta.
     * @param string $Remision Número de remisión. Hasta 16 caracteres.
     * @param VwPmtConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $NombreProveedor Nombre del proveedor. Si falta, sale del CFDI.
     * @param string|null $Moneda Moneda; el peso mexicano es MXP. Si falta, sale del CFDI. Un valor de opVwMoneda.
     * @param string|null $ReferenciaProveedor Referencia interna del proveedor. Hasta 16 caracteres.
     * @param string|null $Pedido Orden de compra de todas las partidas. 10 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Division, string $Proveedor, string $CodigoImpuesto, string $Planta, string $Remision, ?VwPmtConcepts $Conceptos = null,
        ?string $NombreProveedor = null, ?string $Moneda = null, ?string $ReferenciaProveedor = null, ?string $Pedido = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Division', Check::Enum($Division, opVwDivision::class, 'Division'));
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('NombreProveedor', $NombreProveedor);
        $this->Set('CodigoImpuesto', Check::Enum($CodigoImpuesto, opVwCodigoImpuesto::class, 'CodigoImpuesto'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opVwMoneda::class, 'Moneda'));
        $this->Set('Planta', Check::Enum($Planta, opVwPlanta::class, 'Planta'));
        $this->Set('Remision', Check::Text($Remision, 'Remision'));
        $this->Set('ReferenciaProveedor', $ReferenciaProveedor);
        $this->Set('Pedido', $Pedido);
    }
}
