<?php

class gs_grid_paciente_slide_rtf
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
          $this->progress_bar_end();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_gs_grid_paciente_slide($cadapar[1]);
                   nm_protect_num_gs_grid_paciente_slide($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['gs_grid_paciente_slide']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($var_paciente)) 
      {
          $_SESSION['var_paciente'] = $var_paciente;
          nm_limpa_str_gs_grid_paciente_slide($_SESSION["var_paciente"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "gs_grid_paciente_slide_total.class.php"); 
      $this->Tot      = new gs_grid_paciente_slide_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_paciente_slide']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_gs_grid_paciente_slide";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "gs_grid_paciente_slide.rtf";
   }
   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }


   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['gs_grid_paciente_slide']['contr_erro'] = 'on';
 $app_name = "gs_grid_paciente_slide";

?>
<style>
.scGridLabelOddMult:hover {
    border-style: none !important;
}
.scGridBorder {
    box-shadow: none !important;
    moz-border-radius: 0px !important;
    -webkit-border-radius: 0px !important;
    border-radius: 0px !important;
    padding: 0px !important;
}
.scGridPage{
margin-top:0px !important;
margin-bottom:0px !important;
}
</style>
<script>
	console.log("Aplicación SC: <?php echo $_SERVER['SCRIPT_NAME'] ?>");

	$(document).ready(function(){
		if($("#bc").attr("show_bc")=="--"){
			$("#bc").hide();
		}

	});	
	
document.addEventListener("DOMContentLoaded", function () {
    function ajustarAltura() {
        var nombre_aplicacion = '<?php echo $app_name; ?>';
        if (window.parent.ajustarAlturaIframe) {
            console.log("Calling ajustarAlturaIframe...");
            window.parent.ajustarAlturaIframe(nombre_aplicacion);
        } else {
            console.error("Error: ajustarAlturaIframe is not defined in the parent window.");
        }
    }

    setTimeout(ajustarAltura, 300);

    var pageSwitchButton = document.getElementById("id_gs_form_consulta_info_form1");
    if (pageSwitchButton) {
        pageSwitchButton.addEventListener("click", function () {
            console.log("Page switched, adjusting height...");
            setTimeout(ajustarAltura, 1000);
        });
    }

    var pageSwitchButton = document.getElementById("id_gs_form_consulta_info_form0");
    if (pageSwitchButton) {
        pageSwitchButton.addEventListener("click", function () {
            console.log("Page switched, adjusting height...");
            setTimeout(ajustarAltura, 300);
        });
    }
	
    var form = document.querySelector("form");
    if (form) {
        let timeoutId;
        var observer = new MutationObserver(function () {
            if (timeoutId) clearTimeout(timeoutId);
            timeoutId = setTimeout(() => {
                console.log("Form changed, adjusting height...");
                ajustarAltura();
            }, 250);
        });

        observer.observe(form, { childList: true, subtree: true, attributes: true });
        console.log("MutationObserver is watching the form.");
    }
});


</script>
<?php

