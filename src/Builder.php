<?php

namespace tagcode\Sdk\Addendas;

use tagcode\Sdk\Addendas\Enums\opClientKind;
use tagcode\Sdk\Addendas\Internal\Check;
use tagcode\Sdk\Addendas\Internal\Client;
use tagcode\Sdk\Addendas\Internal\Data;
use tagcode\Sdk\Addendas\Models\AddendaDetail;
use tagcode\Sdk\Addendas\Models\AddendaInfo;
use tagcode\Sdk\Addendas\Models\AddendaResult;

/**
 * Agrega a tus CFDI 4.0 la addenda que pide cada receptor, con la API de tag code. El sello y el timbre no cambian.
 *
 * El token es el mismo de la API de timbrado. Guárdalo fuera del código: quien lo tenga puede usar tu cuenta.
 *
 *     $Femsa = new Femsa();
 *     $Femsa->AddAddenda('F142', '12345', 'cobranza@proveedor.mx', Pedido: '4500012345');
 *
 *     $Builder = new Builder();
 *     $Builder->Initialize($Token);
 *     $Builder->AddToXml('factura.xml', $Femsa)->Save('factura.xml');
 */
final class Builder
{
    private const Production = 'https://api.tagcode.com.mx';

    /** Segundos que espera cada respuesta, de 10 a 600. Predeterminado: 100. */
    public int $Timeout = 100;

    private ?Client $Client = null;
    private array $Identity = [];
    private array $Notify = [];

