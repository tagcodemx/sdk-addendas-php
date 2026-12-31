<?php

namespace tagcode\Sdk\Addendas\Internal;

/**
 * Datos de una respuesta. Lo que falta llega vacío, no como error: así una versión nueva de la API no rompe esta biblioteca.
 *
 * @internal
 */
final class Data
{
    private \stdClass $Value;

    public function __construct(?\stdClass $Value = null)
    {
        $this->Value = $Value ?? new \stdClass();
    }

    /** @return Data[] */
    public static function List(mixed $Items): array
    {
        $Result = [];
        foreach (is_array($Items) ? $Items : [] as $Item) if ($Item instanceof \stdClass) $Result[] = new self($Item);
        return $Result;
    }

    public function Set(string $Name, mixed $Value): void
    {
        $this->Value->$Name = $Value;
    }

    public function TextOrNull(string $Name): ?string
    {
        $Value = $this->Value->$Name ?? null;
        return $Value === null || is_string($Value) ? $Value : Json::Write($Value);
    }

    public function Text(string $Name): string
    {
        return $this->TextOrNull($Name) ?? '';
    }

    public function IntOrNull(string $Name): ?int
    {
        $Value = $this->Value->$Name ?? null;
        return is_numeric($Value) ? (int) $Value : null;
    }

    public function Int(string $Name): int
    {
        return $this->IntOrNull($Name) ?? 0;
    }

    public function FloatOrNull(string $Name): ?float
    {
        $Value = $this->Value->$Name ?? null;
        return is_numeric($Value) ? (float) $Value : null;
    }

    public function Float(string $Name): float
    {
        return $this->FloatOrNull($Name) ?? 0.0;
    }

    public function BoolOrNull(string $Name): ?bool
    {
        $Value = $this->Value->$Name ?? null;
        return is_bool($Value) ? $Value : null;
    }

    public function Bool(string $Name): bool
    {
        return $this->BoolOrNull($Name) ?? false;
    }

    /** Las fechas con hora de la API vienen en UTC: se pasan a la zona horaria de PHP. */
    public function DateOrNull(string $Name): ?\DateTimeImmutable
    {
        $Text = $this->TextOrNull($Name);
        if ($Text === null || $Text === '') return null;
        try {
            return (new \DateTimeImmutable($Text))->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        } catch (\Exception) {
            return null;
        }
    }

    /** @return string[] */
    public function Texts(string $Name): array
    {
        $Value = $this->Value->$Name ?? null;
        return is_array($Value) ? array_map(fn ($x) => is_string($x) ? $x : Json::Write($x), array_values($Value)) : [];
    }

    public function Node(string $Name): ?Data
    {
        $Value = $this->Value->$Name ?? null;
        return $Value instanceof \stdClass ? new self($Value) : null;
    }

    /** @return Data[] */
    public function Nodes(string $Name): array
    {
        return self::List($this->Value->$Name ?? null);
    }

    /** Filas con columnas que dependen de la consulta (catálogos del SAT). */
    public function Rows(string $Name): array
    {
        return array_map(fn (Data $x) => array_map(fn ($v) => $v === null || is_string($v) ? $v : Json::Write($v), get_object_vars($x->Value)), $this->Nodes($Name));
    }

    /** La API entrega los archivos en base64, y los de texto (XML, SVG) a veces como texto: esos siempre empiezan con "<". */
    public function Bytes(string $Name): ?string
    {
        $Text = $this->Text($Name);
        if ($Text === '') return null;
        if (ltrim($Text, "\xEF\xBB\xBF \t\r\n")[0] === '<') return $Text;
        $Result = base64_decode($Text, true);
        return $Result === false ? null : $Result;
    }
}
