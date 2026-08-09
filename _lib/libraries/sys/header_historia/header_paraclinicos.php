<?php
class TCPDF1 extends TCPDF
{ 
public $ruta_ordenes='';
public $ordenes_rz='';
public $ordenes_info='';
public $titulo_orden = '';
	
function Header() {
	$this->Image($this->ruta_ordenes, 15, 5, 90, 15, '', '', 'T', true, 300,'',false, false, 0, false, false, false);
    // Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false)
	$this->SetTextColor(31,43,78);
    // Set font
    $this->SetFont('helvetica', 'B', 15);
	$this->SetTextColor(31,43,78);
	$this->SetXY(110,10);
	// MultiCell($w, $h, $txt, $border=0, $align='J', $fill=0, $ln=1, $x='', $y='', $reseth=true, $stretch=0, $ishtml=false, $autopadding=true, $maxh=0)
    $this->MultiCell(80, 0, $this->titulo_orden, 0, 'R', 0, 1, '', '', true, 0, false, true, 0);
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
	 	$this->MultiCell(85, 0, $this->ordenes_rz, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(20, 0, $this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(85, 0, $this->ordenes_info, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
        // Page number
        //$this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>