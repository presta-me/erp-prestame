<?php
class TCPDF1 extends TCPDF
{ 
public $rutaimg3='';
public $pieimagen='';
public $textopie='';
public $anchocab='';
public $altocab='';
public $lineas_negocio='';
public $titulo='';
public $codigo='';
public $estilo='';
public $piey='';
public $piex='';
public $nombre_documento='';
public $nemonico='';
public $version='';



function Header() {

	//45 20
	$style = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
	$bigFont = 10;
	$imageScale = ( 128.0 / 26.0 ) * $bigFont;
	$smallFont = ( 18.0 / 26.0 ) * $bigFont;
		
	$this->SetFont('times', 'b', $bigFont );
	$this->Line(14, 6, 195, 6, $style);
	$this->MultiCell(54, 10, $this->titulo, 0, 'C', false, 1, 14,7, true, 0, false,true,0,'T',false);
	$this->SetFont('times', 'i', $smallFont );
	$startX = $this->GetX();
	$startY =$this->GetY();
	

	$filas=$this->writeHTMLCell(54, 10,14,$startY,$this->lineas_negocio,0,0,false,true,'C',true);
 	
	
	$startX = $this->GetX();
	$startY1 =$this->GetY()+($filas*10);

	$this->Line(70, 6 , 70, $startY1, $style);
	$this->SetFont('times', 'b', $bigFont );
	
	$this->MultiCell(54, 10, $this->nemonico, 0, 'C', false, 1, 75,7, true, 0, false,true,0,'T',false);

	$startXnom = $this->GetX();
	$startYnom =$this->GetY();

	
	$this->Line(70, $startYnom , 140, $startYnom, $style);

	$this->MultiCell(80, 10, $this->nombre_documento, 0, 'L', false, 1, 75,$startYnom+1, true, 0, false,true,0,'T',false);


	$this->MultiCell(54, 10, $this->version, 0, 'C', false, 1, 130,$startYnom, true, 0, false,true,0,'T',false);


	$startYli =$this->GetY();
	
	$this->Line(140, 6 , 140, $startYli, $style);

	$this->Line(14,6, 14, $startY1, $style);
	
	$this->Line(14, $startY1, 195, $startY1, $style);
	$this->Line(195, 6, 195, $startY1, $style);

       
        // Set font
        $this->SetFont('helvetica', 'B', 8);
        // Title
	$this->SetXY(180,6);
       
	
    }

    // Page footer
function Footer() {

		
	
	// Position at 15 mm from bottom
	 $this->SetY(-15);

        
       
        // Set font
        $this->SetFont('helvetica', 'I', 8); 
	
	// Page number
	 $this->SetY(-15);

	$this->Cell(0, 0, 'CONSULTE EL LISTADO MAESTRO. VERIFIQUE EL ESTADO DE REVISION ANTES DE UTILIZAR EL DOCUMENTO', 0, false, 'C', 0, '', 0, false, 'T', 'M');
	
	
	 $this->Cell(0, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');

		
	
	
	
	
    }





}
?>