    /**
     * Prepara la biblioteca con tu cuenta. Se llama una vez, antes de las demás funciones. No se conecta: un token incorrecto se informa en la primera operación.
     *
     * @param string $Token Tu token de la API de tag code. Está en el panel de administración.
     * @param string|null $Url Dirección de la API, sin la versión. Solo hace falta si tag code te indicó una distinta de https://api.tagcode.com.mx.
     * @throws AddendaException Falta el token o la dirección no es válida.
     */
    public function Initialize(#[\SensitiveParameter] string $Token, ?string $Url = null): void
    {
        $Key = Check::Header(Check::Text($Token, 'el token de la API de tag code'), 'El token');
        $Address = rtrim(Check::Optional($Url) ?? self::Production, '/');
        $Scheme = strtolower((string) parse_url($Address, PHP_URL_SCHEME));
        if (($Scheme !== 'https' && $Scheme !== 'http') || !parse_url($Address, PHP_URL_HOST)) throw AddendaException::Invalid('La dirección de la API no es válida.');
        $this->Client = new Client($Key, $Address);
    }

    /**
     * Identifica al cliente de tu sistema en todas las llamadas a la API. Si lo bloqueas en tu cuenta, recibe LOG999 con tu mensaje. Se llama una vez, antes o después de Initialize.
     *
     * @param string $Kind Con qué dato lo identificas: opClientKind::Rfc, opClientKind::License u opClientKind::Branch.
     * @param string|null $Value El RFC, la licencia o la sucursal, igual que en tus bloqueos; null para dejar de enviarlo.
     * @throws AddendaException El valor tiene acentos u otros caracteres que no se pueden enviar.
     */
    public function SetClient(string $Kind, ?string $Value): void
    {
        $Name = Check::Enum($Kind, opClientKind::class, 'Kind');
        $Text = Check::Optional($Value);
        $this->Identity = $Text === null ? [] : ['X-Tagcode-Kind' => $Name, 'X-Tagcode-Value' => Check::Header($Text, 'Value')];
    }

    /**
     * Establece los webhooks de tu cuenta que reciben el resultado de cada operación. Se envía en todas las llamadas a la API hasta que lo cambies o lo quites.
     *
     * Solo avisan AddToXml y AddToStamp. Usa 1 crédito de webhook por destino en cada una; las consultas no avisan ni lo usan.
     *
     * @param string|null $Webhook Nombre del webhook. Varios se separan con coma; null para dejar de enviarlo.
     * @param string|null $Reference Tu referencia para reconocer el aviso, hasta 200 caracteres. Obligatoria con $Webhook. Para cambiarla entre operaciones, llama de nuevo a esta función.
     * @throws AddendaException Falta un dato, o lleva acentos u otros caracteres que no se pueden enviar.
     */
    public function SetWebhook(?string $Webhook, ?string $Reference = null): void
    {
        $Name = Check::Optional($Webhook);
        $Text = Check::Optional($Reference);
        if ($Name === null && $Text !== null) throw AddendaException::Invalid('Falta Webhook: va junto con Reference.');
        if ($Name !== null && $Text === null) throw AddendaException::Invalid('Falta Reference: va junto con Webhook.');
        if (strlen($Text ?? '') > 200) throw AddendaException::Invalid('Reference admite hasta 200 caracteres.');
        $this->Notify = $Name === null ? [] : ['X-Tagcode-Webhook' => Check::Header($Name, 'Webhook'), 'X-Tagcode-Reference' => Check::Header($Text, 'Reference')];
    }

    /**
     * Agrega la addenda a un CFDI ya timbrado, aquí o con otro proveedor. Usa 1 crédito de addenda cada vez: el XML no se guarda en tag code.
     *
     * @param string $Xml El XML timbrado: la ruta del archivo o su contenido.
     * @param Addenda $Addenda La addenda del receptor, con sus datos.
     * @return AddendaResult El XML con su addenda. Si ya tenía una de ese receptor, se reemplaza.
     * @throws AddendaException Falta un dato o no es válido (ADD002, con todos juntos), el comprobante no la admite (ADD003), no hay créditos (CUP001) o no hubo conexión.
     */
    public function AddToXml(string $Xml, Addenda $Addenda): AddendaResult
    {
        return new AddendaResult($this->Call('POST', '/4.0/addenda', ['XmlBase64' => base64_encode(Check::Document($Xml, 'Xml')), 'Addenda' => $Addenda->Build()]));
    }

    /**
     * Agrega la addenda a un CFDI que timbraste en tag code. El XML guardado queda con ella, y la llevan sus siguientes envíos y descargas.
     * Usa 1 crédito de addenda; repetirla con los mismos datos no se cobra.
     *
     * @param string $Uuid Folio fiscal.
     * @param Addenda $Addenda La addenda del receptor, con sus datos.
     * @return AddendaResult El XML con su addenda. Si ya tenía una de ese receptor, se reemplaza.
     * @throws AddendaException Falta un dato o no es válido (ADD002, con todos juntos), el comprobante no la admite (ADD003), no hay créditos (CUP001) o no hubo conexión.
     */
    public function AddToStamp(string $Uuid, Addenda $Addenda): AddendaResult
    {
        return new AddendaResult($this->Call('POST', '/4.0/stamps/' . rawurlencode(Check::Text($Uuid, 'Uuid')) . '/addenda?format=base64', $Addenda->Build()));
    }

    /**
     * Addendas disponibles en la API. Sin costo.
     *
     * @return AddendaInfo[]
     * @throws AddendaException La API rechazó la solicitud o no hubo conexión.
     */
    public function List(): array
    {
        $Answer = $this->Call('GET', '/4.0/addendas');
        return array_map(fn (Data $x) => new AddendaInfo($x), is_array($Answer) ? $Answer : $Answer->Nodes('Items'));
    }

    /**
     * Qué datos pide una addenda, con un ejemplo. Sin costo.
     *
     * @param string $Name Nombre de la addenda, por ejemplo OXXO.
     * @throws AddendaException La addenda no existe (ADD001) o no hubo conexión.
     */
    public function Get(string $Name): AddendaDetail
    {
        return new AddendaDetail($this->Call('GET', '/4.0/addendas/' . rawurlencode(Check::Text($Name, 'Name'))));
    }

    private function Call(string $Verb, string $Path, ?array $Body = null): Data|array
    {
        if ($this->Client === null) throw AddendaException::Invalid('Falta llamar a Initialize.');
        if ($this->Timeout < 10 || $this->Timeout > 600) throw AddendaException::Invalid('Timeout va de 10 a 600 segundos.');
        $Answer = $this->Client->Call($Verb, $Path, $this->Identity + $this->Notify, $this->Timeout, $Body);
        // Solo la lista de addendas puede llegar sin un objeto.
        if (is_array($Answer) && $Path !== '/4.0/addendas') throw new AddendaException('SDK002', 'La API de tag code dio una respuesta que no se esperaba.');
        return $Answer;
    }
}
