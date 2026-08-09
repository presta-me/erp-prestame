<?php

class gs_grid_rips_usuarios_csv_total
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;

   var $nm_data;

   //----- 
   function __construct($sc_page)
   {
      $this->sc_page = $sc_page;
      $this->nm_data = new nm_data("es");
      if (isset($_SESSION['sc_session'][$this->sc_page]['gs_grid_rips_usuarios_csv']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_grid_rips_usuarios_csv']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->start_date = $Busca_temp['start_date']; 
          $tmp_pos = strpos($this->start_date, "##@@");
          if ($tmp_pos !== false && !is_array($this->start_date))
          {
              $this->start_date = substr($this->start_date, 0, $tmp_pos);
          }
          $start_date_2 = $Busca_temp['start_date_input_2']; 
          $this->start_date_2 = $Busca_temp['start_date_input_2']; 
          $this->convenio = $Busca_temp['convenio']; 
          $tmp_pos = strpos($this->convenio, "##@@");
          if ($tmp_pos !== false && !is_array($this->convenio))
          {
              $this->convenio = substr($this->convenio, 0, $tmp_pos);
          }
          $this->remision = $Busca_temp['remision']; 
          $tmp_pos = strpos($this->remision, "##@@");
          if ($tmp_pos !== false && !is_array($this->remision))
          {
              $this->remision = substr($this->remision, 0, $tmp_pos);
          }
          $remision_2 = $Busca_temp['remision_input_2']; 
          $this->remision_2 = $Busca_temp['remision_input_2']; 
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang , $tipo_identi, $departamento, $municipio, $invoice;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from (SELECT  gs_agenda.id,   gs_agenda.start_date,   gs_agenda.id_paciente,  clientes.id_cliente, clientes.tipo_identi,  clientes.identificacion,  clientes.tipo_usuario_gs,  clientes.primer_apell,  clientes.segundo_apell,  clientes.primer_nom,  clientes.segundo_nom,  clientes.sexo,  clientes.departamento,  clientes.municipio,  clientes.zona, clientes.fecha_nacimiento, gs_consulta.cita, gs_consulta.remision, gs_consulta.convenio, gs_consulta.edad, gs_consulta.id_consulta, (SELECT factura FROM remisiones WHERE id_t  = gs_consulta.remision) AS invoice FROM  gs_agenda INNER JOIN clientes  ON   gs_agenda.id_paciente = clientes.id_cliente  INNER JOIN gs_consulta ON gs_agenda.id = gs_consulta.cita WHERE  gs_consulta.remision IN(" . $_SESSION['string_users'] . ") GROUP BY clientes.identificacion) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from (SELECT  gs_agenda.id,   gs_agenda.start_date,   gs_agenda.id_paciente,  clientes.id_cliente, clientes.tipo_identi,  clientes.identificacion,  clientes.tipo_usuario_gs,  clientes.primer_apell,  clientes.segundo_apell,  clientes.primer_nom,  clientes.segundo_nom,  clientes.sexo,  clientes.departamento,  clientes.municipio,  clientes.zona, clientes.fecha_nacimiento, gs_consulta.cita, gs_consulta.remision, gs_consulta.convenio, gs_consulta.edad, gs_consulta.id_consulta, (SELECT factura FROM remisiones WHERE id_t  = gs_consulta.remision) AS invoice FROM  gs_agenda INNER JOIN clientes  ON   gs_agenda.id_paciente = clientes.id_cliente  INNER JOIN gs_consulta ON gs_agenda.id = gs_consulta.cita WHERE  gs_consulta.remision IN(" . $_SESSION['string_users'] . ") GROUP BY clientes.identificacion) nm_sel_esp " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_rips_usuarios_csv']['contr_total_geral'] = "OK";
   } 

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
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
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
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
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
function FIX_STRING($str_input)
{
$_SESSION['scriptcase']['gs_grid_rips_usuarios_csv']['contr_erro'] = 'on';
  
$str_1 = str_replace("Ñ","N",$str_input);
$str_2 = str_replace("ñ","n",$str_1);

$str_3 = str_replace("Á","A",$str_2);
$str_4 = str_replace("á","a",$str_3);

$str_5 = str_replace("É","E",$str_4);
$str_6 = str_replace("é","e",$str_5);

$str_7 = str_replace("Í","I",$str_6);
$str_8 = str_replace("í","i",$str_7);

$str_9 = str_replace("Ó","O",$str_8);
$str_10 = str_replace("ó","o",$str_9);

$str_11 = str_replace("Ú","U",$str_10);
$str_12 = str_replace("ú","u",$str_11);

$str_13 = str_replace("'","",$str_12);
$str_14 = str_replace("´","",$str_13);
$str_15= str_replace("`","",$str_14);

return $str_15;


$_SESSION['scriptcase']['gs_grid_rips_usuarios_csv']['contr_erro'] = 'off';
}
}

?>
