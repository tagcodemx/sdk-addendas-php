<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Mapfre (proveedores de autos). Se entregan a Mapfre::AddAddenda. */
final class MapfreConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Codigo Clave del servicio o refacción. Si falta, sale del CFDI.
     * @param string|null $Unidad Unidad de medida. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Codigo = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Codigo' => $Codigo,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
