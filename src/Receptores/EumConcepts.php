<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;

/** Datos por concepto de la addenda de Envases Universales de México. Se entregan a Eum::AddAddenda. */
final class EumConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Pedido Pedido de la partida. Obligatorio si TipoTransaccion es Con_Pedido. 10 caracteres. Si falta, se usa Pedido de los datos generales.
     * @param string|null $Albaran Folio de entrada al almacén (albarán) de la partida. Obligatorio si TipoTransaccion es Con_Pedido. 10 caracteres. Si falta, se usa Albaran de los datos generales.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Pedido = null, ?string $Albaran = null): void
    {
        $Datos = [
            'Pedido' => $Pedido,
            'Albaran' => $Albaran,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
