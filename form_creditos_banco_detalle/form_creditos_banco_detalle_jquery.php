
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
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["capital_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["interes_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["seguros_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gastos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idcausa_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_cre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idmov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["capital_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["capital_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["interes_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["interes_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguros_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguros_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gastos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gastos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcausa_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcausa_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_cre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_cre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_active_all() {
  for (var i = 1; i < iAjaxNewLine; i++) {
    if (scEventControl_active(i)) {
      return true;
    }
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("estado_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("capital_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("gastos_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("interes_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("seguros_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_id__onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_banco_detalle_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_cre_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_id_cre__onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_creditos_banco_detalle_id_cre__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_fecha__onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_banco_detalle_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_capital_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_capital__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_creditos_banco_detalle_capital__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_banco_detalle_capital__onfocus(this, iSeqRow) });
  $('#id_sc_field_interes_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_interes__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_creditos_banco_detalle_interes__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_banco_detalle_interes__onfocus(this, iSeqRow) });
  $('#id_sc_field_seguros_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_seguros__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_creditos_banco_detalle_seguros__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_banco_detalle_seguros__onfocus(this, iSeqRow) });
  $('#id_sc_field_gastos_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_gastos__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_creditos_banco_detalle_gastos__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_creditos_banco_detalle_gastos__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_total__onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_banco_detalle_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_saldo__onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_banco_detalle_saldo__onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_estado__onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_creditos_banco_detalle_estado__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcausa_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_idcausa__onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_banco_detalle_idcausa__onfocus(this, iSeqRow) });
  $('#id_sc_field_idmov_' + iSeqRow).bind('blur', function() { sc_form_creditos_banco_detalle_idmov__onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_banco_detalle_idmov__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_creditos_banco_detalle_id__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_id_cre__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_id_cre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_id_cre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_capital__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_capital_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_capital__onchange(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_event_capital__onchange(iSeqRow);
}

function sc_form_creditos_banco_detalle_capital__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_interes__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_interes_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_interes__onchange(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_event_interes__onchange(iSeqRow);
}

function sc_form_creditos_banco_detalle_interes__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_seguros__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_seguros_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_seguros__onchange(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_event_seguros__onchange(iSeqRow);
}

function sc_form_creditos_banco_detalle_seguros__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_gastos__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_gastos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_gastos__onchange(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_event_gastos__onchange(iSeqRow);
}

function sc_form_creditos_banco_detalle_gastos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_total__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_saldo__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_saldo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_saldo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_estado__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_estado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_estado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_idcausa__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_idcausa_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_idcausa__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_idmov__onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_banco_detalle_validate_idmov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_creditos_banco_detalle_idmov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_", "", status);
	displayChange_field("capital_", "", status);
	displayChange_field("interes_", "", status);
	displayChange_field("seguros_", "", status);
	displayChange_field("gastos_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("saldo_", "", status);
	displayChange_field("idcausa_", "", status);
	displayChange_field("estado_", "", status);
	displayChange_field("id_cre_", "", status);
	displayChange_field("id_", "", status);
	displayChange_field("idmov_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_(row, status);
	displayChange_field_capital_(row, status);
	displayChange_field_interes_(row, status);
	displayChange_field_seguros_(row, status);
	displayChange_field_gastos_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_saldo_(row, status);
	displayChange_field_idcausa_(row, status);
	displayChange_field_estado_(row, status);
	displayChange_field_id_cre_(row, status);
	displayChange_field_id_(row, status);
	displayChange_field_idmov_(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_" == field) {
		displayChange_field_fecha_(row, status);
	}
	if ("capital_" == field) {
		displayChange_field_capital_(row, status);
	}
	if ("interes_" == field) {
		displayChange_field_interes_(row, status);
	}
	if ("seguros_" == field) {
		displayChange_field_seguros_(row, status);
	}
	if ("gastos_" == field) {
		displayChange_field_gastos_(row, status);
	}
	if ("total_" == field) {
		displayChange_field_total_(row, status);
	}
	if ("saldo_" == field) {
		displayChange_field_saldo_(row, status);
	}
	if ("idcausa_" == field) {
		displayChange_field_idcausa_(row, status);
	}
	if ("estado_" == field) {
		displayChange_field_estado_(row, status);
	}
	if ("id_cre_" == field) {
		displayChange_field_id_cre_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
	if ("idmov_" == field) {
		displayChange_field_idmov_(row, status);
	}
}

function displayChange_field_fecha_(row, status) {
}

function displayChange_field_capital_(row, status) {
}

function displayChange_field_interes_(row, status) {
}

function displayChange_field_seguros_(row, status) {
}

function displayChange_field_gastos_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_saldo_(row, status) {
}

function displayChange_field_idcausa_(row, status) {
}

function displayChange_field_estado_(row, status) {
}

function displayChange_field_id_cre_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function displayChange_field_idmov_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_creditos_banco_detalle_form" + pageNo).hide();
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

