<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Stellantis (Chrysler) PPY. Se entregan a Stellantis::AddAddenda. */
final class StellantisConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Pedido Orden de compra. Hasta 10 caracteres. Si falta, se usa Pedido de los datos generales.
     * @param string|null $Requisicion Número de release o requisición. Hasta 11 caracteres. Si falta, se usa Requisicion de los datos generales.
     * @param string|null $Codigo Número de parte de Stellantis. Hasta 30 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Pedido = null, ?string $Requisicion = null, ?string $Codigo = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Pedido' => $Pedido,
            'Requisicion' => $Requisicion,
            'Codigo' => $Codigo,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
