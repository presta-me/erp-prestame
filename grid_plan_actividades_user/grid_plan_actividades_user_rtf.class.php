<?php

class grid_plan_actividades_user_rtf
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
      $this->Arquivo   .= "_grid_plan_actividades_user";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_plan_actividades_user.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_plan_actividades_user']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_plan_actividades_user']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_plan_actividades_user']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['objetivo'])) ? $this->New_label['objetivo'] : "Objetivo"; 
          if ($Cada_col == "objetivo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['responsable'])) ? $this->New_label['responsable'] : "Responsable"; 
          if ($Cada_col == "responsable" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['programa'])) ? $this->New_label['programa'] : "Programa"; 
          if ($Cada_col == "programa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['actividad'])) ? $this->New_label['actividad'] : "Actividad"; 
          if ($Cada_col == "actividad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_ini'])) ? $this->New_label['fecha_ini'] : "Fecha Inicio"; 
          if ($Cada_col == "fecha_ini" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_fin'])) ? $this->New_label['fecha_fin'] : "Fecha Final"; 
          if ($Cada_col == "fecha_fin" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['presupuesto'])) ? $this->New_label['presupuesto'] : "Presupuesto Asignado"; 
          if ($Cada_col == "presupuesto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ejecutado'])) ? $this->New_label['ejecutado'] : "Presupuesto Ejecutado"; 
          if ($Cada_col == "ejecutado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porcentaje'])) ? $this->New_label['porcentaje'] : "Porcentaje (%)"; 
          if ($Cada_col == "porcentaje" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['avance'])) ? $this->New_label['avance'] : "Hacer avance"; 
          if ($Cada_col == "avance" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_detalle'])) ? $this->New_label['id_detalle'] : "Id Detalle"; 
          if ($Cada_col == "id_detalle" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->programa = $Busca_temp['programa']; 
          $tmp_pos = strpos($this->programa, "##@@");
          if ($tmp_pos !== false && !is_array($this->programa))
          {
              $this->programa = substr($this->programa, 0, $tmp_pos);
          }
          $this->programa_2 = $Busca_temp['programa_input_2']; 
          $this->id_detalle = $Busca_temp['id_detalle']; 
          $tmp_pos = strpos($this->id_detalle, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_detalle))
          {
              $this->id_detalle = substr($this->id_detalle, 0, $tmp_pos);
          }
          $this->id_detalle_2 = $Busca_temp['id_detalle_input_2']; 
          $this->objetivo = $Busca_temp['objetivo']; 
          $tmp_pos = strpos($this->objetivo, "##@@");
          if ($tmp_pos !== false && !is_array($this->objetivo))
          {
              $this->objetivo = substr($this->objetivo, 0, $tmp_pos);
          }
          $this->objetivo_2 = $Busca_temp['objetivo_input_2']; 
          $this->responsable = $Busca_temp['responsable']; 
          $tmp_pos = strpos($this->responsable, "##@@");
          if ($tmp_pos !== false && !is_array($this->responsable))
          {
              $this->responsable = substr($this->responsable, 0, $tmp_pos);
          }
          $this->responsable_2 = $Busca_temp['responsable_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, str_replace (convert(char(10),fecha_ini,102), '.', '-') + ' ' + convert(char(8),fecha_ini,20), str_replace (convert(char(10),fecha_fin,102), '.', '-') + ' ' + convert(char(8),fecha_fin,20), presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, fecha_ini, fecha_fin, presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, convert(char(23),fecha_ini,121), convert(char(23),fecha_fin,121), presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, fecha_ini, fecha_fin, presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, EXTEND(fecha_ini, YEAR TO DAY), EXTEND(fecha_fin, YEAR TO DAY), presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT objetivo, responsable, programa, actividad, fecha_ini, fecha_fin, presupuesto, ejecutado, porcentaje, id_detalle from (SELECT      id_detalle,     objetivo,     responsable,     programa,     actividad,     fecha_ini,     fecha_fin,     presupuesto,     id_plan,     (select porcentaje_avance  from avance_actividades_plan where idactividad= id_detalle order by fecha DESC limit 1) as porcentaje, (select sum(valor_actividad)  from avance_actividades_plan where idactividad= id_detalle ) as ejecutado FROM      plan_detalle WHERE  responsable = (SELECT name FROM sec_users WHERE login = '" . $_SESSION['usr_login'] . "')) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['order_grid'];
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
         $this->objetivo = $rs->fields[0] ;  
         $this->objetivo = (string)$this->objetivo;
         $this->responsable = $rs->fields[1] ;  
         $this->responsable = (string)$this->responsable;
         $this->programa = $rs->fields[2] ;  
         $this->programa = (string)$this->programa;
         $this->actividad = $rs->fields[3] ;  
         $this->fecha_ini = $rs->fields[4] ;  
         $this->fecha_fin = $rs->fields[5] ;  
         $this->presupuesto = $rs->fields[6] ;  
         $this->presupuesto =  str_replace(",", ".", $this->presupuesto);
         $this->presupuesto = (strpos(strtolower($this->presupuesto), "e")) ? (float)$this->presupuesto : $this->presupuesto; 
         $this->presupuesto = (string)$this->presupuesto;
         $this->ejecutado = $rs->fields[7] ;  
         $this->ejecutado =  str_replace(",", ".", $this->ejecutado);
         $this->ejecutado = (strpos(strtolower($this->ejecutado), "e")) ? (float)$this->ejecutado : $this->ejecutado; 
         $this->ejecutado = (string)$this->ejecutado;
         $this->porcentaje = $rs->fields[8] ;  
         $this->porcentaje = (strpos(strtolower($this->porcentaje), "e")) ? (float)$this->porcentaje : $this->porcentaje; 
         $this->porcentaje = (string)$this->porcentaje;
         $this->id_detalle = $rs->fields[9] ;  
         $this->id_detalle = (string)$this->id_detalle;
         $this->Orig_objetivo = $this->objetivo;
         $this->Orig_responsable = $this->responsable;
         $this->Orig_programa = $this->programa;
         $this->Orig_actividad = $this->actividad;
         $this->Orig_fecha_ini = $this->fecha_ini;
         $this->Orig_fecha_fin = $this->fecha_fin;
         $this->Orig_presupuesto = $this->presupuesto;
         $this->Orig_ejecutado = $this->ejecutado;
         $this->Orig_porcentaje = $this->porcentaje;
         $this->Orig_id_detalle = $this->id_detalle;
         //----- lookup - objetivo
         $this->look_objetivo = $this->objetivo; 
         $this->Lookup->lookup_objetivo($this->look_objetivo) ; 
         $this->look_objetivo = ($this->look_objetivo == "&nbsp;") ? "" : $this->look_objetivo; 
         //----- lookup - responsable
         $this->look_responsable = $this->responsable; 
         $this->Lookup->lookup_responsable($this->look_responsable, $this->responsable) ; 
         $this->look_responsable = ($this->look_responsable == "&nbsp;") ? "" : $this->look_responsable; 
         //----- lookup - programa
         $this->look_programa = $this->programa; 
         $this->Lookup->lookup_programa($this->look_programa, $this->programa) ; 
         $this->look_programa = ($this->look_programa == "&nbsp;") ? "" : $this->look_programa; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'on';
     $_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro']='off';

if($this->porcentaje <100){
$this->Ini->link_avance_apl_or = 'form_avance_actividades_plan';
$this->Ini->link_avance_apl = $this->Ini->path_link . "" . SC_dir_app_name('form_avance_actividades_plan') . "/";
$this->Ini->link_avance_apl = str_replace("'", "?&?'", $this->Ini->link_avance_apl);
$this->Ini->link_avance_parms = "entra_idact?#?" . $this->id_detalle  . "?@?";
$this->Ini->link_avance_parms = str_replace("'", "?&?'", $this->Ini->link_avance_parms);
$this->Ini->link_avance_hint = "Realizar Avance";
$this->Ini->link_avance_hint = str_replace("'", "?&?'", $this->Ini->link_avance_hint);
$this->Ini->link_avance_target = "_self";
$this->Ini->link_avance_pos = "";
$this->Ini->link_avance_alt = "440";
$this->Ini->link_avance_larg = "630";
;}
$_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['field_order'] as $Cada_col)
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
   //----- objetivo
   function NM_export_objetivo()
   {
         nmgp_Form_Num_Val($this->look_objetivo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_objetivo))
         {
             $this->look_objetivo = sc_convert_encoding($this->look_objetivo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_objetivo = str_replace('<', '&lt;', $this->look_objetivo);
         $this->look_objetivo = str_replace('>', '&gt;', $this->look_objetivo);
         $this->Texto_tag .= "<td>" . $this->look_objetivo . "</td>\r\n";
   }
   //----- responsable
   function NM_export_responsable()
   {
         nmgp_Form_Num_Val($this->look_responsable, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_responsable))
         {
             $this->look_responsable = sc_convert_encoding($this->look_responsable, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_responsable = str_replace('<', '&lt;', $this->look_responsable);
         $this->look_responsable = str_replace('>', '&gt;', $this->look_responsable);
         $this->Texto_tag .= "<td>" . $this->look_responsable . "</td>\r\n";
   }
   //----- programa
   function NM_export_programa()
   {
         nmgp_Form_Num_Val($this->look_programa, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_programa))
         {
             $this->look_programa = sc_convert_encoding($this->look_programa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_programa = str_replace('<', '&lt;', $this->look_programa);
         $this->look_programa = str_replace('>', '&gt;', $this->look_programa);
         $this->Texto_tag .= "<td>" . $this->look_programa . "</td>\r\n";
   }
   //----- actividad
   function NM_export_actividad()
   {
         $this->actividad = html_entity_decode($this->actividad, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->actividad = strip_tags($this->actividad);
         if (!NM_is_utf8($this->actividad))
         {
             $this->actividad = sc_convert_encoding($this->actividad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->actividad = str_replace('<', '&lt;', $this->actividad);
         $this->actividad = str_replace('>', '&gt;', $this->actividad);
         $this->Texto_tag .= "<td>" . $this->actividad . "</td>\r\n";
   }
   //----- fecha_ini
   function NM_export_fecha_ini()
   {
         $conteudo_x =  $this->fecha_ini;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_ini, "YYYY-MM-DD  ");
             $this->fecha_ini = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_ini))
         {
             $this->fecha_ini = sc_convert_encoding($this->fecha_ini, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_ini = str_replace('<', '&lt;', $this->fecha_ini);
         $this->fecha_ini = str_replace('>', '&gt;', $this->fecha_ini);
         $this->Texto_tag .= "<td>" . $this->fecha_ini . "</td>\r\n";
   }
   //----- fecha_fin
   function NM_export_fecha_fin()
   {
         $conteudo_x =  $this->fecha_fin;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_fin, "YYYY-MM-DD  ");
             $this->fecha_fin = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_fin))
         {
             $this->fecha_fin = sc_convert_encoding($this->fecha_fin, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_fin = str_replace('<', '&lt;', $this->fecha_fin);
         $this->fecha_fin = str_replace('>', '&gt;', $this->fecha_fin);
         $this->Texto_tag .= "<td>" . $this->fecha_fin . "</td>\r\n";
   }
   //----- presupuesto
   function NM_export_presupuesto()
   {
         nmgp_Form_Num_Val($this->presupuesto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->presupuesto))
         {
             $this->presupuesto = sc_convert_encoding($this->presupuesto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->presupuesto = str_replace('<', '&lt;', $this->presupuesto);
         $this->presupuesto = str_replace('>', '&gt;', $this->presupuesto);
         $this->Texto_tag .= "<td>" . $this->presupuesto . "</td>\r\n";
   }
   //----- ejecutado
   function NM_export_ejecutado()
   {
         nmgp_Form_Num_Val($this->ejecutado, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->ejecutado))
         {
             $this->ejecutado = sc_convert_encoding($this->ejecutado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ejecutado = str_replace('<', '&lt;', $this->ejecutado);
         $this->ejecutado = str_replace('>', '&gt;', $this->ejecutado);
         $this->Texto_tag .= "<td>" . $this->ejecutado . "</td>\r\n";
   }
   //----- porcentaje
   function NM_export_porcentaje()
   {
         nmgp_Form_Num_Val($this->porcentaje, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->porcentaje))
         {
             $this->porcentaje = sc_convert_encoding($this->porcentaje, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porcentaje = str_replace('<', '&lt;', $this->porcentaje);
         $this->porcentaje = str_replace('>', '&gt;', $this->porcentaje);
         $this->Texto_tag .= "<td>" . $this->porcentaje . "</td>\r\n";
   }
   //----- avance
   function NM_export_avance()
   {
         if (!NM_is_utf8($this->avance))
         {
             $this->avance = sc_convert_encoding($this->avance, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->avance = str_replace('<', '&lt;', $this->avance);
         $this->avance = str_replace('>', '&gt;', $this->avance);
         $this->Texto_tag .= "<td>" . $this->avance . "</td>\r\n";
   }
   //----- id_detalle
   function NM_export_id_detalle()
   {
         nmgp_Form_Num_Val($this->id_detalle, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_detalle))
         {
             $this->id_detalle = sc_convert_encoding($this->id_detalle, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_detalle = str_replace('<', '&lt;', $this->id_detalle);
         $this->id_detalle = str_replace('>', '&gt;', $this->id_detalle);
         $this->Texto_tag .= "<td>" . $this->id_detalle . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_plan_actividades_user'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Detalles del plan de trabajo :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_plan_actividades_user_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_plan_actividades_user"> 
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
$_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_plan_actividades_user']['contr_erro'] = 'off';
}
}

?>
