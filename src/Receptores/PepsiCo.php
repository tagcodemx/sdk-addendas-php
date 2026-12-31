<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de PepsiCo.
 *
 * Pedido y recepciones de la mercancía o el servicio.
 */
final class PepsiCo extends Addenda
{
    protected string $Name = 'PEPSICO';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor. Hasta 10 caracteres.
     * @param string $Pedido Número de pedido. Hasta 10 caracteres.
     * @param PepsiCoConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $SolicitudPago Número de la solicitud de pago. Hasta 10 caracteres.
     * @param string|null $Recepcion Número de recepción de todas las partidas. Hasta 10 caracteres.
     * @param string|null $Referencia Factura a la que corresponde la nota de crédito. Solo en comprobantes de egreso. Hasta 46 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Pedido, ?PepsiCoConcepts $Conceptos = null, ?string $SolicitudPago = null, ?string $Recepcion = null,
        ?string $Referencia = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('SolicitudPago', $SolicitudPago);
        $this->Set('Recepcion', $Recepcion);
        $this->Set('Referencia', $Referencia);
    }
}
