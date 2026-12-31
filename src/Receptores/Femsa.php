<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opFemsaClaseDocumento;
use tagcode\Sdk\Addendas\Enums\opFemsaTipoOperacion;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de FEMSA.
 *
 * Sociedad, pedido, entrada y remisión; periodo de liquidación en consignación.
 */
final class Femsa extends Addenda
{
    protected string $Name = 'FEMSA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Sociedad Sociedad de FEMSA a la que se factura (por ejemplo F142).
     * @param string $Proveedor Número de proveedor que asigna FEMSA.
     * @param string $CorreoProveedor Correo del responsable de cobranza del proveedor.
     * @param string|null $Pedido Orden de compra.
     * @param string|null $Entrada Número de entrada a SAP (REA). Solo en comprobantes de ingreso.
     * @param string|null $Remision Número de remisión. Solo en comprobantes de ingreso.
     * @param string|null $ClaseDocumento Clase de documento de FEMSA. Si falta, sale del CFDI. Un valor de opFemsaClaseDocumento.
     * @param string|null $TipoOperacion Tipo de operación de FEMSA. Un valor de opFemsaTipoOperacion.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Centro Centro que recibe; solo en consignación. Obligatorio si ClaseDocumento es Consignacion. Solo en comprobantes de ingreso.
     * @param \DateTimeInterface|string|null $InicioPeriodo Inicio del periodo de liquidación; solo en consignación. Obligatorio si ClaseDocumento es Consignacion. Solo en comprobantes de ingreso.
     * @param \DateTimeInterface|string|null $FinPeriodo Fin del periodo de liquidación; solo en consignación. Obligatorio si ClaseDocumento es Consignacion. Solo en comprobantes de ingreso.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Sociedad, string $Proveedor, string $CorreoProveedor, ?string $Pedido = null, ?string $Entrada = null,
        ?string $Remision = null, ?string $ClaseDocumento = null, ?string $TipoOperacion = null, ?string $Moneda = null, ?string $Centro = null,
        \DateTimeInterface|string|null $InicioPeriodo = null, \DateTimeInterface|string|null $FinPeriodo = null): void
    {
        $this->Start(null);
        $this->Set('Sociedad', Check::Text($Sociedad, 'Sociedad'));
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Pedido', $Pedido);
        $this->Set('Entrada', $Entrada);
        $this->Set('Remision', $Remision);
        $this->Set('CorreoProveedor', Check::Text($CorreoProveedor, 'CorreoProveedor'));
        $this->Set('ClaseDocumento', Check::EnumOrNull($ClaseDocumento, opFemsaClaseDocumento::class, 'ClaseDocumento'));
        $this->Set('TipoOperacion', Check::EnumOrNull($TipoOperacion, opFemsaTipoOperacion::class, 'TipoOperacion'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Centro', $Centro);
        $this->Set('InicioPeriodo', Check::DayOrNull($InicioPeriodo, 'InicioPeriodo'));
        $this->Set('FinPeriodo', Check::DayOrNull($FinPeriodo, 'FinPeriodo'));
    }
}
