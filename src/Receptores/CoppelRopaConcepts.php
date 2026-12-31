<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/** Datos por concepto de la addenda de Coppel (ropa). Se entregan a CoppelRopa::AddAddenda. */
final class CoppelRopaConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string $Codigo Código del artículo en Coppel. Hasta 50 caracteres.
     * @param string $Talla Talla, con la clave de Coppel. Hasta 50 caracteres.
     * @param int $PiezasPorCaja Piezas que contiene cada caja.
     * @param string|null $Ean Código de barras (EAN). Hasta 14 caracteres. Si falta, sale del CFDI.
     * @param string|null $Descripcion Descripción del artículo. Hasta 35 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, string $Codigo, string $Talla, int $PiezasPorCaja, ?string $Ean = null, ?string $Descripcion = null,
        ?string $Unidad = null): void
    {
        $Datos = [
            'Codigo' => Check::Text($Codigo, 'Codigo'),
            'Talla' => Check::Text($Talla, 'Talla'),
            'Ean' => $Ean,
            'PiezasPorCaja' => $PiezasPorCaja,
            'Descripcion' => $Descripcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
