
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
  scEventControl_data["articulo_cod_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codigo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inv_inicial_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocosto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo_cod_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_cod_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codigo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codigo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inv_inicial_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inv_inicial_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocosto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocosto_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_articulo_cod_' + iSeqRow).bind('blur', function() { sc_form_cod_barr_inicial_articulo_cod__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_cod_barr_inicial_articulo_cod__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_cod_barr_inicial_articulo_cod__onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_' + iSeqRow).bind('blur', function() { sc_form_cod_barr_inicial_codigo__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_cod_barr_inicial_codigo__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_cod_barr_inicial_codigo__onfocus(this, iSeqRow) });
  $('#id_sc_field_inv_inicial_' + iSeqRow).bind('blur', function() { sc_form_cod_barr_inicial_inv_inicial__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_cod_barr_inicial_inv_inicial__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_cod_barr_inicial_inv_inicial__onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto_' + iSeqRow).bind('blur', function() { sc_form_cod_barr_inicial_centrocosto__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_cod_barr_inicial_centrocosto__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_cod_barr_inicial_centrocosto__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_cod_barr_inicial_articulo_cod__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_barr_inicial_validate_articulo_cod_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_articulo_cod__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_barr_inicial_articulo_cod__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_codigo__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_barr_inicial_validate_codigo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_codigo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_barr_inicial_codigo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_inv_inicial__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_barr_inicial_validate_inv_inicial_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_inv_inicial__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_barr_inicial_inv_inicial__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_centrocosto__onblur(oThis, iSeqRow) {
  do_ajax_form_cod_barr_inicial_validate_centrocosto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_cod_barr_inicial_centrocosto__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_cod_barr_inicial_centrocosto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_cod_", "", status);
	displayChange_field("codigo_", "", status);
	displayChange_field("inv_inicial_", "", status);
	displayChange_field("centrocosto_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_cod_(row, status);
	displayChange_field_codigo_(row, status);
	displayChange_field_inv_inicial_(row, status);
	displayChange_field_centrocosto_(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_cod_" == field) {
		displayChange_field_articulo_cod_(row, status);
	}
	if ("codigo_" == field) {
		displayChange_field_codigo_(row, status);
	}
	if ("inv_inicial_" == field) {
		displayChange_field_inv_inicial_(row, status);
	}
	if ("centrocosto_" == field) {
		displayChange_field_centrocosto_(row, status);
	}
}

function displayChange_field_articulo_cod_(row, status) {
}

function displayChange_field_codigo_(row, status) {
}

function displayChange_field_inv_inicial_(row, status) {
}

function displayChange_field_centrocosto_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_cod_barr_inicial_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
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

