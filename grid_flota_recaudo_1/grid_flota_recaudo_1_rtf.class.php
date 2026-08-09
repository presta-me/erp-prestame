<?php

class grid_flota_recaudo_1_rtf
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
      $this->Arquivo   .= "_grid_flota_recaudo_1";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_flota_recaudo_1.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_flota_recaudo_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['programacion_'])) ? $this->New_label['programacion_'] : "Programacion"; 
          if ($Cada_col == "programacion_" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tarifa'])) ? $this->New_label['tarifa'] : "Tarifa Esperada"; 
          if ($Cada_col == "tarifa" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['concepto_des'])) ? $this->New_label['concepto_des'] : "Concepto Dscto."; 
          if ($Cada_col == "concepto_des" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_des'])) ? $this->New_label['valor_des'] : "Vr. Dscto."; 
          if ($Cada_col == "valor_des" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_entregar'])) ? $this->New_label['valor_entregar'] : "Vr. Entregar"; 
          if ($Cada_col == "valor_entregar" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_rec'])) ? $this->New_label['valor_rec'] : "Vr. Entregado"; 
          if ($Cada_col == "valor_rec" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_deuda'])) ? $this->New_label['valor_deuda'] : "Vr. Deuda"; 
          if ($Cada_col == "valor_deuda" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['extra_concepto'])) ? $this->New_label['extra_concepto'] : "Concepto Extra"; 
          if ($Cada_col == "extra_concepto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['extra_valor'])) ? $this->New_label['extra_valor'] : "Vr. Extra"; 
          if ($Cada_col == "extra_valor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['abono_concepto'])) ? $this->New_label['abono_concepto'] : "Concepto Abono"; 
          if ($Cada_col == "abono_concepto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['abono_deuda'])) ? $this->New_label['abono_deuda'] : "Vr. Abono Deuda"; 
          if ($Cada_col == "abono_deuda" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : ""; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['programacion'])) ? $this->New_label['programacion'] : "Programacion"; 
          if ($Cada_col == "programacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id = $Busca_temp['id']; 
          $tmp_pos = strpos($this->id, "##@@");
          if ($tmp_pos !== false && !is_array($this->id))
          {
              $this->id = substr($this->id, 0, $tmp_pos);
          }
          $this->id_2 = $Busca_temp['id_input_2']; 
          $this->programacion = $Busca_temp['programacion']; 
          $tmp_pos = strpos($this->programacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->programacion))
          {
              $this->programacion = substr($this->programacion, 0, $tmp_pos);
          }
          $this->programacion_2 = $Busca_temp['programacion_input_2']; 
          $this->tarifa = $Busca_temp['tarifa']; 
          $tmp_pos = strpos($this->tarifa, "##@@");
          if ($tmp_pos !== false && !is_array($this->tarifa))
          {
              $this->tarifa = substr($this->tarifa, 0, $tmp_pos);
          }
          $this->tarifa_2 = $Busca_temp['tarifa_input_2']; 
          $this->concepto_des = $Busca_temp['concepto_des']; 
          $tmp_pos = strpos($this->concepto_des, "##@@");
          if ($tmp_pos !== false && !is_array($this->concepto_des))
          {
              $this->concepto_des = substr($this->concepto_des, 0, $tmp_pos);
          }
          $this->concepto_des_2 = $Busca_temp['concepto_des_input_2']; 
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq_filtro'];
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'on';
if (!isset($_SESSION['idmas'])) {$_SESSION['idmas'] = "";}
if (!isset($this->sc_temp_idmas)) {$this->sc_temp_idmas = (isset($_SESSION['idmas'])) ? $_SESSION['idmas'] : "";}
 ?>
<style>
#sc_fin_top {
vertical-align: middle;
display: inline-block;
background: #7AEE63;
text-shadow: none;
}

</style>
<?php
$this->nmgp_botoes["fin"] = "off";;
 
      $nm_select = "SELECT estado FROM flota_programacion_maestro id = $this->sc_temp_idmas'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->Data = array();
      $this->data = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->Data[$y] [$x] = $rx->fields[$x];
                        $this->data[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->Data = false;
          $this->Data_erro = $this->Db->ErrorMsg();
          $this->data = false;
          $this->data_erro = $this->Db->ErrorMsg();
      } 
;
if(($this->data[0][0]) == 2){
	$this->nmgp_botoes["fin"] = "off";;

}
if (isset($this->sc_temp_idmas)) {$_SESSION['idmas'] = $this->sc_temp_idmas;}
$_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT programacion_, tarifa, concepto_des, valor_des, valor_rec, extra_concepto, extra_valor, abono_concepto, abono_deuda, usuario, id, programacion from (SELECT      id,     programacion,     (SELECT  concat((select placa from vehiculos where id_vehiculo = vehiculo),' - ',(select razon_social FROM clientes WHERE id_cliente = fl.conductor))      FROM flota_prog_detalle_diaria as fl where fl.estado = 1 and fl.id=programacion) as programacion_,     tarifa,     concepto_des,     valor_des,     valor_rec,     extra_concepto,     extra_valor,     abono_concepto,     abono_deuda,     usuario FROM      flota_recaudo where imaestro=" . $_SESSION['idmas'] . " ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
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
         $this->programacion_ = $rs->fields[0] ;  
         $this->tarifa = $rs->fields[1] ;  
         $this->tarifa =  str_replace(",", ".", $this->tarifa);
         $this->tarifa = (strpos(strtolower($this->tarifa), "e")) ? (float)$this->tarifa : $this->tarifa; 
         $this->tarifa = (string)$this->tarifa;
         $this->concepto_des = $rs->fields[2] ;  
         $this->concepto_des = (string)$this->concepto_des;
         $this->valor_des = $rs->fields[3] ;  
         $this->valor_des =  str_replace(",", ".", $this->valor_des);
         $this->valor_des = (strpos(strtolower($this->valor_des), "e")) ? (float)$this->valor_des : $this->valor_des; 
         $this->valor_des = (string)$this->valor_des;
         $this->valor_rec = $rs->fields[4] ;  
         $this->valor_rec =  str_replace(",", ".", $this->valor_rec);
         $this->valor_rec = (strpos(strtolower($this->valor_rec), "e")) ? (float)$this->valor_rec : $this->valor_rec; 
         $this->valor_rec = (string)$this->valor_rec;
         $this->extra_concepto = $rs->fields[5] ;  
         $this->extra_concepto = (string)$this->extra_concepto;
         $this->extra_valor = $rs->fields[6] ;  
         $this->extra_valor =  str_replace(",", ".", $this->extra_valor);
         $this->extra_valor = (strpos(strtolower($this->extra_valor), "e")) ? (float)$this->extra_valor : $this->extra_valor; 
         $this->extra_valor = (string)$this->extra_valor;
         $this->abono_concepto = $rs->fields[7] ;  
         $this->abono_concepto = (string)$this->abono_concepto;
         $this->abono_deuda = $rs->fields[8] ;  
         $this->abono_deuda =  str_replace(",", ".", $this->abono_deuda);
         $this->abono_deuda = (strpos(strtolower($this->abono_deuda), "e")) ? (float)$this->abono_deuda : $this->abono_deuda; 
         $this->abono_deuda = (string)$this->abono_deuda;
         $this->usuario = $rs->fields[9] ;  
         $this->id = $rs->fields[10] ;  
         $this->id = (string)$this->id;
         $this->programacion = $rs->fields[11] ;  
         $this->programacion = (string)$this->programacion;
         //----- lookup - concepto_des
         $this->look_concepto_des = $this->concepto_des; 
         $this->Lookup->lookup_concepto_des($this->look_concepto_des, $this->concepto_des) ; 
         $this->look_concepto_des = ($this->look_concepto_des == "&nbsp;") ? "" : $this->look_concepto_des; 
         //----- lookup - extra_concepto
         $this->look_extra_concepto = $this->extra_concepto; 
         $this->Lookup->lookup_extra_concepto($this->look_extra_concepto, $this->extra_concepto) ; 
         $this->look_extra_concepto = ($this->look_extra_concepto == "&nbsp;") ? "" : $this->look_extra_concepto; 
         //----- lookup - abono_concepto
         $this->look_abono_concepto = $this->abono_concepto; 
         $this->Lookup->lookup_abono_concepto($this->look_abono_concepto, $this->abono_concepto) ; 
         $this->look_abono_concepto = ($this->look_abono_concepto == "&nbsp;") ? "" : $this->look_abono_concepto; 
         //----- lookup - programacion
         $this->look_programacion = $this->programacion; 
         $this->Lookup->lookup_programacion($this->look_programacion) ; 
         $this->look_programacion = ($this->look_programacion == "&nbsp;") ? "" : $this->look_programacion; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'on';
 $this->valor_entregar =$this->tarifa -$this->valor_des ;

$this->valor_deuda =$this->valor_entregar -$this->valor_rec ;



$_SESSION['scriptcase']['grid_flota_recaudo_1']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['field_order'] as $Cada_col)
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
   //----- programacion_
   function NM_export_programacion_()
   {
         $this->programacion_ = html_entity_decode($this->programacion_, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->programacion_ = strip_tags($this->programacion_);
         if (!NM_is_utf8($this->programacion_))
         {
             $this->programacion_ = sc_convert_encoding($this->programacion_, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->programacion_ = str_replace('<', '&lt;', $this->programacion_);
         $this->programacion_ = str_replace('>', '&gt;', $this->programacion_);
         $this->Texto_tag .= "<td>" . $this->programacion_ . "</td>\r\n";
   }
   //----- tarifa
   function NM_export_tarifa()
   {
         nmgp_Form_Num_Val($this->tarifa, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->tarifa))
         {
             $this->tarifa = sc_convert_encoding($this->tarifa, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->tarifa = str_replace('<', '&lt;', $this->tarifa);
         $this->tarifa = str_replace('>', '&gt;', $this->tarifa);
         $this->Texto_tag .= "<td>" . $this->tarifa . "</td>\r\n";
   }
   //----- concepto_des
   function NM_export_concepto_des()
   {
         nmgp_Form_Num_Val($this->look_concepto_des, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_concepto_des))
         {
             $this->look_concepto_des = sc_convert_encoding($this->look_concepto_des, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_concepto_des = str_replace('<', '&lt;', $this->look_concepto_des);
         $this->look_concepto_des = str_replace('>', '&gt;', $this->look_concepto_des);
         $this->Texto_tag .= "<td>" . $this->look_concepto_des . "</td>\r\n";
   }
   //----- valor_des
   function NM_export_valor_des()
   {
         nmgp_Form_Num_Val($this->valor_des, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_des))
         {
             $this->valor_des = sc_convert_encoding($this->valor_des, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_des = str_replace('<', '&lt;', $this->valor_des);
         $this->valor_des = str_replace('>', '&gt;', $this->valor_des);
         $this->Texto_tag .= "<td>" . $this->valor_des . "</td>\r\n";
   }
   //----- valor_entregar
   function NM_export_valor_entregar()
   {
         nmgp_Form_Num_Val($this->valor_entregar, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "", "", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->valor_entregar))
         {
             $this->valor_entregar = sc_convert_encoding($this->valor_entregar, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_entregar = str_replace('<', '&lt;', $this->valor_entregar);
         $this->valor_entregar = str_replace('>', '&gt;', $this->valor_entregar);
         $this->Texto_tag .= "<td>" . $this->valor_entregar . "</td>\r\n";
   }
   //----- valor_rec
   function NM_export_valor_rec()
   {
         nmgp_Form_Num_Val($this->valor_rec, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_rec))
         {
             $this->valor_rec = sc_convert_encoding($this->valor_rec, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_rec = str_replace('<', '&lt;', $this->valor_rec);
         $this->valor_rec = str_replace('>', '&gt;', $this->valor_rec);
         $this->Texto_tag .= "<td>" . $this->valor_rec . "</td>\r\n";
   }
   //----- valor_deuda
   function NM_export_valor_deuda()
   {
         nmgp_Form_Num_Val($this->valor_deuda, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->valor_deuda))
         {
             $this->valor_deuda = sc_convert_encoding($this->valor_deuda, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_deuda = str_replace('<', '&lt;', $this->valor_deuda);
         $this->valor_deuda = str_replace('>', '&gt;', $this->valor_deuda);
         $this->Texto_tag .= "<td>" . $this->valor_deuda . "</td>\r\n";
   }
   //----- extra_concepto
   function NM_export_extra_concepto()
   {
         nmgp_Form_Num_Val($this->look_extra_concepto, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_extra_concepto))
         {
             $this->look_extra_concepto = sc_convert_encoding($this->look_extra_concepto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_extra_concepto = str_replace('<', '&lt;', $this->look_extra_concepto);
         $this->look_extra_concepto = str_replace('>', '&gt;', $this->look_extra_concepto);
         $this->Texto_tag .= "<td>" . $this->look_extra_concepto . "</td>\r\n";
   }
   //----- extra_valor
   function NM_export_extra_valor()
   {
         nmgp_Form_Num_Val($this->extra_valor, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->extra_valor))
         {
             $this->extra_valor = sc_convert_encoding($this->extra_valor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->extra_valor = str_replace('<', '&lt;', $this->extra_valor);
         $this->extra_valor = str_replace('>', '&gt;', $this->extra_valor);
         $this->Texto_tag .= "<td>" . $this->extra_valor . "</td>\r\n";
   }
   //----- abono_concepto
   function NM_export_abono_concepto()
   {
         nmgp_Form_Num_Val($this->look_abono_concepto, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_abono_concepto))
         {
             $this->look_abono_concepto = sc_convert_encoding($this->look_abono_concepto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_abono_concepto = str_replace('<', '&lt;', $this->look_abono_concepto);
         $this->look_abono_concepto = str_replace('>', '&gt;', $this->look_abono_concepto);
         $this->Texto_tag .= "<td>" . $this->look_abono_concepto . "</td>\r\n";
   }
   //----- abono_deuda
   function NM_export_abono_deuda()
   {
         nmgp_Form_Num_Val($this->abono_deuda, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->abono_deuda))
         {
             $this->abono_deuda = sc_convert_encoding($this->abono_deuda, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->abono_deuda = str_replace('<', '&lt;', $this->abono_deuda);
         $this->abono_deuda = str_replace('>', '&gt;', $this->abono_deuda);
         $this->Texto_tag .= "<td>" . $this->abono_deuda . "</td>\r\n";
   }
   //----- usuario
   function NM_export_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         if (!NM_is_utf8($this->usuario))
         {
             $this->usuario = sc_convert_encoding($this->usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->usuario = str_replace('<', '&lt;', $this->usuario);
         $this->usuario = str_replace('>', '&gt;', $this->usuario);
         $this->Texto_tag .= "<td>" . $this->usuario . "</td>\r\n";
   }
   //----- id
   function NM_export_id()
   {
         nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id))
         {
             $this->id = sc_convert_encoding($this->id, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id = str_replace('<', '&lt;', $this->id);
         $this->id = str_replace('>', '&gt;', $this->id);
         $this->Texto_tag .= "<td>" . $this->id . "</td>\r\n";
   }
   //----- programacion
   function NM_export_programacion()
   {
         nmgp_Form_Num_Val($this->look_programacion, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_programacion))
         {
             $this->look_programacion = sc_convert_encoding($this->look_programacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_programacion = str_replace('<', '&lt;', $this->look_programacion);
         $this->look_programacion = str_replace('>', '&gt;', $this->look_programacion);
         $this->Texto_tag .= "<td>" . $this->look_programacion . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_flota_recaudo_1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - Recaudo :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_flota_recaudo_1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_flota_recaudo_1"> 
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
