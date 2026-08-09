<div id="form_reunion_actividad_avance_mob_form1" style='<?php echo ($this->tabCssClass["form_reunion_actividad_avance_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_avance']))
   {
       $this->nmgp_cmp_hidden['id_avance'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_actividad']))
   {
       $this->nmgp_cmp_hidden['id_actividad'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_avance']))
           {
               $this->nmgp_cmp_readonly['id_avance'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['avance_doc']))
    {
        $this->nm_new_label['avance_doc'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $avance_doc = $this->avance_doc;
   $sStyleHidden_avance_doc = '';
   if (isset($this->nmgp_cmp_hidden['avance_doc']) && $this->nmgp_cmp_hidden['avance_doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['avance_doc']);
       $sStyleHidden_avance_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_avance_doc = 'display: none;';
   $sStyleReadInp_avance_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['avance_doc']) && $this->nmgp_cmp_readonly['avance_doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['avance_doc']);
       $sStyleReadLab_avance_doc = '';
       $sStyleReadInp_avance_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['avance_doc']) && $this->nmgp_cmp_hidden['avance_doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="avance_doc" value="<?php echo $this->form_encode_input($avance_doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_avance_doc_line" id="hidden_field_data_avance_doc" style="<?php echo $sStyleHidden_avance_doc; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_avance_doc_line" style="vertical-align: top;padding: 0px"><span id="id_sc_mucontrol_avance_doc">
<span class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_add_files'] ?></span>
 <input type="file" title="<?php echo $this->Ini->Nm_lang['lang_add_files'] ?>" name="avance_doc[]" id="id_sc_field_avance_doc" multiple  />
</span>
<span title="<?php echo $this->Ini->Nm_lang['lang_start_upload'] ?>" class="btn btn-primary start fileinput-button-padding scButton_default scButtonMultiUploadSend" id="id_sc_submit_avance_doc">
 <span><?php echo $this->Ini->Nm_lang['lang_start_upload'] ?></span>
</span>
</span>
<br style="clear: both" />
<div id="id_sc_upload_done_avance_doc">
<?php
if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_avance_doc) && '' != $this->ul_info_avance_doc)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_avance_doc);
    foreach ($aTmpUploads as $i => $aTmpUploadInfo)
    {
        $aTmpUploadParts = explode('@sci@', $aTmpUploadInfo);
?>
<table id='id_sc_fileok_avance_doc_<?php echo $i + 1; ?>' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_avance_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'><?php echo $aTmpUploadParts[1]; ?>&nbsp;<a href='javascript:scJQMultiUploadCancel_avance_doc("<?php echo $i + 1; ?>")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table></div>
<?php
    }
}
?>
</div>
<div id="id_sc_upload_todo_avance_doc"></div>
<div id="id_sc_dragdrop_avance_doc" class="scFormDataDragNDrop"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragfile'] ?></div>
<input type="hidden" name="ul_info_avance_doc" />
<div id="id_img_loader_avance_doc" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_avance_doc" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /><div id="id_sc_loaded_avance_doc"><?php if (isset($this->NM_ajax_info['fldList']['avance_doc']['mulHtml'])) { echo $this->NM_ajax_info['fldList']['avance_doc']['mulHtml']; } ?></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_avance_doc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_avance_doc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
