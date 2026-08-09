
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
  scEventControl_data["rangoini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rangofin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tarifa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factor_tarifa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["rangoini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rangoini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rangofin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rangofin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factor_tarifa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factor_tarifa" + iSeqRow]["change"]) {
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
  $('#id_sc_field_rangoini' + iSeqRow).bind('blur', function() { sc_form_rh_art383_rangoini_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_art383_rangoini_onfocus(this, iSeqRow) });
  $('#id_sc_field_rangofin' + iSeqRow).bind('blur', function() { sc_form_rh_art383_rangofin_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_art383_rangofin_onfocus(this, iSeqRow) });
  $('#id_sc_field_tarifa' + iSeqRow).bind('blur', function() { sc_form_rh_art383_tarifa_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_art383_tarifa_onfocus(this, iSeqRow) });
  $('#id_sc_field_factor_tarifa' + iSeqRow).bind('blur', function() { sc_form_rh_art383_factor_tarifa_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_art383_factor_tarifa_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_rh_art383_rangoini_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_art383_mob_validate_rangoini();
  scCssBlur(oThis);
}

function sc_form_rh_art383_rangoini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_art383_rangofin_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_art383_mob_validate_rangofin();
  scCssBlur(oThis);
}

function sc_form_rh_art383_rangofin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_art383_tarifa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_art383_mob_validate_tarifa();
  scCssBlur(oThis);
}

function sc_form_rh_art383_tarifa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_art383_factor_tarifa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_art383_mob_validate_factor_tarifa();
  scCssBlur(oThis);
}

function sc_form_rh_art383_factor_tarifa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("rangoini", "", status);
	displayChange_field("rangofin", "", status);
	displayChange_field("tarifa", "", status);
	displayChange_field("factor_tarifa", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_rangoini(row, status);
	displayChange_field_rangofin(row, status);
	displayChange_field_tarifa(row, status);
	displayChange_field_factor_tarifa(row, status);
}

function displayChange_field(field, row, status) {
	if ("rangoini" == field) {
		displayChange_field_rangoini(row, status);
	}
	if ("rangofin" == field) {
		displayChange_field_rangofin(row, status);
	}
	if ("tarifa" == field) {
		displayChange_field_tarifa(row, status);
	}
	if ("factor_tarifa" == field) {
		displayChange_field_factor_tarifa(row, status);
	}
}

function displayChange_field_rangoini(row, status) {
}

function displayChange_field_rangofin(row, status) {
}

function displayChange_field_tarifa(row, status) {
}

function displayChange_field_factor_tarifa(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_art383_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

