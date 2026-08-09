<?php

class gs_grid_audiograma_i_total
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
      if (isset($_SESSION['sc_session'][$this->sc_page]['gs_grid_audiograma_i']['campos_busca']) && !empty($_SESSION['sc_session'][$this->sc_page]['gs_grid_audiograma_i']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_audiograma = $Busca_temp['id_audiograma']; 
          $tmp_pos = strpos($this->id_audiograma, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_audiograma))
          {
              $this->id_audiograma = substr($this->id_audiograma, 0, $tmp_pos);
          }
          $this->cita = $Busca_temp['cita']; 
          $tmp_pos = strpos($this->cita, "##@@");
          if ($tmp_pos !== false && !is_array($this->cita))
          {
              $this->cita = substr($this->cita, 0, $tmp_pos);
          }
          $this->consulta = $Busca_temp['consulta']; 
          $tmp_pos = strpos($this->consulta, "##@@");
          if ($tmp_pos !== false && !is_array($this->consulta))
          {
              $this->consulta = substr($this->consulta, 0, $tmp_pos);
          }
          $this->control = $Busca_temp['control']; 
          $tmp_pos = strpos($this->control, "##@@");
          if ($tmp_pos !== false && !is_array($this->control))
          {
              $this->control = substr($this->control, 0, $tmp_pos);
          }
      } 
   }

   //---- 
   function quebra_geral_sc_free_total($res_limit=false)
   {
      global $nada, $nm_lang ;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['contr_total_geral'] == "OK") 
      { 
          return; 
      } 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['tot_geral'] = array() ;  
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['where_pesq']; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['where_pesq']; 
      } 
      else 
      { 
          $nm_comando = "select count(*) from " . $this->Ini->nm_tabela . " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['where_pesq']; 
      } 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
      if (!$rt = $this->Db->Execute($nm_comando)) 
      { 
         $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . ""; 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['tot_geral'][1] = $rt->fields[0] ; 
      $rt->Close(); 
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_audiograma_i']['contr_total_geral'] = "OK";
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
function DRAW($canvas_id, $inicia_cruz, $cons_id, $cont_id, $frec, $campo)
{
$_SESSION['scriptcase']['gs_grid_audiograma_i']['contr_erro'] = 'on';
  
$link = $this->Ini->path_link . "" . SC_dir_app_name('gs_blank_update_audiograma') . "/?script_case_init=" . NM_encode_input($this->Ini->sc_page) . "&nmgp_url_saida=" . $this->nm_location;

$script_canvas = "
<canvas id='$canvas_id' width='80' height='20' style='border:none; cursor:pointer;'></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var canvas = document.getElementById('$canvas_id'); 
    if (canvas) {
        var ctx = canvas.getContext('2d');
        var isCross = $inicia_cruz; // Cambiar por el valor correcto de 

		function drawGuides() {
            ctx.beginPath();
            ctx.moveTo(0, 10);
            ctx.lineTo(80, 10);
            ctx.moveTo(40, 0);
            ctx.lineTo(40, 20);
            ctx.lineWidth = 0.5;
            ctx.strokeStyle = 'black';
            ctx.stroke();
        }

        function drawCross() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
			drawGuides();	
        }

            function drawX() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.beginPath();
            ctx.moveTo(35, 5);
            ctx.lineTo(45, 15);
            ctx.moveTo(35, 15);
            ctx.lineTo(45, 5);
            ctx.lineWidth = 0.5;
            ctx.strokeStyle = 'blue';
            ctx.stroke();
            drawGuides();
        }

        function drawXMax() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.beginPath();
            ctx.moveTo(35, 5);
            ctx.lineTo(50, 20);
            ctx.moveTo(50, 20);
            ctx.lineTo(45, 20);
            ctx.moveTo(50, 20);
            ctx.lineTo(50, 15);
            ctx.moveTo(35, 15);
            ctx.lineTo(45, 5);
            ctx.lineWidth = 0.5;
            ctx.strokeStyle = 'blue';
            ctx.stroke();
            drawGuides();
        }		

        switch (isCross) {
            case 0:
                drawX();
                break;
            case 1:
                drawCross();
                break;
            case 2:
                drawXMax();
                break;
        }

        function sendAjax(state) {
	        var xhr = new XMLHttpRequest();
            xhr.open('POST', '$link', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send('consulta_audio=$cons_id&control_audio=$cont_id&freq_audio=$frec&side=2&state=' + state + '&campo=$campo');
					       }

        canvas.addEventListener('click', function() {

		if (event.ctrlKey) {
				drawXMax();
                isCross = 0;
                sendAjax(2);
    } else {
        if (isCross === 1) {
                drawX();
                isCross = 0;
                sendAjax(1);
            } else {
                drawCross();
                isCross = 1;
                sendAjax(0);
            }
    }


        });
    }
});
</script>

";

return $script_canvas;
$_SESSION['scriptcase']['gs_grid_audiograma_i']['contr_erro'] = 'off';
}
}

?>
