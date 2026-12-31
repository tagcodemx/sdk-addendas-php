<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/** Datos por concepto de la addenda de Coppel (muebles). Se entregan a Coppel::AddAddenda. */
final class CoppelConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string $Codigo Código del artículo en Coppel. Hasta 6 caracteres.
     * @param string $Modelo Modelo del artículo. Hasta 35 caracteres.
     * @param string|null $Ean Código de barras (EAN). Hasta 14 caracteres.
     * @param string|null $Descripcion Descripción del artículo. Hasta 35 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida (PZA, KGM, SER). Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, string $Codigo, string $Modelo, ?string $Ean = null, ?string $Descripcion = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Codigo' => Check::Text($Codigo, 'Codigo'),
            'Modelo' => Check::Text($Modelo, 'Modelo'),
            'Ean' => $Ean,
            'Descripcion' => $Descripcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
