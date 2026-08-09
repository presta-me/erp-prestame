<?php 
error_reporting(E_ALL);
ini_set('display_errors', '1');

class MyPDF extends TCPDF {
	
	protected $urlLogo;
  protected $codigo;

	public function setUrlLogo($urlLogo) {
    	$this->urlLogo = $urlLogo;
  }

  public function setCodigo($code) {
    $this->codigo = $code;
  }


function Header () {

  $logo = "";

	$rutaImagenPNG = $this->urlLogo;

    if (
      !empty($rutaImagenPNG) && 
      mb_substr($rutaImagenPNG, -1) !== "/" && 
      file_exists($rutaImagenPNG)
    ) {
      
      $rutaImagenJPG = preg_replace('/\.png$/', '.jpg', $rutaImagenPNG);

      if (!file_exists($rutaImagenJPG)) {
        $imagenPNG = imagecreatefrompng($rutaImagenPNG);
        if ($imagenPNG !== false) {
          imagejpeg($imagenPNG, $rutaImagenJPG, 100);
          imagedestroy($imagenPNG);
        }
      }

      $logo = '<img src="' . $rutaImagenJPG . '" alt="logo"  width="75" height="75">';
    }


    $header = '
      <table cellpadding="2" border="1">
        <tr>
          <td width="20%" height="40" style="text-align: center; vertical-align: middle;">'.$logo.'</td>    
          <td width="60%" style="text-align: center; vertical-align: middle;"><h1 style="margin: 0; padding: 0; line-height: 3.6">SOLICITUD DE PERSONAL</h1></td>     
          <td width="20%" style="text-align: left; vertical-align: middle;">
            <table cellpadding="1" cellspacing="2" style="text-align: center; vertical-align: middle;">
              <tr>
                <td style="text-align: left; border-bottom: 1px solid black;">Código: ' . $this->codigo . '</td>
              </tr>
              <tr>
                <td style="text-align: left; border-bottom: 1px solid black;">Página: ' . $this->getAliasNumPage() . '</td>
              </tr>
              <tr>
                <td style="text-align: left; border-bottom: 1px solid black;">Edición: v1</td>
              </tr>
              <tr>
                <td style="text-align: left; border-bottom: 1px solid black;">Fecha: ' . date('d-m-Y') . '</td>
              </tr>
            </table>
          </td>     
        </tr>
      </table>
    ';

    $this->writeHTML($header, true, false, true, false, '');

}

 function Footer()
  {
  	$this->Cell(0, 10, 'PÁGINA ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
  }

}