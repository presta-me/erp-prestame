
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
  scEventControl_data["idmaestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ene_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["feb_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mar_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["abr_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["may_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["jun_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["jul_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ago_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sep_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["oct_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dic_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["idmaestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmaestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ene_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ene_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["feb_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["feb_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mar_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mar_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abr_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abr_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["may_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["may_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["jun_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["jun_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["jul_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["jul_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ago_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ago_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sep_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sep_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["oct_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["oct_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dic_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dic_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_idmaestro_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_idmaestro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_indicador_vta_detalle_idmaestro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_indicador_vta_detalle_idmaestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_ene_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_ene__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_ene__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_ene__onfocus(this, iSeqRow) });
  $('#id_sc_field_feb_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_feb__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_feb__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_feb__onfocus(this, iSeqRow) });
  $('#id_sc_field_mar_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_mar__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_mar__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_mar__onfocus(this, iSeqRow) });
  $('#id_sc_field_abr_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_abr__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_abr__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_abr__onfocus(this, iSeqRow) });
  $('#id_sc_field_may_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_may__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_may__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_may__onfocus(this, iSeqRow) });
  $('#id_sc_field_jun_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_jun__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_jun__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_jun__onfocus(this, iSeqRow) });
  $('#id_sc_field_jul_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_jul__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_jul__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_jul__onfocus(this, iSeqRow) });
  $('#id_sc_field_ago_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_ago__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_ago__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_ago__onfocus(this, iSeqRow) });
  $('#id_sc_field_sep_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_sep__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_sep__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_sep__onfocus(this, iSeqRow) });
  $('#id_sc_field_oct_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_oct__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_oct__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_oct__onfocus(this, iSeqRow) });
  $('#id_sc_field_nov_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_nov__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_nov__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_nov__onfocus(this, iSeqRow) });
  $('#id_sc_field_dic_' + iSeqRow).bind('blur', function() { sc_form_indicador_vta_detalle_dic__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_indicador_vta_detalle_dic__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_indicador_vta_detalle_dic__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_indicador_vta_detalle_idmaestro__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_idmaestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_idmaestro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_idmaestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_ene__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_ene_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_ene__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_ene__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_feb__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_feb_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_feb__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_feb__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_mar__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_mar_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_mar__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_mar__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_abr__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_abr_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_abr__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_abr__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_may__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_may_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_may__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_may__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_jun__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_jun_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_jun__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_jun__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_jul__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_jul_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_jul__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_jul__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_ago__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_ago_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_ago__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_ago__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_sep__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_sep_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_sep__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_sep__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_oct__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_oct_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_oct__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_oct__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_nov__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_nov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_nov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_nov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_dic__onblur(oThis, iSeqRow) {
  do_ajax_form_indicador_vta_detalle_validate_dic_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_indicador_vta_detalle_dic__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_indicador_vta_detalle_dic__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("idmaestro_", "", status);
	displayChange_field("ene_", "", status);
	displayChange_field("feb_", "", status);
	displayChange_field("mar_", "", status);
	displayChange_field("abr_", "", status);
	displayChange_field("may_", "", status);
	displayChange_field("jun_", "", status);
	displayChange_field("jul_", "", status);
	displayChange_field("ago_", "", status);
	displayChange_field("sep_", "", status);
	displayChange_field("oct_", "", status);
	displayChange_field("nov_", "", status);
	displayChange_field("dic_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_idmaestro_(row, status);
	displayChange_field_ene_(row, status);
	displayChange_field_feb_(row, status);
	displayChange_field_mar_(row, status);
	displayChange_field_abr_(row, status);
	displayChange_field_may_(row, status);
	displayChange_field_jun_(row, status);
	displayChange_field_jul_(row, status);
	displayChange_field_ago_(row, status);
	displayChange_field_sep_(row, status);
	displayChange_field_oct_(row, status);
	displayChange_field_nov_(row, status);
	displayChange_field_dic_(row, status);
}

function displayChange_field(field, row, status) {
	if ("idmaestro_" == field) {
		displayChange_field_idmaestro_(row, status);
	}
	if ("ene_" == field) {
		displayChange_field_ene_(row, status);
	}
	if ("feb_" == field) {
		displayChange_field_feb_(row, status);
	}
	if ("mar_" == field) {
		displayChange_field_mar_(row, status);
	}
	if ("abr_" == field) {
		displayChange_field_abr_(row, status);
	}
	if ("may_" == field) {
		displayChange_field_may_(row, status);
	}
	if ("jun_" == field) {
		displayChange_field_jun_(row, status);
	}
	if ("jul_" == field) {
		displayChange_field_jul_(row, status);
	}
	if ("ago_" == field) {
		displayChange_field_ago_(row, status);
	}
	if ("sep_" == field) {
		displayChange_field_sep_(row, status);
	}
	if ("oct_" == field) {
		displayChange_field_oct_(row, status);
	}
	if ("nov_" == field) {
		displayChange_field_nov_(row, status);
	}
	if ("dic_" == field) {
		displayChange_field_dic_(row, status);
	}
}

function displayChange_field_idmaestro_(row, status) {
}

function displayChange_field_ene_(row, status) {
}

function displayChange_field_feb_(row, status) {
}

function displayChange_field_mar_(row, status) {
}

function displayChange_field_abr_(row, status) {
}

function displayChange_field_may_(row, status) {
}

function displayChange_field_jun_(row, status) {
}

function displayChange_field_jul_(row, status) {
}

function displayChange_field_ago_(row, status) {
}

function displayChange_field_sep_(row, status) {
}

function displayChange_field_oct_(row, status) {
}

function displayChange_field_nov_(row, status) {
}

function displayChange_field_dic_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_indicador_vta_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(34);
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

