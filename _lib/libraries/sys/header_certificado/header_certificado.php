<?php
class TCPDF1 extends TCPDF
{ 
public $ruta_certificado='';
public $numero_certificado = 0;
public $nombre_paciente = '';
public $certificado_rz = '';
public $certificado_info = '';
public $titulo = '';
	
function Header() {
        
	$this->Image($this->ruta_certificado, 15, 5, 110, 15, '', '', 'T', false, 300,'',false, false, 0, false, false, false);

	$pac = $this->numero_certificado;
	$nompaci = $this->nombre_paciente;
	$titulo_cert = $this->titulo;
        // Set font
        $this->SetFont('helvetica', 'B', 10);
        // Title
	$this->SetTextColor(31,43,78);
	$this->SetXY(120,10);
        $this->Cell(80, 0, $titulo_cert, 0, false, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln();
		$this->SetFont('helvetica', 'B', 8);
		$this->Cell(185, 0, "$nompaci", 0, false, 'R', 0, '', 0, false, 'M', 'M');
		$this->Ln();
		$this->Cell(185, 0, "Certificado No:$pac", 0, false, 'R', 0, '', 0, false, 'M', 'M');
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
		//RAZON SOCIAL
	 	$this->MultiCell(85, 0, $this->certificado_rz, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(20, 0, $this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
		$this->MultiCell(85, 0, $this->certificado_info, 0, 'C', 0, 0, '', '', true, 0, false, true, 0);
        // Page number
        //$this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }


}
?>