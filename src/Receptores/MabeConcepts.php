<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Mabe. Se entregan a Mabe::AddAddenda. */
final class MabeConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Codigo Código del artículo o del servicio. Hasta 47 caracteres. Si falta, sale del CFDI.
     * @param string|null $Descripcion Descripción del artículo. Hasta 50 caracteres. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Hasta 3 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Codigo = null, ?string $Descripcion = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Codigo' => $Codigo,
            'Descripcion' => $Descripcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
