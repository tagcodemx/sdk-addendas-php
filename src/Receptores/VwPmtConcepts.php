<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Volkswagen de México, materiales (PMT). Se entregan a VwPmt::AddAddenda. */
final class VwPmtConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Pedido Orden de compra de la partida. 10 caracteres. Si falta, se usa Pedido de los datos generales.
     * @param int|null $Posicion Posición de la partida. Hasta 10 caracteres. Si falta, sale del CFDI.
     * @param string|null $Codigo Número de material de Volkswagen. Hasta 18 caracteres. Si falta, sale del CFDI.
     * @param string|null $Descripcion Descripción del material. Hasta 40 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Pedido = null, ?int $Posicion = null, ?string $Codigo = null, ?string $Descripcion = null,
        ?string $Unidad = null): void
    {
        $Datos = [
            'Pedido' => $Pedido,
            'Posicion' => $Posicion,
            'Codigo' => $Codigo,
            'Descripcion' => $Descripcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
