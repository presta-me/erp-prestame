<?php

class calificar_estudiantes_rtf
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
      $this->Arquivo   .= "_calificar_estudiantes";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "calificar_estudiantes.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['calificar_estudiantes']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['calificar_estudiantes']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['calificar_estudiantes']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['registro_id_estudiante'])) ? $this->New_label['registro_id_estudiante'] : "Estudiante"; 
          if ($Cada_col == "registro_id_estudiante" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['programacion_fechaini'])) ? $this->New_label['programacion_fechaini'] : "Fechaini"; 
          if ($Cada_col == "programacion_fechaini" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['programacion_fechafin'])) ? $this->New_label['programacion_fechafin'] : "Fechafin"; 
          if ($Cada_col == "programacion_fechafin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['registro_calificacion'])) ? $this->New_label['registro_calificacion'] : "Calif.  selección"; 
          if ($Cada_col == "registro_calificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['registro_calif_red'])) ? $this->New_label['registro_calif_red'] : "Calif.  redacción"; 
          if ($Cada_col == "registro_calif_red" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['registro_calif_total'])) ? $this->New_label['registro_calif_total'] : "Calif Total"; 
          if ($Cada_col == "registro_calif_total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pre_calificadas'])) ? $this->New_label['pre_calificadas'] : "Estado de Calificación"; 
          if ($Cada_col == "pre_calificadas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->registro_id_registro = $Busca_temp['registro_id_registro']; 
          $tmp_pos = strpos($this->registro_id_registro, "##@@");
          if ($tmp_pos !== false && !is_array($this->registro_id_registro))
          {
              $this->registro_id_registro = substr($this->registro_id_registro, 0, $tmp_pos);
          }
          $this->registro_id_registro_2 = $Busca_temp['registro_id_registro_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, str_replace (convert(char(10),programacion.fechaini,102), '.', '-') + ' ' + convert(char(8),programacion.fechaini,20) as programacion_fechaini, str_replace (convert(char(10),programacion.fechafin,102), '.', '-') + ' ' + convert(char(8),programacion.fechafin,20) as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, programacion.fechaini as programacion_fechaini, programacion.fechafin as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, convert(char(23),programacion.fechaini,121) as programacion_fechaini, convert(char(23),programacion.fechafin,121) as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, programacion.fechaini as programacion_fechaini, programacion.fechafin as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, EXTEND(programacion.fechaini, YEAR TO DAY) as programacion_fechaini, EXTEND(programacion.fechafin, YEAR TO DAY) as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT registro.id_estudiante as registro_id_estudiante, programacion.fechaini as programacion_fechaini, programacion.fechafin as programacion_fechafin, registro.calificacion as registro_calificacion, registro.calif_red as registro_calif_red, registro.calif_total as registro_calif_total, programacion.id_cursos as programacion_id_cursos, evaluacion.evalnum as evaluacion_evalnum, registro.id_programacion as registro_id_programacion from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['order_grid'];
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
         $this->registro_id_estudiante = $rs->fields[0] ;  
         $this->registro_id_estudiante = (string)$this->registro_id_estudiante;
         $this->programacion_fechaini = $rs->fields[1] ;  
         $this->programacion_fechafin = $rs->fields[2] ;  
         $this->registro_calificacion = $rs->fields[3] ;  
         $this->registro_calificacion = (strpos(strtolower($this->registro_calificacion), "e")) ? (float)$this->registro_calificacion : $this->registro_calificacion; 
         $this->registro_calificacion = (string)$this->registro_calificacion;
         $this->registro_calif_red = $rs->fields[4] ;  
         $this->registro_calif_red = (strpos(strtolower($this->registro_calif_red), "e")) ? (float)$this->registro_calif_red : $this->registro_calif_red; 
         $this->registro_calif_red = (string)$this->registro_calif_red;
         $this->registro_calif_total = $rs->fields[5] ;  
         $this->registro_calif_total = (strpos(strtolower($this->registro_calif_total), "e")) ? (float)$this->registro_calif_total : $this->registro_calif_total; 
         $this->registro_calif_total = (string)$this->registro_calif_total;
         $this->programacion_id_cursos = $rs->fields[6] ;  
         $this->programacion_id_cursos = (string)$this->programacion_id_cursos;
         $this->evaluacion_evalnum = $rs->fields[7] ;  
         $this->evaluacion_evalnum = (string)$this->evaluacion_evalnum;
         $this->registro_id_programacion = $rs->fields[8] ;  
         $this->registro_id_programacion = (string)$this->registro_id_programacion;
         //----- lookup - registro_id_estudiante
         $this->look_registro_id_estudiante = $this->registro_id_estudiante; 
         $this->Lookup->lookup_registro_id_estudiante($this->look_registro_id_estudiante, $this->registro_id_estudiante) ; 
         $this->look_registro_id_estudiante = ($this->look_registro_id_estudiante == "&nbsp;") ? "" : $this->look_registro_id_estudiante; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'on';
     $this->registro_calif_total  = $this->registro_calificacion +$this->registro_calif_red ;



 
      $nm_select = "select calificado from examen where id_curso= $this->programacion_id_cursos   and id_estudiante = (select login from sec_users where name= $this->registro_id_estudiante  ) and tipo_pregunta =	3 and numeval = $this->evaluacion_evalnum   and calificado=0"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->programacion_id_cursos !== "" && $this->registro_id_estudiante !== "" && $this->evaluacion_evalnum !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
     } 
;


if(empty($this->ds ))
	{
		$this->pre_calificadas = "Calificado";
	}
else
	{
		$this->pre_calificadas = "Pendiente";
	}
$_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['field_order'] as $Cada_col)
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
   //----- registro_id_estudiante
   function NM_export_registro_id_estudiante()
   {
         nmgp_Form_Num_Val($this->look_registro_id_estudiante, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_registro_id_estudiante))
         {
             $this->look_registro_id_estudiante = sc_convert_encoding($this->look_registro_id_estudiante, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_registro_id_estudiante = str_replace('<', '&lt;', $this->look_registro_id_estudiante);
         $this->look_registro_id_estudiante = str_replace('>', '&gt;', $this->look_registro_id_estudiante);
         $this->Texto_tag .= "<td>" . $this->look_registro_id_estudiante . "</td>\r\n";
   }
   //----- programacion_fechaini
   function NM_export_programacion_fechaini()
   {
         $conteudo_x =  $this->programacion_fechaini;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->programacion_fechaini, "YYYY-MM-DD  ");
             $this->programacion_fechaini = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->programacion_fechaini))
         {
             $this->programacion_fechaini = sc_convert_encoding($this->programacion_fechaini, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->programacion_fechaini = str_replace('<', '&lt;', $this->programacion_fechaini);
         $this->programacion_fechaini = str_replace('>', '&gt;', $this->programacion_fechaini);
         $this->Texto_tag .= "<td>" . $this->programacion_fechaini . "</td>\r\n";
   }
   //----- programacion_fechafin
   function NM_export_programacion_fechafin()
   {
         $conteudo_x =  $this->programacion_fechafin;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->programacion_fechafin, "YYYY-MM-DD  ");
             $this->programacion_fechafin = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->programacion_fechafin))
         {
             $this->programacion_fechafin = sc_convert_encoding($this->programacion_fechafin, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->programacion_fechafin = str_replace('<', '&lt;', $this->programacion_fechafin);
         $this->programacion_fechafin = str_replace('>', '&gt;', $this->programacion_fechafin);
         $this->Texto_tag .= "<td>" . $this->programacion_fechafin . "</td>\r\n";
   }
   //----- registro_calificacion
   function NM_export_registro_calificacion()
   {
         nmgp_Form_Num_Val($this->registro_calificacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->registro_calificacion))
         {
             $this->registro_calificacion = sc_convert_encoding($this->registro_calificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->registro_calificacion = str_replace('<', '&lt;', $this->registro_calificacion);
         $this->registro_calificacion = str_replace('>', '&gt;', $this->registro_calificacion);
         $this->Texto_tag .= "<td>" . $this->registro_calificacion . "</td>\r\n";
   }
   //----- registro_calif_red
   function NM_export_registro_calif_red()
   {
         nmgp_Form_Num_Val($this->registro_calif_red, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->registro_calif_red))
         {
             $this->registro_calif_red = sc_convert_encoding($this->registro_calif_red, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->registro_calif_red = str_replace('<', '&lt;', $this->registro_calif_red);
         $this->registro_calif_red = str_replace('>', '&gt;', $this->registro_calif_red);
         $this->Texto_tag .= "<td>" . $this->registro_calif_red . "</td>\r\n";
   }
   //----- registro_calif_total
   function NM_export_registro_calif_total()
   {
         nmgp_Form_Num_Val($this->registro_calif_total, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->registro_calif_total))
         {
             $this->registro_calif_total = sc_convert_encoding($this->registro_calif_total, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->registro_calif_total = str_replace('<', '&lt;', $this->registro_calif_total);
         $this->registro_calif_total = str_replace('>', '&gt;', $this->registro_calif_total);
         $this->Texto_tag .= "<td>" . $this->registro_calif_total . "</td>\r\n";
   }
   //----- pre_calificadas
   function NM_export_pre_calificadas()
   {
         $this->pre_calificadas = html_entity_decode($this->pre_calificadas, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->pre_calificadas = strip_tags($this->pre_calificadas);
         if (!NM_is_utf8($this->pre_calificadas))
         {
             $this->pre_calificadas = sc_convert_encoding($this->pre_calificadas, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->pre_calificadas = str_replace('<', '&lt;', $this->pre_calificadas);
         $this->pre_calificadas = str_replace('>', '&gt;', $this->pre_calificadas);
         $this->Texto_tag .= "<td>" . $this->pre_calificadas . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['calificar_estudiantes'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Examenes por Calificar :: RTF</TITLE>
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
<form name="Fdown" method="get" action="calificar_estudiantes_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="calificar_estudiantes"> 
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
$_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['calificar_estudiantes']['contr_erro'] = 'off';
}
}

?>
