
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
  scEventControl_data["icon" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proceso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parametro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sede" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retornojavascript" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["art" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sub_c" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["icon" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["icon" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proceso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proceso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parametro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parametro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sede" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retornojavascript" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retornojavascript" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["art" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["art" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sub_c" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sub_c" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("proceso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("parametro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sub_c" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("proceso" + iSeq == fieldName) {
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
  $('#id_sc_field_proceso' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_proceso_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_control_inconsistencias_proceso_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_inconsistencias_proceso_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_nom_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_control_inconsistencias_nom_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_inconsistencias_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_cant_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_control_inconsistencias_cant_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_inconsistencias_cant_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_causa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_inconsistencias_causa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_inconsistencias_causa_onfocus(this, iSeqRow) });
  $('#id_sc_field_prov' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_prov_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_control_inconsistencias_prov_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_inconsistencias_prov_onfocus(this, iSeqRow) });
  $('#id_sc_field_sede' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_sede_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_control_inconsistencias_sede_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_inconsistencias_sede_onfocus(this, iSeqRow) });
  $('#id_sc_field_icon' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_icon_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_control_inconsistencias_icon_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_inconsistencias_icon_onfocus(this, iSeqRow) });
  $('#id_sc_field_retornojavascript' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_retornojavascript_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_control_inconsistencias_retornojavascript_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_inconsistencias_retornojavascript_onfocus(this, iSeqRow) });
  $('#id_sc_field_art' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_art_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_control_inconsistencias_art_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_control_inconsistencias_art_onfocus(this, iSeqRow) });
  $('#id_sc_field_factu' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_factu_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_inconsistencias_factu_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_inconsistencias_factu_onfocus(this, iSeqRow) });
  $('#id_sc_field_parametro' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_parametro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_control_inconsistencias_parametro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_inconsistencias_parametro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_control_inconsistencias_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_control_inconsistencias_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_control_inconsistencias_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_control_inconsistencias_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_sub_c' + iSeqRow).bind('blur', function() { sc_control_inconsistencias_sub_c_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_control_inconsistencias_sub_c_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_control_inconsistencias_sub_c_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_inconsistencias_proceso_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_proceso();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_proceso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_control_inconsistencias_event_proceso_onchange();
}

function sc_control_inconsistencias_proceso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_nom_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_nom();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_cant_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_cant();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_cant_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_cant_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_causa_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_causa();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_causa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_causa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_prov_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_prov();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_prov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_prov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_sede_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_sede();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_sede_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_sede_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_icon_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_icon();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_icon_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_icon_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_retornojavascript_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_retornojavascript();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_retornojavascript_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_retornojavascript_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_art_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_art();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_art_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_art_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_factu_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_factu();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_factu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_factu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_parametro_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_parametro();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_parametro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_parametro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_inconsistencias_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_prefijo();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_control_inconsistencias_sub_c_onblur(oThis, iSeqRow) {
  do_ajax_control_inconsistencias_validate_sub_c();
  scCssBlur(oThis);
}

function sc_control_inconsistencias_sub_c_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_control_inconsistencias_sub_c_onfocus(oThis, iSeqRow) {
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
	if ("2" == block) {
		displayChange_block_2(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("icon", "", status);
	displayChange_field("nom", "", status);
	displayChange_field("cant", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("proceso", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("parametro", "", status);
	displayChange_field("causa", "", status);
	displayChange_field("prov", "", status);
	displayChange_field("sede", "", status);
	displayChange_field("retornojavascript", "", status);
	displayChange_field("art", "", status);
	displayChange_field("factu", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("sub_c", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_icon(row, status);
	displayChange_field_nom(row, status);
	displayChange_field_cant(row, status);
	displayChange_field_proceso(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_parametro(row, status);
	displayChange_field_causa(row, status);
	displayChange_field_prov(row, status);
	displayChange_field_sede(row, status);
	displayChange_field_retornojavascript(row, status);
	displayChange_field_art(row, status);
	displayChange_field_factu(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_sub_c(row, status);
}

function displayChange_field(field, row, status) {
	if ("icon" == field) {
		displayChange_field_icon(row, status);
	}
	if ("nom" == field) {
		displayChange_field_nom(row, status);
	}
	if ("cant" == field) {
		displayChange_field_cant(row, status);
	}
	if ("proceso" == field) {
		displayChange_field_proceso(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("parametro" == field) {
		displayChange_field_parametro(row, status);
	}
	if ("causa" == field) {
		displayChange_field_causa(row, status);
	}
	if ("prov" == field) {
		displayChange_field_prov(row, status);
	}
	if ("sede" == field) {
		displayChange_field_sede(row, status);
	}
	if ("retornojavascript" == field) {
		displayChange_field_retornojavascript(row, status);
	}
	if ("art" == field) {
		displayChange_field_art(row, status);
	}
	if ("factu" == field) {
		displayChange_field_factu(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("sub_c" == field) {
		displayChange_field_sub_c(row, status);
	}
}

function displayChange_field_icon(row, status) {
}

function displayChange_field_nom(row, status) {
}

function displayChange_field_cant(row, status) {
}

function displayChange_field_proceso(row, status) {
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_parametro(row, status) {
}

function displayChange_field_causa(row, status) {
}

function displayChange_field_prov(row, status) {
}

function displayChange_field_sede(row, status) {
}

function displayChange_field_retornojavascript(row, status) {
}

function displayChange_field_art(row, status) {
}

function displayChange_field_factu(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_sub_c(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_inconsistencias_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'control_inconsistencias')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

