<?php
class TCPDF1 extends TCPDF
{ 
public $rutaencabeza='';

function Header() {
        
	$this->Image($this->rutaencabeza, 10, 5, 190, 15, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

	
        // Set font
        $this->SetFont('helvetica', 'B', 20);
        // Title
        $this->Cell(0, 15, '', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}
?>