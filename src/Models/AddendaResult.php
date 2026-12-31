<?php

namespace tagcode\Sdk\Addendas\Models;

use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Data;

/** El CFDI con su addenda. */
final class AddendaResult
{
    /** Folio fiscal del comprobante. */
    public string $Uuid;

    /** Nombre de la addenda que se agregó. */
    public string $Name;

    /** Contenido del XML, listo para enviarlo a tu cliente o guardarlo en tu base de datos. */
    public string $Xml;

    /** @internal */
    public function __construct(Data $x)
    {
        $this->Uuid = $x->Text('Uuid');
        $this->Name = $x->Text('Name');
        $this->Xml = $x->Bytes('Xml') ?? throw new AddendaException('SDK002', 'La API de tag code dio una respuesta que no se esperaba.');
    }

    /**
     * Guarda el XML en un archivo. Si ya existe, lo reemplaza.
     *
     * @param string $Path Ruta del archivo.
     * @throws AddendaException No se pudo escribir. El XML sigue en $Xml.
     */
    public function Save(string $Path): void
    {
        if (trim($Path) === '') throw AddendaException::Invalid('Falta la ruta del archivo.');
        if (@file_put_contents($Path, $this->Xml) === false) throw AddendaException::Invalid("No se pudo escribir el archivo '$Path'. Revisa que la carpeta exista y que PHP tenga permiso.");
    }
}
