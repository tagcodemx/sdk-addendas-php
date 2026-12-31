<?php

namespace tagcode\Sdk\Addendas\Internal;

use tagcode\Sdk\Addendas\AddendaException;

/**
 * Revisa los datos antes de enviarlos y les da la forma que pide la API: así una captura incompleta se ve al momento.
 *
 * @internal
 */
final class Check
{
    private static array $Enums = [];

    public static function Text(?string $Value, string $Name): string
    {
        return self::Optional($Value) ?? throw AddendaException::Invalid("Falta $Name.");
    }

    public static function Optional(?string $Value): ?string
    {
        $Value = trim($Value ?? '');
        return $Value === '' ? null : $Value;
    }

    /** Un encabezado HTTP no admite acentos ni saltos de línea. */
    public static function Header(string $Text, string $Name): string
    {
        for ($i = 0; $i < strlen($Text); $i++)
            if ($Text[$i] < ' ' || $Text[$i] > '~') throw AddendaException::Invalid("$Name solo admite letras sin acento, números y signos comunes.");
        return $Text;
    }

    /** Uno de los valores de una clase de constantes (tagcode\Sdk\Addendas\Enums). */
    public static function Enum(string $Value, string $Class, string $Name): string
    {
        self::$Enums[$Class] ??= (new \ReflectionClass($Class))->getConstants();
        if (in_array($Value, self::$Enums[$Class], true)) return $Value;
        throw AddendaException::Invalid("$Name: usa un valor de " . substr($Class, strrpos($Class, '\\') + 1) . '.');
    }

    public static function EnumOrNull(?string $Value, string $Class, string $Name): ?string
    {
        return $Value === null || $Value === '' ? null : self::Enum($Value, $Class, $Name);
    }

    /** El día de una fecha, o de su texto. */
    public static function Day(\DateTimeInterface|string $Value, string $Name): string
    {
        if (is_string($Value)) {
            $Text = self::Text($Value, $Name);
            try {
                $Value = new \DateTimeImmutable($Text);
            } catch (\Exception) {
                throw AddendaException::Invalid("$Name no es una fecha válida: «{$Text}».");
            }
        }
        return $Value->format('Y-m-d');
    }

    public static function DayOrNull(\DateTimeInterface|string|null $Value, string $Name): ?string
    {
        return $Value === null || $Value === '' ? null : self::Day($Value, $Name);
    }

    /** Un número. Si es texto se envía con sus mismos decimales: '1.50' no pasa a 1.5. */
    public static function Number(float|int|string $Value, string $Name): Raw
    {
        $Text = is_string($Value) ? trim($Value) : $Value;
        if (!is_numeric($Text) || !is_finite((float) $Text)) throw AddendaException::Invalid("$Name debe ser un número.");
        if (is_string($Text)) {
            $Read = json_decode($Text);
            if (is_int($Read) || is_float($Read)) return new Raw($Text);
            $Text = (float) $Text;
        }
        return new Raw(Json::Write($Text));
    }

    /** Contenido de un archivo binario, o su ruta. */
    public static function File(?string $Value, string $Name): string
    {
        if ($Value === null || trim($Value) === '') throw AddendaException::Invalid("Falta $Name.");
        // Una ruta no lleva caracteres de control; un archivo binario, sí.
        $Content = strlen($Value) > 4096 || str_starts_with($Value, '%PDF') || strcspn($Value, "\x00\x01\x02\x03\x04\x05\x06\x07\x08\x0B\x0C\x0E\x0F\x10\x11\x12\x13\x14\x15\x16\x17\x18\x19\x1A\x1B\x1C\x1D\x1E\x1F") < strlen($Value);
        return $Content ? $Value : self::ReadFile($Value, $Name);
    }

    /**
     * Contenido de un documento. Se recibe su contenido o la ruta de su archivo: un XML empieza con "<".
     */
    public static function Document(?string $Value, string $Name): string
    {
        if (trim($Value ?? '') === '') throw AddendaException::Invalid("Falta $Name.");
        $Start = self::Start($Value);
        return $Start === '<' ? $Value : self::ReadFile($Value, $Name);
    }

    /** Primer carácter de un documento, sin su BOM. En UTF-16 solo puede ser un XML. */
    public static function Start(string $Text): string
    {
        if (str_starts_with($Text, "\xFF\xFE") || str_starts_with($Text, "\xFE\xFF")) return '<';
        return ltrim(self::NoBom($Text))[0] ?? '';
    }

    public static function NoBom(string $Text): string
    {
        return str_starts_with($Text, "\xEF\xBB\xBF") ? substr($Text, 3) : $Text;
    }

    private static function ReadFile(string $Path, string $Name): string
    {
        $Path = trim($Path);
        // Si el archivo no existe, no se muestra el texto completo: podría ser el contenido de un documento.
        $Shown = strlen($Path) > 200 ? substr($Path, 0, 200) . '…' : $Path;
        if (str_contains($Path, "\0") || !@is_file($Path)) throw AddendaException::Invalid("$Name: no se encuentra el archivo '$Shown'.");
        $Content = @file_get_contents($Path);
        if ($Content === false) throw AddendaException::Invalid("$Name: no se pudo leer el archivo '$Shown'.");
        return $Content !== '' ? $Content : throw AddendaException::Invalid("$Name: el archivo '$Shown' está vacío.");
    }
}
