
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

} // scJQGeneralAdd

function scFocusField(sField) {
  var $oField = $('#id_sc_field_' + sField);

  if (0 == $oField.length) {
    $oField = $('input[name=' + sField + ']');
  }

  if (0 == $oField.length && document.F1.elements[sField]) {
    $oField = $(document.F1.elements[sField]);
  }

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
  }
  else {
    setTimeout(function() { scSetFocusOnField($oField); }, 500);
  }
} // scFocusField

function scSetFocusOnField($oField) {
  if ($oField.length > 0 && $oField[0].offsetHeight > 0 && $oField[0].offsetWidth > 0 && !$oField[0].disabled) {
    $oField[0].focus();
    return true;
  }
  return false;
} // scSetFocusOnField

function scEventControl_init(iSeqRow) {
  scEventControl_data["experiencias_estudios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["problemas_afectivos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["particularidades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["problemas_legales" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["habitos_intereses" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["eleccion_profesion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ambiente_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["experiencias_estudios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["experiencias_estudios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["problemas_afectivos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["problemas_afectivos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["particularidades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["particularidades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["problemas_legales" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["problemas_legales" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["habitos_intereses" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["habitos_intereses" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["eleccion_profesion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["eleccion_profesion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ambiente_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ambiente_social" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
          scEventControl_data[sFieldName]["change"] = false;
        }
  }
} // scEventControl_onBlur

function scEventControl_onChange(sFieldName) {
  scEventControl_data[sFieldName]["change"] = false;
} // scEventControl_onChange

function scEventControl_onAutocomp(sFieldName) {
  scEventControl_data[sFieldName]["autocomp"] = false;
} // scEventControl_onChange

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_personal' + iSeqRow).bind('change', function() { sc_gs_form_np_personalysocial_id_personal_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_np_personalysocial_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_np_personalysocial_control_onchange(this, iSeqRow) });
  $('#id_sc_field_experiencias_estudios' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_experiencias_estudios_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_gs_form_np_personalysocial_experiencias_estudios_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_gs_form_np_personalysocial_experiencias_estudios_onfocus(this, iSeqRow) });
  $('#id_sc_field_problemas_afectivos' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_problemas_afectivos_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_gs_form_np_personalysocial_problemas_afectivos_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_gs_form_np_personalysocial_problemas_afectivos_onfocus(this, iSeqRow) });
  $('#id_sc_field_particularidades' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_particularidades_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_gs_form_np_personalysocial_particularidades_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_gs_form_np_personalysocial_particularidades_onfocus(this, iSeqRow) });
  $('#id_sc_field_problemas_legales' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_problemas_legales_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_np_personalysocial_problemas_legales_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_np_personalysocial_problemas_legales_onfocus(this, iSeqRow) });
  $('#id_sc_field_habitos_intereses' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_habitos_intereses_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_gs_form_np_personalysocial_habitos_intereses_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_gs_form_np_personalysocial_habitos_intereses_onfocus(this, iSeqRow) });
  $('#id_sc_field_eleccion_profesion' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_eleccion_profesion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_gs_form_np_personalysocial_eleccion_profesion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_gs_form_np_personalysocial_eleccion_profesion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ambiente_social' + iSeqRow).bind('blur', function() { sc_gs_form_np_personalysocial_ambiente_social_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_gs_form_np_personalysocial_ambiente_social_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_gs_form_np_personalysocial_ambiente_social_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_form_np_personalysocial_id_personal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_experiencias_estudios_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_experiencias_estudios();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_experiencias_estudios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_experiencias_estudios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_problemas_afectivos_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_problemas_afectivos();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_problemas_afectivos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_problemas_afectivos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_particularidades_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_particularidades();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_particularidades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_particularidades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_problemas_legales_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_problemas_legales();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_problemas_legales_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_problemas_legales_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_habitos_intereses_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_habitos_intereses();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_habitos_intereses_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_habitos_intereses_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_eleccion_profesion_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_eleccion_profesion();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_eleccion_profesion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_eleccion_profesion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_np_personalysocial_ambiente_social_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_np_personalysocial_validate_ambiente_social();
  scCssBlur(oThis);
}

function sc_gs_form_np_personalysocial_ambiente_social_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_np_personalysocial_ambiente_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("experiencias_estudios", "", status);
	displayChange_field("problemas_afectivos", "", status);
	displayChange_field("particularidades", "", status);
	displayChange_field("problemas_legales", "", status);
	displayChange_field("habitos_intereses", "", status);
	displayChange_field("eleccion_profesion", "", status);
	displayChange_field("ambiente_social", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_experiencias_estudios(row, status);
	displayChange_field_problemas_afectivos(row, status);
	displayChange_field_particularidades(row, status);
	displayChange_field_problemas_legales(row, status);
	displayChange_field_habitos_intereses(row, status);
	displayChange_field_eleccion_profesion(row, status);
	displayChange_field_ambiente_social(row, status);
}

function displayChange_field(field, row, status) {
	if ("experiencias_estudios" == field) {
		displayChange_field_experiencias_estudios(row, status);
	}
	if ("problemas_afectivos" == field) {
		displayChange_field_problemas_afectivos(row, status);
	}
	if ("particularidades" == field) {
		displayChange_field_particularidades(row, status);
	}
	if ("problemas_legales" == field) {
		displayChange_field_problemas_legales(row, status);
	}
	if ("habitos_intereses" == field) {
		displayChange_field_habitos_intereses(row, status);
	}
	if ("eleccion_profesion" == field) {
		displayChange_field_eleccion_profesion(row, status);
	}
	if ("ambiente_social" == field) {
		displayChange_field_ambiente_social(row, status);
	}
}

function displayChange_field_experiencias_estudios(row, status) {
}

function displayChange_field_problemas_afectivos(row, status) {
}

function displayChange_field_particularidades(row, status) {
}

function displayChange_field_problemas_legales(row, status) {
}

function displayChange_field_habitos_intereses(row, status) {
}

function displayChange_field_eleccion_profesion(row, status) {
}

function displayChange_field_ambiente_social(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_np_personalysocial_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_np_personalysocial')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

