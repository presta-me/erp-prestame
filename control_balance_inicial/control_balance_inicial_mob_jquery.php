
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
  scEventControl_data["tipo_puc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["clasificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["expo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_puc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_puc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["clasificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["clasificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["expo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["expo" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_puc" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("clasificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("expo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("clasificacion" + iSeq == fieldName) {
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
  $('#id_sc_field_tipo_puc' + iSeqRow).bind('blur', function() { sc_control_balance_inicial_tipo_puc_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_control_balance_inicial_tipo_puc_onfocus(this, iSeqRow) });
  $('#id_sc_field_clasificacion' + iSeqRow).bind('blur', function() { sc_control_balance_inicial_clasificacion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_control_balance_inicial_clasificacion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_control_balance_inicial_clasificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_ini' + iSeqRow).bind('blur', function() { sc_control_balance_inicial_cuenta_ini_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_balance_inicial_cuenta_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_fin' + iSeqRow).bind('blur', function() { sc_control_balance_inicial_cuenta_fin_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_control_balance_inicial_cuenta_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_expo' + iSeqRow).bind('blur', function() { sc_control_balance_inicial_expo_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_control_balance_inicial_expo_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_balance_inicial_tipo_puc_onblur(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_validate_tipo_puc();
  scCssBlur(oThis);
}

function sc_control_balance_inicial_tipo_puc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_balance_inicial_clasificacion_onblur(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_validate_clasificacion();
  scCssBlur(oThis);
}

function sc_control_balance_inicial_clasificacion_onchange(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_event_clasificacion_onchange();
}

function sc_control_balance_inicial_clasificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_balance_inicial_cuenta_ini_onblur(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_validate_cuenta_ini();
  scCssBlur(oThis);
}

function sc_control_balance_inicial_cuenta_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_balance_inicial_cuenta_fin_onblur(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_validate_cuenta_fin();
  scCssBlur(oThis);
}

function sc_control_balance_inicial_cuenta_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_balance_inicial_expo_onblur(oThis, iSeqRow) {
  do_ajax_control_balance_inicial_mob_validate_expo();
  scCssBlur(oThis);
}

function sc_control_balance_inicial_expo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("tipo_puc", "", status);
	displayChange_field("clasificacion", "", status);
	displayChange_field("cuenta_ini", "", status);
	displayChange_field("cuenta_fin", "", status);
	displayChange_field("expo", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_puc(row, status);
	displayChange_field_clasificacion(row, status);
	displayChange_field_cuenta_ini(row, status);
	displayChange_field_cuenta_fin(row, status);
	displayChange_field_expo(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_puc" == field) {
		displayChange_field_tipo_puc(row, status);
	}
	if ("clasificacion" == field) {
		displayChange_field_clasificacion(row, status);
	}
	if ("cuenta_ini" == field) {
		displayChange_field_cuenta_ini(row, status);
	}
	if ("cuenta_fin" == field) {
		displayChange_field_cuenta_fin(row, status);
	}
	if ("expo" == field) {
		displayChange_field_expo(row, status);
	}
}

function displayChange_field_tipo_puc(row, status) {
}

function displayChange_field_clasificacion(row, status) {
}

function displayChange_field_cuenta_ini(row, status) {
}

function displayChange_field_cuenta_fin(row, status) {
}

function displayChange_field_expo(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_balance_inicial_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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

