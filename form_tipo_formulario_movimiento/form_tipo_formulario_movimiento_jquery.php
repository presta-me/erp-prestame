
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_formulario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_movimiento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_formulario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_formulario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_movimiento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_movimiento_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["change"]) {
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
  if ("id_formulario_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_movimiento_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_movimiento_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_tipo_formulario_movimiento_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_tipo_formulario_movimiento_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_formulario_' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_movimiento_id_formulario__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tipo_formulario_movimiento_id_formulario__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tipo_formulario_movimiento_id_formulario__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_movimiento_' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_movimiento_id_movimiento__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tipo_formulario_movimiento_id_movimiento__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tipo_formulario_movimiento_id_movimiento__onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_' + iSeqRow).bind('blur', function() { sc_form_tipo_formulario_movimiento_estado__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_tipo_formulario_movimiento_estado__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_tipo_formulario_movimiento_estado__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_tipo_formulario_movimiento_id__onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_movimiento_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_formulario__onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_movimiento_validate_id_formulario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_formulario__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_formulario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_movimiento__onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_movimiento_validate_id_movimiento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_movimiento__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_tipo_formulario_movimiento_id_movimiento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_estado__onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_formulario_movimiento_validate_estado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_tipo_formulario_movimiento_estado__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_tipo_formulario_movimiento_estado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_", "", status);
	displayChange_field("id_formulario_", "", status);
	displayChange_field("id_movimiento_", "", status);
	displayChange_field("estado_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_(row, status);
	displayChange_field_id_formulario_(row, status);
	displayChange_field_id_movimiento_(row, status);
	displayChange_field_estado_(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
	if ("id_formulario_" == field) {
		displayChange_field_id_formulario_(row, status);
	}
	if ("id_movimiento_" == field) {
		displayChange_field_id_movimiento_(row, status);
	}
	if ("estado_" == field) {
		displayChange_field_estado_(row, status);
	}
}

function displayChange_field_id_(row, status) {
}

function displayChange_field_id_formulario_(row, status) {
}

function displayChange_field_id_movimiento_(row, status) {
}

function displayChange_field_estado_(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tipo_formulario_movimiento_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(39);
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

