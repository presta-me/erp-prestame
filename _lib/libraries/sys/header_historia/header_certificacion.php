<?php
class TCPDF1 extends TCPDF
{ 
public $rutaencabeza='';
public $numeropac = 0;
public $nombrepac = '';
	
function Header() {
        
	$this->Image($this->rutaencabeza, 15, 5, 110, 15, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

	$pac = $this->numeropac;
	$nompaci = $this->nombrepac;
        // Set font
        $this->SetFont('helvetica', 'B', 10);
        // Title
	$this->SetTextColor(31,43,78);
	$this->SetXY(110,10);
        $this->Cell(80, 0, 'CERTIFICADO MEDICO OCUPACIONAL', 0, false, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln();
		$this->SetFont('helvetica', 'B', 8);
		$this->Cell(175, 0, "No. $pac", 0, false, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln();
		$this->Cell(175, 0, "$nompaci", 0, false, 'R', 0, '', 0, false, 'M', 'M');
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
        $this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>