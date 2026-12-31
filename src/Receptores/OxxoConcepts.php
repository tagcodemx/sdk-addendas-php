<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\AddendaConcepts;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/** Datos por concepto de la addenda de OXXO. Se entregan a Oxxo::AddAddenda. */
final class OxxoConcepts extends AddendaConcepts
{
    /**
     * Agrega los datos de un concepto del CFDI. Solo hacen falta los conceptos que los llevan.
     *
     * @param int $Numero Lugar del concepto en el CFDI, desde 1.
     * @param string|null $Codigo Número de material de OXXO. Obligatorio si TipoProveedor es Directo o CEDIS. Hasta 14 caracteres. Si falta, sale del CFDI.
     * @param string|null $Tienda CR de la tienda. Obligatorio si TipoLocalizacion es Tienda. 5 caracteres. Si falta, se usa Tienda de los datos generales.
     * @param string|null $NombreTienda Nombre de la tienda o CEDIS. Obligatorio si TipoProveedor es Directo o CEDIS. Hasta 30 caracteres. Si falta, se usa NombreTienda de los datos generales.
     * @param string|null $Remision Número de remisión. Hasta 6 caracteres. Si falta, se usa Remision de los datos generales.
     * @param string|null $PedidoAdicional Pedido adicional. Obligatorio si TipoLocalizacion es Tienda. Hasta 10 caracteres. Si falta, se usa PedidoAdicional de los datos generales.
     * @param \DateTimeInterface|string|null $FechaEntrega Fecha de entrega. Obligatorio si TipoProveedor es Directo o CEDIS. Si falta, se usa FechaEntrega de los datos generales.
     * @param string|null $Unidad Unidad de medida. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato, no es válido o el concepto ya está agregado.
     */
    public function AddConcept(int $Numero, ?string $Codigo = null, ?string $Tienda = null, ?string $NombreTienda = null, ?string $Remision = null,
        ?string $PedidoAdicional = null, \DateTimeInterface|string|null $FechaEntrega = null, ?string $Unidad = null): void
    {
        $Datos = [
            'Codigo' => $Codigo,
            'Tienda' => $Tienda,
            'NombreTienda' => $NombreTienda,
            'Remision' => $Remision,
            'PedidoAdicional' => $PedidoAdicional,
            'FechaEntrega' => Check::DayOrNull($FechaEntrega, 'FechaEntrega'),
            'Unidad' => $Unidad,
        ];
        $i = $this->New($Numero);
        foreach ($Datos as $Nombre => $Valor) $this->Set($i, $Nombre, $Valor);
    }
}
