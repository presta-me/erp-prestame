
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
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idsub_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["orden_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_etiquetasf_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idsub_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idsub_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["orden_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["orden_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_etiquetasf_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_etiquetasf_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_etiquetasf_' + iSeqRow).bind('blur', function() { sc_form_etiquetasf_id_etiquetasf__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_etiquetasf_id_etiquetasf__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_etiquetasf_id_etiquetasf__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_etiquetasf_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_etiquetasf_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_etiquetasf_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_idsub_' + iSeqRow).bind('blur', function() { sc_form_etiquetasf_idsub__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_etiquetasf_idsub__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_etiquetasf_idsub__onfocus(this, iSeqRow) });
  $('#id_sc_field_orden_' + iSeqRow).bind('blur', function() { sc_form_etiquetasf_orden__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_etiquetasf_orden__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_etiquetasf_orden__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_etiquetasf_id_etiquetasf__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetasf_validate_id_etiquetasf_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetasf_id_etiquetasf__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_etiquetasf_id_etiquetasf__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetasf_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetasf_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetasf_nombre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_etiquetasf_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetasf_idsub__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetasf_validate_idsub_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetasf_idsub__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_etiquetasf_idsub__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_etiquetasf_orden__onblur(oThis, iSeqRow) {
  do_ajax_form_etiquetasf_validate_orden_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_etiquetasf_orden__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_etiquetasf_orden__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("nombre_", "", status);
	displayChange_field("idsub_", "", status);
	displayChange_field("orden_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_nombre_(row, status);
	displayChange_field_idsub_(row, status);
	displayChange_field_orden_(row, status);
	displayChange_field_id_etiquetasf_(row, status);
}

function displayChange_field(field, row, status) {
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("idsub_" == field) {
		displayChange_field_idsub_(row, status);
	}
	if ("orden_" == field) {
		displayChange_field_orden_(row, status);
	}
	if ("id_etiquetasf_" == field) {
		displayChange_field_id_etiquetasf_(row, status);
	}
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_idsub_(row, status) {
}

function displayChange_field_orden_(row, status) {
}

function displayChange_field_id_etiquetasf_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_etiquetasf_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(23);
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

