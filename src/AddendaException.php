<?php

namespace tagcode\Sdk\Addendas;

/** No se pudo completar la operación: la API la rechazó, no hubo conexión o falta un dato. */
final class AddendaException extends \Exception
{
    /**
     * Código del error. Los de la API son los de su documentación (por ejemplo, ADD002). Los de esta biblioteca son
     * SDK001 (sin conexión o sin respuesta), SDK002 (respuesta no esperada) y SDK003 (falta un dato o no es válido).
     */
    public string $Codigo;

    /** Descripción del error. */
    public string $Mensaje;

    /** Qué causó el error; null si no hay más información. Con ADD002 trae todos los datos que faltan o no son válidos. */
    public ?string $Detalle;

    /** @internal */
    public function __construct(string $Codigo, string $Mensaje, ?string $Detalle = null, ?\Throwable $Causa = null)
    {
        $this->Codigo = $Codigo;
        $this->Mensaje = $Mensaje;
        $this->Detalle = $Detalle === '' ? null : $Detalle;
        parent::__construct("($Codigo) $Mensaje" . ($this->Detalle === null ? '' : ' - ' . $this->Detalle), 0, $Causa);
    }

    /** @internal */
    public static function Invalid(string $Mensaje): self
    {
        return new self('SDK003', $Mensaje);
    }
}
