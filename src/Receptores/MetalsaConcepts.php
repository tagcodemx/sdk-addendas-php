<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/** Datos por concepto de la addenda de Metalsa, proveedor no productivo (MPNP). Se entregan a Metalsa::AddAddenda. */
final class MetalsaConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Pedido Orden de compra de la partida. Si falta, se usa Pedido de los datos generales.
     * @param string|null $Recepcion Folio del recibo de material. Si falta, se usa Recepcion de los datos generales.
     * @param \DateTimeInterface|string|null $FechaRecepcion Fecha del recibo de material. Si falta, se usa FechaRecepcion de los datos generales.
     * @param int|null $Posicion Línea de la orden de compra (columna Lín). Si falta, sale del CFDI.
     * @param string|null $Codigo Número de parte. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Pedido = null, ?string $Recepcion = null, \DateTimeInterface|string|null $FechaRecepcion = null,
        ?int $Posicion = null, ?string $Codigo = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Pedido' => $Pedido,
            'Recepcion' => $Recepcion,
            'FechaRecepcion' => Check::DayOrNull($FechaRecepcion, 'FechaRecepcion'),
            'Posicion' => $Posicion,
            'Codigo' => $Codigo,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
