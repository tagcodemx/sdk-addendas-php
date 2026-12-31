<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Walmart de México (EDIFACT). Se entregan a Walmart::AddAddenda. */
final class WalmartConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Ean Código de barras del artículo. Hasta 13 caracteres. Si falta, sale del CFDI.
     * @param string|null $Descripcion Descripción del artículo. Hasta 35 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida EDIFACT: EA = pieza, CA = caja, KGM = kilo. Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Ean = null, ?string $Descripcion = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Ean' => $Ean,
            'Descripcion' => $Descripcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
