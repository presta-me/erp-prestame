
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
  scEventControl_data["id_tras_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["validation_error_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_tras_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_tras_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["validation_error_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["validation_error_" + iSeqRow]["change"]) {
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
  if ("codigo_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_tras_' + iSeqRow).bind('blur', function() { sc_form_cod_bartraslado_id_tras__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_cod_bartraslado_id_tras__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_cod_bartraslado_id_tras__onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_' + iSeqRow).bind('blur', function() { sc_form_cod_bartraslado_codigo__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_cod_bartraslado_codigo__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_cod_bartraslado_codigo__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_cod_bartraslado_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_cod_bartraslado_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_cod_bartraslado_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_validation_error_' + iSeqRow).bind('blur', function() { sc_form_cod_bartraslado_validation_error__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_cod_bartraslado_validation_error__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_cod_bartraslado_validation_error__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_cod_bartraslado_id_tras__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_bartraslado_validate_id_tras_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_id_tras__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_bartraslado_id_tras__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_codigo__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_bartraslado_validate_codigo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_codigo__onchange(oThis, iSeqRow) {
  do_ajax_form_cod_bartraslado_event_codigo__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_cod_bartraslado_codigo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_bartraslado_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_articulo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_bartraslado_articulo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_validation_error__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_bartraslado_validate_validation_error_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_bartraslado_validation_error__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_bartraslado_validation_error__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_tras_", "", status);
	displayChange_field("articulo_", "", status);
	displayChange_field("codigo_", "", status);
	displayChange_field("validation_error_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_tras_(row, status);
	displayChange_field_articulo_(row, status);
	displayChange_field_codigo_(row, status);
	displayChange_field_validation_error_(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_tras_" == field) {
		displayChange_field_id_tras_(row, status);
	}
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("codigo_" == field) {
		displayChange_field_codigo_(row, status);
	}
	if ("validation_error_" == field) {
		displayChange_field_validation_error_(row, status);
	}
}

function displayChange_field_id_tras_(row, status) {
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_codigo_(row, status) {
}

function displayChange_field_validation_error_(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_cod_bartraslado_form" + pageNo).hide();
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

