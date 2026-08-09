<?php

class pdfreport_evaluacion_rtf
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
      $this->Arquivo   .= "_pdfreport_evaluacion";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "pdfreport_evaluacion.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['id_t'])) ? $this->New_label['id_t'] : "Id T"; 
          if ($Cada_col == "id_t" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_curso'])) ? $this->New_label['id_curso'] : "Id Curso"; 
          if ($Cada_col == "id_curso" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pregunta_no'])) ? $this->New_label['pregunta_no'] : "Pregunta No"; 
          if ($Cada_col == "pregunta_no" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['texto'])) ? $this->New_label['texto'] : "Texto"; 
          if ($Cada_col == "texto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['opcion_1'])) ? $this->New_label['opcion_1'] : "Opcion 1"; 
          if ($Cada_col == "opcion_1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['opcion_2'])) ? $this->New_label['opcion_2'] : "Opcion 2"; 
          if ($Cada_col == "opcion_2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['opcion_3'])) ? $this->New_label['opcion_3'] : "Opcion 3"; 
          if ($Cada_col == "opcion_3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['opcion_4'])) ? $this->New_label['opcion_4'] : "Opcion 4"; 
          if ($Cada_col == "opcion_4" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['respuesta'])) ? $this->New_label['respuesta'] : "Respuesta"; 
          if ($Cada_col == "respuesta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipopregunta'])) ? $this->New_label['tipopregunta'] : "Tipopregunta"; 
          if ($Cada_col == "tipopregunta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['autor'])) ? $this->New_label['autor'] : "Autor"; 
          if ($Cada_col == "autor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['evalnum'])) ? $this->New_label['evalnum'] : "Evalnum"; 
          if ($Cada_col == "evalnum" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->evalnum = $Busca_temp['evalnum']; 
          $tmp_pos = strpos($this->evalnum, "##@@");
          if ($tmp_pos !== false && !is_array($this->evalnum))
          {
              $this->evalnum = substr($this->evalnum, 0, $tmp_pos);
          }
          $this->evalnum_2 = $Busca_temp['evalnum_input_2']; 
          $this->id_t = $Busca_temp['id_t']; 
          $tmp_pos = strpos($this->id_t, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_t))
          {
              $this->id_t = substr($this->id_t, 0, $tmp_pos);
          }
          $this->id_t_2 = $Busca_temp['id_t_input_2']; 
          $this->id_curso = $Busca_temp['id_curso']; 
          $tmp_pos = strpos($this->id_curso, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_curso))
          {
              $this->id_curso = substr($this->id_curso, 0, $tmp_pos);
          }
          $this->id_curso_2 = $Busca_temp['id_curso_input_2']; 
          $this->pregunta_no = $Busca_temp['pregunta_no']; 
          $tmp_pos = strpos($this->pregunta_no, "##@@");
          if ($tmp_pos !== false && !is_array($this->pregunta_no))
          {
              $this->pregunta_no = substr($this->pregunta_no, 0, $tmp_pos);
          }
          $this->pregunta_no_2 = $Busca_temp['pregunta_no_input_2']; 
          $this->texto = $Busca_temp['texto']; 
          $tmp_pos = strpos($this->texto, "##@@");
          if ($tmp_pos !== false && !is_array($this->texto))
          {
              $this->texto = substr($this->texto, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT id_t, id_curso, pregunta_no, texto, opcion_1, opcion_2, opcion_3, opcion_4, respuesta, tipopregunta, autor, evalnum from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['order_grid'];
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
         $this->id_t = $rs->fields[0] ;  
         $this->id_t = (string)$this->id_t;
         $this->id_curso = $rs->fields[1] ;  
         $this->id_curso = (string)$this->id_curso;
         $this->pregunta_no = $rs->fields[2] ;  
         $this->pregunta_no = (string)$this->pregunta_no;
         $this->texto = $rs->fields[3] ;  
         $this->opcion_1 = $rs->fields[4] ;  
         $this->opcion_2 = $rs->fields[5] ;  
         $this->opcion_3 = $rs->fields[6] ;  
         $this->opcion_4 = $rs->fields[7] ;  
         $this->respuesta = $rs->fields[8] ;  
         $this->tipopregunta = $rs->fields[9] ;  
         $this->tipopregunta = (string)$this->tipopregunta;
         $this->autor = $rs->fields[10] ;  
         $this->evalnum = $rs->fields[11] ;  
         $this->evalnum = (string)$this->evalnum;
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['field_order'] as $Cada_col)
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
   //----- id_t
   function NM_export_id_t()
   {
         nmgp_Form_Num_Val($this->id_t, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_t))
         {
             $this->id_t = sc_convert_encoding($this->id_t, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_t = str_replace('<', '&lt;', $this->id_t);
         $this->id_t = str_replace('>', '&gt;', $this->id_t);
         $this->Texto_tag .= "<td>" . $this->id_t . "</td>\r\n";
   }
   //----- id_curso
   function NM_export_id_curso()
   {
         nmgp_Form_Num_Val($this->id_curso, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_curso))
         {
             $this->id_curso = sc_convert_encoding($this->id_curso, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_curso = str_replace('<', '&lt;', $this->id_curso);
         $this->id_curso = str_replace('>', '&gt;', $this->id_curso);
         $this->Texto_tag .= "<td>" . $this->id_curso . "</td>\r\n";
   }
   //----- pregunta_no
   function NM_export_pregunta_no()
   {
         nmgp_Form_Num_Val($this->pregunta_no, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->pregunta_no))
         {
             $this->pregunta_no = sc_convert_encoding($this->pregunta_no, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->pregunta_no = str_replace('<', '&lt;', $this->pregunta_no);
         $this->pregunta_no = str_replace('>', '&gt;', $this->pregunta_no);
         $this->Texto_tag .= "<td>" . $this->pregunta_no . "</td>\r\n";
   }
   //----- texto
   function NM_export_texto()
   {
         $this->texto = html_entity_decode($this->texto, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->texto = strip_tags($this->texto);
         if (!NM_is_utf8($this->texto))
         {
             $this->texto = sc_convert_encoding($this->texto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->texto = str_replace('<', '&lt;', $this->texto);
         $this->texto = str_replace('>', '&gt;', $this->texto);
         $this->Texto_tag .= "<td>" . $this->texto . "</td>\r\n";
   }
   //----- opcion_1
   function NM_export_opcion_1()
   {
         $this->opcion_1 = html_entity_decode($this->opcion_1, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->opcion_1 = strip_tags($this->opcion_1);
         if (!NM_is_utf8($this->opcion_1))
         {
             $this->opcion_1 = sc_convert_encoding($this->opcion_1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->opcion_1 = str_replace('<', '&lt;', $this->opcion_1);
         $this->opcion_1 = str_replace('>', '&gt;', $this->opcion_1);
         $this->Texto_tag .= "<td>" . $this->opcion_1 . "</td>\r\n";
   }
   //----- opcion_2
   function NM_export_opcion_2()
   {
         $this->opcion_2 = html_entity_decode($this->opcion_2, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->opcion_2 = strip_tags($this->opcion_2);
         if (!NM_is_utf8($this->opcion_2))
         {
             $this->opcion_2 = sc_convert_encoding($this->opcion_2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->opcion_2 = str_replace('<', '&lt;', $this->opcion_2);
         $this->opcion_2 = str_replace('>', '&gt;', $this->opcion_2);
         $this->Texto_tag .= "<td>" . $this->opcion_2 . "</td>\r\n";
   }
   //----- opcion_3
   function NM_export_opcion_3()
   {
         $this->opcion_3 = html_entity_decode($this->opcion_3, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->opcion_3 = strip_tags($this->opcion_3);
         if (!NM_is_utf8($this->opcion_3))
         {
             $this->opcion_3 = sc_convert_encoding($this->opcion_3, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->opcion_3 = str_replace('<', '&lt;', $this->opcion_3);
         $this->opcion_3 = str_replace('>', '&gt;', $this->opcion_3);
         $this->Texto_tag .= "<td>" . $this->opcion_3 . "</td>\r\n";
   }
   //----- opcion_4
   function NM_export_opcion_4()
   {
         $this->opcion_4 = html_entity_decode($this->opcion_4, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->opcion_4 = strip_tags($this->opcion_4);
         if (!NM_is_utf8($this->opcion_4))
         {
             $this->opcion_4 = sc_convert_encoding($this->opcion_4, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->opcion_4 = str_replace('<', '&lt;', $this->opcion_4);
         $this->opcion_4 = str_replace('>', '&gt;', $this->opcion_4);
         $this->Texto_tag .= "<td>" . $this->opcion_4 . "</td>\r\n";
   }
   //----- respuesta
   function NM_export_respuesta()
   {
         $this->respuesta = html_entity_decode($this->respuesta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->respuesta = strip_tags($this->respuesta);
         if (!NM_is_utf8($this->respuesta))
         {
             $this->respuesta = sc_convert_encoding($this->respuesta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->respuesta = str_replace('<', '&lt;', $this->respuesta);
         $this->respuesta = str_replace('>', '&gt;', $this->respuesta);
         $this->Texto_tag .= "<td>" . $this->respuesta . "</td>\r\n";
   }
   //----- tipopregunta
   function NM_export_tipopregunta()
   {
         nmgp_Form_Num_Val($this->tipopregunta, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->tipopregunta))
         {
             $this->tipopregunta = sc_convert_encoding($this->tipopregunta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->tipopregunta = str_replace('<', '&lt;', $this->tipopregunta);
         $this->tipopregunta = str_replace('>', '&gt;', $this->tipopregunta);
         $this->Texto_tag .= "<td>" . $this->tipopregunta . "</td>\r\n";
   }
   //----- autor
   function NM_export_autor()
   {
         $this->autor = html_entity_decode($this->autor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->autor = strip_tags($this->autor);
         if (!NM_is_utf8($this->autor))
         {
             $this->autor = sc_convert_encoding($this->autor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->autor = str_replace('<', '&lt;', $this->autor);
         $this->autor = str_replace('>', '&gt;', $this->autor);
         $this->Texto_tag .= "<td>" . $this->autor . "</td>\r\n";
   }
   //----- evalnum
   function NM_export_evalnum()
   {
         nmgp_Form_Num_Val($this->evalnum, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->evalnum))
         {
             $this->evalnum = sc_convert_encoding($this->evalnum, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->evalnum = str_replace('<', '&lt;', $this->evalnum);
         $this->evalnum = str_replace('>', '&gt;', $this->evalnum);
         $this->Texto_tag .= "<td>" . $this->evalnum . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['pdfreport_evaluacion'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_chart_titl'] ?> - evaluacion :: RTF</TITLE>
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
<form name="Fdown" method="get" action="pdfreport_evaluacion_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="pdfreport_evaluacion"> 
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
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'on';
     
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
	
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'off';
}
function formatear_html(){
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'on';
     
		?>
			<script>
				
					alert("empiezo");
					data = document.querySelector("#contenido").val();
					var replacedData = data.replace("\r \n", "<br>");
					console.log(replacedData);
				
     		</script>
		<?php
	
$_SESSION['scriptcase']['pdfreport_evaluacion']['contr_erro'] = 'off';
}
}

?>
