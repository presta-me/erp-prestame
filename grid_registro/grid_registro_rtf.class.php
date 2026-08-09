<?php

class grid_registro_rtf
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
      $this->Arquivo   .= "_grid_registro";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_registro.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_registro']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_registro']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_registro']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cursoid'])) ? $this->New_label['cursoid'] : "cursoid"; 
          if ($Cada_col == "cursoid" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['curso'])) ? $this->New_label['curso'] : "Curso"; 
          if ($Cada_col == "curso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['progreso'])) ? $this->New_label['progreso'] : "Progreso"; 
          if ($Cada_col == "progreso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estado'])) ? $this->New_label['estado'] : "Estado"; 
          if ($Cada_col == "estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['finicio'])) ? $this->New_label['finicio'] : "Inicio"; 
          if ($Cada_col == "finicio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ffin'])) ? $this->New_label['ffin'] : "Fin"; 
          if ($Cada_col == "ffin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['calificacion'])) ? $this->New_label['calificacion'] : "Calif.  Selección"; 
          if ($Cada_col == "calificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['calif_red'])) ? $this->New_label['calif_red'] : "Calif. Redacción"; 
          if ($Cada_col == "calif_red" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['calif_total'])) ? $this->New_label['calif_total'] : "Calif. Total"; 
          if ($Cada_col == "calif_total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['enlace2'])) ? $this->New_label['enlace2'] : ""; 
          if ($Cada_col == "enlace2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['comentario'])) ? $this->New_label['comentario'] : "Add. Comentario"; 
          if ($Cada_col == "comentario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['evalua'])) ? $this->New_label['evalua'] : "Evaluación"; 
          if ($Cada_col == "evalua" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_registro = $Busca_temp['id_registro']; 
          $tmp_pos = strpos($this->id_registro, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_registro))
          {
              $this->id_registro = substr($this->id_registro, 0, $tmp_pos);
          }
          $this->id_registro_2 = $Busca_temp['id_registro_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'on';
if (!isset($_SESSION['parm_eva'])) {$_SESSION['parm_eva'] = "";}
if (!isset($this->sc_temp_parm_eva)) {$this->sc_temp_parm_eva = (isset($_SESSION['parm_eva'])) ? $_SESSION['parm_eva'] : "";}
     $_SESSION['scriptcase']['grid_registro']['contr_erro']='off';
 unset($_SESSION['parm_eva']);
 unset($this->sc_temp_parm_eva);
;
if (isset($this->sc_temp_parm_eva)) {$_SESSION['parm_eva'] = $this->sc_temp_parm_eva;}
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT progreso, estado, calificacion, calif_red, calif_total, id_registro, id_programacion from (SELECT      id_registro,     id_estudiante,     id_programacion,     progreso,     calificacion,     calif_red,    calif_total,    estado  FROM      registro  where id_estudiante=(select name from sec_users where login='" . $_SESSION['usr_login'] . "')   and estado <> 4 and estado <> 5 and estado<> 6  and id_programacion IN (select id_programacion from programacion where NOW() BETWEEN fechaini AND fechafin)) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['order_grid'];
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
         $this->progreso = $rs->fields[0] ;  
         $this->progreso = (strpos(strtolower($this->progreso), "e")) ? (float)$this->progreso : $this->progreso; 
         $this->progreso = (string)$this->progreso;
         $this->estado = $rs->fields[1] ;  
         $this->estado = (string)$this->estado;
         $this->calificacion = $rs->fields[2] ;  
         $this->calificacion = (strpos(strtolower($this->calificacion), "e")) ? (float)$this->calificacion : $this->calificacion; 
         $this->calificacion = (string)$this->calificacion;
         $this->calif_red = $rs->fields[3] ;  
         $this->calif_red = (strpos(strtolower($this->calif_red), "e")) ? (float)$this->calif_red : $this->calif_red; 
         $this->calif_red = (string)$this->calif_red;
         $this->calif_total = $rs->fields[4] ;  
         $this->calif_total = (strpos(strtolower($this->calif_total), "e")) ? (float)$this->calif_total : $this->calif_total; 
         $this->calif_total = (string)$this->calif_total;
         $this->id_registro = $rs->fields[5] ;  
         $this->id_registro = (string)$this->id_registro;
         $this->id_programacion = $rs->fields[6] ;  
         $this->id_programacion = (string)$this->id_programacion;
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado); 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
         $this->sc_proc_grid = true; 
         //----- lookup - cursoid
         $this->Lookup->lookup_cursoid($this->cursoid, $this->id_programacion, $this->array_cursoid); 
         $this->cursoid = str_replace("<br>", " ", $this->cursoid); 
         $this->cursoid = ($this->cursoid == "&nbsp;") ? "" : $this->cursoid; 
         //----- lookup - curso
         $this->Lookup->lookup_curso($this->curso, $this->id_programacion, $this->array_curso); 
         $this->curso = str_replace("<br>", " ", $this->curso); 
         $this->curso = ($this->curso == "&nbsp;") ? "" : $this->curso; 
         //----- lookup - finicio
         $this->Lookup->lookup_finicio($this->finicio, $this->id_programacion, $this->array_finicio); 
         $this->finicio = str_replace("<br>", " ", $this->finicio); 
         $this->finicio = ($this->finicio == "&nbsp;") ? "" : $this->finicio; 
         //----- lookup - ffin
         $this->Lookup->lookup_ffin($this->ffin, $this->id_programacion, $this->array_ffin); 
         $this->ffin = str_replace("<br>", " ", $this->ffin); 
         $this->ffin = ($this->ffin == "&nbsp;") ? "" : $this->ffin; 
         $_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'on';
if (!isset($_SESSION['tipo3'])) {$_SESSION['tipo3'] = "";}
if (!isset($this->sc_temp_tipo3)) {$this->sc_temp_tipo3 = (isset($_SESSION['tipo3'])) ? $_SESSION['tipo3'] : "";}
if (!isset($_SESSION['curs'])) {$_SESSION['curs'] = "";}
if (!isset($this->sc_temp_curs)) {$this->sc_temp_curs = (isset($_SESSION['curs'])) ? $_SESSION['curs'] : "";}
if (!isset($_SESSION['numeva'])) {$_SESSION['numeva'] = "";}
if (!isset($this->sc_temp_numeva)) {$this->sc_temp_numeva = (isset($_SESSION['numeva'])) ? $_SESSION['numeva'] : "";}
if (!isset($_SESSION['parm_eva'])) {$_SESSION['parm_eva'] = "";}
if (!isset($this->sc_temp_parm_eva)) {$this->sc_temp_parm_eva = (isset($_SESSION['parm_eva'])) ? $_SESSION['parm_eva'] : "";}
if (!isset($_SESSION['programa'])) {$_SESSION['programa'] = "";}
if (!isset($this->sc_temp_programa)) {$this->sc_temp_programa = (isset($_SESSION['programa'])) ? $_SESSION['programa'] : "";}
if (!isset($_SESSION['var_sal'])) {$_SESSION['var_sal'] = "";}
if (!isset($this->sc_temp_var_sal)) {$this->sc_temp_var_sal = (isset($_SESSION['var_sal'])) ? $_SESSION['var_sal'] : "";}
     $_SESSION['scriptcase']['grid_registro']['contr_erro']='off';
 unset($_SESSION['parm_eva']);
 unset($this->sc_temp_parm_eva);
;
 unset($_SESSION['numeva']);
 unset($this->sc_temp_numeva);
;
 unset($_SESSION['curs']);
 unset($this->sc_temp_curs);
;

$this->sc_temp_tipo3=0;


 
      $nm_select = "select archivo from contenido where id_contenido=(SELECT id_cursos 
FROM programacion 
WHERE id_programacion = $this->id_programacion  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_programacion !== "")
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

$archivo=$this->ds[0][0];

$this->sc_temp_var_sal=$archivo;



$programa=$this->id_programacion ;



 if (isset($programa)) {$this->sc_temp_programa = $programa;}
;


 
      $nm_select = "select progreso from registro where id_registro=$this->id_registro  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds1 = array();
     if ($this->id_registro !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds1[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds1 = false;
          $this->ds1_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$pro=$this->ds1[0][0];

if($pro<>0)
	{
	$this->progreso ="$this->progreso  %";
	$this->evalua ="Finalizar Curso";
	}
else
	{
	$this->progreso ="$this->progreso  %";
	$this->evalua ="Iniciar Curso";
	}



if($pro>=100)
	{
		$this->evalua ="Hacer Evaluacion";
	     
      $nm_select = "SELECT id_cursos,num_eval FROM programacion WHERE id_programacion = $this->id_programacion  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds2 = array();
     if ($this->id_programacion !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[1] = str_replace(',', '.', $rx->fields[1]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 $rx->fields[1] = (strpos(strtolower($rx->fields[1]), "e")) ? (float)$rx->fields[1] : $rx->fields[1];
                 $rx->fields[1] = (string)$rx->fields[1];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds2[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds2 = false;
          $this->ds2_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		$curs_1 = $this->ds2[0][0];
		$numeva_1= $this->ds2[0][1];
	 
	
	     
      $nm_select = "select id_t from evaluacion where id_curso=$curs_1 and evalnum=$numeva_1 order by id_t ASC limit 1 "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds4[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;
	    $parm_eva_1=$this->ds4[0][0];
		
	   
	 	if ($this->estado <4)
			{
				$this->Ini->link_evalua_apl_or = 'interfaz_registro_evaluacion';
$this->Ini->link_evalua_apl = $this->Ini->path_link . "" . SC_dir_app_name('interfaz_registro_evaluacion') . "/";
$this->Ini->link_evalua_apl = str_replace("'", "?&?'", $this->Ini->link_evalua_apl);
$this->Ini->link_evalua_parms = "entrada_registro?#?" . $parm_eva_1 . "?@?" . "entrada_curso?#?" . $curs_1 . "?@?" . "entrada_numeroeva?#?" . $numeva_1 . "?@?";
$this->Ini->link_evalua_parms = str_replace("'", "?&?'", $this->Ini->link_evalua_parms);
$this->Ini->link_evalua_hint = "Hacer Evaluación";
$this->Ini->link_evalua_hint = str_replace("'", "?&?'", $this->Ini->link_evalua_hint);
$this->Ini->link_evalua_target = "_self";
$this->Ini->link_evalua_pos = "";
$this->Ini->link_evalua_alt = "440";
$this->Ini->link_evalua_larg = "630";
;
			}
		
	}

    


 
      $nm_select = "select tipo,id_contenido,video from contenido where id_contenido=(select id_cursos from programacion where id_programacion=$this->id_programacion  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscurso = array();
     if ($this->id_programacion !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dscurso[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscurso = false;
          $this->dscurso_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$tipoarchivo=$this->dscurso[0][0];
$id_video=$this->dscurso[0][1];
$url_vi=$this->dscurso[0][2];

if ($this->estado <4)
{
	if($tipoarchivo==1)
	{
		$this->Ini->link_enlace2_apl_or = 'blank_1';
$this->Ini->link_enlace2_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_1') . "/";
$this->Ini->link_enlace2_apl = str_replace("'", "?&?'", $this->Ini->link_enlace2_apl);
$this->Ini->link_enlace2_parms = "var_1?#?" . $this->sc_temp_var_sal . "?@?" . "var_2?#?" . $this->id_programacion  . "?@?";
$this->Ini->link_enlace2_parms = str_replace("'", "?&?'", $this->Ini->link_enlace2_parms);
$this->Ini->link_enlace2_hint = "Ver documento del Curso";
$this->Ini->link_enlace2_hint = str_replace("'", "?&?'", $this->Ini->link_enlace2_hint);
$this->Ini->link_enlace2_target = "_self";
$this->Ini->link_enlace2_pos = "";
$this->Ini->link_enlace2_alt = "440";
$this->Ini->link_enlace2_larg = "630";
;
	}
	else
	{
		$this->Ini->link_enlace2_apl_or = 'video_player';
$this->Ini->link_enlace2_apl = $this->Ini->path_link . "" . SC_dir_app_name('video_player') . "/";
$this->Ini->link_enlace2_apl = str_replace("'", "?&?'", $this->Ini->link_enlace2_apl);
$this->Ini->link_enlace2_parms = "url_video?#?" . $url_vi . "?@?" . "entrada_grid?#?" . "2" . "?@?" . "progreso?#?" . $this->progreso  . "?@?";
$this->Ini->link_enlace2_parms = str_replace("'", "?&?'", $this->Ini->link_enlace2_parms);
$this->Ini->link_enlace2_hint = "Ver video del Curso";
$this->Ini->link_enlace2_hint = str_replace("'", "?&?'", $this->Ini->link_enlace2_hint);
$this->Ini->link_enlace2_target = "_self";
$this->Ini->link_enlace2_pos = "";
$this->Ini->link_enlace2_alt = "440";
$this->Ini->link_enlace2_larg = "630";
;
	}
}
if (isset($this->sc_temp_var_sal)) {$_SESSION['var_sal'] = $this->sc_temp_var_sal;}
if (isset($this->sc_temp_programa)) {$_SESSION['programa'] = $this->sc_temp_programa;}
if (isset($this->sc_temp_parm_eva)) {$_SESSION['parm_eva'] = $this->sc_temp_parm_eva;}
if (isset($this->sc_temp_numeva)) {$_SESSION['numeva'] = $this->sc_temp_numeva;}
if (isset($this->sc_temp_curs)) {$_SESSION['curs'] = $this->sc_temp_curs;}
if (isset($this->sc_temp_tipo3)) {$_SESSION['tipo3'] = $this->sc_temp_tipo3;}
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['field_order'] as $Cada_col)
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
   //----- cursoid
   function NM_export_cursoid()
   {
         nmgp_Form_Num_Val($this->cursoid, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "", "1", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->cursoid))
         {
             $this->cursoid = sc_convert_encoding($this->cursoid, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cursoid = str_replace('<', '&lt;', $this->cursoid);
         $this->cursoid = str_replace('>', '&gt;', $this->cursoid);
         $this->Texto_tag .= "<td>" . $this->cursoid . "</td>\r\n";
   }
   //----- curso
   function NM_export_curso()
   {
         if (!NM_is_utf8($this->curso))
         {
             $this->curso = sc_convert_encoding($this->curso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->curso = str_replace('<', '&lt;', $this->curso);
         $this->curso = str_replace('>', '&gt;', $this->curso);
         $this->Texto_tag .= "<td>" . $this->curso . "</td>\r\n";
   }
   //----- progreso
   function NM_export_progreso()
   {
         nmgp_Form_Num_Val($this->progreso, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->progreso))
         {
             $this->progreso = sc_convert_encoding($this->progreso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->progreso = str_replace('<', '&lt;', $this->progreso);
         $this->progreso = str_replace('>', '&gt;', $this->progreso);
         $this->Texto_tag .= "<td>" . $this->progreso . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         if (!NM_is_utf8($this->look_estado))
         {
             $this->look_estado = sc_convert_encoding($this->look_estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_estado = str_replace('<', '&lt;', $this->look_estado);
         $this->look_estado = str_replace('>', '&gt;', $this->look_estado);
         $this->Texto_tag .= "<td>" . $this->look_estado . "</td>\r\n";
   }
   //----- finicio
   function NM_export_finicio()
   {
         if (!NM_is_utf8($this->finicio))
         {
             $this->finicio = sc_convert_encoding($this->finicio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->finicio = str_replace('<', '&lt;', $this->finicio);
         $this->finicio = str_replace('>', '&gt;', $this->finicio);
         $this->Texto_tag .= "<td>" . $this->finicio . "</td>\r\n";
   }
   //----- ffin
   function NM_export_ffin()
   {
         if (!NM_is_utf8($this->ffin))
         {
             $this->ffin = sc_convert_encoding($this->ffin, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ffin = str_replace('<', '&lt;', $this->ffin);
         $this->ffin = str_replace('>', '&gt;', $this->ffin);
         $this->Texto_tag .= "<td>" . $this->ffin . "</td>\r\n";
   }
   //----- calificacion
   function NM_export_calificacion()
   {
         nmgp_Form_Num_Val($this->calificacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->calificacion))
         {
             $this->calificacion = sc_convert_encoding($this->calificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->calificacion = str_replace('<', '&lt;', $this->calificacion);
         $this->calificacion = str_replace('>', '&gt;', $this->calificacion);
         $this->Texto_tag .= "<td>" . $this->calificacion . "</td>\r\n";
   }
   //----- calif_red
   function NM_export_calif_red()
   {
         nmgp_Form_Num_Val($this->calif_red, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->calif_red))
         {
             $this->calif_red = sc_convert_encoding($this->calif_red, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->calif_red = str_replace('<', '&lt;', $this->calif_red);
         $this->calif_red = str_replace('>', '&gt;', $this->calif_red);
         $this->Texto_tag .= "<td>" . $this->calif_red . "</td>\r\n";
   }
   //----- calif_total
   function NM_export_calif_total()
   {
         nmgp_Form_Num_Val($this->calif_total, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->calif_total))
         {
             $this->calif_total = sc_convert_encoding($this->calif_total, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->calif_total = str_replace('<', '&lt;', $this->calif_total);
         $this->calif_total = str_replace('>', '&gt;', $this->calif_total);
         $this->Texto_tag .= "<td>" . $this->calif_total . "</td>\r\n";
   }
   //----- enlace2
   function NM_export_enlace2()
   {
         if (!NM_is_utf8($this->enlace2))
         {
             $this->enlace2 = sc_convert_encoding($this->enlace2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->enlace2 = str_replace('<', '&lt;', $this->enlace2);
         $this->enlace2 = str_replace('>', '&gt;', $this->enlace2);
         $this->Texto_tag .= "<td>" . $this->enlace2 . "</td>\r\n";
   }
   //----- comentario
   function NM_export_comentario()
   {
         if (!NM_is_utf8($this->comentario))
         {
             $this->comentario = sc_convert_encoding($this->comentario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->comentario = str_replace('<', '&lt;', $this->comentario);
         $this->comentario = str_replace('>', '&gt;', $this->comentario);
         $this->Texto_tag .= "<td>" . $this->comentario . "</td>\r\n";
   }
   //----- evalua
   function NM_export_evalua()
   {
         $this->evalua = html_entity_decode($this->evalua, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->evalua = strip_tags($this->evalua);
         if (!NM_is_utf8($this->evalua))
         {
             $this->evalua = sc_convert_encoding($this->evalua, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->evalua = str_replace('<', '&lt;', $this->evalua);
         $this->evalua = str_replace('>', '&gt;', $this->evalua);
         $this->Texto_tag .= "<td>" . $this->evalua . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_registro'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Mis cursos programados :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_registro_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_registro"> 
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
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_registro']['contr_erro'] = 'off';
}
}

?>
