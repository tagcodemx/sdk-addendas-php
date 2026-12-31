<?php

// Generado por Pruebas/generar.php: no se edita a mano.
namespace tagcode\Sdk\Addendas\Receptores;

use tagcode\Sdk\Addendas\Addenda;
use tagcode\Sdk\Addendas\AddendaException;
use tagcode\Sdk\Addendas\Internal\Check;

/**
 * Addenda de Pemex.
 *
 * Contrato, pedido, entrada de material o COPADE y posición presupuestaria.
 */
final class Pemex extends Addenda
{
    protected string $Name = 'PEMEX';

    /**
     * Llena los datos de la addenda. Lo demás sale del CFDI. No hace ninguna llamada.
     *
     * @param string $Ejercicio Ejercicio fiscal (año) de la entrada. 4 caracteres.
     * @param string|null $Contrato Número de contrato.
     * @param string|null $Pedido Orden de surtimiento o pedido.
     * @param string|null $Entrada Número de entrada de material o de COPADE.
     * @param string|null $Acreedor Número de acreedor.
     * @param string|null $Estimacion Número de estimación o remisión.
     * @param string|null $CentroGestor Centro gestor.
     * @param string|null $CentroEjecutor Centro ejecutor.
     * @param string|null $PosicionPresupuestaria Posición de afectación presupuestaria (POSICIONAP).
     * @param string|null $RecepcionSap Número de recepción SAP.
     * @param string|null $Region VU, región o activo.
     * @param string|null $FichaElabora Ficha del funcionario que elabora la COPADE.
     * @param string|null $FichaFirma Ficha del funcionario que firma la COPADE.
     * @param string|null $Moneda Moneda. 3 caracteres. Si falta, sale del CFDI.
     * @param string|null $Fondo Fondo.
     * @param string|null $PosicionFinanciera Posición financiera.
     * @throws AddendaException Falta un dato obligatorio o no es válido.
     */
    public function AddAddenda(string $Ejercicio, ?string $Contrato = null, ?string $Pedido = null, ?string $Entrada = null, ?string $Acreedor = null,
        ?string $Estimacion = null, ?string $CentroGestor = null, ?string $CentroEjecutor = null, ?string $PosicionPresupuestaria = null, ?string $RecepcionSap = null,
        ?string $Region = null, ?string $FichaElabora = null, ?string $FichaFirma = null, ?string $Moneda = null, ?string $Fondo = null,
        ?string $PosicionFinanciera = null): void
    {
        $this->Start(null);
        $this->Set('Contrato', $Contrato);
        $this->Set('Pedido', $Pedido);
        $this->Set('Entrada', $Entrada);
        $this->Set('Ejercicio', Check::Text($Ejercicio, 'Ejercicio'));
        $this->Set('Acreedor', $Acreedor);
        $this->Set('Estimacion', $Estimacion);
        $this->Set('CentroGestor', $CentroGestor);
        $this->Set('CentroEjecutor', $CentroEjecutor);
        $this->Set('PosicionPresupuestaria', $PosicionPresupuestaria);
        $this->Set('RecepcionSap', $RecepcionSap);
        $this->Set('Region', $Region);
        $this->Set('FichaElabora', $FichaElabora);
        $this->Set('FichaFirma', $FichaFirma);
        $this->Set('Moneda', $Moneda);
        $this->Set('Fondo', $Fondo);
        $this->Set('PosicionFinanciera', $PosicionFinanciera);
    }
}
