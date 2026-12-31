<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de PepsiCo. Se entregan a PepsiCo::AddAddenda. */
final class PepsiCoConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Recepcion Número de recepción de la partida. Las partidas se agrupan por recepción. Hasta 10 caracteres. Si falta, se usa Recepcion de los datos generales.
     * @param string|null $Unidad Unidad de medida. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Recepcion = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Recepcion' => $Recepcion,
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
