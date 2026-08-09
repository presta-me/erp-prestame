<?php

class grid_identifica_analiza_peligro_rtf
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
      $this->Arquivo   .= "_grid_identifica_analiza_peligro";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_identifica_analiza_peligro.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_identifica_analiza_peligro']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['proceso'])) ? $this->New_label['proceso'] : "PROCESO"; 
          if ($Cada_col == "proceso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['area'])) ? $this->New_label['area'] : "AREA"; 
          if ($Cada_col == "area" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['funcion'])) ? $this->New_label['funcion'] : "TAREA"; 
          if ($Cada_col == "funcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['rutina'])) ? $this->New_label['rutina'] : "RUTINA"; 
          if ($Cada_col == "rutina" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['descripcion'])) ? $this->New_label['descripcion'] : "DESCRIPCION"; 
          if ($Cada_col == "descripcion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo'])) ? $this->New_label['tipo'] : "CLASE PELIGRO"; 
          if ($Cada_col == "tipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['efectos'])) ? $this->New_label['efectos'] : "EFECTOS POSIBLES"; 
          if ($Cada_col == "efectos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['control_fuente'])) ? $this->New_label['control_fuente'] : "CONTROL FUENTE"; 
          if ($Cada_col == "control_fuente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['control_medio'])) ? $this->New_label['control_medio'] : "CONTROL MEDIO"; 
          if ($Cada_col == "control_medio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['control_persona'])) ? $this->New_label['control_persona'] : "CONTROL PERSONA"; 
          if ($Cada_col == "control_persona" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_deficiencia'])) ? $this->New_label['nivel_deficiencia'] : "NIVEL DE DEFICENCIA"; 
          if ($Cada_col == "nivel_deficiencia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_exposicion'])) ? $this->New_label['nivel_exposicion'] : "NIVEL DE EXPOSICION"; 
          if ($Cada_col == "nivel_exposicion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_probabilidad'])) ? $this->New_label['nivel_probabilidad'] : "NIVEL DE PROBABILIDAD"; 
          if ($Cada_col == "nivel_probabilidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['probabilidad'])) ? $this->New_label['probabilidad'] : "INTERPRETACION DEL NIVEL DE PROBABILIDAD"; 
          if ($Cada_col == "probabilidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_consecuencia'])) ? $this->New_label['nivel_consecuencia'] : "NIVEL DE CONSECUENCIA"; 
          if ($Cada_col == "nivel_consecuencia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_riesgo'])) ? $this->New_label['nivel_riesgo'] : "NIVEL DEL RIESGO E INTERVENCION"; 
          if ($Cada_col == "nivel_riesgo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valoracion_riesgo'])) ? $this->New_label['valoracion_riesgo'] : "INTERPRETACION DEL NIVEL DEL RIESGO"; 
          if ($Cada_col == "valoracion_riesgo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clasificacion_tarea'])) ? $this->New_label['clasificacion_tarea'] : "ACEPTABILIDAD DEL RIESGO"; 
          if ($Cada_col == "clasificacion_tarea" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['num_expuestos'])) ? $this->New_label['num_expuestos'] : "NUMERO DE EXPUESTOS"; 
          if ($Cada_col == "num_expuestos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['peor_consec'])) ? $this->New_label['peor_consec'] : "PEOR CONSECUENCIA"; 
          if ($Cada_col == "peor_consec" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['existencia_legal'])) ? $this->New_label['existencia_legal'] : "EXISTENCIA DE REQUISITO LEGAL ESPECIFICO (SI O NO)"; 
          if ($Cada_col == "existencia_legal" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_elim'])) ? $this->New_label['ctrl_elim'] : "CONTROLES DE ELIMINACION"; 
          if ($Cada_col == "ctrl_elim" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_susti'])) ? $this->New_label['ctrl_susti'] : "CONTROLES DE SUSTITUCION"; 
          if ($Cada_col == "ctrl_susti" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_inge'])) ? $this->New_label['ctrl_inge'] : "CONTROLES DE INGENIERIA"; 
          if ($Cada_col == "ctrl_inge" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_sena'])) ? $this->New_label['ctrl_sena'] : "CONTROLES DE SEÑALIZACION"; 
          if ($Cada_col == "ctrl_sena" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_admtvo'])) ? $this->New_label['ctrl_admtvo'] : "CONTROLES ADMINISTRATIVOS"; 
          if ($Cada_col == "ctrl_admtvo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ctrl_epp'])) ? $this->New_label['ctrl_epp'] : "CONTROLES EPP"; 
          if ($Cada_col == "ctrl_epp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['idanalisis'])) ? $this->New_label['idanalisis'] : "Idanalisis"; 
          if ($Cada_col == "idanalisis" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['idcargo'])) ? $this->New_label['idcargo'] : "CARGO"; 
          if ($Cada_col == "idcargo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['clase'])) ? $this->New_label['clase'] : "PELIGRO"; 
          if ($Cada_col == "clase" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->tipo = $Busca_temp['tipo']; 
          $tmp_pos = strpos($this->tipo, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo))
          {
              $this->tipo = substr($this->tipo, 0, $tmp_pos);
          }
          $this->tipo_2 = $Busca_temp['tipo_input_2']; 
          $this->idanalisis = $Busca_temp['idanalisis']; 
          $tmp_pos = strpos($this->idanalisis, "##@@");
          if ($tmp_pos !== false && !is_array($this->idanalisis))
          {
              $this->idanalisis = substr($this->idanalisis, 0, $tmp_pos);
          }
          $this->idanalisis_2 = $Busca_temp['idanalisis_input_2']; 
          $this->idcargo = $Busca_temp['idcargo']; 
          $tmp_pos = strpos($this->idcargo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcargo))
          {
              $this->idcargo = substr($this->idcargo, 0, $tmp_pos);
          }
          $this->idcargo_2 = $Busca_temp['idcargo_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT proceso, area, funcion, rutina, descripcion, tipo, efectos, control_fuente, control_medio, control_persona, nivel_deficiencia, nivel_exposicion, nivel_probabilidad, probabilidad, nivel_consecuencia, nivel_riesgo, valoracion_riesgo, clasificacion_tarea, num_expuestos, peor_consec, existencia_legal, idanalisis, idcargo, clase, detalle_control from (SELECT      idanalisis,     idcargo,     (SELECT descripcion FROM funciones WHERE id_funciones = (SELECT DF.id_funcion FROM detalle_cargo_func DF WHERE DF.iddetalle = idfuncion)) as funcion,     tipo,     clase,     descripcion,     efectos,     rutina,     controles,     probabilidad,     valoracion_riesgo,     clasificacion_tarea,     detalle_control,     proceso,     area,     control_fuente,     control_medio,     control_persona,     nivel_deficiencia,     nivel_exposicion,    nivel_probabilidad,    nivel_consecuencia,    nivel_riesgo,    num_expuestos,    peor_consec, existencia_legal     FROM      identifica_analiza_peligro) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['order_grid'];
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
         $this->proceso = $rs->fields[0] ;  
         $this->proceso = (string)$this->proceso;
         $this->area = $rs->fields[1] ;  
         $this->area = (string)$this->area;
         $this->funcion = $rs->fields[2] ;  
         $this->rutina = $rs->fields[3] ;  
         $this->rutina = (string)$this->rutina;
         $this->descripcion = $rs->fields[4] ;  
         $this->tipo = $rs->fields[5] ;  
         $this->tipo = (string)$this->tipo;
         $this->efectos = $rs->fields[6] ;  
         $this->control_fuente = $rs->fields[7] ;  
         $this->control_medio = $rs->fields[8] ;  
         $this->control_persona = $rs->fields[9] ;  
         $this->nivel_deficiencia = $rs->fields[10] ;  
         $this->nivel_deficiencia = (string)$this->nivel_deficiencia;
         $this->nivel_exposicion = $rs->fields[11] ;  
         $this->nivel_exposicion = (string)$this->nivel_exposicion;
         $this->nivel_probabilidad = $rs->fields[12] ;  
         $this->nivel_probabilidad = (string)$this->nivel_probabilidad;
         $this->probabilidad = $rs->fields[13] ;  
         $this->nivel_consecuencia = $rs->fields[14] ;  
         $this->nivel_consecuencia = (string)$this->nivel_consecuencia;
         $this->nivel_riesgo = $rs->fields[15] ;  
         $this->nivel_riesgo = (string)$this->nivel_riesgo;
         $this->valoracion_riesgo = $rs->fields[16] ;  
         $this->clasificacion_tarea = $rs->fields[17] ;  
         $this->num_expuestos = $rs->fields[18] ;  
         $this->num_expuestos = (string)$this->num_expuestos;
         $this->peor_consec = $rs->fields[19] ;  
         $this->existencia_legal = $rs->fields[20] ;  
         $this->existencia_legal = (string)$this->existencia_legal;
         $this->idanalisis = $rs->fields[21] ;  
         $this->idanalisis = (string)$this->idanalisis;
         $this->idcargo = $rs->fields[22] ;  
         $this->idcargo = (string)$this->idcargo;
         $this->clase = $rs->fields[23] ;  
         $this->clase = (string)$this->clase;
         $this->detalle_control = $rs->fields[24] ;  
         //----- lookup - proceso
         $this->look_proceso = $this->proceso; 
         $this->Lookup->lookup_proceso($this->look_proceso, $this->proceso) ; 
         $this->look_proceso = ($this->look_proceso == "&nbsp;") ? "" : $this->look_proceso; 
         //----- lookup - area
         $this->look_area = $this->area; 
         $this->Lookup->lookup_area($this->look_area, $this->area) ; 
         $this->look_area = ($this->look_area == "&nbsp;") ? "" : $this->look_area; 
         //----- lookup - funcion
         $this->look_funcion = $this->funcion; 
         $this->Lookup->lookup_funcion($this->look_funcion) ; 
         $this->look_funcion = ($this->look_funcion == "&nbsp;") ? "" : $this->look_funcion; 
         //----- lookup - rutina
         $this->look_rutina = $this->rutina; 
         $this->Lookup->lookup_rutina($this->look_rutina); 
         $this->look_rutina = ($this->look_rutina == "&nbsp;") ? "" : $this->look_rutina; 
         //----- lookup - descripcion
         $this->look_descripcion = $this->descripcion; 
         $this->Lookup->lookup_descripcion($this->look_descripcion, $this->descripcion) ; 
         $this->look_descripcion = ($this->look_descripcion == "&nbsp;") ? "" : $this->look_descripcion; 
         //----- lookup - tipo
         $this->look_tipo = $this->tipo; 
         $this->Lookup->lookup_tipo($this->look_tipo, $this->tipo) ; 
         $this->look_tipo = ($this->look_tipo == "&nbsp;") ? "" : $this->look_tipo; 
         //----- lookup - idcargo
         $this->look_idcargo = $this->idcargo; 
         $this->Lookup->lookup_idcargo($this->look_idcargo, $this->idcargo) ; 
         $this->look_idcargo = ($this->look_idcargo == "&nbsp;") ? "" : $this->look_idcargo; 
         //----- lookup - clase
         $this->look_clase = $this->clase; 
         $this->Lookup->lookup_clase($this->look_clase, $this->clase) ; 
         $this->look_clase = ($this->look_clase == "&nbsp;") ? "" : $this->look_clase; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         $_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro']='off';




$ids_det = explode(";",$this->detalle_control );
$list_ids = "";
if(count($ids_det) > 1){
	$list_ids = implode(",",$ids_det);
}else{
	$list_ids = $ids_det[0];
}

 
      $nm_select = "select id_medida_control, descripcion from medidas_de_control_detalle where id_detalle in ($list_ids) order by id_medida_control ASC"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->control_det = array();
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
                        $this->control_det[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->control_det = false;
          $this->control_det_erro = $this->Db->ErrorMsg();
      } 
;

$array_controles = array();

for($i=0; $i< count($this->control_det ); $i++){
	$medida = $this->control_det[$i][0];
	$detalle = $this->control_det[$i][1];
	$array_controles[$medida] .= "<li>$detalle</li>";;
}

$array_controles[1] = (!empty($array_controles[1])) ? $array_controles[1] : '';
$this->ctrl_elim  = "<ul>".$array_controles[1]."</ul>";
$array_controles[2] = (!empty($array_controles[2])) ? $array_controles[2] : '';
$this->ctrl_susti  = "<ul>$array_controles[2]</ul>";
$array_controles[3] = (!empty($array_controles[3])) ? $array_controles[3] : '';
$this->ctrl_inge  = "<ul>$array_controles[3]</ul>";
$array_controles[4] = (!empty($array_controles[4])) ? $array_controles[4] : '';
$this->ctrl_sena  = "<ul>$array_controles[4]</ul>";
$array_controles[5] = (!empty($array_controles[5])) ? $array_controles[5] : '';
$this->ctrl_admtvo  = "<ul>$array_controles[5]</ul>";
$array_controles[6] = (!empty($array_controles[6])) ? $array_controles[6] : '';
$this->ctrl_epp  = "<ul>$array_controles[6]</ul>";

$this->calculo_probabilidad();$this->calculo_consecuencia();
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['field_order'] as $Cada_col)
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
   //----- proceso
   function NM_export_proceso()
   {
         nmgp_Form_Num_Val($this->look_proceso, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_proceso))
         {
             $this->look_proceso = sc_convert_encoding($this->look_proceso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_proceso = str_replace('<', '&lt;', $this->look_proceso);
         $this->look_proceso = str_replace('>', '&gt;', $this->look_proceso);
         $this->Texto_tag .= "<td>" . $this->look_proceso . "</td>\r\n";
   }
   //----- area
   function NM_export_area()
   {
         nmgp_Form_Num_Val($this->look_area, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_area))
         {
             $this->look_area = sc_convert_encoding($this->look_area, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_area = str_replace('<', '&lt;', $this->look_area);
         $this->look_area = str_replace('>', '&gt;', $this->look_area);
         $this->Texto_tag .= "<td>" . $this->look_area . "</td>\r\n";
   }
   //----- funcion
   function NM_export_funcion()
   {
         $this->look_funcion = html_entity_decode($this->look_funcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_funcion = strip_tags($this->look_funcion);
         if (!NM_is_utf8($this->look_funcion))
         {
             $this->look_funcion = sc_convert_encoding($this->look_funcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_funcion = str_replace('<', '&lt;', $this->look_funcion);
         $this->look_funcion = str_replace('>', '&gt;', $this->look_funcion);
         $this->Texto_tag .= "<td>" . $this->look_funcion . "</td>\r\n";
   }
   //----- rutina
   function NM_export_rutina()
   {
         if (!NM_is_utf8($this->look_rutina))
         {
             $this->look_rutina = sc_convert_encoding($this->look_rutina, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_rutina = str_replace('<', '&lt;', $this->look_rutina);
         $this->look_rutina = str_replace('>', '&gt;', $this->look_rutina);
         $this->Texto_tag .= "<td>" . $this->look_rutina . "</td>\r\n";
   }
   //----- descripcion
   function NM_export_descripcion()
   {
         $this->look_descripcion = html_entity_decode($this->look_descripcion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_descripcion = strip_tags($this->look_descripcion);
         if (!NM_is_utf8($this->look_descripcion))
         {
             $this->look_descripcion = sc_convert_encoding($this->look_descripcion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_descripcion = str_replace('<', '&lt;', $this->look_descripcion);
         $this->look_descripcion = str_replace('>', '&gt;', $this->look_descripcion);
         $this->Texto_tag .= "<td>" . $this->look_descripcion . "</td>\r\n";
   }
   //----- tipo
   function NM_export_tipo()
   {
         nmgp_Form_Num_Val($this->look_tipo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_tipo))
         {
             $this->look_tipo = sc_convert_encoding($this->look_tipo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_tipo = str_replace('<', '&lt;', $this->look_tipo);
         $this->look_tipo = str_replace('>', '&gt;', $this->look_tipo);
         $this->Texto_tag .= "<td>" . $this->look_tipo . "</td>\r\n";
   }
   //----- efectos
   function NM_export_efectos()
   {
         $this->efectos = html_entity_decode($this->efectos, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->efectos = strip_tags($this->efectos);
         if (!NM_is_utf8($this->efectos))
         {
             $this->efectos = sc_convert_encoding($this->efectos, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->efectos = str_replace('<', '&lt;', $this->efectos);
         $this->efectos = str_replace('>', '&gt;', $this->efectos);
         $this->Texto_tag .= "<td>" . $this->efectos . "</td>\r\n";
   }
   //----- control_fuente
   function NM_export_control_fuente()
   {
         $this->control_fuente = html_entity_decode($this->control_fuente, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->control_fuente = strip_tags($this->control_fuente);
         if (!NM_is_utf8($this->control_fuente))
         {
             $this->control_fuente = sc_convert_encoding($this->control_fuente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->control_fuente = str_replace('<', '&lt;', $this->control_fuente);
         $this->control_fuente = str_replace('>', '&gt;', $this->control_fuente);
         $this->Texto_tag .= "<td>" . $this->control_fuente . "</td>\r\n";
   }
   //----- control_medio
   function NM_export_control_medio()
   {
         $this->control_medio = html_entity_decode($this->control_medio, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->control_medio = strip_tags($this->control_medio);
         if (!NM_is_utf8($this->control_medio))
         {
             $this->control_medio = sc_convert_encoding($this->control_medio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->control_medio = str_replace('<', '&lt;', $this->control_medio);
         $this->control_medio = str_replace('>', '&gt;', $this->control_medio);
         $this->Texto_tag .= "<td>" . $this->control_medio . "</td>\r\n";
   }
   //----- control_persona
   function NM_export_control_persona()
   {
         $this->control_persona = html_entity_decode($this->control_persona, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->control_persona = strip_tags($this->control_persona);
         if (!NM_is_utf8($this->control_persona))
         {
             $this->control_persona = sc_convert_encoding($this->control_persona, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->control_persona = str_replace('<', '&lt;', $this->control_persona);
         $this->control_persona = str_replace('>', '&gt;', $this->control_persona);
         $this->Texto_tag .= "<td>" . $this->control_persona . "</td>\r\n";
   }
   //----- nivel_deficiencia
   function NM_export_nivel_deficiencia()
   {
         nmgp_Form_Num_Val($this->nivel_deficiencia, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->nivel_deficiencia))
         {
             $this->nivel_deficiencia = sc_convert_encoding($this->nivel_deficiencia, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nivel_deficiencia = str_replace('<', '&lt;', $this->nivel_deficiencia);
         $this->nivel_deficiencia = str_replace('>', '&gt;', $this->nivel_deficiencia);
         $this->Texto_tag .= "<td>" . $this->nivel_deficiencia . "</td>\r\n";
   }
   //----- nivel_exposicion
   function NM_export_nivel_exposicion()
   {
         nmgp_Form_Num_Val($this->nivel_exposicion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->nivel_exposicion))
         {
             $this->nivel_exposicion = sc_convert_encoding($this->nivel_exposicion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nivel_exposicion = str_replace('<', '&lt;', $this->nivel_exposicion);
         $this->nivel_exposicion = str_replace('>', '&gt;', $this->nivel_exposicion);
         $this->Texto_tag .= "<td>" . $this->nivel_exposicion . "</td>\r\n";
   }
   //----- nivel_probabilidad
   function NM_export_nivel_probabilidad()
   {
         nmgp_Form_Num_Val($this->nivel_probabilidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->nivel_probabilidad))
         {
             $this->nivel_probabilidad = sc_convert_encoding($this->nivel_probabilidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nivel_probabilidad = str_replace('<', '&lt;', $this->nivel_probabilidad);
         $this->nivel_probabilidad = str_replace('>', '&gt;', $this->nivel_probabilidad);
         $this->Texto_tag .= "<td>" . $this->nivel_probabilidad . "</td>\r\n";
   }
   //----- probabilidad
   function NM_export_probabilidad()
   {
         nmgp_Form_Num_Val($this->probabilidad, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->probabilidad))
         {
             $this->probabilidad = sc_convert_encoding($this->probabilidad, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->probabilidad = str_replace('<', '&lt;', $this->probabilidad);
         $this->probabilidad = str_replace('>', '&gt;', $this->probabilidad);
         $this->Texto_tag .= "<td>" . $this->probabilidad . "</td>\r\n";
   }
   //----- nivel_consecuencia
   function NM_export_nivel_consecuencia()
   {
         nmgp_Form_Num_Val($this->nivel_consecuencia, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->nivel_consecuencia))
         {
             $this->nivel_consecuencia = sc_convert_encoding($this->nivel_consecuencia, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nivel_consecuencia = str_replace('<', '&lt;', $this->nivel_consecuencia);
         $this->nivel_consecuencia = str_replace('>', '&gt;', $this->nivel_consecuencia);
         $this->Texto_tag .= "<td>" . $this->nivel_consecuencia . "</td>\r\n";
   }
   //----- nivel_riesgo
   function NM_export_nivel_riesgo()
   {
         nmgp_Form_Num_Val($this->nivel_riesgo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->nivel_riesgo))
         {
             $this->nivel_riesgo = sc_convert_encoding($this->nivel_riesgo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nivel_riesgo = str_replace('<', '&lt;', $this->nivel_riesgo);
         $this->nivel_riesgo = str_replace('>', '&gt;', $this->nivel_riesgo);
         $this->Texto_tag .= "<td>" . $this->nivel_riesgo . "</td>\r\n";
   }
   //----- valoracion_riesgo
   function NM_export_valoracion_riesgo()
   {
         nmgp_Form_Num_Val($this->valoracion_riesgo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->valoracion_riesgo))
         {
             $this->valoracion_riesgo = sc_convert_encoding($this->valoracion_riesgo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valoracion_riesgo = str_replace('<', '&lt;', $this->valoracion_riesgo);
         $this->valoracion_riesgo = str_replace('>', '&gt;', $this->valoracion_riesgo);
         $this->Texto_tag .= "<td>" . $this->valoracion_riesgo . "</td>\r\n";
   }
   //----- clasificacion_tarea
   function NM_export_clasificacion_tarea()
   {
         nmgp_Form_Num_Val($this->clasificacion_tarea, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->clasificacion_tarea))
         {
             $this->clasificacion_tarea = sc_convert_encoding($this->clasificacion_tarea, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->clasificacion_tarea = str_replace('<', '&lt;', $this->clasificacion_tarea);
         $this->clasificacion_tarea = str_replace('>', '&gt;', $this->clasificacion_tarea);
         $this->Texto_tag .= "<td>" . $this->clasificacion_tarea . "</td>\r\n";
   }
   //----- num_expuestos
   function NM_export_num_expuestos()
   {
         nmgp_Form_Num_Val($this->num_expuestos, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->num_expuestos))
         {
             $this->num_expuestos = sc_convert_encoding($this->num_expuestos, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->num_expuestos = str_replace('<', '&lt;', $this->num_expuestos);
         $this->num_expuestos = str_replace('>', '&gt;', $this->num_expuestos);
         $this->Texto_tag .= "<td>" . $this->num_expuestos . "</td>\r\n";
   }
   //----- peor_consec
   function NM_export_peor_consec()
   {
         $this->peor_consec = html_entity_decode($this->peor_consec, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->peor_consec = strip_tags($this->peor_consec);
         if (!NM_is_utf8($this->peor_consec))
         {
             $this->peor_consec = sc_convert_encoding($this->peor_consec, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->peor_consec = str_replace('<', '&lt;', $this->peor_consec);
         $this->peor_consec = str_replace('>', '&gt;', $this->peor_consec);
         $this->Texto_tag .= "<td>" . $this->peor_consec . "</td>\r\n";
   }
   //----- existencia_legal
   function NM_export_existencia_legal()
   {
         nmgp_Form_Num_Val($this->existencia_legal, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->existencia_legal))
         {
             $this->existencia_legal = sc_convert_encoding($this->existencia_legal, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->existencia_legal = str_replace('<', '&lt;', $this->existencia_legal);
         $this->existencia_legal = str_replace('>', '&gt;', $this->existencia_legal);
         $this->Texto_tag .= "<td>" . $this->existencia_legal . "</td>\r\n";
   }
   //----- ctrl_elim
   function NM_export_ctrl_elim()
   {
         $this->ctrl_elim = html_entity_decode($this->ctrl_elim, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_elim = strip_tags($this->ctrl_elim);
         if (!NM_is_utf8($this->ctrl_elim))
         {
             $this->ctrl_elim = sc_convert_encoding($this->ctrl_elim, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_elim = str_replace('<', '&lt;', $this->ctrl_elim);
         $this->ctrl_elim = str_replace('>', '&gt;', $this->ctrl_elim);
         $this->Texto_tag .= "<td>" . $this->ctrl_elim . "</td>\r\n";
   }
   //----- ctrl_susti
   function NM_export_ctrl_susti()
   {
         $this->ctrl_susti = html_entity_decode($this->ctrl_susti, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_susti = strip_tags($this->ctrl_susti);
         if (!NM_is_utf8($this->ctrl_susti))
         {
             $this->ctrl_susti = sc_convert_encoding($this->ctrl_susti, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_susti = str_replace('<', '&lt;', $this->ctrl_susti);
         $this->ctrl_susti = str_replace('>', '&gt;', $this->ctrl_susti);
         $this->Texto_tag .= "<td>" . $this->ctrl_susti . "</td>\r\n";
   }
   //----- ctrl_inge
   function NM_export_ctrl_inge()
   {
         $this->ctrl_inge = html_entity_decode($this->ctrl_inge, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_inge = strip_tags($this->ctrl_inge);
         if (!NM_is_utf8($this->ctrl_inge))
         {
             $this->ctrl_inge = sc_convert_encoding($this->ctrl_inge, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_inge = str_replace('<', '&lt;', $this->ctrl_inge);
         $this->ctrl_inge = str_replace('>', '&gt;', $this->ctrl_inge);
         $this->Texto_tag .= "<td>" . $this->ctrl_inge . "</td>\r\n";
   }
   //----- ctrl_sena
   function NM_export_ctrl_sena()
   {
         $this->ctrl_sena = html_entity_decode($this->ctrl_sena, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_sena = strip_tags($this->ctrl_sena);
         if (!NM_is_utf8($this->ctrl_sena))
         {
             $this->ctrl_sena = sc_convert_encoding($this->ctrl_sena, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_sena = str_replace('<', '&lt;', $this->ctrl_sena);
         $this->ctrl_sena = str_replace('>', '&gt;', $this->ctrl_sena);
         $this->Texto_tag .= "<td>" . $this->ctrl_sena . "</td>\r\n";
   }
   //----- ctrl_admtvo
   function NM_export_ctrl_admtvo()
   {
         $this->ctrl_admtvo = html_entity_decode($this->ctrl_admtvo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_admtvo = strip_tags($this->ctrl_admtvo);
         if (!NM_is_utf8($this->ctrl_admtvo))
         {
             $this->ctrl_admtvo = sc_convert_encoding($this->ctrl_admtvo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_admtvo = str_replace('<', '&lt;', $this->ctrl_admtvo);
         $this->ctrl_admtvo = str_replace('>', '&gt;', $this->ctrl_admtvo);
         $this->Texto_tag .= "<td>" . $this->ctrl_admtvo . "</td>\r\n";
   }
   //----- ctrl_epp
   function NM_export_ctrl_epp()
   {
         $this->ctrl_epp = html_entity_decode($this->ctrl_epp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ctrl_epp = strip_tags($this->ctrl_epp);
         if (!NM_is_utf8($this->ctrl_epp))
         {
             $this->ctrl_epp = sc_convert_encoding($this->ctrl_epp, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ctrl_epp = str_replace('<', '&lt;', $this->ctrl_epp);
         $this->ctrl_epp = str_replace('>', '&gt;', $this->ctrl_epp);
         $this->Texto_tag .= "<td>" . $this->ctrl_epp . "</td>\r\n";
   }
   //----- idanalisis
   function NM_export_idanalisis()
   {
         nmgp_Form_Num_Val($this->idanalisis, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->idanalisis))
         {
             $this->idanalisis = sc_convert_encoding($this->idanalisis, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->idanalisis = str_replace('<', '&lt;', $this->idanalisis);
         $this->idanalisis = str_replace('>', '&gt;', $this->idanalisis);
         $this->Texto_tag .= "<td>" . $this->idanalisis . "</td>\r\n";
   }
   //----- idcargo
   function NM_export_idcargo()
   {
         nmgp_Form_Num_Val($this->look_idcargo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_idcargo))
         {
             $this->look_idcargo = sc_convert_encoding($this->look_idcargo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_idcargo = str_replace('<', '&lt;', $this->look_idcargo);
         $this->look_idcargo = str_replace('>', '&gt;', $this->look_idcargo);
         $this->Texto_tag .= "<td>" . $this->look_idcargo . "</td>\r\n";
   }
   //----- clase
   function NM_export_clase()
   {
         nmgp_Form_Num_Val($this->look_clase, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_clase))
         {
             $this->look_clase = sc_convert_encoding($this->look_clase, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_clase = str_replace('<', '&lt;', $this->look_clase);
         $this->look_clase = str_replace('>', '&gt;', $this->look_clase);
         $this->Texto_tag .= "<td>" . $this->look_clase . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_identifica_analiza_peligro'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Resumen de identificación de riesgos :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_identifica_analiza_peligro_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_identifica_analiza_peligro"> 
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
function calculo_consecuencia()
{
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
$resultado=$this->nivel_riesgo ;



if($resultado==20)
	{
		$this->NM_field_style["clasificacion_tarea"] = "background-color:#5cd412;";
	}


if($resultado>=40 and $resultado<=120)
	{
		$this->NM_field_style["clasificacion_tarea"] = "background-color:#5cd412;";
	}



if($resultado>=150 and $resultado<=500)
	{
		 $this->NM_field_style["clasificacion_tarea"] = "background-color:#d60e30;";
	}


if($resultado>=600 and $resultado<=4000)
	{
 		 $this->NM_field_style["clasificacion_tarea"] = "background-color:#d60e30;";
	}
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function calculo_probabilidad()
{
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
$resultado=$this->nivel_probabilidad ;


switch ($resultado) {
    case 2:
		$this->NM_field_style["probabilidad"] = "background-color:#5cd412;";
        break;
    case 4:
       $this->NM_field_style["probabilidad"] = "background-color:#5cd412;";
        break;
    case 6:
        $this->NM_field_style["probabilidad"] = "background-color:#f0f018;";
        break;
	 case 8:
       $this->NM_field_style["probabilidad"] = "background-color:#f0f018;";
        break;
	case 10:
       $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
    case 12:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
    case 18:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
	 case 20:
         $this->NM_field_style["probabilidad"] = "background-color:#ff9933;";
        break;
	case 24:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
    case 30:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
	 case 40:
        $this->NM_field_style["probabilidad"] = "background-color:#d60e30;";
        break;
}
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function enlaces_head(){
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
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
	
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'on';
         
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['grid_identifica_analiza_peligro']['contr_erro'] = 'off';
}
}

?>