$_SESSION['scriptcase']['gs_grid_paciente_slide']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name'] .= ".rtf";
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_name']);
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['tipo_identi'])) ? $this->New_label['tipo_identi'] : "Tipo Identificación"; 
          if ($Cada_col == "tipo_identi" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "Identificación"; 
          if ($Cada_col == "identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['razon_social'])) ? $this->New_label['razon_social'] : "Nombre del Paciente"; 
          if ($Cada_col == "razon_social" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['direccion'])) ? $this->New_label['direccion'] : "Dirección"; 
          if ($Cada_col == "direccion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['departamento'])) ? $this->New_label['departamento'] : "Departamento"; 
          if ($Cada_col == "departamento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['municipio'])) ? $this->New_label['municipio'] : "Municipio"; 
          if ($Cada_col == "municipio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['telefono'])) ? $this->New_label['telefono'] : "Teléfono"; 
          if ($Cada_col == "telefono" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['mail'])) ? $this->New_label['mail'] : "Mail"; 
          if ($Cada_col == "mail" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['sexo'])) ? $this->New_label['sexo'] : "Sexo"; 
          if ($Cada_col == "sexo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_nacimiento'])) ? $this->New_label['fecha_nacimiento'] : "Fecha Nacimiento"; 
          if ($Cada_col == "fecha_nacimiento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estado_civil'])) ? $this->New_label['estado_civil'] : "Estado Civil"; 
          if ($Cada_col == "estado_civil" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pais'])) ? $this->New_label['pais'] : "País"; 
          if ($Cada_col == "pais" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['grupo_sanguineo_gs'])) ? $this->New_label['grupo_sanguineo_gs'] : "Grupo Sanguineo"; 
          if ($Cada_col == "grupo_sanguineo_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_usuario_gs'])) ? $this->New_label['tipo_usuario_gs'] : "Tipo Usuario"; 
          if ($Cada_col == "tipo_usuario_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nivel_estudio_gs'])) ? $this->New_label['nivel_estudio_gs'] : "Nivel Estudios"; 
          if ($Cada_col == "nivel_estudio_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ocupacion_gs'])) ? $this->New_label['ocupacion_gs'] : "Ocupación"; 
          if ($Cada_col == "ocupacion_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['eps_gs'])) ? $this->New_label['eps_gs'] : "EPS"; 
          if ($Cada_col == "eps_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fondo_pensiones_gs'])) ? $this->New_label['fondo_pensiones_gs'] : "Fondo Pensiones"; 
          if ($Cada_col == "fondo_pensiones_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['arl_gs'])) ? $this->New_label['arl_gs'] : "ARL"; 
          if ($Cada_col == "arl_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['pais_nacimiento_gs'])) ? $this->New_label['pais_nacimiento_gs'] : "PaÍs Nacimiento"; 
          if ($Cada_col == "pais_nacimiento_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dep_nacimiento_gs'])) ? $this->New_label['dep_nacimiento_gs'] : "Dep Nacimiento"; 
          if ($Cada_col == "dep_nacimiento_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['mun_nacimiento_gs'])) ? $this->New_label['mun_nacimiento_gs'] : "Mun Nacimiento"; 
          if ($Cada_col == "mun_nacimiento_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['contactoemergencia_gs'])) ? $this->New_label['contactoemergencia_gs'] : "Contacto Emergencia"; 
          if ($Cada_col == "contactoemergencia_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tel_contacto_gs'])) ? $this->New_label['tel_contacto_gs'] : "Tel Contacto"; 
          if ($Cada_col == "tel_contacto_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['foto_gs'])) ? $this->New_label['foto_gs'] : "Foto"; 
          if ($Cada_col == "foto_gs" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, str_replace (convert(char(10),fecha_nacimiento,102), '.', '-') + ' ' + convert(char(8),fecha_nacimiento,20), estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, fecha_nacimiento, estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, convert(char(23),fecha_nacimiento,121), estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, fecha_nacimiento, estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, EXTEND(fecha_nacimiento, YEAR TO DAY), estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT tipo_identi, identificacion, razon_social, direccion, departamento, municipio, telefono, mail, sexo, fecha_nacimiento, estado_civil, pais, grupo_sanguineo_gs, tipo_usuario_gs, nivel_estudio_gs, ocupacion_gs, eps_gs, fondo_pensiones_gs, arl_gs, pais_nacimiento_gs, dep_nacimiento_gs, mun_nacimiento_gs, contactoemergencia_gs, tel_contacto_gs, foto_gs, id_cliente from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->tipo_identi = $rs->fields[0] ;  
         $this->tipo_identi = (string)$this->tipo_identi;
         $this->identificacion = $rs->fields[1] ;  
         $this->razon_social = $rs->fields[2] ;  
         $this->direccion = $rs->fields[3] ;  
         $this->departamento = $rs->fields[4] ;  
         $this->departamento = (string)$this->departamento;
         $this->municipio = $rs->fields[5] ;  
         $this->municipio = (string)$this->municipio;
         $this->telefono = $rs->fields[6] ;  
         $this->mail = $rs->fields[7] ;  
         $this->sexo = $rs->fields[8] ;  
         $this->sexo = (string)$this->sexo;
         $this->fecha_nacimiento = $rs->fields[9] ;  
         $this->estado_civil = $rs->fields[10] ;  
         $this->estado_civil = (string)$this->estado_civil;
         $this->pais = $rs->fields[11] ;  
         $this->pais = (string)$this->pais;
         $this->grupo_sanguineo_gs = $rs->fields[12] ;  
         $this->grupo_sanguineo_gs = (string)$this->grupo_sanguineo_gs;
         $this->tipo_usuario_gs = $rs->fields[13] ;  
         $this->tipo_usuario_gs = (string)$this->tipo_usuario_gs;
         $this->nivel_estudio_gs = $rs->fields[14] ;  
         $this->nivel_estudio_gs = (string)$this->nivel_estudio_gs;
         $this->ocupacion_gs = $rs->fields[15] ;  
         $this->eps_gs = $rs->fields[16] ;  
         $this->eps_gs = (string)$this->eps_gs;
         $this->fondo_pensiones_gs = $rs->fields[17] ;  
         $this->fondo_pensiones_gs = (string)$this->fondo_pensiones_gs;
         $this->arl_gs = $rs->fields[18] ;  
         $this->arl_gs = (string)$this->arl_gs;
         $this->pais_nacimiento_gs = $rs->fields[19] ;  
         $this->pais_nacimiento_gs = (string)$this->pais_nacimiento_gs;
         $this->dep_nacimiento_gs = $rs->fields[20] ;  
         $this->dep_nacimiento_gs = (string)$this->dep_nacimiento_gs;
         $this->mun_nacimiento_gs = $rs->fields[21] ;  
         $this->mun_nacimiento_gs = (string)$this->mun_nacimiento_gs;
         $this->contactoemergencia_gs = $rs->fields[22] ;  
         $this->tel_contacto_gs = $rs->fields[23] ;  
         $this->foto_gs = $rs->fields[24] ;  
         $this->id_cliente = $rs->fields[25] ;  
         $this->id_cliente = (string)$this->id_cliente;
         //----- lookup - tipo_identi
         $this->look_tipo_identi = $this->tipo_identi; 
         $this->Lookup->lookup_tipo_identi($this->look_tipo_identi, $this->tipo_identi) ; 
         $this->look_tipo_identi = ($this->look_tipo_identi == "&nbsp;") ? "" : $this->look_tipo_identi; 
         //----- lookup - departamento
         $this->look_departamento = $this->departamento; 
         $this->Lookup->lookup_departamento($this->look_departamento, $this->departamento) ; 
         $this->look_departamento = ($this->look_departamento == "&nbsp;") ? "" : $this->look_departamento; 
         //----- lookup - municipio
         $this->look_municipio = $this->municipio; 
         $this->Lookup->lookup_municipio($this->look_municipio, $this->municipio) ; 
         $this->look_municipio = ($this->look_municipio == "&nbsp;") ? "" : $this->look_municipio; 
         //----- lookup - sexo
         $this->look_sexo = $this->sexo; 
         $this->Lookup->lookup_sexo($this->look_sexo, $this->sexo) ; 
         $this->look_sexo = ($this->look_sexo == "&nbsp;") ? "" : $this->look_sexo; 
         //----- lookup - estado_civil
         $this->look_estado_civil = $this->estado_civil; 
         $this->Lookup->lookup_estado_civil($this->look_estado_civil, $this->estado_civil) ; 
         $this->look_estado_civil = ($this->look_estado_civil == "&nbsp;") ? "" : $this->look_estado_civil; 
         //----- lookup - pais
         $this->look_pais = $this->pais; 
         $this->Lookup->lookup_pais($this->look_pais, $this->pais) ; 
         $this->look_pais = ($this->look_pais == "&nbsp;") ? "" : $this->look_pais; 
         //----- lookup - grupo_sanguineo_gs
         $this->look_grupo_sanguineo_gs = $this->grupo_sanguineo_gs; 
         $this->Lookup->lookup_grupo_sanguineo_gs($this->look_grupo_sanguineo_gs, $this->grupo_sanguineo_gs) ; 
         $this->look_grupo_sanguineo_gs = ($this->look_grupo_sanguineo_gs == "&nbsp;") ? "" : $this->look_grupo_sanguineo_gs; 
         //----- lookup - tipo_usuario_gs
         $this->look_tipo_usuario_gs = $this->tipo_usuario_gs; 
         $this->Lookup->lookup_tipo_usuario_gs($this->look_tipo_usuario_gs, $this->tipo_usuario_gs) ; 
         $this->look_tipo_usuario_gs = ($this->look_tipo_usuario_gs == "&nbsp;") ? "" : $this->look_tipo_usuario_gs; 
         //----- lookup - nivel_estudio_gs
         $this->look_nivel_estudio_gs = $this->nivel_estudio_gs; 
         $this->Lookup->lookup_nivel_estudio_gs($this->look_nivel_estudio_gs, $this->nivel_estudio_gs) ; 
         $this->look_nivel_estudio_gs = ($this->look_nivel_estudio_gs == "&nbsp;") ? "" : $this->look_nivel_estudio_gs; 
         //----- lookup - eps_gs
         $this->look_eps_gs = $this->eps_gs; 
         $this->Lookup->lookup_eps_gs($this->look_eps_gs, $this->eps_gs) ; 
         $this->look_eps_gs = ($this->look_eps_gs == "&nbsp;") ? "" : $this->look_eps_gs; 
         //----- lookup - fondo_pensiones_gs
         $this->look_fondo_pensiones_gs = $this->fondo_pensiones_gs; 
         $this->Lookup->lookup_fondo_pensiones_gs($this->look_fondo_pensiones_gs, $this->fondo_pensiones_gs) ; 
         $this->look_fondo_pensiones_gs = ($this->look_fondo_pensiones_gs == "&nbsp;") ? "" : $this->look_fondo_pensiones_gs; 
         //----- lookup - arl_gs
         $this->look_arl_gs = $this->arl_gs; 
         $this->Lookup->lookup_arl_gs($this->look_arl_gs, $this->arl_gs) ; 
         $this->look_arl_gs = ($this->look_arl_gs == "&nbsp;") ? "" : $this->look_arl_gs; 
         //----- lookup - pais_nacimiento_gs
         $this->look_pais_nacimiento_gs = $this->pais_nacimiento_gs; 
         $this->Lookup->lookup_pais_nacimiento_gs($this->look_pais_nacimiento_gs) ; 
         $this->look_pais_nacimiento_gs = ($this->look_pais_nacimiento_gs == "&nbsp;") ? "" : $this->look_pais_nacimiento_gs; 
         //----- lookup - dep_nacimiento_gs
         $this->look_dep_nacimiento_gs = $this->dep_nacimiento_gs; 
         $this->Lookup->lookup_dep_nacimiento_gs($this->look_dep_nacimiento_gs, $this->dep_nacimiento_gs) ; 
         $this->look_dep_nacimiento_gs = ($this->look_dep_nacimiento_gs == "&nbsp;") ? "" : $this->look_dep_nacimiento_gs; 
         //----- lookup - mun_nacimiento_gs
         $this->look_mun_nacimiento_gs = $this->mun_nacimiento_gs; 
         $this->Lookup->lookup_mun_nacimiento_gs($this->look_mun_nacimiento_gs, $this->mun_nacimiento_gs) ; 
         $this->look_mun_nacimiento_gs = ($this->look_mun_nacimiento_gs == "&nbsp;") ? "" : $this->look_mun_nacimiento_gs; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- tipo_identi
   function NM_export_tipo_identi()
   {
         nmgp_Form_Num_Val($this->look_tipo_identi, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo_identi = NM_charset_to_utf8($this->look_tipo_identi);
         $this->look_tipo_identi = str_replace('<', '&lt;', $this->look_tipo_identi);
         $this->look_tipo_identi = str_replace('>', '&gt;', $this->look_tipo_identi);
         $this->Texto_tag .= "<td>" . $this->look_tipo_identi . "</td>\r\n";
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         $this->identificacion = NM_charset_to_utf8($this->identificacion);
         $this->identificacion = str_replace('<', '&lt;', $this->identificacion);
         $this->identificacion = str_replace('>', '&gt;', $this->identificacion);
         $this->Texto_tag .= "<td>" . $this->identificacion . "</td>\r\n";
   }
   //----- razon_social
   function NM_export_razon_social()
   {
         $this->razon_social = html_entity_decode($this->razon_social, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->razon_social = strip_tags($this->razon_social);
         $this->razon_social = NM_charset_to_utf8($this->razon_social);
         $this->razon_social = str_replace('<', '&lt;', $this->razon_social);
         $this->razon_social = str_replace('>', '&gt;', $this->razon_social);
         $this->Texto_tag .= "<td>" . $this->razon_social . "</td>\r\n";
   }
   //----- direccion
   function NM_export_direccion()
   {
         $this->direccion = html_entity_decode($this->direccion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->direccion = strip_tags($this->direccion);
         $this->direccion = NM_charset_to_utf8($this->direccion);
         $this->direccion = str_replace('<', '&lt;', $this->direccion);
         $this->direccion = str_replace('>', '&gt;', $this->direccion);
         $this->Texto_tag .= "<td>" . $this->direccion . "</td>\r\n";
   }
   //----- departamento
   function NM_export_departamento()
   {
         nmgp_Form_Num_Val($this->look_departamento, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_departamento = NM_charset_to_utf8($this->look_departamento);
         $this->look_departamento = str_replace('<', '&lt;', $this->look_departamento);
         $this->look_departamento = str_replace('>', '&gt;', $this->look_departamento);
         $this->Texto_tag .= "<td>" . $this->look_departamento . "</td>\r\n";
   }
   //----- municipio
   function NM_export_municipio()
   {
         nmgp_Form_Num_Val($this->look_municipio, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_municipio = NM_charset_to_utf8($this->look_municipio);
         $this->look_municipio = str_replace('<', '&lt;', $this->look_municipio);
         $this->look_municipio = str_replace('>', '&gt;', $this->look_municipio);
         $this->Texto_tag .= "<td>" . $this->look_municipio . "</td>\r\n";
   }
   //----- telefono
   function NM_export_telefono()
   {
         $this->telefono = html_entity_decode($this->telefono, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->telefono = strip_tags($this->telefono);
         $this->telefono = NM_charset_to_utf8($this->telefono);
         $this->telefono = str_replace('<', '&lt;', $this->telefono);
         $this->telefono = str_replace('>', '&gt;', $this->telefono);
         $this->Texto_tag .= "<td>" . $this->telefono . "</td>\r\n";
   }
   //----- mail
   function NM_export_mail()
   {
         $this->mail = html_entity_decode($this->mail, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->mail = strip_tags($this->mail);
         $this->mail = NM_charset_to_utf8($this->mail);
         $this->mail = str_replace('<', '&lt;', $this->mail);
         $this->mail = str_replace('>', '&gt;', $this->mail);
         $this->Texto_tag .= "<td>" . $this->mail . "</td>\r\n";
   }
   //----- sexo
   function NM_export_sexo()
   {
         nmgp_Form_Num_Val($this->look_sexo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_sexo = NM_charset_to_utf8($this->look_sexo);
         $this->look_sexo = str_replace('<', '&lt;', $this->look_sexo);
         $this->look_sexo = str_replace('>', '&gt;', $this->look_sexo);
         $this->Texto_tag .= "<td>" . $this->look_sexo . "</td>\r\n";
   }
   //----- fecha_nacimiento
   function NM_export_fecha_nacimiento()
   {
             $conteudo_x =  $this->fecha_nacimiento;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_nacimiento, "YYYY-MM-DD  ");
                 $this->fecha_nacimiento = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_nacimiento = NM_charset_to_utf8($this->fecha_nacimiento);
         $this->fecha_nacimiento = str_replace('<', '&lt;', $this->fecha_nacimiento);
         $this->fecha_nacimiento = str_replace('>', '&gt;', $this->fecha_nacimiento);
         $this->Texto_tag .= "<td>" . $this->fecha_nacimiento . "</td>\r\n";
   }
   //----- estado_civil
   function NM_export_estado_civil()
   {
         nmgp_Form_Num_Val($this->look_estado_civil, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_estado_civil = NM_charset_to_utf8($this->look_estado_civil);
         $this->look_estado_civil = str_replace('<', '&lt;', $this->look_estado_civil);
         $this->look_estado_civil = str_replace('>', '&gt;', $this->look_estado_civil);
         $this->Texto_tag .= "<td>" . $this->look_estado_civil . "</td>\r\n";
   }
   //----- pais
   function NM_export_pais()
   {
         nmgp_Form_Num_Val($this->look_pais, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_pais = NM_charset_to_utf8($this->look_pais);
         $this->look_pais = str_replace('<', '&lt;', $this->look_pais);
         $this->look_pais = str_replace('>', '&gt;', $this->look_pais);
         $this->Texto_tag .= "<td>" . $this->look_pais . "</td>\r\n";
   }
   //----- grupo_sanguineo_gs
   function NM_export_grupo_sanguineo_gs()
   {
         nmgp_Form_Num_Val($this->look_grupo_sanguineo_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_grupo_sanguineo_gs = NM_charset_to_utf8($this->look_grupo_sanguineo_gs);
         $this->look_grupo_sanguineo_gs = str_replace('<', '&lt;', $this->look_grupo_sanguineo_gs);
         $this->look_grupo_sanguineo_gs = str_replace('>', '&gt;', $this->look_grupo_sanguineo_gs);
         $this->Texto_tag .= "<td>" . $this->look_grupo_sanguineo_gs . "</td>\r\n";
   }
   //----- tipo_usuario_gs
   function NM_export_tipo_usuario_gs()
   {
         nmgp_Form_Num_Val($this->look_tipo_usuario_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_tipo_usuario_gs = NM_charset_to_utf8($this->look_tipo_usuario_gs);
         $this->look_tipo_usuario_gs = str_replace('<', '&lt;', $this->look_tipo_usuario_gs);
         $this->look_tipo_usuario_gs = str_replace('>', '&gt;', $this->look_tipo_usuario_gs);
         $this->Texto_tag .= "<td>" . $this->look_tipo_usuario_gs . "</td>\r\n";
   }
   //----- nivel_estudio_gs
   function NM_export_nivel_estudio_gs()
   {
         nmgp_Form_Num_Val($this->look_nivel_estudio_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_nivel_estudio_gs = NM_charset_to_utf8($this->look_nivel_estudio_gs);
         $this->look_nivel_estudio_gs = str_replace('<', '&lt;', $this->look_nivel_estudio_gs);
         $this->look_nivel_estudio_gs = str_replace('>', '&gt;', $this->look_nivel_estudio_gs);
         $this->Texto_tag .= "<td>" . $this->look_nivel_estudio_gs . "</td>\r\n";
   }
   //----- ocupacion_gs
   function NM_export_ocupacion_gs()
   {
         $this->ocupacion_gs = html_entity_decode($this->ocupacion_gs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ocupacion_gs = strip_tags($this->ocupacion_gs);
         $this->ocupacion_gs = NM_charset_to_utf8($this->ocupacion_gs);
         $this->ocupacion_gs = str_replace('<', '&lt;', $this->ocupacion_gs);
         $this->ocupacion_gs = str_replace('>', '&gt;', $this->ocupacion_gs);
         $this->Texto_tag .= "<td>" . $this->ocupacion_gs . "</td>\r\n";
   }
   //----- eps_gs
   function NM_export_eps_gs()
   {
         nmgp_Form_Num_Val($this->look_eps_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_eps_gs = NM_charset_to_utf8($this->look_eps_gs);
         $this->look_eps_gs = str_replace('<', '&lt;', $this->look_eps_gs);
         $this->look_eps_gs = str_replace('>', '&gt;', $this->look_eps_gs);
         $this->Texto_tag .= "<td>" . $this->look_eps_gs . "</td>\r\n";
   }
   //----- fondo_pensiones_gs
   function NM_export_fondo_pensiones_gs()
   {
         nmgp_Form_Num_Val($this->look_fondo_pensiones_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_fondo_pensiones_gs = NM_charset_to_utf8($this->look_fondo_pensiones_gs);
         $this->look_fondo_pensiones_gs = str_replace('<', '&lt;', $this->look_fondo_pensiones_gs);
         $this->look_fondo_pensiones_gs = str_replace('>', '&gt;', $this->look_fondo_pensiones_gs);
         $this->Texto_tag .= "<td>" . $this->look_fondo_pensiones_gs . "</td>\r\n";
   }
   //----- arl_gs
   function NM_export_arl_gs()
   {
         nmgp_Form_Num_Val($this->look_arl_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_arl_gs = NM_charset_to_utf8($this->look_arl_gs);
         $this->look_arl_gs = str_replace('<', '&lt;', $this->look_arl_gs);
         $this->look_arl_gs = str_replace('>', '&gt;', $this->look_arl_gs);
         $this->Texto_tag .= "<td>" . $this->look_arl_gs . "</td>\r\n";
   }
   //----- pais_nacimiento_gs
   function NM_export_pais_nacimiento_gs()
   {
         nmgp_Form_Num_Val($this->look_pais_nacimiento_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_pais_nacimiento_gs = NM_charset_to_utf8($this->look_pais_nacimiento_gs);
         $this->look_pais_nacimiento_gs = str_replace('<', '&lt;', $this->look_pais_nacimiento_gs);
         $this->look_pais_nacimiento_gs = str_replace('>', '&gt;', $this->look_pais_nacimiento_gs);
         $this->Texto_tag .= "<td>" . $this->look_pais_nacimiento_gs . "</td>\r\n";
   }
   //----- dep_nacimiento_gs
   function NM_export_dep_nacimiento_gs()
   {
         nmgp_Form_Num_Val($this->look_dep_nacimiento_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_dep_nacimiento_gs = NM_charset_to_utf8($this->look_dep_nacimiento_gs);
         $this->look_dep_nacimiento_gs = str_replace('<', '&lt;', $this->look_dep_nacimiento_gs);
         $this->look_dep_nacimiento_gs = str_replace('>', '&gt;', $this->look_dep_nacimiento_gs);
         $this->Texto_tag .= "<td>" . $this->look_dep_nacimiento_gs . "</td>\r\n";
   }
   //----- mun_nacimiento_gs
   function NM_export_mun_nacimiento_gs()
   {
         nmgp_Form_Num_Val($this->look_mun_nacimiento_gs, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_mun_nacimiento_gs = NM_charset_to_utf8($this->look_mun_nacimiento_gs);
         $this->look_mun_nacimiento_gs = str_replace('<', '&lt;', $this->look_mun_nacimiento_gs);
         $this->look_mun_nacimiento_gs = str_replace('>', '&gt;', $this->look_mun_nacimiento_gs);
         $this->Texto_tag .= "<td>" . $this->look_mun_nacimiento_gs . "</td>\r\n";
   }
   //----- contactoemergencia_gs
   function NM_export_contactoemergencia_gs()
   {
         $this->contactoemergencia_gs = html_entity_decode($this->contactoemergencia_gs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->contactoemergencia_gs = strip_tags($this->contactoemergencia_gs);
         $this->contactoemergencia_gs = NM_charset_to_utf8($this->contactoemergencia_gs);
         $this->contactoemergencia_gs = str_replace('<', '&lt;', $this->contactoemergencia_gs);
         $this->contactoemergencia_gs = str_replace('>', '&gt;', $this->contactoemergencia_gs);
         $this->Texto_tag .= "<td>" . $this->contactoemergencia_gs . "</td>\r\n";
   }
   //----- tel_contacto_gs
   function NM_export_tel_contacto_gs()
   {
         $this->tel_contacto_gs = html_entity_decode($this->tel_contacto_gs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tel_contacto_gs = strip_tags($this->tel_contacto_gs);
         $this->tel_contacto_gs = NM_charset_to_utf8($this->tel_contacto_gs);
         $this->tel_contacto_gs = str_replace('<', '&lt;', $this->tel_contacto_gs);
         $this->tel_contacto_gs = str_replace('>', '&gt;', $this->tel_contacto_gs);
         $this->Texto_tag .= "<td>" . $this->tel_contacto_gs . "</td>\r\n";
   }
   //----- foto_gs
   function NM_export_foto_gs()
   {
         $this->foto_gs = html_entity_decode($this->foto_gs, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->foto_gs = strip_tags($this->foto_gs);
         $this->foto_gs = NM_charset_to_utf8($this->foto_gs);
         $this->foto_gs = str_replace('<', '&lt;', $this->foto_gs);
         $this->foto_gs = str_replace('>', '&gt;', $this->foto_gs);
         $this->Texto_tag .= "<td>" . $this->foto_gs . "</td>\r\n";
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
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_paciente_slide'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Información del Paciente :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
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
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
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
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="gs_grid_paciente_slide_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_paciente_slide"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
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
}

?>
