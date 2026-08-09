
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
  scEventControl_data["mes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anno" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["if_calendario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["mes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anno" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anno" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["if_calendario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["if_calendario" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("mes" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("anno" + iSeq == fieldName) {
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
  $('#id_sc_field_mes' + iSeqRow).bind('blur', function() { sc_gs_control_multidatepick_mes_onblur(this, iSeqRow) })
                                 .bind('click', function() { sc_gs_control_multidatepick_mes_onclick(this, iSeqRow) })
                                 .bind('focus', function() { sc_gs_control_multidatepick_mes_onfocus(this, iSeqRow) });
  $('#id_sc_field_anno' + iSeqRow).bind('blur', function() { sc_gs_control_multidatepick_anno_onblur(this, iSeqRow) })
                                  .bind('click', function() { sc_gs_control_multidatepick_anno_onclick(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_control_multidatepick_anno_onfocus(this, iSeqRow) });
  $('#id_sc_field_if_calendario' + iSeqRow).bind('blur', function() { sc_gs_control_multidatepick_if_calendario_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_gs_control_multidatepick_if_calendario_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_control_multidatepick_mes_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_multidatepick_mob_validate_mes();
  scCssBlur(oThis);
}

function sc_gs_control_multidatepick_mes_onclick(oThis, iSeqRow) {
  do_ajax_gs_control_multidatepick_mob_event_mes_onclick();
}

function sc_gs_control_multidatepick_mes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_multidatepick_anno_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_multidatepick_mob_validate_anno();
  scCssBlur(oThis);
}

function sc_gs_control_multidatepick_anno_onclick(oThis, iSeqRow) {
  do_ajax_gs_control_multidatepick_mob_event_anno_onclick();
}

function sc_gs_control_multidatepick_anno_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_multidatepick_if_calendario_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_multidatepick_mob_validate_if_calendario();
  scCssBlur(oThis);
}

function sc_gs_control_multidatepick_if_calendario_onfocus(oThis, iSeqRow) {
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
	displayChange_field("mes", "", status);
	displayChange_field("anno", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("if_calendario", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_mes(row, status);
	displayChange_field_anno(row, status);
	displayChange_field_if_calendario(row, status);
}

function displayChange_field(field, row, status) {
	if ("mes" == field) {
		displayChange_field_mes(row, status);
	}
	if ("anno" == field) {
		displayChange_field_anno(row, status);
	}
	if ("if_calendario" == field) {
		displayChange_field_if_calendario(row, status);
	}
}

function displayChange_field_mes(row, status) {
}

function displayChange_field_anno(row, status) {
}

function displayChange_field_if_calendario(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_control_multidatepick_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(36);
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

