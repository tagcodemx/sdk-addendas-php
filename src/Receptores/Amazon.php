<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;

/**
 * Addenda de Amazon México.
 *
 * Orden de compra en las facturas y factura original en las notas de crédito.
 */
final class Amazon extends Addenda
{
    protected string $Name = 'AMAZON';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string|null $Pedido Número de la orden de compra de Amazon. Solo en comprobantes de ingreso. Hasta 500 caracteres.
     * @param string|null $FacturaOriginal Folio fiscal de la factura a la que corresponde la nota de crédito. Solo en comprobantes de egreso. Hasta 500 caracteres. Si falta, sale del CFDI.
     * @param string|null $Nota Texto libre. Hasta 500 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(?string $Pedido = null, ?string $FacturaOriginal = null, ?string $Nota = null): void
    {
        $this->Start(null);
        $this->Set('Pedido', $Pedido);
        $this->Set('FacturaOriginal', $FacturaOriginal);
        $this->Set('Nota', $Nota);
    }
}
