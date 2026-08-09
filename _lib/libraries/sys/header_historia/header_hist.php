<?php
class TCPDF1 extends TCPDF
{ 
public $rutaencabeza1='';

function Header() {
        
	//$this->Image($this->rutaencabeza, 15, 5, 110, 15, '', '', 'T', false, 300,'',false, false, 0, false, false, false);
	$this->SetTextColor(31,43,78);
	$this->SetFont('helvetica', 'B', 15);
	$this->SetXY(15,10);
	$this->Cell(80, 0, 'Francisco Javier Apráez Ippolito', 0, false, 'L', 0, '', 0, false, 'M', 'M');
	$this->SetFont('helvetica', '', 12);
	$this->Ln();
	$this->Cell(80, 0, 'Ortopedia y Traumatología', 0, false, 'L', 0, '', 0, false, 'M', 'M');
	
        // Set font
        $this->SetFont('helvetica', 'B', 15);
        // Title
	$this->SetTextColor(31,43,78);
	$this->SetXY(110,15);
        $this->Cell(80, 0, 'HISTORIA CLÍNICA', 0, false, 'R', 0, '', 0, false, 'M', 'M');
	$this->Ln();
	$this->SetDrawColor(31,43,78);
	$this->Cell(180, 0, '', 'T');
    }

    // Page footer
function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        //$this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>