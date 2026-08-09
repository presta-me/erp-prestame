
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
  scEventControl_data["fvc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fev1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pef" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fef2575" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fet" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["interpretacion_resultados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["informe_medico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fvc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fvc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fev1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fev1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pef" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pef" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fef2575" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fef2575" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fet" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fet" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["interpretacion_resultados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["interpretacion_resultados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["informe_medico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["informe_medico" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_espirometria' + iSeqRow).bind('change', function() { sc_gs_form_espirometria_id_espirometria_onchange(this, iSeqRow) });
  $('#id_sc_field_consulta' + iSeqRow).bind('change', function() { sc_gs_form_espirometria_consulta_onchange(this, iSeqRow) });
  $('#id_sc_field_control' + iSeqRow).bind('change', function() { sc_gs_form_espirometria_control_onchange(this, iSeqRow) });
  $('#id_sc_field_fvc' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_fvc_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_form_espirometria_fvc_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_espirometria_fvc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fev1' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_fev1_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_gs_form_espirometria_fev1_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_form_espirometria_fev1_onfocus(this, iSeqRow) });
  $('#id_sc_field_pef' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_pef_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_form_espirometria_pef_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_espirometria_pef_onfocus(this, iSeqRow) });
  $('#id_sc_field_fef2575' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_fef2575_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_gs_form_espirometria_fef2575_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_gs_form_espirometria_fef2575_onfocus(this, iSeqRow) });
  $('#id_sc_field_fet' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_fet_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_gs_form_espirometria_fet_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_form_espirometria_fet_onfocus(this, iSeqRow) });
  $('#id_sc_field_interpretacion_resultados' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_interpretacion_resultados_onblur(this, iSeqRow) })
                                                       .bind('change', function() { sc_gs_form_espirometria_interpretacion_resultados_onchange(this, iSeqRow) })
                                                       .bind('focus', function() { sc_gs_form_espirometria_interpretacion_resultados_onfocus(this, iSeqRow) });
  $('#id_sc_field_informe_medico' + iSeqRow).bind('blur', function() { sc_gs_form_espirometria_informe_medico_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_gs_form_espirometria_informe_medico_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_gs_form_espirometria_informe_medico_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-interpretacion_resultados' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_gs_form_espirometria_id_espirometria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_consulta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_fvc_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_fvc();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_fvc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_fvc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_fev1_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_fev1();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_fev1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_fev1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_pef_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_pef();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_pef_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_pef_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_fef2575_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_fef2575();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_fef2575_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_fef2575_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_fet_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_fet();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_fet_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_fet_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_interpretacion_resultados_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_interpretacion_resultados();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_interpretacion_resultados_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_interpretacion_resultados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_form_espirometria_informe_medico_onblur(oThis, iSeqRow) {
  do_ajax_gs_form_espirometria_validate_informe_medico();
  scCssBlur(oThis);
}

function sc_gs_form_espirometria_informe_medico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_gs_form_espirometria_informe_medico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fvc", "", status);
	displayChange_field("fev1", "", status);
	displayChange_field("pef", "", status);
	displayChange_field("fef2575", "", status);
	displayChange_field("fet", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("interpretacion_resultados", "", status);
	displayChange_field("informe_medico", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fvc(row, status);
	displayChange_field_fev1(row, status);
	displayChange_field_pef(row, status);
	displayChange_field_fef2575(row, status);
	displayChange_field_fet(row, status);
	displayChange_field_interpretacion_resultados(row, status);
	displayChange_field_informe_medico(row, status);
}

function displayChange_field(field, row, status) {
	if ("fvc" == field) {
		displayChange_field_fvc(row, status);
	}
	if ("fev1" == field) {
		displayChange_field_fev1(row, status);
	}
	if ("pef" == field) {
		displayChange_field_pef(row, status);
	}
	if ("fef2575" == field) {
		displayChange_field_fef2575(row, status);
	}
	if ("fet" == field) {
		displayChange_field_fet(row, status);
	}
	if ("interpretacion_resultados" == field) {
		displayChange_field_interpretacion_resultados(row, status);
	}
	if ("informe_medico" == field) {
		displayChange_field_informe_medico(row, status);
	}
}

function displayChange_field_fvc(row, status) {
}

function displayChange_field_fev1(row, status) {
}

function displayChange_field_pef(row, status) {
}

function displayChange_field_fef2575(row, status) {
}

function displayChange_field_fet(row, status) {
}

function displayChange_field_interpretacion_resultados(row, status) {
}

function displayChange_field_informe_medico(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_form_espirometria_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'gs_form_espirometria')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

