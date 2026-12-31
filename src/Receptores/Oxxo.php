<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Enums\opMoneda;
use tagcode\Sdk\Addendas\Enums\opOxxoTipoLocalizacion;
use tagcode\Sdk\Addendas\Enums\opOxxoTipoProveedor;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de OXXO.
 *
 * Plaza, tienda o CEDIS de entrega, orden de compra y folio de pago.
 */
final class Oxxo extends Addenda
{
    protected string $Name = 'OXXO';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Plaza Identificador de la plaza (CR): 5 números o letras mayúsculas. 5 caracteres.
     * @param string $TipoProveedor Tipo de proveedor de OXXO. Un valor de opOxxoTipoProveedor.
     * @param OxxoConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $TipoLocalizacion Dónde se entrega a OXXO. Un valor de opOxxoTipoLocalizacion.
     * @param string|null $FolioPago Folio de pago. Obligatorio si TipoProveedor es Directo y TipoLocalizacion es Tienda.
     * @param string|null $Pedido Orden de compra; se completa a 10. Obligatorio si TipoLocalizacion es CEDIS. Hasta 10 caracteres.
     * @param string|null $GlnProveedor GLN del proveedor. Obligatorio si TipoProveedor es Directo o CEDIS. 13 caracteres.
     * @param string|null $GlnReceptor GLN de OXXO. 13 caracteres. Si falta: 7507003300005.
     * @param string|null $Moneda Moneda. Si falta, sale del CFDI. Un valor de opMoneda.
     * @param string|null $Tienda CR de la tienda de todas las partidas. 5 caracteres.
     * @param string|null $NombreTienda Nombre de la tienda o CEDIS de todas las partidas. Hasta 30 caracteres.
     * @param string|null $Remision Número de remisión de todas las partidas. Hasta 6 caracteres.
     * @param string|null $PedidoAdicional Pedido adicional de todas las partidas. Hasta 10 caracteres.
     * @param \DateTimeInterface|string|null $FechaEntrega Fecha de entrega de todas las partidas.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Plaza, string $TipoProveedor, ?OxxoConcepts $Conceptos = null, ?string $TipoLocalizacion = null, ?string $FolioPago = null,
        ?string $Pedido = null, ?string $GlnProveedor = null, ?string $GlnReceptor = null, ?string $Moneda = null, ?string $Tienda = null, ?string $NombreTienda = null,
        ?string $Remision = null, ?string $PedidoAdicional = null, \DateTimeInterface|string|null $FechaEntrega = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Plaza', Check::Text($Plaza, 'Plaza'));
        $this->Set('TipoProveedor', Check::Enum($TipoProveedor, opOxxoTipoProveedor::class, 'TipoProveedor'));
        $this->Set('TipoLocalizacion', Check::EnumOrNull($TipoLocalizacion, opOxxoTipoLocalizacion::class, 'TipoLocalizacion'));
        $this->Set('FolioPago', $FolioPago);
        $this->Set('Pedido', $Pedido);
        $this->Set('GlnProveedor', $GlnProveedor);
        $this->Set('GlnReceptor', $GlnReceptor);
        $this->Set('Moneda', Check::EnumOrNull($Moneda, opMoneda::class, 'Moneda'));
        $this->Set('Tienda', $Tienda);
        $this->Set('NombreTienda', $NombreTienda);
        $this->Set('Remision', $Remision);
        $this->Set('PedidoAdicional', $PedidoAdicional);
        $this->Set('FechaEntrega', Check::DayOrNull($FechaEntrega, 'FechaEntrega'));
    }
}
