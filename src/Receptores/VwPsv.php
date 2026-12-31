<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opVwCodigoImpuesto;
use tagcode\Sdk\Addendas\Enums\opVwDivision;
use tagcode\Sdk\Addendas\Enums\opVwMoneda;
use tagcode\Sdk\Addendas\Enums\opVwTipoArchivo;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Volkswagen de México, servicios (PSV).
 *
 * Facturas de servicios y material no productivo a Volkswagen, INFODE o VWSP.
 */
final class VwPsv extends Addenda
{
    protected string $Name = 'VW-PSV';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Division Compañía a la que se factura. Un valor de opVwDivision.
     * @param string $Proveedor Número de proveedor que asigna Volkswagen. 10 caracteres.
     * @param string $CorreoProveedor Correo del proveedor.
     * @param string $CorreoSolicitante Correo de quien solicitó el servicio en Volkswagen. Hasta 80 caracteres.
     * @param string $CodigoImpuesto Código de impuesto de Volkswagen. Confirma con tu comprador cuál te corresponde. Un valor de opVwCodigoImpuesto.
     * @param VwPsvConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $NombreProveedor Nombre del proveedor. Si falta, sale del CFDI.
     * @param string|null $NombreSolicitante Nombre de quien solicitó el servicio. Hasta 80 caracteres.
     * @param string|null $Moneda Moneda; el peso mexicano es MXP. Si falta, sale del CFDI. Un valor de opVwMoneda.
     * @param string|null $ReferenciaProveedor Referencia interna del proveedor. Hasta 16 caracteres.
     * @param string|null $Remision Número de remisión. Hasta 16 caracteres.
     * @param string|null $Archivo Archivo adjunto: su ruta o su contenido.
     * @param string|null $TipoArchivo Extensión del archivo adjunto. Un valor de opVwTipoArchivo.
     * @param string|null $Pedido Orden de compra de todas las partidas. 10 caracteres.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Division, string $Proveedor, string $CorreoProveedor, string $CorreoSolicitante, string $CodigoImpuesto,
        ?VwPsvConcepts $Conceptos = null, ?string $NombreProveedor = null, ?string $NombreSolicitante = null, ?string $Moneda = null, ?string $ReferenciaProveedor = null,
        ?string $Remision = null, ?string $Archivo = null, ?string $TipoArchivo = null, ?string $Pedido = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Division', Check::Enum($Division, opVwDivision::class, 'Division'));
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('NombreProveedor', $NombreProveedor);
        $this->Set('CorreoProveedor', Check::Text($CorreoProveedor, 'CorreoProveedor'));
        $this->Set('CorreoSolicitante', Check::Text($CorreoSolicitante, 'CorreoSolicitante'));
        $this->Set('NombreSolicitante', $NombreSolicitante);
        $this->Set('CodigoImpuesto', Check::Enum($CodigoImpuesto, opVwCodigoImpuesto::class, 'CodigoImpuesto'));
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opVwMoneda::class, 'Moneda'));
        $this->Set('ReferenciaProveedor', $ReferenciaProveedor);
        $this->Set('Remision', $Remision);
        $this->Set('Archivo', $Archivo === null || $Archivo === '' ? null : base64_encode(Check::File($Archivo, 'Archivo')));
        $this->Set('TipoArchivo', Check::EnumOrNull($TipoArchivo, opVwTipoArchivo::class, 'TipoArchivo'));
        $this->Set('Pedido', $Pedido);
    }
}
