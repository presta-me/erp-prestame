<?php

class formato_investigacion_rtf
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
      $this->Arquivo   .= "_formato_investigacion";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "formato_investigacion.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['accidentes_fecha_investigacion'])) ? $this->New_label['accidentes_fecha_investigacion'] : "Fecha Investigación"; 
          if ($Cada_col == "accidentes_fecha_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_investigador'])) ? $this->New_label['accidentes_investigador'] : "Equipo Investigador"; 
          if ($Cada_col == "accidentes_investigador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_muni_investigacion'])) ? $this->New_label['accidentes_muni_investigacion'] : "Municipio"; 
          if ($Cada_col == "accidentes_muni_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_depto_investigacion'])) ? $this->New_label['accidentes_depto_investigacion'] : "Departamento"; 
          if ($Cada_col == "accidentes_depto_investigacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_id_trabajador'])) ? $this->New_label['accidentes_id_trabajador'] : "Nombre"; 
          if ($Cada_col == "accidentes_id_trabajador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleados_fecha_ing'])) ? $this->New_label['empleados_fecha_ing'] : "Fecha de Ingreso"; 
          if ($Cada_col == "empleados_fecha_ing" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleados_cargo'])) ? $this->New_label['empleados_cargo'] : "Cargo"; 
          if ($Cada_col == "empleados_cargo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleados_tipocont'])) ? $this->New_label['empleados_tipocont'] : "Tipo de Contrato"; 
          if ($Cada_col == "empleados_tipocont" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['empleados_id_empleado'])) ? $this->New_label['empleados_id_empleado'] : "No. Documento"; 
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
          $SC_Label = (isset($this->New_label['accidentes_fecha_accidente'])) ? $this->New_label['accidentes_fecha_accidente'] : "Fecha Accidente"; 
          if ($Cada_col == "accidentes_fecha_accidente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_hora_accidente'])) ? $this->New_label['accidentes_hora_accidente'] : "Hora Accidente"; 
          if ($Cada_col == "accidentes_hora_accidente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_ciudad'])) ? $this->New_label['accidentes_ciudad'] : "Municipio"; 
          if ($Cada_col == "accidentes_ciudad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_depto'])) ? $this->New_label['accidentes_depto'] : "Departamento"; 
          if ($Cada_col == "accidentes_depto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_factor_riesgo'])) ? $this->New_label['accidentes_factor_riesgo'] : "Factor de Riesgo"; 
          if ($Cada_col == "accidentes_factor_riesgo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_descripcion'])) ? $this->New_label['accidentes_descripcion'] : "Descripcion del Accidente (FURAT)"; 
          if ($Cada_col == "accidentes_descripcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_descripcion_test'])) ? $this->New_label['accidentes_descripcion_test'] : "Descripcion de los Testigos"; 
          if ($Cada_col == "accidentes_descripcion_test" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_observaciones'])) ? $this->New_label['accidentes_observaciones'] : "Observaciones del Equipo Investigador"; 
          if ($Cada_col == "accidentes_observaciones" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_condicion_insegura'])) ? $this->New_label['accidentes_condicion_insegura'] : "Condicion Insegura"; 
          if ($Cada_col == "accidentes_condicion_insegura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_actos_inseguros'])) ? $this->New_label['accidentes_actos_inseguros'] : "Actos Inseguros"; 
          if ($Cada_col == "accidentes_actos_inseguros" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_factores_trabajo'])) ? $this->New_label['accidentes_factores_trabajo'] : "Factores del Trabajo"; 
          if ($Cada_col == "accidentes_factores_trabajo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['accidentes_factores_personales'])) ? $this->New_label['accidentes_factores_personales'] : "Factores Personales"; 
          if ($Cada_col == "accidentes_factores_personales" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->accidentes_id_accidente = $Busca_temp['accidentes_id_accidente']; 
          $tmp_pos = strpos($this->accidentes_id_accidente, "##@@");
          if ($tmp_pos !== false && !is_array($this->accidentes_id_accidente))
          {
              $this->accidentes_id_accidente = substr($this->accidentes_id_accidente, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->Sub_Consultas[] = "planaccion";
      $this->Sub_Consultas[] = "equipo";
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),accidentes.fecha_investigacion,102), '.', '-') + ' ' + convert(char(8),accidentes.fecha_investigacion,20) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, str_replace (convert(char(10),empleados.Fecha_ing,102), '.', '-') + ' ' + convert(char(8),empleados.Fecha_ing,20) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, str_replace (convert(char(10),accidentes.fecha_accidente,102), '.', '-') + ' ' + convert(char(8),accidentes.fecha_accidente,20) as accidentes_fecha_accidente, str_replace (convert(char(10),accidentes.hora_accidente,102), '.', '-') + ' ' + convert(char(8),accidentes.hora_accidente,20) as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),accidentes.fecha_investigacion,121) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, convert(char(23),empleados.Fecha_ing,121) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, convert(char(23),accidentes.fecha_accidente,121) as accidentes_fecha_accidente, convert(char(23),accidentes.hora_accidente,121) as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(accidentes.fecha_investigacion, YEAR TO DAY) as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, EXTEND(empleados.Fecha_ing, YEAR TO DAY) as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, EXTEND(accidentes.fecha_accidente, YEAR TO DAY) as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT accidentes.fecha_investigacion as accidentes_fecha_investigacion, accidentes.investigador as accidentes_investigador, accidentes.muni_investigacion as accidentes_muni_investigacion, accidentes.depto_investigacion as accidentes_depto_investigacion, accidentes.id_trabajador as accidentes_id_trabajador, empleados.Fecha_ing as empleados_fecha_ing, empleados.cargo as empleados_cargo, empleados.tipocont as empleados_tipocont, empleados.id_empleado as empleados_id_empleado, accidentes.fecha_accidente as accidentes_fecha_accidente, accidentes.hora_accidente as accidentes_hora_accidente, accidentes.ciudad as accidentes_ciudad, accidentes.depto as accidentes_depto, accidentes.factor_riesgo as accidentes_factor_riesgo, accidentes.descripcion as accidentes_descripcion, accidentes.descripcion_test as accidentes_descripcion_test, accidentes.observaciones as accidentes_observaciones, accidentes.condicion_insegura as accidentes_condicion_insegura, accidentes.actos_inseguros as accidentes_actos_inseguros, accidentes.factores_trabajo as accidentes_factores_trabajo, accidentes.factores_personales as accidentes_factores_personales, accidentes.id_accidente as accidentes_id_accidente from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['order_grid'];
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
         $this->accidentes_fecha_investigacion = $rs->fields[0] ;  
         $this->accidentes_investigador = $rs->fields[1] ;  
         $this->accidentes_muni_investigacion = $rs->fields[2] ;  
         $this->accidentes_muni_investigacion = (string)$this->accidentes_muni_investigacion;
         $this->accidentes_depto_investigacion = $rs->fields[3] ;  
         $this->accidentes_depto_investigacion = (string)$this->accidentes_depto_investigacion;
         $this->accidentes_id_trabajador = $rs->fields[4] ;  
         $this->accidentes_id_trabajador = (string)$this->accidentes_id_trabajador;
         $this->empleados_fecha_ing = $rs->fields[5] ;  
         $this->empleados_cargo = $rs->fields[6] ;  
         $this->empleados_cargo = (string)$this->empleados_cargo;
         $this->empleados_tipocont = $rs->fields[7] ;  
         $this->empleados_tipocont = (string)$this->empleados_tipocont;
         $this->empleados_id_empleado = $rs->fields[8] ;  
         $this->accidentes_fecha_accidente = $rs->fields[9] ;  
         $this->accidentes_hora_accidente = $rs->fields[10] ;  
         $this->accidentes_ciudad = $rs->fields[11] ;  
         $this->accidentes_ciudad = (string)$this->accidentes_ciudad;
         $this->accidentes_depto = $rs->fields[12] ;  
         $this->accidentes_depto = (string)$this->accidentes_depto;
         $this->accidentes_factor_riesgo = $rs->fields[13] ;  
         $this->accidentes_factor_riesgo = (string)$this->accidentes_factor_riesgo;
         $this->accidentes_descripcion = $rs->fields[14] ;  
         $this->accidentes_descripcion_test = $rs->fields[15] ;  
         $this->accidentes_observaciones = $rs->fields[16] ;  
         $this->accidentes_condicion_insegura = $rs->fields[17] ;  
         $this->accidentes_condicion_insegura = (string)$this->accidentes_condicion_insegura;
         $this->accidentes_actos_inseguros = $rs->fields[18] ;  
         $this->accidentes_actos_inseguros = (string)$this->accidentes_actos_inseguros;
         $this->accidentes_factores_trabajo = $rs->fields[19] ;  
         $this->accidentes_factores_trabajo = (string)$this->accidentes_factores_trabajo;
         $this->accidentes_factores_personales = $rs->fields[20] ;  
         $this->accidentes_factores_personales = (string)$this->accidentes_factores_personales;
         $this->accidentes_id_accidente = $rs->fields[21] ;  
         $this->accidentes_id_accidente = (string)$this->accidentes_id_accidente;
         $this->Orig_accidentes_fecha_investigacion = $this->accidentes_fecha_investigacion;
         $this->Orig_accidentes_investigador = $this->accidentes_investigador;
         $this->Orig_accidentes_muni_investigacion = $this->accidentes_muni_investigacion;
         $this->Orig_accidentes_depto_investigacion = $this->accidentes_depto_investigacion;
         $this->Orig_accidentes_id_trabajador = $this->accidentes_id_trabajador;
         $this->Orig_empleados_fecha_ing = $this->empleados_fecha_ing;
         $this->Orig_empleados_cargo = $this->empleados_cargo;
         $this->Orig_empleados_tipocont = $this->empleados_tipocont;
         $this->Orig_empleados_id_empleado = $this->empleados_id_empleado;
         $this->Orig_accidentes_fecha_accidente = $this->accidentes_fecha_accidente;
         $this->Orig_accidentes_hora_accidente = $this->accidentes_hora_accidente;
         $this->Orig_accidentes_ciudad = $this->accidentes_ciudad;
         $this->Orig_accidentes_depto = $this->accidentes_depto;
         $this->Orig_accidentes_factor_riesgo = $this->accidentes_factor_riesgo;
         $this->Orig_accidentes_descripcion = $this->accidentes_descripcion;
         $this->Orig_accidentes_descripcion_test = $this->accidentes_descripcion_test;
         $this->Orig_accidentes_observaciones = $this->accidentes_observaciones;
         $this->Orig_accidentes_condicion_insegura = $this->accidentes_condicion_insegura;
         $this->Orig_accidentes_actos_inseguros = $this->accidentes_actos_inseguros;
         $this->Orig_accidentes_factores_trabajo = $this->accidentes_factores_trabajo;
         $this->Orig_accidentes_factores_personales = $this->accidentes_factores_personales;
         $this->Orig_accidentes_id_accidente = $this->accidentes_id_accidente;
         //----- lookup - accidentes_muni_investigacion
         $this->look_accidentes_muni_investigacion = $this->accidentes_muni_investigacion; 
         $this->Lookup->lookup_accidentes_muni_investigacion($this->look_accidentes_muni_investigacion, $this->accidentes_muni_investigacion) ; 
         $this->look_accidentes_muni_investigacion = ($this->look_accidentes_muni_investigacion == "&nbsp;") ? "" : $this->look_accidentes_muni_investigacion; 
         //----- lookup - accidentes_depto_investigacion
         $this->look_accidentes_depto_investigacion = $this->accidentes_depto_investigacion; 
         $this->Lookup->lookup_accidentes_depto_investigacion($this->look_accidentes_depto_investigacion, $this->accidentes_depto_investigacion) ; 
         $this->look_accidentes_depto_investigacion = ($this->look_accidentes_depto_investigacion == "&nbsp;") ? "" : $this->look_accidentes_depto_investigacion; 
         //----- lookup - accidentes_id_trabajador
         $this->look_accidentes_id_trabajador = $this->accidentes_id_trabajador; 
         $this->Lookup->lookup_accidentes_id_trabajador($this->look_accidentes_id_trabajador, $this->accidentes_id_trabajador) ; 
         $this->look_accidentes_id_trabajador = ($this->look_accidentes_id_trabajador == "&nbsp;") ? "" : $this->look_accidentes_id_trabajador; 
         //----- lookup - empleados_cargo
         $this->look_empleados_cargo = $this->empleados_cargo; 
         $this->Lookup->lookup_empleados_cargo($this->look_empleados_cargo, $this->empleados_cargo) ; 
         $this->look_empleados_cargo = ($this->look_empleados_cargo == "&nbsp;") ? "" : $this->look_empleados_cargo; 
         //----- lookup - empleados_tipocont
         $this->look_empleados_tipocont = $this->empleados_tipocont; 
         $this->Lookup->lookup_empleados_tipocont($this->look_empleados_tipocont) ; 
         $this->look_empleados_tipocont = ($this->look_empleados_tipocont == "&nbsp;") ? "" : $this->look_empleados_tipocont; 
         //----- lookup - accidentes_ciudad
         $this->look_accidentes_ciudad = $this->accidentes_ciudad; 
         $this->Lookup->lookup_accidentes_ciudad($this->look_accidentes_ciudad, $this->accidentes_ciudad) ; 
         $this->look_accidentes_ciudad = ($this->look_accidentes_ciudad == "&nbsp;") ? "" : $this->look_accidentes_ciudad; 
         //----- lookup - accidentes_depto
         $this->look_accidentes_depto = $this->accidentes_depto; 
         $this->Lookup->lookup_accidentes_depto($this->look_accidentes_depto, $this->accidentes_depto) ; 
         $this->look_accidentes_depto = ($this->look_accidentes_depto == "&nbsp;") ? "" : $this->look_accidentes_depto; 
         //----- lookup - accidentes_factor_riesgo
         $this->look_accidentes_factor_riesgo = $this->accidentes_factor_riesgo; 
         $this->Lookup->lookup_accidentes_factor_riesgo($this->look_accidentes_factor_riesgo, $this->accidentes_factor_riesgo) ; 
         $this->look_accidentes_factor_riesgo = ($this->look_accidentes_factor_riesgo == "&nbsp;") ? "" : $this->look_accidentes_factor_riesgo; 
         //----- lookup - accidentes_condicion_insegura
         $this->look_accidentes_condicion_insegura = $this->accidentes_condicion_insegura; 
         $this->Lookup->lookup_accidentes_condicion_insegura($this->look_accidentes_condicion_insegura, $this->accidentes_condicion_insegura) ; 
         $this->look_accidentes_condicion_insegura = ($this->look_accidentes_condicion_insegura == "&nbsp;") ? "" : $this->look_accidentes_condicion_insegura; 
         //----- lookup - accidentes_actos_inseguros
         $this->look_accidentes_actos_inseguros = $this->accidentes_actos_inseguros; 
         $this->Lookup->lookup_accidentes_actos_inseguros($this->look_accidentes_actos_inseguros, $this->accidentes_actos_inseguros) ; 
         $this->look_accidentes_actos_inseguros = ($this->look_accidentes_actos_inseguros == "&nbsp;") ? "" : $this->look_accidentes_actos_inseguros; 
         //----- lookup - accidentes_factores_trabajo
         $this->look_accidentes_factores_trabajo = $this->accidentes_factores_trabajo; 
         $this->Lookup->lookup_accidentes_factores_trabajo($this->look_accidentes_factores_trabajo, $this->accidentes_factores_trabajo) ; 
         $this->look_accidentes_factores_trabajo = ($this->look_accidentes_factores_trabajo == "&nbsp;") ? "" : $this->look_accidentes_factores_trabajo; 
         //----- lookup - accidentes_factores_personales
         $this->look_accidentes_factores_personales = $this->accidentes_factores_personales; 
         $this->Lookup->lookup_accidentes_factores_personales($this->look_accidentes_factores_personales, $this->accidentes_factores_personales) ; 
         $this->look_accidentes_factores_personales = ($this->look_accidentes_factores_personales == "&nbsp;") ? "" : $this->look_accidentes_factores_personales; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['field_order'] as $Cada_col)
         { 
            if ((!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off") && !in_array($Cada_col, $this->Sub_Consultas))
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
   //----- accidentes_fecha_investigacion
   function NM_export_accidentes_fecha_investigacion()
   {
         $conteudo_x =  $this->accidentes_fecha_investigacion;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->accidentes_fecha_investigacion, "YYYY-MM-DD  ");
             $this->accidentes_fecha_investigacion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->accidentes_fecha_investigacion))
         {
             $this->accidentes_fecha_investigacion = sc_convert_encoding($this->accidentes_fecha_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_fecha_investigacion = str_replace('<', '&lt;', $this->accidentes_fecha_investigacion);
         $this->accidentes_fecha_investigacion = str_replace('>', '&gt;', $this->accidentes_fecha_investigacion);
         $this->Texto_tag .= "<td>" . $this->accidentes_fecha_investigacion . "</td>\r\n";
   }
   //----- accidentes_investigador
   function NM_export_accidentes_investigador()
   {
         nmgp_Form_Num_Val($this->accidentes_investigador, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->accidentes_investigador))
         {
             $this->accidentes_investigador = sc_convert_encoding($this->accidentes_investigador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_investigador = str_replace('<', '&lt;', $this->accidentes_investigador);
         $this->accidentes_investigador = str_replace('>', '&gt;', $this->accidentes_investigador);
         $this->Texto_tag .= "<td>" . $this->accidentes_investigador . "</td>\r\n";
   }
   //----- accidentes_muni_investigacion
   function NM_export_accidentes_muni_investigacion()
   {
         nmgp_Form_Num_Val($this->look_accidentes_muni_investigacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_muni_investigacion))
         {
             $this->look_accidentes_muni_investigacion = sc_convert_encoding($this->look_accidentes_muni_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_muni_investigacion = str_replace('<', '&lt;', $this->look_accidentes_muni_investigacion);
         $this->look_accidentes_muni_investigacion = str_replace('>', '&gt;', $this->look_accidentes_muni_investigacion);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_muni_investigacion . "</td>\r\n";
   }
   //----- accidentes_depto_investigacion
   function NM_export_accidentes_depto_investigacion()
   {
         nmgp_Form_Num_Val($this->look_accidentes_depto_investigacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_depto_investigacion))
         {
             $this->look_accidentes_depto_investigacion = sc_convert_encoding($this->look_accidentes_depto_investigacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_depto_investigacion = str_replace('<', '&lt;', $this->look_accidentes_depto_investigacion);
         $this->look_accidentes_depto_investigacion = str_replace('>', '&gt;', $this->look_accidentes_depto_investigacion);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_depto_investigacion . "</td>\r\n";
   }
   //----- accidentes_id_trabajador
   function NM_export_accidentes_id_trabajador()
   {
         nmgp_Form_Num_Val($this->look_accidentes_id_trabajador, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_id_trabajador))
         {
             $this->look_accidentes_id_trabajador = sc_convert_encoding($this->look_accidentes_id_trabajador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_id_trabajador = str_replace('<', '&lt;', $this->look_accidentes_id_trabajador);
         $this->look_accidentes_id_trabajador = str_replace('>', '&gt;', $this->look_accidentes_id_trabajador);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_id_trabajador . "</td>\r\n";
   }
   //----- empleados_fecha_ing
   function NM_export_empleados_fecha_ing()
   {
         $conteudo_x =  $this->empleados_fecha_ing;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->empleados_fecha_ing, "YYYY-MM-DD  ");
             $this->empleados_fecha_ing = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->empleados_fecha_ing))
         {
             $this->empleados_fecha_ing = sc_convert_encoding($this->empleados_fecha_ing, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->empleados_fecha_ing = str_replace('<', '&lt;', $this->empleados_fecha_ing);
         $this->empleados_fecha_ing = str_replace('>', '&gt;', $this->empleados_fecha_ing);
         $this->Texto_tag .= "<td>" . $this->empleados_fecha_ing . "</td>\r\n";
   }
   //----- empleados_cargo
   function NM_export_empleados_cargo()
   {
         nmgp_Form_Num_Val($this->look_empleados_cargo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_empleados_cargo))
         {
             $this->look_empleados_cargo = sc_convert_encoding($this->look_empleados_cargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_empleados_cargo = str_replace('<', '&lt;', $this->look_empleados_cargo);
         $this->look_empleados_cargo = str_replace('>', '&gt;', $this->look_empleados_cargo);
         $this->Texto_tag .= "<td>" . $this->look_empleados_cargo . "</td>\r\n";
   }
   //----- empleados_tipocont
   function NM_export_empleados_tipocont()
   {
         nmgp_Form_Num_Val($this->look_empleados_tipocont, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_empleados_tipocont))
         {
             $this->look_empleados_tipocont = sc_convert_encoding($this->look_empleados_tipocont, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_empleados_tipocont = str_replace('<', '&lt;', $this->look_empleados_tipocont);
         $this->look_empleados_tipocont = str_replace('>', '&gt;', $this->look_empleados_tipocont);
         $this->Texto_tag .= "<td>" . $this->look_empleados_tipocont . "</td>\r\n";
   }
   //----- empleados_id_empleado
   function NM_export_empleados_id_empleado()
   {
         $this->empleados_id_empleado = html_entity_decode($this->empleados_id_empleado, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->empleados_id_empleado = strip_tags($this->empleados_id_empleado);
         if (!NM_is_utf8($this->empleados_id_empleado))
         {
             $this->empleados_id_empleado = sc_convert_encoding($this->empleados_id_empleado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->empleados_id_empleado = str_replace('<', '&lt;', $this->empleados_id_empleado);
         $this->empleados_id_empleado = str_replace('>', '&gt;', $this->empleados_id_empleado);
         $this->Texto_tag .= "<td>" . $this->empleados_id_empleado . "</td>\r\n";
   }
   //----- accidentes_fecha_accidente
   function NM_export_accidentes_fecha_accidente()
   {
         $conteudo_x =  $this->accidentes_fecha_accidente;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->accidentes_fecha_accidente, "YYYY-MM-DD  ");
             $this->accidentes_fecha_accidente = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->accidentes_fecha_accidente))
         {
             $this->accidentes_fecha_accidente = sc_convert_encoding($this->accidentes_fecha_accidente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_fecha_accidente = str_replace('<', '&lt;', $this->accidentes_fecha_accidente);
         $this->accidentes_fecha_accidente = str_replace('>', '&gt;', $this->accidentes_fecha_accidente);
         $this->Texto_tag .= "<td>" . $this->accidentes_fecha_accidente . "</td>\r\n";
   }
   //----- accidentes_hora_accidente
   function NM_export_accidentes_hora_accidente()
   {
         $conteudo_x =  $this->accidentes_hora_accidente;
         nm_conv_limpa_dado($conteudo_x, "HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->accidentes_hora_accidente, "HH:II:SS  ");
             $this->accidentes_hora_accidente = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("HH", "hhiiss"));
         } 
         if (!NM_is_utf8($this->accidentes_hora_accidente))
         {
             $this->accidentes_hora_accidente = sc_convert_encoding($this->accidentes_hora_accidente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_hora_accidente = str_replace('<', '&lt;', $this->accidentes_hora_accidente);
         $this->accidentes_hora_accidente = str_replace('>', '&gt;', $this->accidentes_hora_accidente);
         $this->Texto_tag .= "<td>" . $this->accidentes_hora_accidente . "</td>\r\n";
   }
   //----- accidentes_ciudad
   function NM_export_accidentes_ciudad()
   {
         nmgp_Form_Num_Val($this->look_accidentes_ciudad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_ciudad))
         {
             $this->look_accidentes_ciudad = sc_convert_encoding($this->look_accidentes_ciudad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_ciudad = str_replace('<', '&lt;', $this->look_accidentes_ciudad);
         $this->look_accidentes_ciudad = str_replace('>', '&gt;', $this->look_accidentes_ciudad);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_ciudad . "</td>\r\n";
   }
   //----- accidentes_depto
   function NM_export_accidentes_depto()
   {
         nmgp_Form_Num_Val($this->look_accidentes_depto, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_depto))
         {
             $this->look_accidentes_depto = sc_convert_encoding($this->look_accidentes_depto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_depto = str_replace('<', '&lt;', $this->look_accidentes_depto);
         $this->look_accidentes_depto = str_replace('>', '&gt;', $this->look_accidentes_depto);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_depto . "</td>\r\n";
   }
   //----- accidentes_factor_riesgo
   function NM_export_accidentes_factor_riesgo()
   {
         nmgp_Form_Num_Val($this->look_accidentes_factor_riesgo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_factor_riesgo))
         {
             $this->look_accidentes_factor_riesgo = sc_convert_encoding($this->look_accidentes_factor_riesgo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_factor_riesgo = str_replace('<', '&lt;', $this->look_accidentes_factor_riesgo);
         $this->look_accidentes_factor_riesgo = str_replace('>', '&gt;', $this->look_accidentes_factor_riesgo);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_factor_riesgo . "</td>\r\n";
   }
   //----- accidentes_descripcion
   function NM_export_accidentes_descripcion()
   {
         $this->accidentes_descripcion = html_entity_decode($this->accidentes_descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion = strip_tags($this->accidentes_descripcion);
         if (!NM_is_utf8($this->accidentes_descripcion))
         {
             $this->accidentes_descripcion = sc_convert_encoding($this->accidentes_descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_descripcion = str_replace('<', '&lt;', $this->accidentes_descripcion);
         $this->accidentes_descripcion = str_replace('>', '&gt;', $this->accidentes_descripcion);
         $this->Texto_tag .= "<td>" . $this->accidentes_descripcion . "</td>\r\n";
   }
   //----- accidentes_descripcion_test
   function NM_export_accidentes_descripcion_test()
   {
         $this->accidentes_descripcion_test = html_entity_decode($this->accidentes_descripcion_test, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_descripcion_test = strip_tags($this->accidentes_descripcion_test);
         if (!NM_is_utf8($this->accidentes_descripcion_test))
         {
             $this->accidentes_descripcion_test = sc_convert_encoding($this->accidentes_descripcion_test, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_descripcion_test = str_replace('<', '&lt;', $this->accidentes_descripcion_test);
         $this->accidentes_descripcion_test = str_replace('>', '&gt;', $this->accidentes_descripcion_test);
         $this->Texto_tag .= "<td>" . $this->accidentes_descripcion_test . "</td>\r\n";
   }
   //----- accidentes_observaciones
   function NM_export_accidentes_observaciones()
   {
         $this->accidentes_observaciones = html_entity_decode($this->accidentes_observaciones, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->accidentes_observaciones = strip_tags($this->accidentes_observaciones);
         if (!NM_is_utf8($this->accidentes_observaciones))
         {
             $this->accidentes_observaciones = sc_convert_encoding($this->accidentes_observaciones, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->accidentes_observaciones = str_replace('<', '&lt;', $this->accidentes_observaciones);
         $this->accidentes_observaciones = str_replace('>', '&gt;', $this->accidentes_observaciones);
         $this->Texto_tag .= "<td>" . $this->accidentes_observaciones . "</td>\r\n";
   }
   //----- accidentes_condicion_insegura
   function NM_export_accidentes_condicion_insegura()
   {
         nmgp_Form_Num_Val($this->look_accidentes_condicion_insegura, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_condicion_insegura))
         {
             $this->look_accidentes_condicion_insegura = sc_convert_encoding($this->look_accidentes_condicion_insegura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_condicion_insegura = str_replace('<', '&lt;', $this->look_accidentes_condicion_insegura);
         $this->look_accidentes_condicion_insegura = str_replace('>', '&gt;', $this->look_accidentes_condicion_insegura);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_condicion_insegura . "</td>\r\n";
   }
   //----- accidentes_actos_inseguros
   function NM_export_accidentes_actos_inseguros()
   {
         nmgp_Form_Num_Val($this->look_accidentes_actos_inseguros, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_actos_inseguros))
         {
             $this->look_accidentes_actos_inseguros = sc_convert_encoding($this->look_accidentes_actos_inseguros, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_actos_inseguros = str_replace('<', '&lt;', $this->look_accidentes_actos_inseguros);
         $this->look_accidentes_actos_inseguros = str_replace('>', '&gt;', $this->look_accidentes_actos_inseguros);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_actos_inseguros . "</td>\r\n";
   }
   //----- accidentes_factores_trabajo
   function NM_export_accidentes_factores_trabajo()
   {
         nmgp_Form_Num_Val($this->look_accidentes_factores_trabajo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_factores_trabajo))
         {
             $this->look_accidentes_factores_trabajo = sc_convert_encoding($this->look_accidentes_factores_trabajo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_factores_trabajo = str_replace('<', '&lt;', $this->look_accidentes_factores_trabajo);
         $this->look_accidentes_factores_trabajo = str_replace('>', '&gt;', $this->look_accidentes_factores_trabajo);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_factores_trabajo . "</td>\r\n";
   }
   //----- accidentes_factores_personales
   function NM_export_accidentes_factores_personales()
   {
         nmgp_Form_Num_Val($this->look_accidentes_factores_personales, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_accidentes_factores_personales))
         {
             $this->look_accidentes_factores_personales = sc_convert_encoding($this->look_accidentes_factores_personales, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_accidentes_factores_personales = str_replace('<', '&lt;', $this->look_accidentes_factores_personales);
         $this->look_accidentes_factores_personales = str_replace('>', '&gt;', $this->look_accidentes_factores_personales);
         $this->Texto_tag .= "<td>" . $this->look_accidentes_factores_personales . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['formato_investigacion'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>FORMATO DE INVESTIGACION DE AT :: RTF</TITLE>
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
<form name="Fdown" method="get" action="formato_investigacion_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="formato_investigacion"> 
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
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['formato_investigacion']['contr_erro'] = 'off';
}
}

?>
