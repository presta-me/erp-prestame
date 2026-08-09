<?php

class CustomTCPDF extends TCPDF {
	
	public $empresa = 'EMPRESA';
    public $nit = 'NIT';
    public $direccion = 'DIRECCION';
    public $centro_titulo = '';
    public $centro_subtitulo = '';
	public $derecha_titulo = '';
	public $derecha_subtitulo = '';

    function Header() {
        $ancho = $this->getPageWidth() * 0.95;
        $this->SetFillColor(192, 192, 192);
        $this->SetFont( '', 'b', 10);
		
        $this->Multicell($ancho * 0.5, '15', "$this->empresa \nNIT. $this->nit \n$this->direccion\n", 0, 'L', 0, 0, '', '', false, 1, false, true);
        $this->Multicell($ancho * 0.25, '15', "$this->centro_titulo \n$this->centro_subtitulo ", 0, 'L', 0, 0, '', '', true, 1, false, true);
        $this->Multicell($ancho * 0.25, '15', "$this->derecha_titulo \n$this->derecha_subtitulo", 0, 'L', 0, 1, '', '', true, 1, false, true);
		$this->Line(5, 20, $this->getPageWidth() - 5, 20);    
    }

    /*function Footer() {
        global $webcolor;

        $this->SetLineStyle( array( 'width' => 2, 'color' => array( $webcolor['black'] ) ) );
        $this->Line( 15, $this->getPageHeight() - 1.5 * 52 - 2, $this->getPageWidth() - 15, $this->getPageHeight() - 1.5 * 52 - 2 );
        $this->SetFont( 'times', '', 8 );
        $this->SetxY(35, -1.5 * 45, true );
        $this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 1, 'L', 0, '', 0, false, 'T', 'M');
        $this->SetxY(35, -1.5 * 35, true );
        $this->Cell(0, 10, $this->piefactura, 0, 1, 'L', 0, '', 1, false, 'T', 'M');
    }*/
}
?>
