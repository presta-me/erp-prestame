<div id="form_res_insumo_mob_form6" style='<?php echo ($this->tabCssClass["form_res_insumo_mob_form6"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['video']))
           {
               $this->nmgp_cmp_readonly['video'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['foto1']))
    {
        $this->nm_new_label['foto1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $foto1 = $this->foto1;
   $sStyleHidden_foto1 = '';
   if (isset($this->nmgp_cmp_hidden['foto1']) && $this->nmgp_cmp_hidden['foto1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['foto1']);
       $sStyleHidden_foto1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_foto1 = 'display: none;';
   $sStyleReadInp_foto1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['foto1']) && $this->nmgp_cmp_readonly['foto1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['foto1']);
       $sStyleReadLab_foto1 = '';
       $sStyleReadInp_foto1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['foto1']) && $this->nmgp_cmp_hidden['foto1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="foto1" value="<?php echo $this->form_encode_input($foto1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_foto1_line" id="hidden_field_data_foto1" style="<?php echo $sStyleHidden_foto1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_foto1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_foto1_label" style=""><span id="id_label_foto1"><?php echo $this->nm_new_label['foto1']; ?></span></span><br><span id="id_sc_mucontrol_foto1">
<span class="fileinput-button fileinput-button-padding scButton_default" >
 <span><?php echo $this->Ini->Nm_lang['lang_add_files'] ?></span>
 <input type="file" title="<?php echo $this->Ini->Nm_lang['lang_add_files'] ?>" name="foto1[]" id="id_sc_field_foto1" multiple  />
</span>
<span title="<?php echo $this->Ini->Nm_lang['lang_start_upload'] ?>" class="btn btn-primary start fileinput-button-padding scButton_default scButtonMultiUploadSend" id="id_sc_submit_foto1">
 <span><?php echo $this->Ini->Nm_lang['lang_start_upload'] ?></span>
</span>
</span>
<br style="clear: both" />
<div id="id_sc_dragdrop_foto1" class="scFormDataDragNDrop" ><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragimg'] ?></div>
<input type="hidden" name="ul_info_foto1" />
<div id="id_img_loader_foto1" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_foto1" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /><div id="id_sc_loaded_foto1"><?php if (isset($this->NM_ajax_info['fldList']['foto1']['mulHtml'])) { echo $this->NM_ajax_info['fldList']['foto1']['mulHtml']; } ?></div>
<div id="id_sc_upload_done_foto1">
<?php
if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_foto1) && '' != $this->ul_info_foto1)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_foto1);
    foreach ($aTmpUploads as $i => $aTmpUploadInfo)
    {
        $aTmpUploadParts = explode('@sci@', $aTmpUploadInfo);
?>
<table id='id_sc_fileok_foto1_<?php echo $i + 1; ?>' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_foto1' style='padding: 1px 5px 1px 2px; white-space: nowrap'><?php echo $aTmpUploadParts[1]; ?>&nbsp;<a href='javascript:scJQMultiUploadCancel_foto1("<?php echo $i + 1; ?>")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table></div>
<?php
    }
}
?>
</div>
<div id="id_sc_upload_todo_foto1"></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_foto1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_foto1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
