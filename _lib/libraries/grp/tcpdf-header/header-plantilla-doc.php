<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

class DocPDF extends TCPDF
{
  protected $widthLeftHeader;
  protected $widthRightHeader;
  protected $tipoDocumento;

  protected $fechaGenera;

  // FACTURA FECHA
  protected $fechaVence;


  // NOMINA FECHA
  protected $fechaInicio;
  protected $fechaFinal;


  //DOC_SOPORTE
  protected $tituloCU;

  protected $headerTitle;
  protected $urlLogo;
  protected $representacion_grafica;
  protected $actividad;
  protected $contribuyente;
  protected $retenedor;
  protected $autorretenedor;
  protected $qr;
  protected $codigo;
  protected $resolucion;
  protected $resolucion_left;
  protected $autoica;
  protected $tituloProveedorTec;
  protected $CUFE;
  protected $CUNE;
  protected $razonSocial;
  protected $nit;
  protected $tipoOperacion;
  protected $contrato;
  protected $formaPago;
  protected $plazoDias;
  protected $medioPago;
  protected $ordenCompra;

  //nota_credito
  protected $facturaAsociada;
  protected $fechaGeneracionCUFE;
  protected $fechaGeneracionCUDE;
  protected $cufeHeader;
  //END

  //nota_doc_soporte
  protected $documentoAsociado;
  protected $fechaGeneracionCUDS;
  protected $cudsHeader;
  //end

  protected $regimen;
  protected $moneda;
  protected $footerCotizacion;

  //EN GENERAL

  public function setTipoDocumento($tipoDocumento)
  {
    $this->tipoDocumento = $tipoDocumento;
  }

  public function setwidthLeftHeader($widthLeftHeader)
  {
    $this->widthLeftHeader = $widthLeftHeader;
  }

  public function setwidthRightHeader($widthRightHeader)
  {
    $this->widthRightHeader = $widthRightHeader;
  }

  public function setFechaVence($fecha)
  {
    $this->fechaVence = $fecha;
  }

  public function setUrlLogo($urlLogo)
  {
    $this->urlLogo = $urlLogo;
  }
  public function setQr($_qr)
  {
    $this->qr = $_qr;
  }
  public function setRepresentacionGrafica($re_gra)
  {
    $this->representacion_grafica = $re_gra;
  }
  public function setActividad($actividad)
  {
    $this->actividad = $actividad;
  }
  public function setContribuyente($contribuyente)
  {
    $this->contribuyente = $contribuyente;
  }
  public function setRetenedor($retenedor)
  {
    $this->retenedor = $retenedor;
  }
  public function setAutorretenedor($autorretenedor)
  {
    $this->autorretenedor = $autorretenedor;
  }

  public function setTituloProveedorTec($titulo)
  {
    $this->tituloProveedorTec = $titulo;
  }

  public function setHeaderTitle($headerTitle)
  {
    $this->headerTitle = $headerTitle;
  }

  public function setResolucion($resolucion)
  {
    $this->resolucion = $resolucion;
  }

  public function setResolucionLeft($resolucion){
    $this->resolucion_left = $resolucion;
  }

  public function setAUTOICA($autoica)
  {
    $this->autoica = $autoica;
  }

  public function setCodigo($codigo)
  {
    $this->codigo = $codigo;
  }

  public function setTipoOperacion($tipo)
  {
    $this->tipoOperacion = $tipo;
  }

  public function setCUFE($CUFE)
  {
    $this->CUFE = $CUFE;
  }

  public function setCUNE($CUNE)
  {
    $this->CUNE = $CUNE;
  }

  public function setRazonSocial($razonSocial)
  {
    $this->razonSocial = $razonSocial;
  }

  public function setNit($nit)
  {
    $this->nit = $nit;
  }

  public function setFormaPago($tipo)
  {
    $this->formaPago = $tipo;
  }

   public function setContrato($contrato)
  {
    $this->contrato = $contrato;
  }

  public function setPlazoDias($dias)
  {
    $this->plazoDias = $dias;
  }

  public function setMedioPago($medio)
  {
    $this->medioPago = $medio;
  }

  public function setOrdenCompra($orden)
  {
    $this->ordenCompra = $orden;
  }

  public function setRegimen($regimen)
  {
    $this->regimen = $regimen;
  }

  public function setFechaGenera($fecha)
  {
    $this->fechaGenera = $fecha;
  }

  public function setFechaInicio($fecha)
  {
    $this->fechaInicio = $fecha;
  }

  public function setFechaFinal($fecha)
  {
    $this->fechaFinal = $fecha;
  }

