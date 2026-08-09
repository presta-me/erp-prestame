<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');


class InvoicePdf extends TCPDF {
	public $imagenlogo='';
	public $titulo='';
	public $direccion='';
	public $ciudad='';	
	public $nit='';	
	public $pedido='';	
	public $piefactura='';
	public $sede='';
	public $lema='';	
	# Page header and footer code.
	function Header() {
		global $webcolor;
		$this->SetFillColor(191,191,191);//204,255,204
		
		# The image is this much larger than the company name text.
		$bigFont = 14;
		$imageScale = ( 128.0 / 26.0 ) * $bigFont;
		$smallFont = ( 16.0 / 26.0 ) * $bigFont;

		
		
		$this->ImagePngAlpha($this->imagenlogo,72, 20, 128, 128 ,100,$imageScale, 'PNG', null, 'T', false, 72, 'L' );

		$this->Cell(5);
		$this->SetFont('times', 'b', $bigFont );
		$this->Cell( 0, 0, $this->titulo, 0, 1 , 'C');
		if($this->lema <> ''){
		$this->SetFont('times', 'b', $bigFont-4 );
		$this->Cell( $imageScale );
		$this->Cell( 0, 0, $this->lema, 0, 1 , 'C');		
			}
		$this->SetFont('times', 'i', $smallFont );
		$this->Cell( $imageScale );
		$this->Cell( 0, 0, 'NIT : '.$this->nit, 0, 1 , 'C');
		$this->Cell( $imageScale );
		$this->Cell( 0, 0, $this->direccion, 0, 1 ,'C');
		$this->Cell( $imageScale );
		$this->Cell( 0, 0,  $this->ciudad, 0, 1, 'C' );
		$this->Cell( $imageScale );
		$this->Cell( 0, 0,  $this->sede, 0, 1, 'C' );
		
		

		$this->Cell( $imageScale );
		$this->Cell( 0, 0, '', 0, 1 );
		$this->Cell( $imageScale );
		$startX = $this->GetX();
		$startY =$this->GetY();
		$this->Cell( 0, 0,  $this->pedido, 0, 1,'C',false);
		
		$this->SetY( 1.5 * 72, true );
		$this->SetLineStyle( array( 'width' => 2, 'color' => array( $webcolor['black'] ) ) );
		$this->Line( 15, 36 + $imageScale, $this->getPageWidth() - 15, 36 + $imageScale );
	}

	function Footer() {
		global $webcolor;
		
		$this->SetLineStyle( array( 'width' => 2, 'color' => array( $webcolor['black'] ) ) );
		
		$this->Line( 15, $this->getPageHeight() - 1.5 * 72 - 2, $this->getPageWidth() - 15, $this->getPageHeight() - 1.5 * 72 - 2 );
		$this->SetFont( 'times', '', 8 );
		$this->SetxY(35, -1.5 * 65, true );
		//$this->Cell( 72, 0, 'Invoice prepared for ' . $this->invoiceData['user'] . ' on ' . $this->invoiceData['date'] );
 		$this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
		$this->SetxY(35, -1.5 * 72, true );
		//$this->Cell(0, 10, $this->piefactura, 0, false, 'L', 0, '', 2, false, 'T', 'M');
		$this->Cell(0, 0, $this->piefactura, 0, 1, 'C', 0, '', 1, false, 'T', 'M');		

	}
	
	
}

?>
