<?php

// Uso: php ejemplo.php [xml ruta.xml | timbrado UUID | lista | datos NOMBRE | json]
// El token se toma de la variable de entorno TAGCODE_TOKEN.
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Builder;
use tagcode\Sdk\Addendas\Enums\opAddendaStatus;
use tagcode\Sdk\Addendas\Enums\opSorianaTipoBulto;
use tagcode\Sdk\Addendas\Receptores\Soriana;
use tagcode\Sdk\Addendas\Receptores\SorianaConcepts;

require __DIR__ . '/../autoload.php';   // con Composer: require 'vendor/autoload.php';
date_default_timezone_set('America/Mexico_City');

$Token = getenv('TAGCODE_TOKEN');
if (!$Token) exit("Falta la variable de entorno TAGCODE_TOKEN (tu token de la API).\n");
$Accion = $argv[1] ?? 'lista';
$Dato = $argv[2] ?? '';

try {
    $Builder = new Builder();
    $Builder->Initialize($Token, getenv('TAGCODE_URL') ?: null);
    // Si vendes tu sistema: identifica a tu cliente para poder bloquearlo desde tu cuenta.
    // $Builder->SetClient(opClientKind::License, 'LIC-0042');
    // Para recibir cada resultado en tu sistema: tu webhook y tu referencia.
    // $Builder->SetWebhook('erp', 'PEDIDO-1024');

    if ($Accion === 'xml' && $Dato !== '') {
        // Un CFDI ya timbrado, aquí o con otro proveedor. 1 crédito de addenda cada vez.
        $Resultado = $Builder->AddToXml($Dato, CrearSoriana());
        $Ruta = "{$Resultado->Uuid}_{$Resultado->Name}.xml";
        $Resultado->Save($Ruta);
        echo "XML: $Ruta\n";
    } elseif ($Accion === 'timbrado' && $Dato !== '') {
        // Un CFDI que timbraste en tag code: el XML guardado queda con su addenda.
        $Resultado = $Builder->AddToStamp($Dato, CrearSoriana());
        echo "{$Resultado->Uuid} ya lleva la addenda {$Resultado->Name}.\n";
    } elseif ($Accion === 'lista') {
        foreach ($Builder->List() as $x) echo "$x->Name: $x->Title" . ($x->Status === opAddendaStatus::InValidation ? ' (en validación)' : '') . "\n";
    } elseif ($Accion === 'datos' && $Dato !== '') {
        $Detalle = $Builder->Get($Dato);
        echo $Detalle->Title . "\n";
        foreach ($Detalle->Fields as $x) echo "  $x->Name" . ($x->Required && $x->Default === null ? ' *' : '') . ": $x->Description\n";
        foreach ($Detalle->ItemFields as $x) echo "  Por concepto, $x->Name" . ($x->Required && $x->Default === null ? ' *' : '') . ": $x->Description\n";
    } elseif ($Accion === 'json') {
        // Para agregarla al timbrar con tagcode/sdk-connect: $Extras->AddAddenda($Soriana->ToJson());
        echo CrearSoriana()->ToJson() . "\n";
    } else {
        echo "Acción desconocida, o falta la ruta, el UUID o el nombre.\n";
    }
} catch (AddendaException $ex) {
    // ADD002 trae todos los datos que faltan, no solo el primero.
    echo $ex->getMessage() . "\n";
}

function CrearSoriana(): Soriana
{
    // Solo lo que no está en el CFDI. El número es el lugar del concepto en el comprobante.
    $Conceptos = new SorianaConcepts();
    $Conceptos->AddConcept(1, Codigo: '7501000000011');

    $Soriana = new Soriana();
    $Soriana->AddAddenda('12345', '24', '1', new DateTime(), opSorianaTipoBulto::Cajas, 3, $Conceptos, Cita: '998877', Pedido: '555001');
    return $Soriana;
}
