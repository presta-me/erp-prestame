<?php

class indica_ventas_rtf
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
      $this->Arquivo   .= "_indica_ventas";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "indica_ventas.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['indica_ventas']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['sede'])) ? $this->New_label['sede'] : "Sede"; 
          if ($Cada_col == "sede" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ene'])) ? $this->New_label['ene'] : "Meta"; 
          if ($Cada_col == "ene" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_ene'])) ? $this->New_label['neto_ene'] : "Neto"; 
          if ($Cada_col == "neto_ene" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_ene'])) ? $this->New_label['porc_ene'] : "%"; 
          if ($Cada_col == "porc_ene" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['feb'])) ? $this->New_label['feb'] : "Meta"; 
          if ($Cada_col == "feb" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_feb'])) ? $this->New_label['neto_feb'] : "Neto"; 
          if ($Cada_col == "neto_feb" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_feb'])) ? $this->New_label['porc_feb'] : "%"; 
          if ($Cada_col == "porc_feb" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['mar'])) ? $this->New_label['mar'] : "Meta"; 
          if ($Cada_col == "mar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_mar'])) ? $this->New_label['neto_mar'] : "Neto"; 
          if ($Cada_col == "neto_mar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_mar'])) ? $this->New_label['porc_mar'] : "%"; 
          if ($Cada_col == "porc_mar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['abr'])) ? $this->New_label['abr'] : "Meta"; 
          if ($Cada_col == "abr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_abr'])) ? $this->New_label['neto_abr'] : "Neto"; 
          if ($Cada_col == "neto_abr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_abr'])) ? $this->New_label['porc_abr'] : "%"; 
          if ($Cada_col == "porc_abr" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['may'])) ? $this->New_label['may'] : "Meta"; 
          if ($Cada_col == "may" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_may'])) ? $this->New_label['neto_may'] : "Neto"; 
          if ($Cada_col == "neto_may" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_may'])) ? $this->New_label['porc_may'] : "%"; 
          if ($Cada_col == "porc_may" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['jun'])) ? $this->New_label['jun'] : "Meta"; 
          if ($Cada_col == "jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_jun'])) ? $this->New_label['neto_jun'] : "Neto"; 
          if ($Cada_col == "neto_jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_jun'])) ? $this->New_label['porc_jun'] : "%"; 
          if ($Cada_col == "porc_jun" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['jul'])) ? $this->New_label['jul'] : "Meta"; 
          if ($Cada_col == "jul" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_jul'])) ? $this->New_label['neto_jul'] : "Neto"; 
          if ($Cada_col == "neto_jul" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_jul'])) ? $this->New_label['porc_jul'] : "%"; 
          if ($Cada_col == "porc_jul" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ago'])) ? $this->New_label['ago'] : "Meta"; 
          if ($Cada_col == "ago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_ago'])) ? $this->New_label['neto_ago'] : "Neto"; 
          if ($Cada_col == "neto_ago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_ago'])) ? $this->New_label['porc_ago'] : "%"; 
          if ($Cada_col == "porc_ago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sep'])) ? $this->New_label['sep'] : "Meta"; 
          if ($Cada_col == "sep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_sep'])) ? $this->New_label['neto_sep'] : "Neto"; 
          if ($Cada_col == "neto_sep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_sep'])) ? $this->New_label['porc_sep'] : "%"; 
          if ($Cada_col == "porc_sep" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['oct'])) ? $this->New_label['oct'] : "Meta"; 
          if ($Cada_col == "oct" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_oct'])) ? $this->New_label['neto_oct'] : "Neto"; 
          if ($Cada_col == "neto_oct" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_oct'])) ? $this->New_label['porc_oct'] : "%"; 
          if ($Cada_col == "porc_oct" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nov'])) ? $this->New_label['nov'] : "Meta"; 
          if ($Cada_col == "nov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_nov'])) ? $this->New_label['neto_nov'] : "Neto"; 
          if ($Cada_col == "neto_nov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_nov'])) ? $this->New_label['porc_nov'] : "%"; 
          if ($Cada_col == "porc_nov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dic'])) ? $this->New_label['dic'] : "Meta"; 
          if ($Cada_col == "dic" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['neto_dic'])) ? $this->New_label['neto_dic'] : "Neto"; 
          if ($Cada_col == "neto_dic" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['porc_dic'])) ? $this->New_label['porc_dic'] : "%"; 
          if ($Cada_col == "porc_dic" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_meta'])) ? $this->New_label['valor_meta'] : "Meta"; 
          if ($Cada_col == "valor_meta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['acumulado_ventas'])) ? $this->New_label['acumulado_ventas'] : "Acumulado"; 
          if ($Cada_col == "acumulado_ventas" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['meta_cumplida'])) ? $this->New_label['meta_cumplida'] : "% "; 
          if ($Cada_col == "meta_cumplida" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->sede = $Busca_temp['sede']; 
          $tmp_pos = strpos($this->sede, "##@@");
          if ($tmp_pos !== false && !is_array($this->sede))
          {
              $this->sede = substr($this->sede, 0, $tmp_pos);
          }
          $this->periodo = $Busca_temp['periodo']; 
          $tmp_pos = strpos($this->periodo, "##@@");
          if ($tmp_pos !== false && !is_array($this->periodo))
          {
              $this->periodo = substr($this->periodo, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT sede, ene, neto_ene, feb, neto_feb, mar, neto_mar, abr, neto_abr, may, neto_may, jun, neto_jun, jul, neto_jul, ago, neto_ago, sep, neto_sep, oct, neto_oct, nov, neto_nov, dic, neto_dic, valor_meta from (SELECT      p.sede,     d.ene,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='1' and f.centro_costo=p.sede) as neto_ene,  d.feb,        (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='2' and f.centro_costo=p.sede)as neto_feb,   d.mar,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='3' and f.centro_costo=p.sede) as neto_mar,  d.abr,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='4' and f.centro_costo=p.sede) as neto_abr,  d.may,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='5' and f.centro_costo=p.sede) as neto_may,  d.jun,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jun,  d.jul,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='6' and f.centro_costo=p.sede) as neto_jul, d.ago,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='7' and f.centro_costo=p.sede) as neto_ago,  d.sep,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='9' and f.centro_costo=p.sede) as neto_sep, d.oct,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='10' and f.centro_costo=p.sede) as neto_oct, d.nov,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='11' and f.centro_costo=p.sede) as neto_nov, d.dic,             (SELECT      COALESCE(sum((f.neto_ventas)-(f.neto_devoluciones)),0) FROM consolidado_indicadores f WHERE 1 and year(f.fecha)=p.periodo and month(f.fecha)='12' and f.centro_costo=p.sede) as neto_dic,         p.periodo, p.valor_meta      FROM indicadores_ventas p, indicador_vta_detalle d   WHERE 1 and p.id=d.idmaestro) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['order_grid'];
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
         $this->sede = $rs->fields[0] ;  
         $this->ene = $rs->fields[1] ;  
         $this->neto_ene = $rs->fields[2] ;  
         $this->feb = $rs->fields[3] ;  
         $this->neto_feb = $rs->fields[4] ;  
         $this->mar = $rs->fields[5] ;  
         $this->neto_mar = $rs->fields[6] ;  
         $this->abr = $rs->fields[7] ;  
         $this->neto_abr = $rs->fields[8] ;  
         $this->may = $rs->fields[9] ;  
         $this->neto_may = $rs->fields[10] ;  
         $this->jun = $rs->fields[11] ;  
         $this->neto_jun = $rs->fields[12] ;  
         $this->jul = $rs->fields[13] ;  
         $this->neto_jul = $rs->fields[14] ;  
         $this->ago = $rs->fields[15] ;  
         $this->neto_ago = $rs->fields[16] ;  
         $this->sep = $rs->fields[17] ;  
         $this->neto_sep = $rs->fields[18] ;  
         $this->oct = $rs->fields[19] ;  
         $this->neto_oct = $rs->fields[20] ;  
         $this->nov = $rs->fields[21] ;  
         $this->neto_nov = $rs->fields[22] ;  
         $this->dic = $rs->fields[23] ;  
         $this->neto_dic = $rs->fields[24] ;  
         $this->valor_meta = $rs->fields[25] ;  
         //----- lookup - sede
         $this->look_sede = $this->sede; 
         $this->Lookup->lookup_sede($this->look_sede, $this->sede) ; 
         $this->look_sede = ($this->look_sede == "&nbsp;") ? "" : $this->look_sede; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['indica_ventas']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['indica_ventas']['contr_erro']='off';
$sum=$this->neto_ene +$this->neto_feb +$this->neto_mar +$this->neto_abr +$this->neto_may +$this->neto_jun +$this->neto_jul +$this->neto_ago +$this->neto_sep +$this->neto_oct +$this->neto_nov +$this->neto_dic ;

$this->acumulado_ventas =$sum;

$this->porc_ene =($this->neto_ene *100)/$this->ene ;
$this->porc_feb =($this->neto_feb *100)/$this->feb ;
$this->porc_mar =($this->neto_mar *100)/$this->mar ;
$this->porc_abr =($this->neto_abr *100)/$this->abr ;
$this->porc_may =($this->neto_may *100)/$this->may ;
$this->porc_jun =($this->neto_jun *100)/$this->jun ;
$this->porc_jul =($this->neto_jul *100)/$this->jul ;
$this->porc_ago =($this->neto_ago *100)/$this->ago ;
$this->porc_sep =($this->neto_sep *100)/$this->sep ;
$this->porc_oct =($this->neto_oct *100)/$this->oct ;
$this->porc_nov =($this->neto_nov *100)/$this->nov ;
$this->porc_dic =($this->neto_dic *100)/$this->dic ;

$this->meta_cumplida =($sum*100)/$this->valor_meta ;

if ($this->neto_ene <$this->ene ){
	
$this->NM_field_style["neto_ene"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ene"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ene"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ene"] = "background-color:#81f7be;";

}

if ($this->neto_feb <$this->feb ){
	
$this->NM_field_style["neto_feb"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_feb"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_feb"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_feb"] = "background-color:#81f7be;";

}

if ($this->neto_mar <$this->mar ){
	
$this->NM_field_style["neto_mar"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_mar"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_mar"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_mar"] = "background-color:#81f7be;";

}

if ($this->neto_abr <$this->abr ){
	
$this->NM_field_style["neto_abr"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_abr"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_abr"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_abr"] = "background-color:#81f7be;";

}

if ($this->neto_may <$this->may ){
	
$this->NM_field_style["neto_may"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_may"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_may"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_may"] = "background-color:#81f7be;";

}

if ($this->neto_jun <$this->jun ){
	
$this->NM_field_style["neto_jun"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jun"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jun"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jun"] = "background-color:#81f7be;";

}

if ($this->neto_jul <$this->jul ){
	
$this->NM_field_style["neto_jul"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_jul"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_jul"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_jul"] = "background-color:#81f7be;";

}

if ($this->neto_ago <$this->ago ){
	
$this->NM_field_style["neto_ago"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_ago"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_ago"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_ago"] = "background-color:#81f7be;";

}

if ($this->neto_sep <$this->sep ){
	
$this->NM_field_style["neto_sep"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_sep"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_sep"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_sep"] = "background-color:#81f7be;";

}

if ($this->neto_oct <$this->oct ){
	
$this->NM_field_style["neto_oct"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_oct"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_oct"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_oct"] = "background-color:#81f7be;";
	

}
if ($this->neto_nov <$this->nov ){
	
$this->NM_field_style["neto_nov"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_nov"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_nov"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_nov"] = "background-color:#81f7be;";

}

if ($this->neto_dic <$this->dic ){
	
$this->NM_field_style["neto_dic"] = "background-color:#f5a9a9;";
	$this->NM_field_style["porc_dic"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["neto_dic"] = "background-color:#81f7be;";
	$this->NM_field_style["porc_dic"] = "background-color:#81f7be;";

}

if ($this->acumulado_ventas <$this->valor_meta ){
	
$this->NM_field_style["acumulado_ventas"] = "background-color:#f5a9a9;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#f5a9a9;";
}else{
$this->NM_field_style["acumulado_ventas"] = "background-color:#81f7be;";
	$this->NM_field_style["meta_cumplida"] = "background-color:#81f7be;";

}
$_SESSION['scriptcase']['indica_ventas']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['field_order'] as $Cada_col)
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
   //----- sede
   function NM_export_sede()
   {
         nmgp_Form_Num_Val($this->look_sede, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_sede))
         {
             $this->look_sede = sc_convert_encoding($this->look_sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_sede = str_replace('<', '&lt;', $this->look_sede);
         $this->look_sede = str_replace('>', '&gt;', $this->look_sede);
         $this->Texto_tag .= "<td>" . $this->look_sede . "</td>\r\n";
   }
   //----- ene
   function NM_export_ene()
   {
         nmgp_Form_Num_Val($this->ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->ene))
         {
             $this->ene = sc_convert_encoding($this->ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ene = str_replace('<', '&lt;', $this->ene);
         $this->ene = str_replace('>', '&gt;', $this->ene);
         $this->Texto_tag .= "<td>" . $this->ene . "</td>\r\n";
   }
   //----- neto_ene
   function NM_export_neto_ene()
   {
         nmgp_Form_Num_Val($this->neto_ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_ene))
         {
             $this->neto_ene = sc_convert_encoding($this->neto_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_ene = str_replace('<', '&lt;', $this->neto_ene);
         $this->neto_ene = str_replace('>', '&gt;', $this->neto_ene);
         $this->Texto_tag .= "<td>" . $this->neto_ene . "</td>\r\n";
   }
   //----- porc_ene
   function NM_export_porc_ene()
   {
         nmgp_Form_Num_Val($this->porc_ene, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_ene))
         {
             $this->porc_ene = sc_convert_encoding($this->porc_ene, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_ene = str_replace('<', '&lt;', $this->porc_ene);
         $this->porc_ene = str_replace('>', '&gt;', $this->porc_ene);
         $this->Texto_tag .= "<td>" . $this->porc_ene . "</td>\r\n";
   }
   //----- feb
   function NM_export_feb()
   {
         nmgp_Form_Num_Val($this->feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->feb))
         {
             $this->feb = sc_convert_encoding($this->feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->feb = str_replace('<', '&lt;', $this->feb);
         $this->feb = str_replace('>', '&gt;', $this->feb);
         $this->Texto_tag .= "<td>" . $this->feb . "</td>\r\n";
   }
   //----- neto_feb
   function NM_export_neto_feb()
   {
         nmgp_Form_Num_Val($this->neto_feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_feb))
         {
             $this->neto_feb = sc_convert_encoding($this->neto_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_feb = str_replace('<', '&lt;', $this->neto_feb);
         $this->neto_feb = str_replace('>', '&gt;', $this->neto_feb);
         $this->Texto_tag .= "<td>" . $this->neto_feb . "</td>\r\n";
   }
   //----- porc_feb
   function NM_export_porc_feb()
   {
         nmgp_Form_Num_Val($this->porc_feb, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_feb))
         {
             $this->porc_feb = sc_convert_encoding($this->porc_feb, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_feb = str_replace('<', '&lt;', $this->porc_feb);
         $this->porc_feb = str_replace('>', '&gt;', $this->porc_feb);
         $this->Texto_tag .= "<td>" . $this->porc_feb . "</td>\r\n";
   }
   //----- mar
   function NM_export_mar()
   {
         nmgp_Form_Num_Val($this->mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->mar))
         {
             $this->mar = sc_convert_encoding($this->mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->mar = str_replace('<', '&lt;', $this->mar);
         $this->mar = str_replace('>', '&gt;', $this->mar);
         $this->Texto_tag .= "<td>" . $this->mar . "</td>\r\n";
   }
   //----- neto_mar
   function NM_export_neto_mar()
   {
         nmgp_Form_Num_Val($this->neto_mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_mar))
         {
             $this->neto_mar = sc_convert_encoding($this->neto_mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_mar = str_replace('<', '&lt;', $this->neto_mar);
         $this->neto_mar = str_replace('>', '&gt;', $this->neto_mar);
         $this->Texto_tag .= "<td>" . $this->neto_mar . "</td>\r\n";
   }
   //----- porc_mar
   function NM_export_porc_mar()
   {
         nmgp_Form_Num_Val($this->porc_mar, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_mar))
         {
             $this->porc_mar = sc_convert_encoding($this->porc_mar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_mar = str_replace('<', '&lt;', $this->porc_mar);
         $this->porc_mar = str_replace('>', '&gt;', $this->porc_mar);
         $this->Texto_tag .= "<td>" . $this->porc_mar . "</td>\r\n";
   }
   //----- abr
   function NM_export_abr()
   {
         nmgp_Form_Num_Val($this->abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->abr))
         {
             $this->abr = sc_convert_encoding($this->abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->abr = str_replace('<', '&lt;', $this->abr);
         $this->abr = str_replace('>', '&gt;', $this->abr);
         $this->Texto_tag .= "<td>" . $this->abr . "</td>\r\n";
   }
   //----- neto_abr
   function NM_export_neto_abr()
   {
         nmgp_Form_Num_Val($this->neto_abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_abr))
         {
             $this->neto_abr = sc_convert_encoding($this->neto_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_abr = str_replace('<', '&lt;', $this->neto_abr);
         $this->neto_abr = str_replace('>', '&gt;', $this->neto_abr);
         $this->Texto_tag .= "<td>" . $this->neto_abr . "</td>\r\n";
   }
   //----- porc_abr
   function NM_export_porc_abr()
   {
         nmgp_Form_Num_Val($this->porc_abr, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_abr))
         {
             $this->porc_abr = sc_convert_encoding($this->porc_abr, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_abr = str_replace('<', '&lt;', $this->porc_abr);
         $this->porc_abr = str_replace('>', '&gt;', $this->porc_abr);
         $this->Texto_tag .= "<td>" . $this->porc_abr . "</td>\r\n";
   }
   //----- may
   function NM_export_may()
   {
         nmgp_Form_Num_Val($this->may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->may))
         {
             $this->may = sc_convert_encoding($this->may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->may = str_replace('<', '&lt;', $this->may);
         $this->may = str_replace('>', '&gt;', $this->may);
         $this->Texto_tag .= "<td>" . $this->may . "</td>\r\n";
   }
   //----- neto_may
   function NM_export_neto_may()
   {
         nmgp_Form_Num_Val($this->neto_may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_may))
         {
             $this->neto_may = sc_convert_encoding($this->neto_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_may = str_replace('<', '&lt;', $this->neto_may);
         $this->neto_may = str_replace('>', '&gt;', $this->neto_may);
         $this->Texto_tag .= "<td>" . $this->neto_may . "</td>\r\n";
   }
   //----- porc_may
   function NM_export_porc_may()
   {
         nmgp_Form_Num_Val($this->porc_may, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_may))
         {
             $this->porc_may = sc_convert_encoding($this->porc_may, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_may = str_replace('<', '&lt;', $this->porc_may);
         $this->porc_may = str_replace('>', '&gt;', $this->porc_may);
         $this->Texto_tag .= "<td>" . $this->porc_may . "</td>\r\n";
   }
   //----- jun
   function NM_export_jun()
   {
         nmgp_Form_Num_Val($this->jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->jun))
         {
             $this->jun = sc_convert_encoding($this->jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->jun = str_replace('<', '&lt;', $this->jun);
         $this->jun = str_replace('>', '&gt;', $this->jun);
         $this->Texto_tag .= "<td>" . $this->jun . "</td>\r\n";
   }
   //----- neto_jun
   function NM_export_neto_jun()
   {
         nmgp_Form_Num_Val($this->neto_jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_jun))
         {
             $this->neto_jun = sc_convert_encoding($this->neto_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_jun = str_replace('<', '&lt;', $this->neto_jun);
         $this->neto_jun = str_replace('>', '&gt;', $this->neto_jun);
         $this->Texto_tag .= "<td>" . $this->neto_jun . "</td>\r\n";
   }
   //----- porc_jun
   function NM_export_porc_jun()
   {
         nmgp_Form_Num_Val($this->porc_jun, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_jun))
         {
             $this->porc_jun = sc_convert_encoding($this->porc_jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_jun = str_replace('<', '&lt;', $this->porc_jun);
         $this->porc_jun = str_replace('>', '&gt;', $this->porc_jun);
         $this->Texto_tag .= "<td>" . $this->porc_jun . "</td>\r\n";
   }
   //----- jul
   function NM_export_jul()
   {
         nmgp_Form_Num_Val($this->jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->jul))
         {
             $this->jul = sc_convert_encoding($this->jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->jul = str_replace('<', '&lt;', $this->jul);
         $this->jul = str_replace('>', '&gt;', $this->jul);
         $this->Texto_tag .= "<td>" . $this->jul . "</td>\r\n";
   }
   //----- neto_jul
   function NM_export_neto_jul()
   {
         nmgp_Form_Num_Val($this->neto_jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_jul))
         {
             $this->neto_jul = sc_convert_encoding($this->neto_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_jul = str_replace('<', '&lt;', $this->neto_jul);
         $this->neto_jul = str_replace('>', '&gt;', $this->neto_jul);
         $this->Texto_tag .= "<td>" . $this->neto_jul . "</td>\r\n";
   }
   //----- porc_jul
   function NM_export_porc_jul()
   {
         nmgp_Form_Num_Val($this->porc_jul, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_jul))
         {
             $this->porc_jul = sc_convert_encoding($this->porc_jul, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_jul = str_replace('<', '&lt;', $this->porc_jul);
         $this->porc_jul = str_replace('>', '&gt;', $this->porc_jul);
         $this->Texto_tag .= "<td>" . $this->porc_jul . "</td>\r\n";
   }
   //----- ago
   function NM_export_ago()
   {
         nmgp_Form_Num_Val($this->ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->ago))
         {
             $this->ago = sc_convert_encoding($this->ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ago = str_replace('<', '&lt;', $this->ago);
         $this->ago = str_replace('>', '&gt;', $this->ago);
         $this->Texto_tag .= "<td>" . $this->ago . "</td>\r\n";
   }
   //----- neto_ago
   function NM_export_neto_ago()
   {
         nmgp_Form_Num_Val($this->neto_ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_ago))
         {
             $this->neto_ago = sc_convert_encoding($this->neto_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_ago = str_replace('<', '&lt;', $this->neto_ago);
         $this->neto_ago = str_replace('>', '&gt;', $this->neto_ago);
         $this->Texto_tag .= "<td>" . $this->neto_ago . "</td>\r\n";
   }
   //----- porc_ago
   function NM_export_porc_ago()
   {
         nmgp_Form_Num_Val($this->porc_ago, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_ago))
         {
             $this->porc_ago = sc_convert_encoding($this->porc_ago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_ago = str_replace('<', '&lt;', $this->porc_ago);
         $this->porc_ago = str_replace('>', '&gt;', $this->porc_ago);
         $this->Texto_tag .= "<td>" . $this->porc_ago . "</td>\r\n";
   }
   //----- sep
   function NM_export_sep()
   {
         nmgp_Form_Num_Val($this->sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->sep))
         {
             $this->sep = sc_convert_encoding($this->sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->sep = str_replace('<', '&lt;', $this->sep);
         $this->sep = str_replace('>', '&gt;', $this->sep);
         $this->Texto_tag .= "<td>" . $this->sep . "</td>\r\n";
   }
   //----- neto_sep
   function NM_export_neto_sep()
   {
         nmgp_Form_Num_Val($this->neto_sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_sep))
         {
             $this->neto_sep = sc_convert_encoding($this->neto_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_sep = str_replace('<', '&lt;', $this->neto_sep);
         $this->neto_sep = str_replace('>', '&gt;', $this->neto_sep);
         $this->Texto_tag .= "<td>" . $this->neto_sep . "</td>\r\n";
   }
   //----- porc_sep
   function NM_export_porc_sep()
   {
         nmgp_Form_Num_Val($this->porc_sep, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_sep))
         {
             $this->porc_sep = sc_convert_encoding($this->porc_sep, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_sep = str_replace('<', '&lt;', $this->porc_sep);
         $this->porc_sep = str_replace('>', '&gt;', $this->porc_sep);
         $this->Texto_tag .= "<td>" . $this->porc_sep . "</td>\r\n";
   }
   //----- oct
   function NM_export_oct()
   {
         nmgp_Form_Num_Val($this->oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->oct))
         {
             $this->oct = sc_convert_encoding($this->oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->oct = str_replace('<', '&lt;', $this->oct);
         $this->oct = str_replace('>', '&gt;', $this->oct);
         $this->Texto_tag .= "<td>" . $this->oct . "</td>\r\n";
   }
   //----- neto_oct
   function NM_export_neto_oct()
   {
         nmgp_Form_Num_Val($this->neto_oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_oct))
         {
             $this->neto_oct = sc_convert_encoding($this->neto_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_oct = str_replace('<', '&lt;', $this->neto_oct);
         $this->neto_oct = str_replace('>', '&gt;', $this->neto_oct);
         $this->Texto_tag .= "<td>" . $this->neto_oct . "</td>\r\n";
   }
   //----- porc_oct
   function NM_export_porc_oct()
   {
         nmgp_Form_Num_Val($this->porc_oct, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_oct))
         {
             $this->porc_oct = sc_convert_encoding($this->porc_oct, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_oct = str_replace('<', '&lt;', $this->porc_oct);
         $this->porc_oct = str_replace('>', '&gt;', $this->porc_oct);
         $this->Texto_tag .= "<td>" . $this->porc_oct . "</td>\r\n";
   }
   //----- nov
   function NM_export_nov()
   {
         nmgp_Form_Num_Val($this->nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->nov))
         {
             $this->nov = sc_convert_encoding($this->nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nov = str_replace('<', '&lt;', $this->nov);
         $this->nov = str_replace('>', '&gt;', $this->nov);
         $this->Texto_tag .= "<td>" . $this->nov . "</td>\r\n";
   }
   //----- neto_nov
   function NM_export_neto_nov()
   {
         nmgp_Form_Num_Val($this->neto_nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_nov))
         {
             $this->neto_nov = sc_convert_encoding($this->neto_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_nov = str_replace('<', '&lt;', $this->neto_nov);
         $this->neto_nov = str_replace('>', '&gt;', $this->neto_nov);
         $this->Texto_tag .= "<td>" . $this->neto_nov . "</td>\r\n";
   }
   //----- porc_nov
   function NM_export_porc_nov()
   {
         nmgp_Form_Num_Val($this->porc_nov, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_nov))
         {
             $this->porc_nov = sc_convert_encoding($this->porc_nov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_nov = str_replace('<', '&lt;', $this->porc_nov);
         $this->porc_nov = str_replace('>', '&gt;', $this->porc_nov);
         $this->Texto_tag .= "<td>" . $this->porc_nov . "</td>\r\n";
   }
   //----- dic
   function NM_export_dic()
   {
         nmgp_Form_Num_Val($this->dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->dic))
         {
             $this->dic = sc_convert_encoding($this->dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->dic = str_replace('<', '&lt;', $this->dic);
         $this->dic = str_replace('>', '&gt;', $this->dic);
         $this->Texto_tag .= "<td>" . $this->dic . "</td>\r\n";
   }
   //----- neto_dic
   function NM_export_neto_dic()
   {
         nmgp_Form_Num_Val($this->neto_dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->neto_dic))
         {
             $this->neto_dic = sc_convert_encoding($this->neto_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->neto_dic = str_replace('<', '&lt;', $this->neto_dic);
         $this->neto_dic = str_replace('>', '&gt;', $this->neto_dic);
         $this->Texto_tag .= "<td>" . $this->neto_dic . "</td>\r\n";
   }
   //----- porc_dic
   function NM_export_porc_dic()
   {
         nmgp_Form_Num_Val($this->porc_dic, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->porc_dic))
         {
             $this->porc_dic = sc_convert_encoding($this->porc_dic, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->porc_dic = str_replace('<', '&lt;', $this->porc_dic);
         $this->porc_dic = str_replace('>', '&gt;', $this->porc_dic);
         $this->Texto_tag .= "<td>" . $this->porc_dic . "</td>\r\n";
   }
   //----- valor_meta
   function NM_export_valor_meta()
   {
         nmgp_Form_Num_Val($this->valor_meta, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_meta))
         {
             $this->valor_meta = sc_convert_encoding($this->valor_meta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_meta = str_replace('<', '&lt;', $this->valor_meta);
         $this->valor_meta = str_replace('>', '&gt;', $this->valor_meta);
         $this->Texto_tag .= "<td>" . $this->valor_meta . "</td>\r\n";
   }
   //----- acumulado_ventas
   function NM_export_acumulado_ventas()
   {
         nmgp_Form_Num_Val($this->acumulado_ventas, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->acumulado_ventas))
         {
             $this->acumulado_ventas = sc_convert_encoding($this->acumulado_ventas, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->acumulado_ventas = str_replace('<', '&lt;', $this->acumulado_ventas);
         $this->acumulado_ventas = str_replace('>', '&gt;', $this->acumulado_ventas);
         $this->Texto_tag .= "<td>" . $this->acumulado_ventas . "</td>\r\n";
   }
   //----- meta_cumplida
   function NM_export_meta_cumplida()
   {
         nmgp_Form_Num_Val($this->meta_cumplida, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "N", "", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->meta_cumplida))
         {
             $this->meta_cumplida = sc_convert_encoding($this->meta_cumplida, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->meta_cumplida = str_replace('<', '&lt;', $this->meta_cumplida);
         $this->meta_cumplida = str_replace('>', '&gt;', $this->meta_cumplida);
         $this->Texto_tag .= "<td>" . $this->meta_cumplida . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['indica_ventas'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>INDICADOR DE VENTAS ACUMULADAS :: RTF</TITLE>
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
<form name="Fdown" method="get" action="indica_ventas_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="indica_ventas"> 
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
}

?>
