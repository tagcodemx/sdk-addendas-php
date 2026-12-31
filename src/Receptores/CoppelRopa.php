<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Coppel (ropa).
 *
 * Pedido, bodega, lotes y artículos con su código y talla de Coppel.
 */
final class CoppelRopa extends Addenda
{
    protected string $Name = 'COPPEL-ROPA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Coppel. Hasta 35 caracteres.
     * @param string $Pedido Número de pedido de Coppel. Hasta 35 caracteres.
     * @param string $BodegaReceptora Número de la bodega de Coppel donde se entrega (por ejemplo 1, Culiacán). Hasta 2 caracteres.
     * @param int $TotalLotes Total de cajas o paquetes de la factura. Hasta 20 caracteres.
     * @param CoppelRopaConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $GlnProveedor GLN del proveedor. 13 caracteres.
     * @param \DateTimeInterface|string|null $FechaPedido Fecha del pedido.
     * @param string|null $GlnDestino GLN del lugar de entrega. 13 caracteres.
     * @param string|null $NombreDestino Nombre del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CalleDestino Calle y número del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CiudadDestino Ciudad del lugar de entrega. Hasta 35 caracteres.
     * @param string|null $CodigoPostalDestino Código postal del lugar de entrega. Hasta 9 caracteres.
     * @param string|null $FolioFactura Serie y folio de la factura. Hasta 17 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $Pedido, string $BodegaReceptora, int $TotalLotes, ?CoppelRopaConcepts $Conceptos = null,
        ?string $GlnProveedor = null, \DateTimeInterface|string|null $FechaPedido = null, ?string $GlnDestino = null, ?string $NombreDestino = null,
        ?string $CalleDestino = null, ?string $CiudadDestino = null, ?string $CodigoPostalDestino = null, ?string $FolioFactura = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('GlnProveedor', $GlnProveedor);
        $this->Set('Pedido', Check::Text($Pedido, 'Pedido'));
        $this->Set('FechaPedido', Check::DayOrNull($FechaPedido, 'FechaPedido'));
        $this->Set('BodegaReceptora', Check::Text($BodegaReceptora, 'BodegaReceptora'));
        $this->Set('TotalLotes', $TotalLotes);
        $this->Set('GlnDestino', $GlnDestino);
        $this->Set('NombreDestino', $NombreDestino);
        $this->Set('CalleDestino', $CalleDestino);
        $this->Set('CiudadDestino', $CiudadDestino);
        $this->Set('CodigoPostalDestino', $CodigoPostalDestino);
        $this->Set('FolioFactura', $FolioFactura);
    }
}
