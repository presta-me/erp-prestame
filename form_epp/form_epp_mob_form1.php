<div id="form_epp_mob_form1" style='<?php echo ($this->tabCssClass["form_epp_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['usuario_entrega']))
   {
       $this->nmgp_cmp_hidden['usuario_entrega'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['evidencia']))
    {
        $this->nm_new_label['evidencia'] = "Evidencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $evidencia = $this->evidencia;
   $sStyleHidden_evidencia = '';
   if (isset($this->nmgp_cmp_hidden['evidencia']) && $this->nmgp_cmp_hidden['evidencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['evidencia']);
       $sStyleHidden_evidencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_evidencia = 'display: none;';
   $sStyleReadInp_evidencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['evidencia']) && $this->nmgp_cmp_readonly['evidencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['evidencia']);
       $sStyleReadLab_evidencia = '';
       $sStyleReadInp_evidencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['evidencia']) && $this->nmgp_cmp_hidden['evidencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="evidencia" value="<?php echo $this->form_encode_input($evidencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_evidencia_line" id="hidden_field_data_evidencia" style="<?php echo $sStyleHidden_evidencia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_evidencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_evidencia_label"><span id="id_label_evidencia"><?php echo $this->nm_new_label['evidencia']; ?></span></span><br>
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_evidencia" => $out_evidencia); ?><script>var var_ajax_img_evidencia = '<?php echo $out_evidencia; ?>';</script><?php if (!empty($out_evidencia)){ echo "<a  href=\"javascript:nm_mostra_img(var_ajax_img_evidencia, '" . $this->nmgp_return_img['evidencia'][0] . "', '" . $this->nmgp_return_img['evidencia'][1] . "')\"><img id=\"id_ajax_img_evidencia\" border=\"0\" src=\"$out_evidencia\"></a> &nbsp;" . "<span id=\"txt_ajax_img_evidencia\">" . $evidencia . "</span>"; if (!empty($evidencia)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_evidencia\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_evidencia\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["evidencia"]) &&  $this->nmgp_cmp_readonly["evidencia"] == "on") { 

 ?>
<img id=\"evidencia_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="evidencia" value="<?php echo $this->form_encode_input($evidencia) . "\">" . $evidencia . ""; ?>
<?php } else { ?>
<span id="id_read_off_evidencia" style="white-space: nowrap;<?php echo $sStyleReadInp_evidencia; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-evidencia" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_evidencia_obj" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="evidencia[]" id="id_sc_field_evidencia" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<span id="chk_ajax_img_evidencia"<?php if ($this->nmgp_opcao == "novo" || empty($evidencia)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="evidencia_limpa" value="<?php echo $evidencia_limpa . '" '; if ($evidencia_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="evidencia_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_sc_dragdrop_evidencia" class="scFormDataDragNDrop"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragimg'] ?></div>
<div id="id_img_loader_evidencia" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_evidencia" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_evidencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_evidencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
