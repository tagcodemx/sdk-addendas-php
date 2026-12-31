<?php

namespace tagcode\Sdk\Addendas\Internal;

use tagcode\Sdk\Addendas\AddendaException;

/**
 * Llamadas a la API con el token del usuario. Los errores llegan como AddendaException.
 *
 * @internal
 */
final class Client
{
    private const Version = '1.0.0';

    private string $Token;
    private string $Url;
    private ?\CurlHandle $Handle = null;

    public function __construct(#[\SensitiveParameter] string $Token, string $Url)
    {
        if (!function_exists('curl_init')) throw AddendaException::Invalid('PHP necesita la extensión curl. Actívala en php.ini.');
        $this->Token = $Token;
        $this->Url = $Url;
    }

    /** Llama a la API y regresa los datos de su respuesta: un objeto o una lista. */
    public function Call(string $Verb, string $Path, array $Headers, int $Timeout, ?array $Body = null): Data|array
    {
        $Lines = ['Authorization: ' . $this->Token, 'Accept: application/json', 'Expect:'];
        foreach ($Headers as $Name => $Value) $Lines[] = $Name . ': ' . $Value;
        $Options = [
            CURLOPT_URL => $this->Url . $Path,
            CURLOPT_CUSTOMREQUEST => $Verb,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS | CURLPROTO_HTTP,
            CURLOPT_CONNECTTIMEOUT => min(30, $Timeout),
            CURLOPT_TIMEOUT => $Timeout,
            CURLOPT_NOSIGNAL => true,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'tagcode.Sdk.Addendas.Php/' . self::Version . ' PHP/' . PHP_VERSION,
            // curl repite por su cuenta una petición si la conexión que reutiliza ya estaba cerrada. Lo que no es consulta usa una nueva.
            CURLOPT_FRESH_CONNECT => $Verb !== 'GET',
        ];
        if ($Body !== null) {
            $Lines[] = 'Content-Type: application/json; charset=utf-8';
            $Options[CURLOPT_POSTFIELDS] = Json::Write($Body);
        }
        $Options[CURLOPT_HTTPHEADER] = $Lines;
        // En Windows, PHP no trae los certificados de las autoridades: se usan los del sistema (CURLSSLOPT_NATIVE_CA).
        if (PHP_OS_FAMILY === 'Windows' && !ini_get('curl.cainfo') && !ini_get('openssl.cafile') && curl_version()['version_number'] >= 0x074700) $Options[CURLOPT_SSL_OPTIONS] = 16;

        $Handle = $this->Handle ??= curl_init();
        curl_reset($Handle);
        curl_setopt_array($Handle, $Options);
        $Content = curl_exec($Handle);
        $Error = curl_errno($Handle);
        if ($Error !== 0 || !is_string($Content)) {
            $Late = $Error === CURLE_OPERATION_TIMEOUTED;
            $Reason = $Late ? null : curl_error($Handle);
            if ($Error === 60 || $Error === 77) $Reason .= '. Revisa curl.cainfo en php.ini.';
            $this->Handle = null;
            throw new AddendaException('SDK001', $Late ? 'La API de tag code no respondió a tiempo.' : 'No se pudo conectar con la API de tag code.', $Reason);
        }
        $Status = (int) curl_getinfo($Handle, CURLINFO_RESPONSE_CODE);

        // Lo que no es JSON es una página de error del servidor o de un proxy: se informa con su estatus.
        $Answer = json_decode($Content, false, 512, JSON_BIGINT_AS_STRING);
        if ($Status >= 200 && $Status < 300) {
            if ($Answer instanceof \stdClass) return new Data($Answer);
            if (is_array($Answer)) return Data::List($Answer);
        }
        $Data = new Data($Answer instanceof \stdClass ? $Answer : null);
        if ($Data->Text('Code') !== '') throw new AddendaException($Data->Text('Code'), $Data->TextOrNull('Message') ?? 'La API rechazó la solicitud.', $Data->TextOrNull('Details'));
        throw new AddendaException('SDK002', 'La API de tag code dio una respuesta que no se esperaba.', 'HTTP ' . $Status);
    }

    // El token no se muestra en var_dump ni en los registros de errores.
    public function __debugInfo(): array
    {
        return ['Url' => $this->Url];
    }
}
