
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
  scEventControl_data["d_dom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_lun" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_mar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_mie" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_jue" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_vier" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["d_sab" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["d_dom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_dom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_lun" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_lun" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_mar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_mar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_mie" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_mie" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_jue" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_jue" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_vier" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_vier" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["d_sab" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["d_sab" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias" + iSeqRow]["change"]) {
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
  $('#id_sc_field_dias' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_dias_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_gs_control_ifcalendar_dias_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_dom' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_dom_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_dom_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_lun' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_lun_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_lun_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_mar' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_mar_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_mar_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_mie' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_mie_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_mie_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_jue' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_jue_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_jue_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_vier' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_vier_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_gs_control_ifcalendar_d_vier_onfocus(this, iSeqRow) });
  $('#id_sc_field_d_sab' + iSeqRow).bind('blur', function() { sc_gs_control_ifcalendar_d_sab_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_gs_control_ifcalendar_d_sab_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_gs_control_ifcalendar_dias_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_dias();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_dias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_dom_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_dom();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_dom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_lun_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_lun();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_lun_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_mar_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_mar();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_mar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_mie_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_mie();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_mie_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_jue_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_jue();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_jue_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_vier_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_vier();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_vier_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_gs_control_ifcalendar_d_sab_onblur(oThis, iSeqRow) {
  do_ajax_gs_control_ifcalendar_mob_validate_d_sab();
  scCssBlur(oThis);
}

function sc_gs_control_ifcalendar_d_sab_onfocus(oThis, iSeqRow) {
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
	displayChange_field("d_dom", "", status);
	displayChange_field("d_lun", "", status);
	displayChange_field("d_mar", "", status);
	displayChange_field("d_mie", "", status);
	displayChange_field("d_jue", "", status);
	displayChange_field("d_vier", "", status);
	displayChange_field("d_sab", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("dias", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_d_dom(row, status);
	displayChange_field_d_lun(row, status);
	displayChange_field_d_mar(row, status);
	displayChange_field_d_mie(row, status);
	displayChange_field_d_jue(row, status);
	displayChange_field_d_vier(row, status);
	displayChange_field_d_sab(row, status);
	displayChange_field_dias(row, status);
}

function displayChange_field(field, row, status) {
	if ("d_dom" == field) {
		displayChange_field_d_dom(row, status);
	}
	if ("d_lun" == field) {
		displayChange_field_d_lun(row, status);
	}
	if ("d_mar" == field) {
		displayChange_field_d_mar(row, status);
	}
	if ("d_mie" == field) {
		displayChange_field_d_mie(row, status);
	}
	if ("d_jue" == field) {
		displayChange_field_d_jue(row, status);
	}
	if ("d_vier" == field) {
		displayChange_field_d_vier(row, status);
	}
	if ("d_sab" == field) {
		displayChange_field_d_sab(row, status);
	}
	if ("dias" == field) {
		displayChange_field_dias(row, status);
	}
}

function displayChange_field_d_dom(row, status) {
}

function displayChange_field_d_lun(row, status) {
}

function displayChange_field_d_mar(row, status) {
}

function displayChange_field_d_mie(row, status) {
}

function displayChange_field_d_jue(row, status) {
}

function displayChange_field_d_vier(row, status) {
}

function displayChange_field_d_sab(row, status) {
}

function displayChange_field_dias(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_gs_control_ifcalendar_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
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

