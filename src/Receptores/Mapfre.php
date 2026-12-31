<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Mapfre (proveedores de autos).
 *
 * Póliza, siniestro, vehículo y partidas del servicio.
 */
final class Mapfre extends Addenda
{
    protected string $Name = 'MAPFRE';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Proveedor Número de proveedor que asigna Mapfre.
     * @param string $NombreContacto Contacto del proveedor.
     * @param string $CorreoProveedor Correo del contacto del proveedor.
     * @param string $TelefonoProveedor Teléfono del contacto del proveedor.
     * @param string $ContactoReceptor Contacto o coordinador en Mapfre.
     * @param string $Area Código de área.
     * @param string $Tramitador Número de tramitador.
     * @param string $Revision Tipo de revisión.
     * @param string $Poliza Número de póliza.
     * @param string $TipoCliente Tipo de cliente.
     * @param string $Siniestro Número de siniestro.
     * @param string $Asegurado Nombre del asegurado.
     * @param string $TipoVehiculo Tipo de vehículo.
     * @param string $Marca Marca del vehículo.
     * @param string $Modelo Modelo del vehículo.
     * @param string $Anio Año del vehículo. 4 caracteres.
     * @param string $Color Color del vehículo.
     * @param string $SerieVehiculo Número de serie del vehículo.
     * @param string $Placas Placas del vehículo.
     * @param string $CalleProveedor Calle del proveedor.
     * @param string $NumeroExteriorProveedor Número exterior del proveedor.
     * @param string $ColoniaProveedor Colonia del proveedor.
     * @param string $LocalidadProveedor Localidad del proveedor.
     * @param string $MunicipioProveedor Municipio del proveedor.
     * @param string $EstadoProveedor Estado del proveedor.
     * @param MapfreConcepts|null $Conceptos Datos por concepto, ya agregados. Los que agregues después no se incluyen.
     * @param string|null $CodigoPostalProveedor Código postal del proveedor. 5 caracteres. Si falta, sale del CFDI.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Proveedor, string $NombreContacto, string $CorreoProveedor, string $TelefonoProveedor, string $ContactoReceptor,
        string $Area, string $Tramitador, string $Revision, string $Poliza, string $TipoCliente, string $Siniestro, string $Asegurado, string $TipoVehiculo, string $Marca,
        string $Modelo, string $Anio, string $Color, string $SerieVehiculo, string $Placas, string $CalleProveedor, string $NumeroExteriorProveedor,
        string $ColoniaProveedor, string $LocalidadProveedor, string $MunicipioProveedor, string $EstadoProveedor, ?MapfreConcepts $Conceptos = null,
        ?string $CodigoPostalProveedor = null): void
    {
        $this->Start($Conceptos);
        $this->Set('Proveedor', Check::Text($Proveedor, 'Proveedor'));
        $this->Set('NombreContacto', Check::Text($NombreContacto, 'NombreContacto'));
        $this->Set('CorreoProveedor', Check::Text($CorreoProveedor, 'CorreoProveedor'));
        $this->Set('TelefonoProveedor', Check::Text($TelefonoProveedor, 'TelefonoProveedor'));
        $this->Set('ContactoReceptor', Check::Text($ContactoReceptor, 'ContactoReceptor'));
        $this->Set('Area', Check::Text($Area, 'Area'));
        $this->Set('Tramitador', Check::Text($Tramitador, 'Tramitador'));
        $this->Set('Revision', Check::Text($Revision, 'Revision'));
        $this->Set('Poliza', Check::Text($Poliza, 'Poliza'));
        $this->Set('TipoCliente', Check::Text($TipoCliente, 'TipoCliente'));
        $this->Set('Siniestro', Check::Text($Siniestro, 'Siniestro'));
        $this->Set('Asegurado', Check::Text($Asegurado, 'Asegurado'));
        $this->Set('TipoVehiculo', Check::Text($TipoVehiculo, 'TipoVehiculo'));
        $this->Set('Marca', Check::Text($Marca, 'Marca'));
        $this->Set('Modelo', Check::Text($Modelo, 'Modelo'));
        $this->Set('Anio', Check::Text($Anio, 'Anio'));
        $this->Set('Color', Check::Text($Color, 'Color'));
        $this->Set('SerieVehiculo', Check::Text($SerieVehiculo, 'SerieVehiculo'));
        $this->Set('Placas', Check::Text($Placas, 'Placas'));
        $this->Set('CalleProveedor', Check::Text($CalleProveedor, 'CalleProveedor'));
        $this->Set('NumeroExteriorProveedor', Check::Text($NumeroExteriorProveedor, 'NumeroExteriorProveedor'));
        $this->Set('ColoniaProveedor', Check::Text($ColoniaProveedor, 'ColoniaProveedor'));
        $this->Set('LocalidadProveedor', Check::Text($LocalidadProveedor, 'LocalidadProveedor'));
        $this->Set('MunicipioProveedor', Check::Text($MunicipioProveedor, 'MunicipioProveedor'));
        $this->Set('EstadoProveedor', Check::Text($EstadoProveedor, 'EstadoProveedor'));
        $this->Set('CodigoPostalProveedor', $CodigoPostalProveedor);
    }
}
