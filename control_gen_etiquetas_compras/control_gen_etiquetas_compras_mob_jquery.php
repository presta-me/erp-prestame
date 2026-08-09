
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
  scEventControl_data["causacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_cau" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causacion_refe" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiene_cant_exacta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_refe_cau" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["causacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_cau" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_cau" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causacion_refe" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causacion_refe" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiene_cant_exacta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiene_cant_exacta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_refe_cau" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_refe_cau" + iSeqRow]["change"]) {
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
  $('#id_sc_field_causacion' + iSeqRow).bind('blur', function() { sc_control_gen_etiquetas_compras_causacion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_control_gen_etiquetas_compras_causacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_cau' + iSeqRow).bind('blur', function() { sc_control_gen_etiquetas_compras_cantidad_cau_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_control_gen_etiquetas_compras_cantidad_cau_onfocus(this, iSeqRow) });
  $('#id_sc_field_causacion_refe' + iSeqRow).bind('blur', function() { sc_control_gen_etiquetas_compras_causacion_refe_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_control_gen_etiquetas_compras_causacion_refe_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_refe_cau' + iSeqRow).bind('blur', function() { sc_control_gen_etiquetas_compras_cantidad_refe_cau_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_gen_etiquetas_compras_cantidad_refe_cau_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiene_cant_exacta' + iSeqRow).bind('blur', function() { sc_control_gen_etiquetas_compras_tiene_cant_exacta_onblur(this, iSeqRow) })
                                               .bind('click', function() { sc_control_gen_etiquetas_compras_tiene_cant_exacta_onclick(this, iSeqRow) })
                                               .bind('focus', function() { sc_control_gen_etiquetas_compras_tiene_cant_exacta_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_control_gen_etiquetas_compras_causacion_onblur(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_validate_causacion();
  scCssBlur(oThis);
}

function sc_control_gen_etiquetas_compras_causacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_gen_etiquetas_compras_cantidad_cau_onblur(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_validate_cantidad_cau();
  scCssBlur(oThis);
}

function sc_control_gen_etiquetas_compras_cantidad_cau_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_gen_etiquetas_compras_causacion_refe_onblur(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_validate_causacion_refe();
  scCssBlur(oThis);
}

function sc_control_gen_etiquetas_compras_causacion_refe_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_gen_etiquetas_compras_cantidad_refe_cau_onblur(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_validate_cantidad_refe_cau();
  scCssBlur(oThis);
}

function sc_control_gen_etiquetas_compras_cantidad_refe_cau_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_control_gen_etiquetas_compras_tiene_cant_exacta_onblur(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_validate_tiene_cant_exacta();
  scCssBlur(oThis);
}

function sc_control_gen_etiquetas_compras_tiene_cant_exacta_onclick(oThis, iSeqRow) {
  do_ajax_control_gen_etiquetas_compras_mob_event_tiene_cant_exacta_onclick();
}

function sc_control_gen_etiquetas_compras_tiene_cant_exacta_onfocus(oThis, iSeqRow) {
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
	displayChange_field("causacion", "", status);
	displayChange_field("cantidad_cau", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("causacion_refe", "", status);
	displayChange_field("tiene_cant_exacta", "", status);
	displayChange_field("cantidad_refe_cau", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_causacion(row, status);
	displayChange_field_cantidad_cau(row, status);
	displayChange_field_causacion_refe(row, status);
	displayChange_field_tiene_cant_exacta(row, status);
	displayChange_field_cantidad_refe_cau(row, status);
}

function displayChange_field(field, row, status) {
	if ("causacion" == field) {
		displayChange_field_causacion(row, status);
	}
	if ("cantidad_cau" == field) {
		displayChange_field_cantidad_cau(row, status);
	}
	if ("causacion_refe" == field) {
		displayChange_field_causacion_refe(row, status);
	}
	if ("tiene_cant_exacta" == field) {
		displayChange_field_tiene_cant_exacta(row, status);
	}
	if ("cantidad_refe_cau" == field) {
		displayChange_field_cantidad_refe_cau(row, status);
	}
}

function displayChange_field_causacion(row, status) {
}

function displayChange_field_cantidad_cau(row, status) {
}

function displayChange_field_causacion_refe(row, status) {
}

function displayChange_field_tiene_cant_exacta(row, status) {
}

function displayChange_field_cantidad_refe_cau(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_control_gen_etiquetas_compras_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(41);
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

