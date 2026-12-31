<?php

namespace tagcode\Sdk\Addendas\Enums;

/** Con qué dato se identifica al cliente de tu sistema. */
final class opClientKind
{
    /** RFC del emisor. */
    public const Rfc = 'Rfc';

    /** Licencia del software del cliente. */
    public const License = 'License';

    /** Sucursal del cliente. */
    public const Branch = 'Branch';
}
