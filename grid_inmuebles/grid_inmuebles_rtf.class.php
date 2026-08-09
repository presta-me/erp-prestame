<?php

class grid_inmuebles_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
      $this->Texto_tag = "";
   }

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_inmuebles";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_inmuebles.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_inmuebles']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_inmuebles'])) ? $this->New_label['id_inmuebles'] : "COD."; 
          if ($Cada_col == "id_inmuebles" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['propietario_id_propietario'])) ? $this->New_label['propietario_id_propietario'] : "PROPIETARIO"; 
          if ($Cada_col == "propietario_id_propietario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechaingreso'])) ? $this->New_label['fechaingreso'] : "FECHA INGRESO"; 
          if ($Cada_col == "fechaingreso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['propiedad_id_propiedad'])) ? $this->New_label['propiedad_id_propiedad'] : "TIPO DE INMUEBLE"; 
          if ($Cada_col == "propiedad_id_propiedad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ubicacion_id_ubicacion'])) ? $this->New_label['ubicacion_id_ubicacion'] : "MUNICIPIO"; 
          if ($Cada_col == "ubicacion_id_ubicacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['area_id_zona'])) ? $this->New_label['area_id_zona'] : "ZONA"; 
          if ($Cada_col == "area_id_zona" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "DIRECCION"; 
          if ($Cada_col == "direccion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['operacion'])) ? $this->New_label['operacion'] : "TIPO DE OPERACION"; 
          if ($Cada_col == "operacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor'])) ? $this->New_label['valor'] : "VR.ARRIENDO"; 
          if ($Cada_col == "valor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['admoninmueble'])) ? $this->New_label['admoninmueble'] : "VR. ADMON"; 
          if ($Cada_col == "admoninmueble" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['correo'])) ? $this->New_label['correo'] : "CORREO"; 
          if ($Cada_col == "correo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleados_id_empleado'])) ? $this->New_label['empleados_id_empleado'] : "CAPTADOR"; 
          if ($Cada_col == "empleados_id_empleado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_inmuebles = $Busca_temp['id_inmuebles']; 
          $tmp_pos = strpos($this->id_inmuebles, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_inmuebles))
          {
              $this->id_inmuebles = substr($this->id_inmuebles, 0, $tmp_pos);
          }
          $this->area_id_zona = $Busca_temp['area_id_zona']; 
          $tmp_pos = strpos($this->area_id_zona, "##@@");
          if ($tmp_pos !== false && !is_array($this->area_id_zona))
          {
              $this->area_id_zona = substr($this->area_id_zona, 0, $tmp_pos);
          }
          $this->propietario_id_propietario = $Busca_temp['propietario_id_propietario']; 
          $tmp_pos = strpos($this->propietario_id_propietario, "##@@");
          if ($tmp_pos !== false && !is_array($this->propietario_id_propietario))
          {
              $this->propietario_id_propietario = substr($this->propietario_id_propietario, 0, $tmp_pos);
          }
          $this->ubicacion_id_ubicacion = $Busca_temp['ubicacion_id_ubicacion']; 
          $tmp_pos = strpos($this->ubicacion_id_ubicacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->ubicacion_id_ubicacion))
          {
              $this->ubicacion_id_ubicacion = substr($this->ubicacion_id_ubicacion, 0, $tmp_pos);
          }
          $this->propiedad_id_propiedad = $Busca_temp['propiedad_id_propiedad']; 
          $tmp_pos = strpos($this->propiedad_id_propiedad, "##@@");
          if ($tmp_pos !== false && !is_array($this->propiedad_id_propiedad))
          {
              $this->propiedad_id_propiedad = substr($this->propiedad_id_propiedad, 0, $tmp_pos);
          }
          $this->direccion = $Busca_temp['direccion']; 
          $tmp_pos = strpos($this->direccion, "##@@");
          if ($tmp_pos !== false && !is_array($this->direccion))
          {
              $this->direccion = substr($this->direccion, 0, $tmp_pos);
          }
          $this->operacion = $Busca_temp['operacion']; 
          $tmp_pos = strpos($this->operacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->operacion))
          {
              $this->operacion = substr($this->operacion, 0, $tmp_pos);
          }
          $this->correo = $Busca_temp['correo']; 
          $tmp_pos = strpos($this->correo, "##@@");
          if ($tmp_pos !== false && !is_array($this->correo))
          {
              $this->correo = substr($this->correo, 0, $tmp_pos);
          }
          $this->valor = $Busca_temp['valor']; 
          $tmp_pos = strpos($this->valor, "##@@");
          if ($tmp_pos !== false && !is_array($this->valor))
          {
              $this->valor = substr($this->valor, 0, $tmp_pos);
          }
          $this->valor_2 = $Busca_temp['valor_input_2']; 
          $this->admoninmueble = $Busca_temp['admoninmueble']; 
          $tmp_pos = strpos($this->admoninmueble, "##@@");
          if ($tmp_pos !== false && !is_array($this->admoninmueble))
          {
              $this->admoninmueble = substr($this->admoninmueble, 0, $tmp_pos);
          }
          $this->fechaingreso = $Busca_temp['fechaingreso']; 
          $tmp_pos = strpos($this->fechaingreso, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechaingreso))
          {
              $this->fechaingreso = substr($this->fechaingreso, 0, $tmp_pos);
          }
          $this->fechaingreso_2 = $Busca_temp['fechaingreso_input_2']; 
          $this->estrato = $Busca_temp['estrato']; 
          $tmp_pos = strpos($this->estrato, "##@@");
          if ($tmp_pos !== false && !is_array($this->estrato))
          {
              $this->estrato = substr($this->estrato, 0, $tmp_pos);
          }
          $this->estrato_2 = $Busca_temp['estrato_input_2']; 
          $this->metros = $Busca_temp['metros']; 
          $tmp_pos = strpos($this->metros, "##@@");
          if ($tmp_pos !== false && !is_array($this->metros))
          {
              $this->metros = substr($this->metros, 0, $tmp_pos);
          }
          $this->metros_2 = $Busca_temp['metros_input_2']; 
          $this->dormitorios = $Busca_temp['dormitorios']; 
          $tmp_pos = strpos($this->dormitorios, "##@@");
          if ($tmp_pos !== false && !is_array($this->dormitorios))
          {
              $this->dormitorios = substr($this->dormitorios, 0, $tmp_pos);
          }
          $this->dormitorios_2 = $Busca_temp['dormitorios_input_2']; 
          $this->banos = $Busca_temp['banos']; 
          $tmp_pos = strpos($this->banos, "##@@");
          if ($tmp_pos !== false && !is_array($this->banos))
          {
              $this->banos = substr($this->banos, 0, $tmp_pos);
          }
          $this->banos_2 = $Busca_temp['banos_input_2']; 
          $this->llaves = $Busca_temp['llaves']; 
          $tmp_pos = strpos($this->llaves, "##@@");
          if ($tmp_pos !== false && !is_array($this->llaves))
          {
              $this->llaves = substr($this->llaves, 0, $tmp_pos);
          }
          $this->llaves_2 = $Busca_temp['llaves_input_2']; 
          $this->sala = $Busca_temp['sala']; 
          $tmp_pos = strpos($this->sala, "##@@");
          if ($tmp_pos !== false && !is_array($this->sala))
          {
              $this->sala = substr($this->sala, 0, $tmp_pos);
          }
          $this->sala_2 = $Busca_temp['sala_input_2']; 
          $this->comedor = $Busca_temp['comedor']; 
          $tmp_pos = strpos($this->comedor, "##@@");
          if ($tmp_pos !== false && !is_array($this->comedor))
          {
              $this->comedor = substr($this->comedor, 0, $tmp_pos);
          }
          $this->comedor_2 = $Busca_temp['comedor_input_2']; 
          $this->cocina = $Busca_temp['cocina']; 
          $tmp_pos = strpos($this->cocina, "##@@");
          if ($tmp_pos !== false && !is_array($this->cocina))
          {
              $this->cocina = substr($this->cocina, 0, $tmp_pos);
          }
          $this->cocina_2 = $Busca_temp['cocina_input_2']; 
          $this->terraza = $Busca_temp['terraza']; 
          $tmp_pos = strpos($this->terraza, "##@@");
          if ($tmp_pos !== false && !is_array($this->terraza))
          {
              $this->terraza = substr($this->terraza, 0, $tmp_pos);
          }
          $this->terraza_2 = $Busca_temp['terraza_input_2']; 
          $this->hservicio = $Busca_temp['hservicio']; 
          $tmp_pos = strpos($this->hservicio, "##@@");
          if ($tmp_pos !== false && !is_array($this->hservicio))
          {
              $this->hservicio = substr($this->hservicio, 0, $tmp_pos);
          }
          $this->hservicio_2 = $Busca_temp['hservicio_input_2']; 
          $this->patio = $Busca_temp['patio']; 
          $tmp_pos = strpos($this->patio, "##@@");
          if ($tmp_pos !== false && !is_array($this->patio))
          {
              $this->patio = substr($this->patio, 0, $tmp_pos);
          }
          $this->patio_2 = $Busca_temp['patio_input_2']; 
          $this->zlabores = $Busca_temp['zlabores']; 
          $tmp_pos = strpos($this->zlabores, "##@@");
          if ($tmp_pos !== false && !is_array($this->zlabores))
          {
              $this->zlabores = substr($this->zlabores, 0, $tmp_pos);
          }
          $this->zlabores_2 = $Busca_temp['zlabores_input_2']; 
          $this->estudio = $Busca_temp['estudio']; 
          $tmp_pos = strpos($this->estudio, "##@@");
          if ($tmp_pos !== false && !is_array($this->estudio))
          {
              $this->estudio = substr($this->estudio, 0, $tmp_pos);
          }
          $this->estudio_2 = $Busca_temp['estudio_input_2']; 
          $this->ascensor = $Busca_temp['ascensor']; 
          $tmp_pos = strpos($this->ascensor, "##@@");
          if ($tmp_pos !== false && !is_array($this->ascensor))
          {
              $this->ascensor = substr($this->ascensor, 0, $tmp_pos);
          }
          $this->ascensor_2 = $Busca_temp['ascensor_input_2']; 
          $this->piscina = $Busca_temp['piscina']; 
          $tmp_pos = strpos($this->piscina, "##@@");
          if ($tmp_pos !== false && !is_array($this->piscina))
          {
              $this->piscina = substr($this->piscina, 0, $tmp_pos);
          }
          $this->piscina_2 = $Busca_temp['piscina_input_2']; 
          $this->garaje = $Busca_temp['garaje']; 
          $tmp_pos = strpos($this->garaje, "##@@");
          if ($tmp_pos !== false && !is_array($this->garaje))
          {
              $this->garaje = substr($this->garaje, 0, $tmp_pos);
          }
          $this->garaje_2 = $Busca_temp['garaje_input_2']; 
          $this->jardines = $Busca_temp['jardines']; 
          $tmp_pos = strpos($this->jardines, "##@@");
          if ($tmp_pos !== false && !is_array($this->jardines))
          {
              $this->jardines = substr($this->jardines, 0, $tmp_pos);
          }
          $this->jardines_2 = $Busca_temp['jardines_input_2']; 
          $this->closet = $Busca_temp['closet']; 
          $tmp_pos = strpos($this->closet, "##@@");
          if ($tmp_pos !== false && !is_array($this->closet))
          {
              $this->closet = substr($this->closet, 0, $tmp_pos);
          }
          $this->closet_2 = $Busca_temp['closet_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, str_replace (convert(char(10),FechaIngreso,102), '.', '-') + ' ' + convert(char(8),FechaIngreso,20), Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, FechaIngreso, Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, convert(char(23),FechaIngreso,121), Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, FechaIngreso, Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, EXTEND(FechaIngreso, YEAR TO FRACTION), Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT ID_INMUEBLES, Propietario_ID_PROPIETARIO, FechaIngreso, Propiedad_ID_PROPIEDAD, Ubicacion_ID_UBICACION, Area_ID_Zona, Direccion, Operacion, Valor, AdmonInmueble, Empleados_ID_Empleado from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->id_inmuebles = $rs->fields[0] ;  
         $this->id_inmuebles = (string)$this->id_inmuebles;
         $this->propietario_id_propietario = $rs->fields[1] ;  
         $this->propietario_id_propietario = (string)$this->propietario_id_propietario;
         $this->fechaingreso = $rs->fields[2] ;  
         $this->propiedad_id_propiedad = $rs->fields[3] ;  
         $this->ubicacion_id_ubicacion = $rs->fields[4] ;  
         $this->area_id_zona = $rs->fields[5] ;  
         $this->area_id_zona = (string)$this->area_id_zona;
         $this->direccion = $rs->fields[6] ;  
         $this->operacion = $rs->fields[7] ;  
         $this->operacion = (string)$this->operacion;
         $this->valor = $rs->fields[8] ;  
         $this->valor =  str_replace(",", ".", $this->valor);
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->admoninmueble = $rs->fields[9] ;  
         $this->admoninmueble =  str_replace(",", ".", $this->admoninmueble);
         $this->admoninmueble = (strpos(strtolower($this->admoninmueble), "e")) ? (float)$this->admoninmueble : $this->admoninmueble; 
         $this->admoninmueble = (string)$this->admoninmueble;
         $this->empleados_id_empleado = $rs->fields[10] ;  
         $this->empleados_id_empleado = (string)$this->empleados_id_empleado;
         //----- lookup - propietario_id_propietario
         $this->look_propietario_id_propietario = $this->propietario_id_propietario; 
         $this->Lookup->lookup_propietario_id_propietario($this->look_propietario_id_propietario, $this->propietario_id_propietario) ; 
         $this->look_propietario_id_propietario = ($this->look_propietario_id_propietario == "&nbsp;") ? "" : $this->look_propietario_id_propietario; 
         //----- lookup - propiedad_id_propiedad
         $this->look_propiedad_id_propiedad = $this->propiedad_id_propiedad; 
         $this->Lookup->lookup_propiedad_id_propiedad($this->look_propiedad_id_propiedad, $this->propiedad_id_propiedad) ; 
         $this->look_propiedad_id_propiedad = ($this->look_propiedad_id_propiedad == "&nbsp;") ? "" : $this->look_propiedad_id_propiedad; 
         //----- lookup - ubicacion_id_ubicacion
         $this->look_ubicacion_id_ubicacion = $this->ubicacion_id_ubicacion; 
         $this->Lookup->lookup_ubicacion_id_ubicacion($this->look_ubicacion_id_ubicacion, $this->ubicacion_id_ubicacion) ; 
         $this->look_ubicacion_id_ubicacion = ($this->look_ubicacion_id_ubicacion == "&nbsp;") ? "" : $this->look_ubicacion_id_ubicacion; 
         //----- lookup - area_id_zona
         $this->look_area_id_zona = $this->area_id_zona; 
         $this->Lookup->lookup_area_id_zona($this->look_area_id_zona, $this->area_id_zona) ; 
         $this->look_area_id_zona = ($this->look_area_id_zona == "&nbsp;") ? "" : $this->look_area_id_zona; 
         //----- lookup - operacion
         $this->look_operacion = $this->operacion; 
         $this->Lookup->lookup_operacion($this->look_operacion, $this->operacion) ; 
         $this->look_operacion = ($this->look_operacion == "&nbsp;") ? "" : $this->look_operacion; 
         //----- lookup - empleados_id_empleado
         $this->look_empleados_id_empleado = $this->empleados_id_empleado; 
         $this->Lookup->lookup_empleados_id_empleado($this->look_empleados_id_empleado, $this->empleados_id_empleado) ; 
         $this->look_empleados_id_empleado = ($this->look_empleados_id_empleado == "&nbsp;") ? "" : $this->look_empleados_id_empleado; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      $rs->Close();
   }
   //----- id_inmuebles
   function NM_export_id_inmuebles()
   {
         nmgp_Form_Num_Val($this->id_inmuebles, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_inmuebles))
         {
             $this->id_inmuebles = sc_convert_encoding($this->id_inmuebles, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_inmuebles = str_replace('<', '&lt;', $this->id_inmuebles);
         $this->id_inmuebles = str_replace('>', '&gt;', $this->id_inmuebles);
         $this->Texto_tag .= "<td>" . $this->id_inmuebles . "</td>\r\n";
   }
   //----- propietario_id_propietario
   function NM_export_propietario_id_propietario()
   {
         $this->look_propietario_id_propietario = html_entity_decode($this->look_propietario_id_propietario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_propietario_id_propietario = strip_tags($this->look_propietario_id_propietario);
         if (!NM_is_utf8($this->look_propietario_id_propietario))
         {
             $this->look_propietario_id_propietario = sc_convert_encoding($this->look_propietario_id_propietario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_propietario_id_propietario = str_replace('<', '&lt;', $this->look_propietario_id_propietario);
         $this->look_propietario_id_propietario = str_replace('>', '&gt;', $this->look_propietario_id_propietario);
         $this->Texto_tag .= "<td>" . $this->look_propietario_id_propietario . "</td>\r\n";
   }
   //----- fechaingreso
   function NM_export_fechaingreso()
   {
         $conteudo_x =  $this->fechaingreso;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fechaingreso, "YYYY-MM-DD  ");
             $this->fechaingreso = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fechaingreso))
         {
             $this->fechaingreso = sc_convert_encoding($this->fechaingreso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fechaingreso = str_replace('<', '&lt;', $this->fechaingreso);
         $this->fechaingreso = str_replace('>', '&gt;', $this->fechaingreso);
         $this->Texto_tag .= "<td>" . $this->fechaingreso . "</td>\r\n";
   }
   //----- propiedad_id_propiedad
   function NM_export_propiedad_id_propiedad()
   {
         nmgp_Form_Num_Val($this->look_propiedad_id_propiedad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_propiedad_id_propiedad))
         {
             $this->look_propiedad_id_propiedad = sc_convert_encoding($this->look_propiedad_id_propiedad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_propiedad_id_propiedad = str_replace('<', '&lt;', $this->look_propiedad_id_propiedad);
         $this->look_propiedad_id_propiedad = str_replace('>', '&gt;', $this->look_propiedad_id_propiedad);
         $this->Texto_tag .= "<td>" . $this->look_propiedad_id_propiedad . "</td>\r\n";
   }
   //----- ubicacion_id_ubicacion
   function NM_export_ubicacion_id_ubicacion()
   {
         nmgp_Form_Num_Val($this->look_ubicacion_id_ubicacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_ubicacion_id_ubicacion))
         {
             $this->look_ubicacion_id_ubicacion = sc_convert_encoding($this->look_ubicacion_id_ubicacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_ubicacion_id_ubicacion = str_replace('<', '&lt;', $this->look_ubicacion_id_ubicacion);
         $this->look_ubicacion_id_ubicacion = str_replace('>', '&gt;', $this->look_ubicacion_id_ubicacion);
         $this->Texto_tag .= "<td>" . $this->look_ubicacion_id_ubicacion . "</td>\r\n";
   }
   //----- area_id_zona
   function NM_export_area_id_zona()
   {
         nmgp_Form_Num_Val($this->look_area_id_zona, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_area_id_zona))
         {
             $this->look_area_id_zona = sc_convert_encoding($this->look_area_id_zona, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_area_id_zona = str_replace('<', '&lt;', $this->look_area_id_zona);
         $this->look_area_id_zona = str_replace('>', '&gt;', $this->look_area_id_zona);
         $this->Texto_tag .= "<td>" . $this->look_area_id_zona . "</td>\r\n";
   }
   //----- direccion
   function NM_export_direccion()
   {
         $this->direccion = html_entity_decode($this->direccion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->direccion = strip_tags($this->direccion);
         if (!NM_is_utf8($this->direccion))
         {
             $this->direccion = sc_convert_encoding($this->direccion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->direccion = str_replace('<', '&lt;', $this->direccion);
         $this->direccion = str_replace('>', '&gt;', $this->direccion);
         $this->Texto_tag .= "<td>" . $this->direccion . "</td>\r\n";
   }
   //----- operacion
   function NM_export_operacion()
   {
         nmgp_Form_Num_Val($this->look_operacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_operacion))
         {
             $this->look_operacion = sc_convert_encoding($this->look_operacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_operacion = str_replace('<', '&lt;', $this->look_operacion);
         $this->look_operacion = str_replace('>', '&gt;', $this->look_operacion);
         $this->Texto_tag .= "<td>" . $this->look_operacion . "</td>\r\n";
   }
   //----- valor
   function NM_export_valor()
   {
         nmgp_Form_Num_Val($this->valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor))
         {
             $this->valor = sc_convert_encoding($this->valor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor = str_replace('<', '&lt;', $this->valor);
         $this->valor = str_replace('>', '&gt;', $this->valor);
         $this->Texto_tag .= "<td>" . $this->valor . "</td>\r\n";
   }
   //----- admoninmueble
   function NM_export_admoninmueble()
   {
         nmgp_Form_Num_Val($this->admoninmueble, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->admoninmueble))
         {
             $this->admoninmueble = sc_convert_encoding($this->admoninmueble, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->admoninmueble = str_replace('<', '&lt;', $this->admoninmueble);
         $this->admoninmueble = str_replace('>', '&gt;', $this->admoninmueble);
         $this->Texto_tag .= "<td>" . $this->admoninmueble . "</td>\r\n";
   }
   //----- correo
   function NM_export_correo()
   {
         $this->correo = html_entity_decode($this->correo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->correo = strip_tags($this->correo);
         if (!NM_is_utf8($this->correo))
         {
             $this->correo = sc_convert_encoding($this->correo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->correo = str_replace('<', '&lt;', $this->correo);
         $this->correo = str_replace('>', '&gt;', $this->correo);
         $this->Texto_tag .= "<td>" . $this->correo . "</td>\r\n";
   }
   //----- empleados_id_empleado
   function NM_export_empleados_id_empleado()
   {
         $this->look_empleados_id_empleado = html_entity_decode($this->look_empleados_id_empleado, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_empleados_id_empleado = strip_tags($this->look_empleados_id_empleado);
         if (!NM_is_utf8($this->look_empleados_id_empleado))
         {
             $this->look_empleados_id_empleado = sc_convert_encoding($this->look_empleados_id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_empleados_id_empleado = str_replace('<', '&lt;', $this->look_empleados_id_empleado);
         $this->look_empleados_id_empleado = str_replace('>', '&gt;', $this->look_empleados_id_empleado);
         $this->Texto_tag .= "<td>" . $this->look_empleados_id_empleado . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
   }

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inmuebles'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>LISTADO INMUEBLES :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
<?php
}
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
  <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">RTF</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_inmuebles_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_inmuebles"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $trab_saida;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $trab_saida;
   } 
function enlaces_head(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
		?>
		<script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
		<link href="https://fonts.googleapis.com/css?family=Play" rel="stylesheet">
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<!-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> -->
		<style>

			*:not(i){ font-family: 'Play', sans-serif !important; }

			body{ background:#d3e4f2; }

			.contenido-header{
				color: #339ef5;
				border-width: 0px 0px 1px 0px;
				border-style: dashed;
				border-color: #ddd;
				margin-bottom: 1em;
			}

			.item-result{
				display: flex;
				align-items: stretch;
				justify-content: center;
				font-size: 1.2em !important;
				width: 70%;
				margin: 0 auto;
			}

			.item-icon{
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				font-weight: bolder;
				color: white;
				padding: 1.5em;
			}

			.item-icon > *{
				margin: 2px auto;
			}

			.item-content{
				padding-left: 1.2em;
				display: flex;
				flex-direction: column;
				justify-content: center;
				background: #f0f0f0;
			}

			.icon-green{
				background: #44db4f;
			}

			.icon-red{
				background: red;
			}

			.icon-orange{
				background: #fff49e;
			}
			
			.scGridBlockSpaceBg{
				background: white !important;
			}
			
	</style>
<?php
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_inmuebles']['contr_erro'] = 'off';
}
}

?>
