<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Metalsa, proveedor no productivo (MPNP).
 *
 * Orden de compra y recibo de material por partida.
 */
final class Metalsa extends Addenda
{
    protected string $Name = 'METALSA-MPNP';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Planta Clave de la división de Metalsa que recibe (por ejemplo SLP).
     * @param string $NombrePlanta Nombre de la planta (por ejemplo Metalsa SLP).
     * @param string $CorreoReceptor Correo de quien recibe la factura en Metalsa.
     * @param MetalsaConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $Proveedor Código de proveedor; en el ejemplo de la guía es su RFC. Si falta, sale del CFDI.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Pedido Orden de compra de todas las partidas.
     * @param string|null $Recepcion Folio del recibo de material de todas las partidas.
     * @param \DateTimeInterface|string|null $FechaRecepcion Fecha del recibo de material.
     * @param string|null $Archivo Archivo adjunto: su ruta o su contenido.
     * @param string|null $TipoArchivo Tipo del archivo adjunto (PDF, o el que pida Metalsa).
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Planta, string $NombrePlanta, string $CorreoReceptor, ?MetalsaConcepts $Conceptos = null, ?string $Proveedor = null,
        ?string $Moneda = null, ?string $Pedido = null, ?string $Recepcion = null, \DateTimeInterface|string|null $FechaRecepcion = null, ?string $Archivo = null,
        ?string $TipoArchivo = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', $Proveedor);
        $this->Set('Planta', Check::Text($Planta, 'Planta'));
        $this->Set('NombrePlanta', Check::Text($NombrePlanta, 'NombrePlanta'));
        $this->Set('CorreoReceptor', Check::Text($CorreoReceptor, 'CorreoReceptor'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Pedido', $Pedido);
        $this->Set('Recepcion', $Recepcion);
        $this->Set('FechaRecepcion', Check::DayOrNull($FechaRecepcion, 'FechaRecepcion'));
        $this->Set('Archivo', $Archivo === null || $Archivo === '' ? null : base64_encode(Check::File($Archivo, 'Archivo')));
        $this->Set('TipoArchivo', $TipoArchivo);
    }
}
