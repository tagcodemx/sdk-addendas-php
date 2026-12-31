<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Enums\opStellantisCodigoImpuesto;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Stellantis (Chrysler) PPY.
 *
 * Referencia, destino, orden de compra y requisición por partida.
 */
final class Stellantis extends Addenda
{
    protected string $Name = 'STELLANTIS-PPY';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Código de proveedor que asigna Stellantis. Hasta 7 caracteres.
     * @param string $Planta Código del lugar de entrega. Hasta 7 caracteres.
     * @param string $NombrePlanta Nombre del lugar de entrega. Hasta 65 caracteres.
     * @param string $CodigoImpuesto Código de Stellantis para el IVA de la factura. Un valor de opStellantisCodigoImpuesto.
     * @param StellantisConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $Referencia Referencia del proveedor. Hasta 15 caracteres.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Nota Datos adicionales de la nota de crédito. Solo en comprobantes de egreso.
     * @param string|null $Pedido Orden de compra de todas las partidas. Hasta 10 caracteres.
     * @param string|null $Requisicion Número de release o requisición de todas las partidas. Hasta 11 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Planta, string $NombrePlanta, string $CodigoImpuesto, ?StellantisConcepts $Conceptos = null,
        ?string $Referencia = null, ?string $Moneda = null, ?string $Nota = null, ?string $Pedido = null, ?string $Requisicion = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Referencia', $Referencia);
        $this->Set('Planta', Check::Text($Planta, 'Planta'));
        $this->Set('NombrePlanta', Check::Text($NombrePlanta, 'NombrePlanta'));
        $this->Set('CodigoImpuesto', Check::Enum($CodigoImpuesto, opStellantisCodigoImpuesto::class, 'CodigoImpuesto'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Nota', $Nota);
        $this->Set('Pedido', $Pedido);
        $this->Set('Requisicion', $Requisicion);
    }
}
