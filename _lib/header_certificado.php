<?php
class TCPDF1 extends TCPDF
{ 
public $rutaimg3='';
public $pieimagen='';
public $textopie='';
public $titulo='';

function Header() {

	$bigFont = 14;
		$imageScale = ( 128.0 / 26.0 ) * $bigFont;
		$smallFont = ( 16.0 / 26.0 ) * $bigFont;

		$factor = 0.3;
		$ancho = 100*$factor;
		$alto = 70 * $factor;
		
	$this->ImagePngAlpha($this->rutaimg3,15, 5, 128, 128 ,$ancho,$alto, 'PNG', null, 'T', false, 72, 'L' );
              //$this->Image($this->rutaimg3,12, 5, 190, 20, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

	
        // Set font
        $this->SetFont('helvetica', 'B', 11);
        // Title
	$this->SetXY(100,32);
        $this->Cell(10, 30, $this->titulo, 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
function Footer() {
	
	if($this->pieimagen != '')        
	$this->Image($this->pieimagen, 15, 252, 40, 10, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

	//imagen pie
	$this->Image($this->textopie, 15, 261, 180, 20, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

 	//$this->Cell(0, 30, $this->textopie, 0, false, 'C', 0, '', 0, false, 'M', 'M');
	//$this->writeHTMLCell (180, 0, 15, 250, '', 'T', 0, 0, true, 'L',true);
	//$this->writeHTMLCell (90, 0, 105, 255, $this->textopie, 0, 0, 0, true, 'L',true);
	// Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);        
	// Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>