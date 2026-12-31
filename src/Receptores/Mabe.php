<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMabeMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Mabe.
 *
 * Orden de compra, planta de entrega y detalle de los artículos, en facturas y notas de crédito.
 */
final class Mabe extends Addenda
{
    protected string $Name = 'MABE';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Código de proveedor que asigna Mabe. Hasta 9 caracteres.
     * @param string $Pedido Orden de compra. Hasta 35 caracteres.
     * @param string $Referencia1 Número de referencia 1. Hasta 35 caracteres.
     * @param string $Planta Planta o centro de costos donde se entrega. Hasta 4 caracteres.
     * @param MabeConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $Referencia2 Número de referencia 2; NA si no aplica. Hasta 20 caracteres. Si falta: NA.
     * @param string|null $CalleDestino Calle del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $NumeroExteriorDestino Número exterior del lugar de entrega. Hasta 5 caracteres.
     * @param string|null $NumeroInteriorDestino Número interior; NA si no hay. Hasta 5 caracteres. Si falta: NA.
     * @param string|null $CodigoPostalDestino Código postal del lugar de entrega. 5 caracteres.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMabeMoneda.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Pedido, string $Referencia1, string $Planta, ?MabeConcepts $Conceptos = null,
        ?string $Referencia2 = null, ?string $CalleDestino = null, ?string $NumeroExteriorDestino = null, ?string $NumeroInteriorDestino = null,
        ?string $CodigoPostalDestino = null, ?string $Moneda = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('Referencia1', Check::Text($Referencia1, 'Referencia1'));
        $this->Set('Referencia2', $Referencia2);
        $this->Set('Planta', Check::Text($Planta, 'Planta'));
        $this->Set('CalleDestino', $CalleDestino);
        $this->Set('NumeroExteriorDestino', $NumeroExteriorDestino);
        $this->Set('NumeroInteriorDestino', $NumeroInteriorDestino);
        $this->Set('CodigoPostalDestino', $CodigoPostalDestino);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMabeMoneda::class, 'Moneda'));
    }
}
