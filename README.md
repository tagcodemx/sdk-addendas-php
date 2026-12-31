# tagcode/sdk-addendas

Agrega a tus CFDI 4.0 la addenda que pide cada receptor: OXXO, FEMSA, Walmart, Soriana, Coppel, Elektra, Pemex, Ford, Volkswagen y más.

- **Una clase por receptor**, con sus datos y su ayuda al escribir.
- **Solo indicas lo que no está en el CFDI:** los folios, fechas, importes y conceptos salen del comprobante.
- Funciona con CFDI **timbrados aquí o con otro proveedor**. El sello y el timbre no cambian.
- Si faltan datos, te dice **todos juntos** y no se cobra.

La biblioteca es gratuita. Necesitas una cuenta de tag code y créditos de addenda.

**Las addendas están en validación:** están hechas con las especificaciones disponibles, pero todavía ningún receptor nos ha confirmado un comprobante. Valida con tu cliente una primera factura.

## Instalación

Requiere PHP 8.0 o posterior con la extensión `curl`. No tiene dependencias.

Con Composer:

```
composer require tagcode/sdk-addendas
```

Sin Composer, copia la carpeta a tu proyecto y carga su `autoload.php`:

```php
require 'tagcode.Sdk.Addendas/autoload.php';
```

## Ejemplo

```php
use tagcode\Sdk\Addendas\Builder;
use tagcode\Sdk\Addendas\Enums\opSorianaTipoBulto;
use tagcode\Sdk\Addendas\Receptores\Soriana;
use tagcode\Sdk\Addendas\Receptores\SorianaConcepts;

// 1. Los datos por concepto, si el receptor los pide. El número es su lugar en el CFDI.
$Conceptos = new SorianaConcepts();
$Conceptos->AddConcept(1, Codigo: '7501000000011');
$Conceptos->AddConcept(2, Codigo: '7501000000028');

// 2. La addenda, con su clase.
$Soriana = new Soriana();
$Soriana->AddAddenda('12345', '24', '1', '2026-12-31', opSorianaTipoBulto::Cajas, 3, $Conceptos, Pedido: '555001');

// 3. El XML ya timbrado: la ruta del archivo o su contenido.
$Builder = new Builder();
$Builder->Initialize($Token);   // tu token; no lo escribas en el código

$Resultado = $Builder->AddToXml('factura.xml', $Soriana);
$Resultado->Save('factura.xml');   // su contenido también está en $Resultado->Xml
```

- Los valores fijos son constantes de las clases de `tagcode\Sdk\Addendas\Enums`: tu editor te las muestra al escribir.
- Una fecha se indica con un objeto `DateTime` o como texto. Los textos deben ir en UTF-8.

## Funciones de Builder

| Función | Para qué sirve | Créditos de addenda |
|---|---|---|
| `AddToXml(Xml, Addenda)` | Agregarla a un CFDI ya timbrado, aquí o con otro proveedor | 1 cada vez |
| `AddToStamp(Uuid, Addenda)` | Agregarla a un CFDI que timbraste en tag code; el XML guardado queda con ella | 1. Repetirla igual no se cobra |
| `List()` | Addendas disponibles | Sin costo |
| `Get(Name)` | Qué datos pide una addenda | Sin costo |

## Al timbrar

Con `tagcode/sdk-connect`, la factura sale del timbrado con su addenda:

```php
$Extras = new StampOptions();
$Extras->AddAddenda($Soriana->ToJson());
$Timbre = $Api->Stamp('factura.xml', false, $Extras);
```

## Receptores sin clase

Las addendas nuevas funcionan sin actualizar la biblioteca:

```php
$Addenda = new Generica();
$Addenda->AddAddenda('FORD');
$Addenda->AddField('Proveedor', 'ABC1A');
$Addenda->AddField('ASN', '123456');
```

## Bloquear a un cliente de tu sistema

Si vendes tu sistema, identifica a cada cliente con su RFC, licencia o sucursal. Si lo bloqueas en tu cuenta de tag code, recibe `LOG999` con tu mensaje:

```php
$Builder->SetClient(opClientKind::License, 'LIC-0042');
```

## Avisos a tus webhooks

`SetWebhook` establece el webhook de tu cuenta que recibe cada addenda agregada, con tu referencia para reconocerla. Se envía en todas las llamadas hasta que lo cambies. Para cambiar la referencia, llámala de nuevo; para dejar de avisar, `SetWebhook(null)`. Usa 1 crédito de webhook por destino; las consultas no lo usan:

```php
$Builder->SetWebhook('erp', 'PEDIDO-1024');
```

## Errores

Son `AddendaException`, con `Codigo`, `Mensaje` y `Detalle`:

| Código | Motivo |
|---|---|
| `ADD001` | No existe una addenda con ese nombre |
| `ADD002` | Faltan datos o no son válidos. `Detalle` los trae todos |
| `ADD003` | El comprobante no la admite: no es CFDI 4.0 o no es del tipo que acepta el receptor |
| `CUP001` | No tienes créditos de addenda |
| `SDK001` | No hay conexión con la API o no respondió a tiempo |
| `SDK002` | La API dio una respuesta que no se esperaba |
| `SDK003` | Falta un dato o no es válido; no se envió nada |

La biblioteca no reintenta por su cuenta. Cada llamada espera hasta 100 segundos; se cambia con `$Builder->Timeout`. Si `AddToXml` da `SDK001` porque la respuesta no llegó a tiempo, pudo usarse el crédito; `AddToStamp` se puede repetir igual sin cobro.

## Tu token

Quien tenga tu token puede usar tu cuenta. Guárdalo en la configuración de tu servidor, nunca en una página web ni en su JavaScript.

## Licencia

La biblioteca es de uso gratuito. Puedes incluirla en tus aplicaciones y entregarla a tus clientes con ellas. Consulta `LICENSE.txt`.

## Contacto

- Documentación: https://tagcode.com.mx/docs/sdk/addendas
- Correo: contacto@tagcode.com.mx
- WhatsApp: +52 618 271 5929
