<?php

namespace tagcode\Sdk\Addendas\Internal;

/**
 * JSON que ya viene escrito: se envía tal cual, para no cambiar sus números (1.50 no pasa a 1.5).
 *
 * @internal
 */
final class Raw
{
    public string $Text;

    public function __construct(string $Text)
    {
        $this->Text = $Text;
    }
}
