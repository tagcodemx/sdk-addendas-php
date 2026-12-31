<?php

namespace tagcode\Sdk\Addendas\Internal;

use tagcode\Sdk\Addendas\AddendaException;

/** @internal */
final class Json
{
    private const Flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

    public static function Write(mixed $Value): string
    {
        // Con otra precisión, 0.16 se escribiría 0.16000000000000000333.
        $Precision = ini_set('serialize_precision', '-1');
        try {
            return self::Text($Value);
        } catch (\JsonException $ex) {
            throw AddendaException::Invalid($ex->getCode() === JSON_ERROR_UTF8 ? 'Un texto no está en UTF-8. Conviértelo antes de enviarlo.' : 'Un dato no se puede enviar: ' . $ex->getMessage());
        } finally {
            if ($Precision !== false) ini_set('serialize_precision', $Precision);
        }
    }

    /** Lee la respuesta de la API. */
    public static function Read(string $Text): mixed
    {
        try {
            return json_decode($Text, false, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $ex) {
            throw new AddendaException('SDK002', 'La API de tag code dio una respuesta que no se esperaba.', $ex->getMessage(), $ex);
        }
    }

    private static function Text(mixed $Value): string
    {
        if ($Value instanceof Raw) return $Value->Text;
        if ($Value instanceof \DateTimeInterface) return '"' . $Value->format('Y-m-d\TH:i:s') . '"';
        if (is_object($Value) && !$Value instanceof \JsonSerializable) $Value = $Object = get_object_vars($Value);
        if (!is_array($Value)) return json_encode($Value, self::Flags);
        $Items = [];
        if (!isset($Object) && ($Value === [] || array_keys($Value) === range(0, count($Value) - 1))) {
            foreach ($Value as $Item) $Items[] = self::Text($Item);
            return '[' . implode(',', $Items) . ']';
        }
        foreach ($Value as $Name => $Item) $Items[] = json_encode((string) $Name, self::Flags) . ':' . self::Text($Item);
        return '{' . implode(',', $Items) . '}';
    }
}
