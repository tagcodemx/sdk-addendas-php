<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Seguros Inbursa (autos).
 *
 * Siniestro, deducible y totales de mano de obra y refacciones.
 */
final class Inbursa extends Addenda
{
    protected string $Name = 'INBURSA';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Afectado Si el afectado es el asegurado o un tercero, como lo pide Inbursa.
     * @param string $Siniestro Número del siniestro; se completa a 7 dígitos. Hasta 7 caracteres.
     * @param string $EmisorSiniestro Número de emisor del siniestro; se completa a 5 dígitos. Hasta 5 caracteres.
     * @param float|int|string $Deducible Monto del deducible.
     * @param float|int|string $ManoDeObra Total de mano de obra.
     * @param float|int|string $Refacciones Total de refacciones.
     * @param float|int|string|null $Descuento Monto del descuento. Si falta, sale del CFDI.
     * @param \DateTimeInterface|string|null $FechaEntrega Fecha de entrega. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Afectado, string $Siniestro, string $EmisorSiniestro, float|int|string $Deducible, float|int|string $ManoDeObra,
        float|int|string $Refacciones, float|int|string|null $Descuento = null, \DateTimeInterface|string|null $FechaEntrega = null): void
    {
        $this->Start(null);
        $this->Set('Afectado', Check::Text($Afectado, 'Afectado'));
        $this->Set('Siniestro', Check::Text($Siniestro, 'Siniestro'));
        $this->Set('EmisorSiniestro', Check::Text($EmisorSiniestro, 'EmisorSiniestro'));
        $this->Set('Deducible', Check::Number($Deducible, 'Deducible'));
        $this->Set('Descuento', $Descuento === null || $Descuento === '' ? null : Check::Number($Descuento, 'Descuento'));
        $this->Set('ManoDeObra', Check::Number($ManoDeObra, 'ManoDeObra'));
        $this->Set('Refacciones', Check::Number($Refacciones, 'Refacciones'));
        $this->Set('FechaEntrega', Check::DayOrNull($FechaEntrega, 'FechaEntrega'));
    }
}
