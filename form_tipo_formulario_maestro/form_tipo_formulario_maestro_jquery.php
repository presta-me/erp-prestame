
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
  scEventControl_data["id_formulario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_fuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consecutivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["auto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_formulario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_formulario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_fuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_fuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["auto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["auto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijos" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_formulario" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_fuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_mov" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_fuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_tipo_formulario_maestro_id_onchange(this, iSeqRow) });
  $('#id_sc_field_id_formulario' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_id_formulario_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_tipo_formulario_maestro_id_formulario_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_tipo_formulario_maestro_id_formulario_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_fuente' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_id_fuente_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tipo_formulario_maestro_id_fuente_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tipo_formulario_maestro_id_fuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_mov' + iSeqRow).bind('change', function() { sc_form_tipo_formulario_maestro_id_mov_onchange(this, iSeqRow) });
  $('#id_sc_field_auto' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_auto_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_tipo_formulario_maestro_auto_onchange(this, iSeqRow) })
                                  .bind('click', function() { sc_form_tipo_formulario_maestro_auto_onclick(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_tipo_formulario_maestro_auto_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_consecutivo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_tipo_formulario_maestro_consecutivo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tipo_formulario_maestro_consecutivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tipo_formulario_maestro_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tipo_formulario_maestro_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijos' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_maestro_prefijos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_tipo_formulario_maestro_prefijos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_tipo_formulario_maestro_prefijos_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-auto' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_tipo_formulario_maestro_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_id_formulario_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_id_formulario();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_id_formulario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_tipo_formulario_maestro_refresh_id_formulario();
}

function sc_form_tipo_formulario_maestro_id_formulario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_formulario_maestro_id_fuente_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_id_fuente();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_id_fuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_tipo_formulario_maestro_event_id_fuente_onchange();
}

function sc_form_tipo_formulario_maestro_id_fuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_formulario_maestro_id_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_auto_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_auto();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_auto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_auto_onclick(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_event_auto_onclick();
}

function sc_form_tipo_formulario_maestro_auto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_formulario_maestro_consecutivo_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_consecutivo();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_consecutivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_consecutivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_formulario_maestro_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_formulario_maestro_prefijos_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_maestro_validate_prefijos();
  scCssBlur(oThis);
}

function sc_form_tipo_formulario_maestro_prefijos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_formulario_maestro_prefijos_onfocus(oThis, iSeqRow) {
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
	displayChange_field("id_formulario", "", status);
	displayChange_field("id_fuente", "", status);
	displayChange_field("consecutivo", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("auto", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("prefijos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_formulario(row, status);
	displayChange_field_id_fuente(row, status);
	displayChange_field_consecutivo(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_auto(row, status);
	displayChange_field_prefijos(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_formulario" == field) {
		displayChange_field_id_formulario(row, status);
	}
	if ("id_fuente" == field) {
		displayChange_field_id_fuente(row, status);
	}
	if ("consecutivo" == field) {
		displayChange_field_consecutivo(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("auto" == field) {
		displayChange_field_auto(row, status);
	}
	if ("prefijos" == field) {
		displayChange_field_prefijos(row, status);
	}
}

function displayChange_field_id_formulario(row, status) {
}

function displayChange_field_id_fuente(row, status) {
}

function displayChange_field_consecutivo(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_auto(row, status) {
}

function displayChange_field_prefijos(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_tipo_formulario_prefijo")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_tipo_formulario_prefijo")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tipo_formulario_maestro_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_tipo_formulario_maestro')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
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

