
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
  scEventControl_data["id_maestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empmatriz_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idt_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_maestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_maestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empmatriz_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empmatriz_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["autocomp"]) {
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
  if ("subcentro_" + iSeq == fieldName) {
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
  $('#id_sc_field_idt_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_idt__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_ajuste_inventario_detalle_idt__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_ajuste_inventario_detalle_idt__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_maestro_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_id_maestro__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_ajuste_inventario_detalle_id_maestro__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_ajuste_inventario_detalle_id_maestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_centro_costo__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_ajuste_inventario_detalle_centro_costo__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_ajuste_inventario_detalle_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_tercero__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_ajuste_inventario_detalle_tercero__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_ajuste_inventario_detalle_tercero__onfocus(this, iSeqRow) });
  $('#id_sc_field_empmatriz_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_empmatriz__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ajuste_inventario_detalle_empmatriz__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ajuste_inventario_detalle_empmatriz__onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_' + iSeqRow).bind('blur', function() { sc_form_ajuste_inventario_detalle_subcentro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_ajuste_inventario_detalle_subcentro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_ajuste_inventario_detalle_subcentro__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_ajuste_inventario_detalle_idt__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_idt_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_idt__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_idt__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_id_maestro__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_id_maestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_id_maestro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_id_maestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_centro_costo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_centro_costo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_tercero__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_tercero_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_tercero__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_tercero__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_empmatriz__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_empmatriz_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_empmatriz__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_empmatriz__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_subcentro__onblur(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_validate_subcentro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_ajuste_inventario_detalle_subcentro__onchange(oThis, iSeqRow) {
  do_ajax_form_ajuste_inventario_detalle_event_subcentro__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_ajuste_inventario_detalle_subcentro__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_maestro_", "", status);
	displayChange_field("subcentro_", "", status);
	displayChange_field("tercero_", "", status);
	displayChange_field("centro_costo_", "", status);
	displayChange_field("empmatriz_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_maestro_(row, status);
	displayChange_field_subcentro_(row, status);
	displayChange_field_tercero_(row, status);
	displayChange_field_centro_costo_(row, status);
	displayChange_field_empmatriz_(row, status);
	displayChange_field_idt_(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_maestro_" == field) {
		displayChange_field_id_maestro_(row, status);
	}
	if ("subcentro_" == field) {
		displayChange_field_subcentro_(row, status);
	}
	if ("tercero_" == field) {
		displayChange_field_tercero_(row, status);
	}
	if ("centro_costo_" == field) {
		displayChange_field_centro_costo_(row, status);
	}
	if ("empmatriz_" == field) {
		displayChange_field_empmatriz_(row, status);
	}
	if ("idt_" == field) {
		displayChange_field_idt_(row, status);
	}
}

function displayChange_field_id_maestro_(row, status) {
}

function displayChange_field_subcentro_(row, status) {
}

function displayChange_field_tercero_(row, status) {
}

function displayChange_field_centro_costo_(row, status) {
}

function displayChange_field_empmatriz_(row, status) {
}

function displayChange_field_idt_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_ajuste_inventario_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(38);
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

