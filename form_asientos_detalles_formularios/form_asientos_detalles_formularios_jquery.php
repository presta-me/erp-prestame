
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
  scEventControl_data["cuenta_asi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idpuc_cta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idasiento_formulario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["maestro_asi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cuenta_asi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_asi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idpuc_cta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idpuc_cta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idasiento_formulario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idasiento_formulario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["maestro_asi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["maestro_asi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_asi" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_idasiento_formulario' + iSeqRow).bind('blur', function() { sc_form_asientos_detalles_formularios_idasiento_formulario_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_asientos_detalles_formularios_idasiento_formulario_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_asientos_detalles_formularios_idasiento_formulario_onfocus(this, iSeqRow) });
  $('#id_sc_field_maestro_asi' + iSeqRow).bind('blur', function() { sc_form_asientos_detalles_formularios_maestro_asi_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_asientos_detalles_formularios_maestro_asi_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_asientos_detalles_formularios_maestro_asi_onfocus(this, iSeqRow) });
  $('#id_sc_field_idformulario_asi' + iSeqRow).bind('change', function() { sc_form_asientos_detalles_formularios_idformulario_asi_onchange(this, iSeqRow) });
  $('#id_sc_field_cuenta_asi' + iSeqRow).bind('blur', function() { sc_form_asientos_detalles_formularios_cuenta_asi_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_asientos_detalles_formularios_cuenta_asi_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_asientos_detalles_formularios_cuenta_asi_onfocus(this, iSeqRow) });
  $('#id_sc_field_debito_asi' + iSeqRow).bind('change', function() { sc_form_asientos_detalles_formularios_debito_asi_onchange(this, iSeqRow) });
  $('#id_sc_field_credito_asi' + iSeqRow).bind('change', function() { sc_form_asientos_detalles_formularios_credito_asi_onchange(this, iSeqRow) });
  $('#id_sc_field_caso' + iSeqRow).bind('change', function() { sc_form_asientos_detalles_formularios_caso_onchange(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('change', function() { sc_form_asientos_detalles_formularios_tercero_onchange(this, iSeqRow) });
  $('#id_sc_field_idpuc_cta' + iSeqRow).bind('blur', function() { sc_form_asientos_detalles_formularios_idpuc_cta_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_asientos_detalles_formularios_idpuc_cta_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_asientos_detalles_formularios_idpuc_cta_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_asientos_detalles_formularios_idasiento_formulario_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalles_formularios_validate_idasiento_formulario();
  scCssBlur(oThis);
}

function sc_form_asientos_detalles_formularios_idasiento_formulario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_idasiento_formulario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_detalles_formularios_maestro_asi_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalles_formularios_validate_maestro_asi();
  scCssBlur(oThis);
}

function sc_form_asientos_detalles_formularios_maestro_asi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_maestro_asi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_asientos_detalles_formularios_idformulario_asi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_cuenta_asi_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalles_formularios_validate_cuenta_asi();
  scCssBlur(oThis);
}

function sc_form_asientos_detalles_formularios_cuenta_asi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_cuenta_asi_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_asientos_detalles_formularios_debito_asi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_credito_asi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_caso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_tercero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_idpuc_cta_onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalles_formularios_validate_idpuc_cta();
  scCssBlur(oThis);
}

function sc_form_asientos_detalles_formularios_idpuc_cta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalles_formularios_idpuc_cta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("cuenta_asi", "", status);
	displayChange_field("idpuc_cta", "", status);
	displayChange_field("idasiento_formulario", "", status);
	displayChange_field("maestro_asi", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cuenta_asi(row, status);
	displayChange_field_idpuc_cta(row, status);
	displayChange_field_idasiento_formulario(row, status);
	displayChange_field_maestro_asi(row, status);
}

function displayChange_field(field, row, status) {
	if ("cuenta_asi" == field) {
		displayChange_field_cuenta_asi(row, status);
	}
	if ("idpuc_cta" == field) {
		displayChange_field_idpuc_cta(row, status);
	}
	if ("idasiento_formulario" == field) {
		displayChange_field_idasiento_formulario(row, status);
	}
	if ("maestro_asi" == field) {
		displayChange_field_maestro_asi(row, status);
	}
}

function displayChange_field_cuenta_asi(row, status) {
}

function displayChange_field_idpuc_cta(row, status) {
}

function displayChange_field_idasiento_formulario(row, status) {
}

function displayChange_field_maestro_asi(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_asientos_detalles_formularios_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(42);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_asientos_detalles_formularios')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

