<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de EDICOM genérica (Apple México y otros).
 *
 * Un dato con su etiqueta; normalmente, la orden de compra.
 */
final class EdicomGenerica extends Addenda
{
    protected string $Name = 'EDICOM-GENERICA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Pedido Orden de compra, o el valor del dato que pide el receptor.
     * @param string|null $Etiqueta Etiqueta del dato. Si falta: OrdenCompra.
     * @param string|null $DescripcionEtiqueta Descripción del dato. Si falta: Orden de Compra.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Pedido, ?string $Etiqueta = null, ?string $DescripcionEtiqueta = null): void
    {
        $this->Start(null);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('Etiqueta', $Etiqueta);
        $this->Set('DescripcionEtiqueta', $DescripcionEtiqueta);
    }
}
