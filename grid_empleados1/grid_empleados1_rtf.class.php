<?php

class grid_empleados1_rtf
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
      $this->Arquivo   .= "_grid_empleados1";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_empleados1.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_empleados1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_empleados1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_empleados1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_empleado'])) ? $this->New_label['id_empleado'] : "CC"; 
          if ($Cada_col == "id_empleado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['primer_nombre'])) ? $this->New_label['primer_nombre'] : "Primer Nombre"; 
          if ($Cada_col == "primer_nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['segundo_nombre'])) ? $this->New_label['segundo_nombre'] : "Segundo Nombre"; 
          if ($Cada_col == "segundo_nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['primer_apellido'])) ? $this->New_label['primer_apellido'] : "Primer Apellido"; 
          if ($Cada_col == "primer_apellido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['segundo_apellido'])) ? $this->New_label['segundo_apellido'] : "Segundo Apellido"; 
          if ($Cada_col == "segundo_apellido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sexo'])) ? $this->New_label['sexo'] : "Sexo"; 
          if ($Cada_col == "sexo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "Direccion"; 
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
          $SC_Label = (isset($this->New_label['estadociv'])) ? $this->New_label['estadociv'] : "Estado Civil"; 
          if ($Cada_col == "estadociv" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['telefono'])) ? $this->New_label['telefono'] : "Telefono"; 
          if ($Cada_col == "telefono" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['celular'])) ? $this->New_label['celular'] : "Celular"; 
          if ($Cada_col == "celular" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['mail'])) ? $this->New_label['mail'] : "Mail"; 
          if ($Cada_col == "mail" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empresa'])) ? $this->New_label['empresa'] : "Empresa"; 
          if ($Cada_col == "empresa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cargo'])) ? $this->New_label['cargo'] : "Cargo"; 
          if ($Cada_col == "cargo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['salario'])) ? $this->New_label['salario'] : "Salario"; 
          if ($Cada_col == "salario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_ing'])) ? $this->New_label['fecha_ing'] : "Fecha Ingreso"; 
          if ($Cada_col == "fecha_ing" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fechafin'])) ? $this->New_label['fechafin'] : "Fecha Finalización"; 
          if ($Cada_col == "fechafin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['lugarnac'])) ? $this->New_label['lugarnac'] : "Lugar Nacimiento"; 
          if ($Cada_col == "lugarnac" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fnacimiento'])) ? $this->New_label['fnacimiento'] : "Fecha de Nacimiento"; 
          if ($Cada_col == "fnacimiento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ccost'])) ? $this->New_label['ccost'] : "Centro de Costo"; 
          if ($Cada_col == "ccost" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['activo'])) ? $this->New_label['activo'] : "Activo"; 
          if ($Cada_col == "activo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecharetiro'])) ? $this->New_label['fecharetiro'] : "Fecha Retiro"; 
          if ($Cada_col == "fecharetiro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['motivoret'])) ? $this->New_label['motivoret'] : "Motivo Retiro"; 
          if ($Cada_col == "motivoret" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['profesion'])) ? $this->New_label['profesion'] : "Profesión"; 
          if ($Cada_col == "profesion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['observacion'])) ? $this->New_label['observacion'] : "Observacion"; 
          if ($Cada_col == "observacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['foto'])) ? $this->New_label['foto'] : "Foto"; 
          if ($Cada_col == "foto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_t = $Busca_temp['id_t']; 
          $tmp_pos = strpos($this->id_t, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_t))
          {
              $this->id_t = substr($this->id_t, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'on';
if (!isset($_SESSION['v_where'])) {$_SESSION['v_where'] = "";}
if (!isset($this->sc_temp_v_where)) {$this->sc_temp_v_where = (isset($_SESSION['v_where'])) ? $_SESSION['v_where'] : "";}
if (!isset($_SESSION['recibir'])) {$_SESSION['recibir'] = "";}
if (!isset($this->sc_temp_recibir)) {$this->sc_temp_recibir = (isset($_SESSION['recibir'])) ? $_SESSION['recibir'] : "";}
     if (empty($this->sc_temp_recibir))
	{
	$this->sc_temp_v_where= "id_t = 0";
	}
else
	{
	$temp=$this->sc_temp_recibir;
	$cadena = str_replace(";", " or id_t = ", $temp);
	$acumular = " id_t = $cadena";
	$this->sc_temp_v_where= $acumular;
	}

if (isset($this->sc_temp_recibir)) {$_SESSION['recibir'] = $this->sc_temp_recibir;}
if (isset($this->sc_temp_v_where)) {$_SESSION['v_where'] = $this->sc_temp_v_where;}
$_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, str_replace (convert(char(10),Fecha_ing,102), '.', '-') + ' ' + convert(char(8),Fecha_ing,20), str_replace (convert(char(10),fechafin,102), '.', '-') + ' ' + convert(char(8),fechafin,20), lugarnac, str_replace (convert(char(10),fnacimiento,102), '.', '-') + ' ' + convert(char(8),fnacimiento,20), Ccost, activo, str_replace (convert(char(10),fecharetiro,102), '.', '-') + ' ' + convert(char(8),fecharetiro,20), motivoret, profesion, observacion, foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, Fecha_ing, fechafin, lugarnac, fnacimiento, Ccost, activo, fecharetiro, motivoret, profesion, observacion, foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, convert(char(23),Fecha_ing,121), convert(char(23),fechafin,121), lugarnac, convert(char(23),fnacimiento,121), Ccost, activo, convert(char(23),fecharetiro,121), motivoret, profesion, observacion, foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, Fecha_ing, fechafin, lugarnac, fnacimiento, Ccost, activo, fecharetiro, motivoret, profesion, observacion, foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, EXTEND(Fecha_ing, YEAR TO DAY), EXTEND(fechafin, YEAR TO DAY), lugarnac, EXTEND(fnacimiento, YEAR TO DAY), Ccost, activo, EXTEND(fecharetiro, YEAR TO DAY), motivoret, profesion, observacion, LOTOFILE(foto, '" . $this->Ini->root . $this->Ini->path_imag_temp . "/sc_blob_informix', 'client') as foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_empleado, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, sexo, direccion, estadociv, Telefono, celular, mail, empresa, Cargo, salario, Fecha_ing, fechafin, lugarnac, fnacimiento, Ccost, activo, fecharetiro, motivoret, profesion, observacion, foto, id_t from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['order_grid'];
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
         $this->id_empleado = $rs->fields[0] ;  
         $this->primer_nombre = $rs->fields[1] ;  
         $this->segundo_nombre = $rs->fields[2] ;  
         $this->primer_apellido = $rs->fields[3] ;  
         $this->segundo_apellido = $rs->fields[4] ;  
         $this->sexo = $rs->fields[5] ;  
         $this->direccion = $rs->fields[6] ;  
         $this->estadociv = $rs->fields[7] ;  
         $this->telefono = $rs->fields[8] ;  
         $this->celular = $rs->fields[9] ;  
         $this->mail = $rs->fields[10] ;  
         $this->empresa = $rs->fields[11] ;  
         $this->empresa = (string)$this->empresa;
         $this->cargo = $rs->fields[12] ;  
         $this->cargo = (string)$this->cargo;
         $this->salario = $rs->fields[13] ;  
         $this->salario =  str_replace(",", ".", $this->salario);
         $this->salario = (strpos(strtolower($this->salario), "e")) ? (float)$this->salario : $this->salario; 
         $this->salario = (string)$this->salario;
         $this->fecha_ing = $rs->fields[14] ;  
         $this->fechafin = $rs->fields[15] ;  
         $this->lugarnac = $rs->fields[16] ;  
         $this->lugarnac = (string)$this->lugarnac;
         $this->fnacimiento = $rs->fields[17] ;  
         $this->ccost = $rs->fields[18] ;  
         $this->ccost = (string)$this->ccost;
         $this->activo = $rs->fields[19] ;  
         $this->fecharetiro = $rs->fields[20] ;  
         $this->motivoret = $rs->fields[21] ;  
         $this->motivoret = (string)$this->motivoret;
         $this->profesion = $rs->fields[22] ;  
         $this->observacion = $rs->fields[23] ;  
          if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
          { 
              $this->foto = "";  
              if (is_file($rs_grid->fields[24])) 
              { 
                  $this->foto = file_get_contents($rs_grid->fields[24]);  
              } 
          } 
         elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
         { 
             $this->foto = $this->Db->BlobDecode($rs->fields[24]) ;  
         } 
         else
         { 
             $this->foto = $rs->fields[24] ;  
         } 
         $this->id_t = $rs->fields[25] ;  
         $this->id_t = (string)$this->id_t;
         //----- lookup - estadociv
         $this->look_estadociv = $this->estadociv; 
         $this->Lookup->lookup_estadociv($this->look_estadociv); 
         $this->look_estadociv = ($this->look_estadociv == "&nbsp;") ? "" : $this->look_estadociv; 
         //----- lookup - empresa
         $this->look_empresa = $this->empresa; 
         $this->Lookup->lookup_empresa($this->look_empresa, $this->empresa) ; 
         $this->look_empresa = ($this->look_empresa == "&nbsp;") ? "" : $this->look_empresa; 
         //----- lookup - cargo
         $this->look_cargo = $this->cargo; 
         $this->Lookup->lookup_cargo($this->look_cargo, $this->cargo) ; 
         $this->look_cargo = ($this->look_cargo == "&nbsp;") ? "" : $this->look_cargo; 
         //----- lookup - lugarnac
         $this->look_lugarnac = $this->lugarnac; 
         $this->Lookup->lookup_lugarnac($this->look_lugarnac, $this->lugarnac) ; 
         $this->look_lugarnac = ($this->look_lugarnac == "&nbsp;") ? "" : $this->look_lugarnac; 
         //----- lookup - ccost
         $this->look_ccost = $this->ccost; 
         $this->Lookup->lookup_ccost($this->look_ccost, $this->ccost) ; 
         $this->look_ccost = ($this->look_ccost == "&nbsp;") ? "" : $this->look_ccost; 
         //----- lookup - activo
         $this->look_activo = $this->activo; 
         $this->Lookup->lookup_activo($this->look_activo); 
         $this->look_activo = ($this->look_activo == "&nbsp;") ? "" : $this->look_activo; 
         //----- lookup - motivoret
         $this->look_motivoret = $this->motivoret; 
         $this->Lookup->lookup_motivoret($this->look_motivoret); 
         $this->look_motivoret = ($this->look_motivoret == "&nbsp;") ? "" : $this->look_motivoret; 
         $this->foto = "";
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['field_order'] as $Cada_col)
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
   //----- id_empleado
   function NM_export_id_empleado()
   {
         nmgp_Form_Num_Val($this->id_empleado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_empleado))
         {
             $this->id_empleado = sc_convert_encoding($this->id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_empleado = str_replace('<', '&lt;', $this->id_empleado);
         $this->id_empleado = str_replace('>', '&gt;', $this->id_empleado);
         $this->Texto_tag .= "<td>" . $this->id_empleado . "</td>\r\n";
   }
   //----- primer_nombre
   function NM_export_primer_nombre()
   {
         $this->primer_nombre = html_entity_decode($this->primer_nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->primer_nombre = strip_tags($this->primer_nombre);
         if (!NM_is_utf8($this->primer_nombre))
         {
             $this->primer_nombre = sc_convert_encoding($this->primer_nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->primer_nombre = str_replace('<', '&lt;', $this->primer_nombre);
         $this->primer_nombre = str_replace('>', '&gt;', $this->primer_nombre);
         $this->Texto_tag .= "<td>" . $this->primer_nombre . "</td>\r\n";
   }
   //----- segundo_nombre
   function NM_export_segundo_nombre()
   {
         $this->segundo_nombre = html_entity_decode($this->segundo_nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->segundo_nombre = strip_tags($this->segundo_nombre);
         if (!NM_is_utf8($this->segundo_nombre))
         {
             $this->segundo_nombre = sc_convert_encoding($this->segundo_nombre, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->segundo_nombre = str_replace('<', '&lt;', $this->segundo_nombre);
         $this->segundo_nombre = str_replace('>', '&gt;', $this->segundo_nombre);
         $this->Texto_tag .= "<td>" . $this->segundo_nombre . "</td>\r\n";
   }
   //----- primer_apellido
   function NM_export_primer_apellido()
   {
         $this->primer_apellido = html_entity_decode($this->primer_apellido, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->primer_apellido = strip_tags($this->primer_apellido);
         if (!NM_is_utf8($this->primer_apellido))
         {
             $this->primer_apellido = sc_convert_encoding($this->primer_apellido, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->primer_apellido = str_replace('<', '&lt;', $this->primer_apellido);
         $this->primer_apellido = str_replace('>', '&gt;', $this->primer_apellido);
         $this->Texto_tag .= "<td>" . $this->primer_apellido . "</td>\r\n";
   }
   //----- segundo_apellido
   function NM_export_segundo_apellido()
   {
         $this->segundo_apellido = html_entity_decode($this->segundo_apellido, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->segundo_apellido = strip_tags($this->segundo_apellido);
         if (!NM_is_utf8($this->segundo_apellido))
         {
             $this->segundo_apellido = sc_convert_encoding($this->segundo_apellido, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->segundo_apellido = str_replace('<', '&lt;', $this->segundo_apellido);
         $this->segundo_apellido = str_replace('>', '&gt;', $this->segundo_apellido);
         $this->Texto_tag .= "<td>" . $this->segundo_apellido . "</td>\r\n";
   }
   //----- sexo
   function NM_export_sexo()
   {
         $this->sexo = html_entity_decode($this->sexo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->sexo = strip_tags($this->sexo);
         if (!NM_is_utf8($this->sexo))
         {
             $this->sexo = sc_convert_encoding($this->sexo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->sexo = str_replace('<', '&lt;', $this->sexo);
         $this->sexo = str_replace('>', '&gt;', $this->sexo);
         $this->Texto_tag .= "<td>" . $this->sexo . "</td>\r\n";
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
   //----- estadociv
   function NM_export_estadociv()
   {
         $this->look_estadociv = html_entity_decode($this->look_estadociv, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_estadociv = strip_tags($this->look_estadociv);
         if (!NM_is_utf8($this->look_estadociv))
         {
             $this->look_estadociv = sc_convert_encoding($this->look_estadociv, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_estadociv = str_replace('<', '&lt;', $this->look_estadociv);
         $this->look_estadociv = str_replace('>', '&gt;', $this->look_estadociv);
         $this->Texto_tag .= "<td>" . $this->look_estadociv . "</td>\r\n";
   }
   //----- telefono
   function NM_export_telefono()
   {
         $this->telefono = html_entity_decode($this->telefono, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->telefono = strip_tags($this->telefono);
         if (!NM_is_utf8($this->telefono))
         {
             $this->telefono = sc_convert_encoding($this->telefono, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->telefono = str_replace('<', '&lt;', $this->telefono);
         $this->telefono = str_replace('>', '&gt;', $this->telefono);
         $this->Texto_tag .= "<td>" . $this->telefono . "</td>\r\n";
   }
   //----- celular
   function NM_export_celular()
   {
         $this->celular = html_entity_decode($this->celular, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->celular = strip_tags($this->celular);
         if (!NM_is_utf8($this->celular))
         {
             $this->celular = sc_convert_encoding($this->celular, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->celular = str_replace('<', '&lt;', $this->celular);
         $this->celular = str_replace('>', '&gt;', $this->celular);
         $this->Texto_tag .= "<td>" . $this->celular . "</td>\r\n";
   }
   //----- mail
   function NM_export_mail()
   {
         $this->mail = html_entity_decode($this->mail, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->mail = strip_tags($this->mail);
         if (!NM_is_utf8($this->mail))
         {
             $this->mail = sc_convert_encoding($this->mail, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->mail = str_replace('<', '&lt;', $this->mail);
         $this->mail = str_replace('>', '&gt;', $this->mail);
         $this->Texto_tag .= "<td>" . $this->mail . "</td>\r\n";
   }
   //----- empresa
   function NM_export_empresa()
   {
         nmgp_Form_Num_Val($this->look_empresa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_empresa))
         {
             $this->look_empresa = sc_convert_encoding($this->look_empresa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_empresa = str_replace('<', '&lt;', $this->look_empresa);
         $this->look_empresa = str_replace('>', '&gt;', $this->look_empresa);
         $this->Texto_tag .= "<td>" . $this->look_empresa . "</td>\r\n";
   }
   //----- cargo
   function NM_export_cargo()
   {
         nmgp_Form_Num_Val($this->look_cargo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_cargo))
         {
             $this->look_cargo = sc_convert_encoding($this->look_cargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_cargo = str_replace('<', '&lt;', $this->look_cargo);
         $this->look_cargo = str_replace('>', '&gt;', $this->look_cargo);
         $this->Texto_tag .= "<td>" . $this->look_cargo . "</td>\r\n";
   }
   //----- salario
   function NM_export_salario()
   {
         nmgp_Form_Num_Val($this->salario, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->salario))
         {
             $this->salario = sc_convert_encoding($this->salario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->salario = str_replace('<', '&lt;', $this->salario);
         $this->salario = str_replace('>', '&gt;', $this->salario);
         $this->Texto_tag .= "<td>" . $this->salario . "</td>\r\n";
   }
   //----- fecha_ing
   function NM_export_fecha_ing()
   {
         $conteudo_x =  $this->fecha_ing;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_ing, "YYYY-MM-DD  ");
             $this->fecha_ing = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_ing))
         {
             $this->fecha_ing = sc_convert_encoding($this->fecha_ing, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_ing = str_replace('<', '&lt;', $this->fecha_ing);
         $this->fecha_ing = str_replace('>', '&gt;', $this->fecha_ing);
         $this->Texto_tag .= "<td>" . $this->fecha_ing . "</td>\r\n";
   }
   //----- fechafin
   function NM_export_fechafin()
   {
         $conteudo_x =  $this->fechafin;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fechafin, "YYYY-MM-DD  ");
             $this->fechafin = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fechafin))
         {
             $this->fechafin = sc_convert_encoding($this->fechafin, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fechafin = str_replace('<', '&lt;', $this->fechafin);
         $this->fechafin = str_replace('>', '&gt;', $this->fechafin);
         $this->Texto_tag .= "<td>" . $this->fechafin . "</td>\r\n";
   }
   //----- lugarnac
   function NM_export_lugarnac()
   {
         nmgp_Form_Num_Val($this->look_lugarnac, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_lugarnac))
         {
             $this->look_lugarnac = sc_convert_encoding($this->look_lugarnac, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_lugarnac = str_replace('<', '&lt;', $this->look_lugarnac);
         $this->look_lugarnac = str_replace('>', '&gt;', $this->look_lugarnac);
         $this->Texto_tag .= "<td>" . $this->look_lugarnac . "</td>\r\n";
   }
   //----- fnacimiento
   function NM_export_fnacimiento()
   {
         $conteudo_x =  $this->fnacimiento;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fnacimiento, "YYYY-MM-DD  ");
             $this->fnacimiento = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fnacimiento))
         {
             $this->fnacimiento = sc_convert_encoding($this->fnacimiento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fnacimiento = str_replace('<', '&lt;', $this->fnacimiento);
         $this->fnacimiento = str_replace('>', '&gt;', $this->fnacimiento);
         $this->Texto_tag .= "<td>" . $this->fnacimiento . "</td>\r\n";
   }
   //----- ccost
   function NM_export_ccost()
   {
         nmgp_Form_Num_Val($this->look_ccost, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_ccost))
         {
             $this->look_ccost = sc_convert_encoding($this->look_ccost, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_ccost = str_replace('<', '&lt;', $this->look_ccost);
         $this->look_ccost = str_replace('>', '&gt;', $this->look_ccost);
         $this->Texto_tag .= "<td>" . $this->look_ccost . "</td>\r\n";
   }
   //----- activo
   function NM_export_activo()
   {
         $this->look_activo = html_entity_decode($this->look_activo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_activo = strip_tags($this->look_activo);
         if (!NM_is_utf8($this->look_activo))
         {
             $this->look_activo = sc_convert_encoding($this->look_activo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_activo = str_replace('<', '&lt;', $this->look_activo);
         $this->look_activo = str_replace('>', '&gt;', $this->look_activo);
         $this->Texto_tag .= "<td>" . $this->look_activo . "</td>\r\n";
   }
   //----- fecharetiro
   function NM_export_fecharetiro()
   {
         $conteudo_x =  $this->fecharetiro;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecharetiro, "YYYY-MM-DD  ");
             $this->fecharetiro = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecharetiro))
         {
             $this->fecharetiro = sc_convert_encoding($this->fecharetiro, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecharetiro = str_replace('<', '&lt;', $this->fecharetiro);
         $this->fecharetiro = str_replace('>', '&gt;', $this->fecharetiro);
         $this->Texto_tag .= "<td>" . $this->fecharetiro . "</td>\r\n";
   }
   //----- motivoret
   function NM_export_motivoret()
   {
         if (!NM_is_utf8($this->look_motivoret))
         {
             $this->look_motivoret = sc_convert_encoding($this->look_motivoret, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_motivoret = str_replace('<', '&lt;', $this->look_motivoret);
         $this->look_motivoret = str_replace('>', '&gt;', $this->look_motivoret);
         $this->Texto_tag .= "<td>" . $this->look_motivoret . "</td>\r\n";
   }
   //----- profesion
   function NM_export_profesion()
   {
         $this->profesion = html_entity_decode($this->profesion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->profesion = strip_tags($this->profesion);
         if (!NM_is_utf8($this->profesion))
         {
             $this->profesion = sc_convert_encoding($this->profesion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->profesion = str_replace('<', '&lt;', $this->profesion);
         $this->profesion = str_replace('>', '&gt;', $this->profesion);
         $this->Texto_tag .= "<td>" . $this->profesion . "</td>\r\n";
   }
   //----- observacion
   function NM_export_observacion()
   {
         $this->observacion = html_entity_decode($this->observacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->observacion = strip_tags($this->observacion);
         if (!NM_is_utf8($this->observacion))
         {
             $this->observacion = sc_convert_encoding($this->observacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->observacion = str_replace('<', '&lt;', $this->observacion);
         $this->observacion = str_replace('>', '&gt;', $this->observacion);
         $this->Texto_tag .= "<td>" . $this->observacion . "</td>\r\n";
   }
   //----- foto
   function NM_export_foto()
   {
         if (!NM_is_utf8($this->foto))
         {
             $this->foto = sc_convert_encoding($this->foto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->foto = str_replace('<', '&lt;', $this->foto);
         $this->foto = str_replace('>', '&gt;', $this->foto);
         $this->Texto_tag .= "<td>" . $this->foto . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_empleados1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Listado de empleados :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_empleados1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_empleados1"> 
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
$_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_empleados1']['contr_erro'] = 'off';
}
}

?>