  public function setMoneda($moneda)
  {
    $this->moneda = $moneda;
  }

  //nota_credito
  public function setFacturaAsociada($facturaAsociada){
    $this->facturaAsociada = $facturaAsociada;
  }
  public function setFechaGeneracionCUFE($fechaGeneracionCUFE){
    $this->fechaGeneracionCUFE = $fechaGeneracionCUFE;
  }

  public function setFechaGeneracionCUDE($fechaGeneracionCUDE)
  {
    $this->fechaGeneracionCUDE = $fechaGeneracionCUDE;
  }

  public function setCUFEHEADER($cufeHeader){
    $this->cufeHeader = $cufeHeader;
  }
  //END

  //nota_doc_soporte
  public function setDocumentoAsociado($documentoAsociado){
    $this->documentoAsociado = $documentoAsociado;
  }

  public function setFechaGeneracionCUDS($fechaGeneracionCUDS){
    $this->fechaGeneracionCUDS = $fechaGeneracionCUDS;
  }

  public function setCUDSHEADER($cudsHeader){
    $this->cudsHeader = $cudsHeader;
  } 
  
  //END



  public function setTituloCU($tituloCU){
    $this->tituloCU = $tituloCU;
  }

  public function setfooterCotizacion($footer_cotizacion)
  {
    $this->footerCotizacion = $footer_cotizacion;
  }


  function Header()
  {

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

      $logo = '<img src="' . $rutaImagenJPG . '" alt="logo"  width="110" height="110"><br/>';
    } else {
      
      $razonSocial_shorted = mb_substr($this->razonSocial, 0, 30);
      // if(strlen($this->razonSocial) > 20){
      //  $razonSocial_shorted .= '...';
      // }
      $logo = '<h1 style="font-size: 28px; font-weight: normal; word-wrap: break-word; white-space: nowrap;">'.$razonSocial_shorted.'</h1>';
    }



    $QR = '';
    if (!empty($this->qr)) {
      $QR = '<img src="' . $this->qr . '"   alt="codigo_qr" width="100" height="100" />';
    }


    $repr_graf  = '';
    if (!empty($this->representacion_grafica)) {
      $repr_graf = '<span style="font-size: 10px;">Representacion Gráfica</span><br/>';
    }

    $td_tipo_operacion = '';
    $td_value_tipo_operacion = '';
    if (!empty($this->tipoOperacion)) {
      $td_tipo_operacion = 'Tipo de Operación<br/>';
      $td_value_tipo_operacion = '<span style="font-size: 7px;">'. $this->tipoOperacion . '</span><br/>';
    }


    //VALIDAR SI HAY RESOLUCION EN TODOS LOS DOCUMENTOS EN GENERAL
    $RESOLUCION = !empty($this->resolucion) ? '<span style="font-size: 10px;">'. $this->resolucion .'</span><br/>' : '<br/>';
    
    $RESOLUCION_DIAN = !empty($this->resolucion_left) ? $this->resolucion_left : '';
    $AUTOICA = !empty($this->autoica) ? $this->autoica : '';


    //TITULOS DINAMICOS HEADER
    $td_titulos_dinamicos = '';

    //VALORES TITULOS DINAMICOS HEADER
    $td_valores_titulos_dinamicos = '';
    


    //$td_forma_pago = '';
    if (!empty($this->formaPago)) {
      $td_titulos_dinamicos .= 'Forma de Pago<br/>';
      $td_valores_titulos_dinamicos .= $this->formaPago . ' ' . $this->plazoDias . '<br/>';
    }

    //$td_medio_pago = '';
    if (!empty($this->medioPago)) {
      $td_titulos_dinamicos .= 'Medio de Pago<br/>';
      $td_valores_titulos_dinamicos .= $this->medioPago . '<br/>';
    }

    //$td_contrato = '';
    if (!empty($this->contrato)) {
      $td_titulos_dinamicos .= 'Contrato<br/>';
      $td_valores_titulos_dinamicos .= $this->contrato . '<br/>';
    }

    //$td_orden_compra = '';
    if (!empty($this->ordenCompra)) {
      $td_titulos_dinamicos .= 'Orden de Compra<br/>';
      $td_valores_titulos_dinamicos .= $this->ordenCompra . '<br/>';
    }

    //$td_moneda = '';
    if (!empty($this->moneda)) {
      $td_titulos_dinamicos .= 'Moneda<br/>';
      $td_valores_titulos_dinamicos .= $this->moneda . '<br/>';
    }


