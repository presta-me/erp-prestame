<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

class DocPDF extends TCPDF {

    public $titulo = '';
    public $nit = '';
    public $direccion = '';
    public $movimiento_nombre = '';
    public $banco_serial = '';
    public $piefactura = '';
    public $titulo_centro = 'COMPROBANTE';
    public $titulo_derecha = 'No.';
    public $con_linea_header = false;

    function Header() {
        $this->Cell(5);
        $ancho_rel = $this->getPageWidth() * 0.95;
        $this->SetFillColor(192, 192, 192);
        $this->SetFont( 'times', 'b', 10);
        $this->Multicell($ancho_rel*0.5, '', "", 0, 'L', 0, 1, '', '', false, 1, false, true);
        $this->Multicell($ancho_rel*0.5, '', "$this->titulo \nNIT. $this->nit \n$this->direccion\n", 0, 'L', 0, 0, '', '', false, 1, false, true);
        $this->Multicell($ancho_rel*0.25, '', "$this->titulo_centro \n$this->movimiento_nombre ", 0, 'L', 0, 0, '', '', true, 1, false, true);
        $this->Multicell($ancho_rel*0.25, '', "$this->titulo_derecha \n$this->banco_serial", 0, 'L', 0, 1, '', '', true, 1, false, true);
        
        if ($this->con_linea_header) {
            $this->Line(15, 59, $this->getPageWidth() - 15, 59);    
        }
        
        $this->Ln();

       $this->SetTopMargin($this->GetY());
    }

    function Footer() {
        global $webcolor;

        $this->SetLineStyle( array( 'width' => 2, 'color' => array( $webcolor['black'] ) ) );
        $this->Line( 15, $this->getPageHeight() - 1.5 * 52 - 2, $this->getPageWidth() - 15, $this->getPageHeight() - 1.5 * 52 - 2 );
        $this->SetFont( 'times', '', 8 );
        $this->SetxY(35, -1.5 * 45, true );
        $this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 1, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetxY(35, -1.5 * 35, true );
        $this->Cell(0, 10, $this->piefactura, 0, 1, 'L', 0, '', 1, false, 'T', 'M');
    }
}
?>
