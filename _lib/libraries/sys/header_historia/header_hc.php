<?php
class TCPDF1 extends TCPDF
{ 
public $ruta_historia='';
public $historia_rz='';
public $historia_info='';
public $historia_pac='';
public $historia_idpac='';
	
function Header() {
	$this->Image($this->ruta_historia, 15, 5, 110, 15, '', '', 'T', false, 300,'',false, false, 0, false, false, false);
	$this->SetTextColor(31,43,78);
    // Set font
    $this->SetFont('helvetica', 'B', 15);
	$this->SetTextColor(31,43,78);
	$this->SetXY(110,5);
	// MultiCell($w, $h, $txt, $border=0, $align='J', $fill=0, $ln=1, $x='', $y='', $reseth=true, $stretch=0, $ishtml=false, $autopadding=true, $maxh=0)
    $this->MultiCell(80, 0, 'HISTORIA CLINICA', 0, 'R', 0, 1, '', '', true, 0, false, true, 0);
    $this->SetFont('helvetica', '', 8);
    $this->MultiCell(80, 0,$this->historia_pac , 0, 'R', 0, 1, 110, '', true, 0, false, true, 0);
    $this->MultiCell(80, 0,'Historia No:'.$this->historia_idpac , 0, 'R', 0, 1, 110, '', true, 0, false, true, 0);
	$this->SetXY(15,20);
	$this->SetDrawColor(31,43,78);
	$this->Cell(180, 0, '', 'T');
    }

    // Page footer
function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
		//RAZON SOCIAL
	 	$this->MultiCell(85, 0, $this->historia_rz, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(20, 0, $this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(85, 0, $this->historia_info, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
        // Page number
        //$this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>