    //Factura asociada para NOTA_CREDITO
    if (!empty($this->facturaAsociada)) {
      $td_titulos_dinamicos .= 'Factura Asociada<br/>';
      $td_valores_titulos_dinamicos .= $this->facturaAsociada . '<br/>';
    }

    if (!empty($this->fechaGeneracionCUFE)) {
      $td_titulos_dinamicos .= 'Fecha Generación CUFE<br/>';
      $td_valores_titulos_dinamicos .= $this->fechaGeneracionCUFE . '<br/>';
    } 
    //end

    if(!empty($this->fechaGeneracionCUDE)){
      $td_titulos_dinamicos .= 'Fecha Generación CUDE<br/>';
      $td_valores_titulos_dinamicos .= $this->fechaGeneracionCUDE . '<br/>';
    }

    //Documento asociado para NOTA
    if(!empty($this->documentoAsociado)){
      $td_titulos_dinamicos .= 'Documento Asociado<br/>';
      $td_valores_titulos_dinamicos .= $this->documentoAsociado . '<br/>';
    }

    if(!empty($this->fechaGeneracionCUDS)) {
      $td_titulos_dinamicos .= 'Fecha Generación CUDS<br/>';
      $td_valores_titulos_dinamicos .= $this->fechaGeneracionCUDS . '<br/>';

    }//end


    $titulosFechasDocumento = '';
    $valoresFechaDocumento = '';

    //NOTA_CREDITO
    $nombre_documento = '';
    $valor_nombre_documento = '';
    $table_cufe_header = '';

    $values = '';
    switch ($this->tipoDocumento) {

      case 'FACTURA':

        $values = $this->razonSocial . ' NIT ' . $this->nit;

        if($this->formaPago == 'CONTADO'){
          $fechaVencimiento = '';
          $value_fechaVencimiento = '';

        } else {
          $fechaVencimiento = 'Fecha de Vencimiento<br/>';
          $value_fechaVencimiento = $this->fechaVence . '<br/>';
        }

        $titulosFechasDocumento = 'Fecha de Generación<br/>'.$fechaVencimiento;
        $valoresFechaDocumento = $this->fechaGenera . '<br/>' . $value_fechaVencimiento;
        $nombre_documento = '<br/>';
        $valor_nombre_documento = '<br/>';
        break;

      case 'NOMINA':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Liquidación Inicial<br/>Fecha de Liquidación Final<br/>';
        $valoresFechaDocumento = $this->fechaInicio . '<br/>' . $this->fechaFinal . '<br/>';
        break;

      case 'DOC_SOPORTE':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Generación<br/>Fecha de Vencimiento<br/>';
        $valoresFechaDocumento = $this->fechaGenera . '<br/>' . $this->fechaVence . '<br/>';
        break;

      case 'NOTA_CREDITO':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Generación<br/>Fecha de Vencimiento<br/>';
        $valoresFechaDocumento = $this->fechaGenera . '<br/>' . $this->fechaVence . '<br/>';
        $nombre_documento = '<br/>';
        $valor_nombre_documento = '<br/>';

        $table_cufe_header = '';
        if(!empty($this->cufeHeader)){

          $table_cufe_header = '  
          <tr>
            <td colspan="4" style="font-size: 7px">
              <span><b style="font-size: 7px">CUFE:</b> ' . $this->cufeHeader . '</span>
            </td>
          </tr>
        ';
        }
        
        break;

      case 'NOTA_DOC_SOPORTE':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Generación<br/>Fecha de Vencimiento<br/>';
        $valoresFechaDocumento = $this->fechaGenera . '<br/>' . $this->fechaVence . '<br/>';
        $nombre_documento = 'Tipo de Documento<br/>';
        $valor_nombre_documento = 'Nota Documento Soporte<br/>';

        $table_cufe_header = '  
          <tr>
            <td colspan="4" style="font-size: 7px">
              <span><b style="font-size: 7px">CUDS:</b> '.$this->cudsHeader.'</span>
            </td>
          </tr>
        ';
        break;

      case 'NOTA_DEBITO':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Generación<br/>Fecha de Vencimiento<br/>';
        $valoresFechaDocumento = $this->fechaGenera . '<br/>' . $this->fechaVence . '<br/>';
        $nombre_documento = '<br/>Tipo de Documento<br/>';
        $valor_nombre_documento = '<br/>Nota Débito<br/>';
        
        $table_cufe_header = '';
        if(!empty($this->cufeHeader)){

          $table_cufe_header = '  
          <tr>
            <td colspan="4" style="font-size: 7px">
              <span><b style="font-size: 7px">CUFE:</b> ' . $this->cufeHeader . '</span>
            </td>
          </tr>
        ';
        }
        
        break;

        case 'ORDEN_COMPRA':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Emisión<br/>Fecha Limite<br/>';
        $valoresFechaDocumento = $this->fechaInicio . '<br/>' . $this->fechaFinal . '<br/>';
        $nombre_documento = '<br/>Tipo de Documento';
        $valor_nombre_documento = '<br/>Orden de Compra';
        break;

        case 'FACTURA_COMPRA':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Causación<br/>Fecha de Factura<br/>';
        $valoresFechaDocumento = $this->fechaInicio . '<br/>' . $this->fechaFinal . '<br/>';
        $nombre_documento = '<br/>Tipo de Documento';
        $valor_nombre_documento = '<br/>Factura de Compra';
        break;

        case 'REMISION_COMPRA':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Remisión<br/>Fecha de Factura<br/>';
        $valoresFechaDocumento = $this->fechaInicio . '<br/>' . $this->fechaFinal . '<br/>';
        $nombre_documento = '<br/>Tipo de Documento';
        $valor_nombre_documento = '<br/>Remision de Compra';
        break;

        case 'DEVOLUCION_REMISION_COMPRA':
        $values = $this->razonSocial . ' NIT ' . $this->nit;
        $titulosFechasDocumento = 'Fecha de Remisión<br/>Fecha de Factura<br/>';
        $valoresFechaDocumento = $this->fechaInicio . '<br/>' . $this->fechaFinal . '<br/>';
        $nombre_documento = '<br/>Tipo de Documento';
        $valor_nombre_documento = '<br/>Devolución de Remision';
        break;
        
        case 'WITHOUT_HEADER_QUOTES':
        //$values = '';
        $logo = '';
        break;
    }


