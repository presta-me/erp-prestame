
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
  scEventControl_data["empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_puc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["niif" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_utilidad_basica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_utilidad_niif" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_puc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_puc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["niif" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["niif" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_basica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_basica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_niif" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_niif" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_basica" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_utilidad_niif" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("empresa" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_puc" + iSeq == fieldName) {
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
  $('#id_sc_field_empresa' + iSeqRow).bind('blur', function() { sc_form_parametrizacion_contabilidad_empresa_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_parametrizacion_contabilidad_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_puc' + iSeqRow).bind('blur', function() { sc_form_parametrizacion_contabilidad_tipo_puc_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_parametrizacion_contabilidad_tipo_puc_onfocus(this, iSeqRow) });
  $('#id_sc_field_niif' + iSeqRow).bind('blur', function() { sc_form_parametrizacion_contabilidad_niif_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_parametrizacion_contabilidad_niif_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_utilidad_basica' + iSeqRow).bind('blur', function() { sc_form_parametrizacion_contabilidad_cta_utilidad_basica_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_parametrizacion_contabilidad_cta_utilidad_basica_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_utilidad_niif' + iSeqRow).bind('blur', function() { sc_form_parametrizacion_contabilidad_cta_utilidad_niif_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_parametrizacion_contabilidad_cta_utilidad_niif_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_parametrizacion_contabilidad_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_parametrizacion_contabilidad_mob_validate_empresa();
  scCssBlur(oThis);
}

function sc_form_parametrizacion_contabilidad_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_parametrizacion_contabilidad_tipo_puc_onblur(oThis, iSeqRow) {
  do_ajax_form_parametrizacion_contabilidad_mob_validate_tipo_puc();
  scCssBlur(oThis);
}

function sc_form_parametrizacion_contabilidad_tipo_puc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_parametrizacion_contabilidad_niif_onblur(oThis, iSeqRow) {
  do_ajax_form_parametrizacion_contabilidad_mob_validate_niif();
  scCssBlur(oThis);
}

function sc_form_parametrizacion_contabilidad_niif_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_parametrizacion_contabilidad_cta_utilidad_basica_onblur(oThis, iSeqRow) {
  do_ajax_form_parametrizacion_contabilidad_mob_validate_cta_utilidad_basica();
  scCssBlur(oThis);
}

function sc_form_parametrizacion_contabilidad_cta_utilidad_basica_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_parametrizacion_contabilidad_cta_utilidad_niif_onblur(oThis, iSeqRow) {
  do_ajax_form_parametrizacion_contabilidad_mob_validate_cta_utilidad_niif();
  scCssBlur(oThis);
}

function sc_form_parametrizacion_contabilidad_cta_utilidad_niif_onfocus(oThis, iSeqRow) {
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
	displayChange_field("empresa", "", status);
	displayChange_field("tipo_puc", "", status);
	displayChange_field("niif", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cta_utilidad_basica", "", status);
	displayChange_field("cta_utilidad_niif", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_empresa(row, status);
	displayChange_field_tipo_puc(row, status);
	displayChange_field_niif(row, status);
	displayChange_field_cta_utilidad_basica(row, status);
	displayChange_field_cta_utilidad_niif(row, status);
}

function displayChange_field(field, row, status) {
	if ("empresa" == field) {
		displayChange_field_empresa(row, status);
	}
	if ("tipo_puc" == field) {
		displayChange_field_tipo_puc(row, status);
	}
	if ("niif" == field) {
		displayChange_field_niif(row, status);
	}
	if ("cta_utilidad_basica" == field) {
		displayChange_field_cta_utilidad_basica(row, status);
	}
	if ("cta_utilidad_niif" == field) {
		displayChange_field_cta_utilidad_niif(row, status);
	}
}

function displayChange_field_empresa(row, status) {
}

function displayChange_field_tipo_puc(row, status) {
}

function displayChange_field_niif(row, status) {
}

function displayChange_field_cta_utilidad_basica(row, status) {
}

function displayChange_field_cta_utilidad_niif(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_parametrizacion_contabilidad_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(45);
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

