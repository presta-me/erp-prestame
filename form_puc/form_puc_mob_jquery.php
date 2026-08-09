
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
  scEventControl_data["cuenta_cmp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["naturaleza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_result" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplica_ica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cuenta_cmp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_cmp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["naturaleza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["naturaleza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_result" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_result" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_ica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_ica" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("naturaleza" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_cuenta' + iSeqRow).bind('blur', function() { sc_form_puc_cuenta_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_puc_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_puc_descripcion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_puc_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_naturaleza' + iSeqRow).bind('blur', function() { sc_form_puc_naturaleza_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_puc_naturaleza_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo' + iSeqRow).bind('blur', function() { sc_form_puc_grupo_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_puc_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_cmp' + iSeqRow).bind('blur', function() { sc_form_puc_cuenta_cmp_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_puc_cuenta_cmp_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_result' + iSeqRow).bind('blur', function() { sc_form_puc_estado_result_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_puc_estado_result_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_ica' + iSeqRow).bind('blur', function() { sc_form_puc_aplica_ica_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_puc_aplica_ica_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_puc_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_cuenta();
  scCssBlur(oThis);
}

function sc_form_puc_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_puc_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_naturaleza_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_naturaleza();
  scCssBlur(oThis);
}

function sc_form_puc_naturaleza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_grupo_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_grupo();
  scCssBlur(oThis);
}

function sc_form_puc_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_cuenta_cmp_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_cuenta_cmp();
  scCssBlur(oThis);
}

function sc_form_puc_cuenta_cmp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_estado_result_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_estado_result();
  scCssBlur(oThis);
}

function sc_form_puc_estado_result_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_puc_aplica_ica_onblur(oThis, iSeqRow) {
  do_ajax_form_puc_mob_validate_aplica_ica();
  scCssBlur(oThis);
}

function sc_form_puc_aplica_ica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("cuenta_cmp", "", status);
	displayChange_field("cuenta", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("naturaleza", "", status);
	displayChange_field("grupo", "", status);
	displayChange_field("estado_result", "", status);
	displayChange_field("aplica_ica", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cuenta_cmp(row, status);
	displayChange_field_cuenta(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_naturaleza(row, status);
	displayChange_field_grupo(row, status);
	displayChange_field_estado_result(row, status);
	displayChange_field_aplica_ica(row, status);
}

function displayChange_field(field, row, status) {
	if ("cuenta_cmp" == field) {
		displayChange_field_cuenta_cmp(row, status);
	}
	if ("cuenta" == field) {
		displayChange_field_cuenta(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("naturaleza" == field) {
		displayChange_field_naturaleza(row, status);
	}
	if ("grupo" == field) {
		displayChange_field_grupo(row, status);
	}
	if ("estado_result" == field) {
		displayChange_field_estado_result(row, status);
	}
	if ("aplica_ica" == field) {
		displayChange_field_aplica_ica(row, status);
	}
}

function displayChange_field_cuenta_cmp(row, status) {
}

function displayChange_field_cuenta(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_naturaleza(row, status) {
}

function displayChange_field_grupo(row, status) {
}

function displayChange_field_estado_result(row, status) {
}

function displayChange_field_aplica_ica(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_puc_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(20);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