    $header = '
    
      <table cellpadding="4">
        <tr>
          <td style="width: ' . $this->widthLeftHeader . ';">'.$logo.'
            <span style="font-size: 9px">' . $values . '<br/>
            ' . $this->actividad . '
            ' . $this->contribuyente . '<br/>
            ' . $this->retenedor . '<br/>
            ' . $this->autorretenedor . '
            '.$RESOLUCION_DIAN.'
            '.$AUTOICA.'
            </span>
            
          </td>
          
          <td style="width: ' . $this->widthRightHeader . ';"><table><tr><td style="width: 70%; font-size: 14px">'.$this->headerTitle.'</td><td style="width: 30%; font-size: 13px">&nbsp;<b>' . $this->codigo . '</b></td></tr></table>  
            '.$repr_graf.'
            '.$RESOLUCION.'
            
          <table>
            <tr>
            <td style="width:26%;">
              <span style="font-size: 9px;">
                ' . $nombre_documento . '
                ' . $titulosFechasDocumento . '
                ' . $td_titulos_dinamicos . '
                ' . $td_tipo_operacion.'
                </span>
            </td>
            
            <td  style="width: 44%;">      
            <span style="font-size: 9px; text-align: right;">
                ' . $valor_nombre_documento . '
                ' . $valoresFechaDocumento . '
                ' . $td_valores_titulos_dinamicos . '
                ' . $td_value_tipo_operacion . '
                </span>
            </td>
            
            
            <td style="width: 3%"></td>
        
            <td style="width: 27%">
              ' . $QR . '
            </td>
            
          </tr>
          '.$table_cufe_header.'

          </table>
          </td>
        </tr>
      </table>

    ';
    $this->writeHTML($header, true, false, true, false, '');
  }



  function Footer()
  {

    // Verificar si se tiene el valor del CUNE
    if (!empty($this->CUNE)) {
      // Construir el nuevo footer con el CUNE
      $footer = '<div align="center">CUNE: ' . $this->CUNE . '<br/>' . $this->tituloProveedorTec . '</div>';
    } else {
      // Usar el footer original
      $footer_cotizacion = '<div align="center">' . $this->footerCotizacion . '</div>';
      $aux = !empty($this->tituloCU) ? $this->tituloCU : 'CUFE:'; 
        $footer = !empty($this->CUFE) ? '<div align="center">'.$aux.' ' . $this->CUFE . '<br/><br/>' . $this->tituloProveedorTec . '</div>' : $footer_cotizacion;
    }

    // Position at 25 mm from bottom
    $this->SetY(-25);
    // Set font
    $this->SetFont('dejavusans', '', 9);

    $this->writeHTML($footer, true, false, true, false, '');

    
    // Page number
    $this->Cell(0, 10, 'PÁGINA ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
  }
}
