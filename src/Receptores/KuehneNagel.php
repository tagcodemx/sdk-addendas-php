<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Kuehne + Nagel.
 *
 * Orden, expediente, sucursal y referencia de transporte.
 */
final class KuehneNagel extends Addenda
{
    protected string $Name = 'KUEHNE-NAGEL';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Sucursal Branch Centre. Hasta 7 caracteres.
     * @param string|null $Pedido Purchase Order. Hasta 14 caracteres.
     * @param string|null $Expediente File Number GL. Hasta 15 caracteres.
     * @param string|null $ReferenciaTransporte Transport Reference. Hasta 7 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Sucursal, ?string $Pedido = null, ?string $Expediente = null, ?string $ReferenciaTransporte = null): void
    {
        $this->Start(null);
        $this->Set('Pedido', $Pedido);
        $this->Set('Expediente', $Expediente);
        $this->Set('Sucursal', Check::Text($Sucursal, 'Sucursal'));
        $this->Set('ReferenciaTransporte', $ReferenciaTransporte);
    }
}
