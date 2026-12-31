<?php

namespace tagcode\Sdk\Addendas\Enums;

/** Qué tan probada está una addenda. */
final class opAddendaStatus
{
    /** En validación: ningún receptor ha confirmado todavía un comprobante con ella. */
    public const InValidation = 'InValidation';

    /** Verificada: un receptor ya aceptó un comprobante con ella. */
    public const Verified = 'Verified';
}
