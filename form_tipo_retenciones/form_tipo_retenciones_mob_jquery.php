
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
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplica_cierre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplica_cert" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_cierre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_cierre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_cert" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_cert" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_contable" + iSeqRow]["autocomp"]) {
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
  $('#id_sc_field_porcentaje' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_porcentaje_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_tipo_retenciones_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_descripcion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tipo_retenciones_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_contable' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_cta_contable_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_tipo_retenciones_cta_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_base_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_tipo_retenciones_base_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_cierre' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_aplica_cierre_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_tipo_retenciones_aplica_cierre_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_cert' + iSeqRow).bind('blur', function() { sc_form_tipo_retenciones_aplica_cert_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tipo_retenciones_aplica_cert_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_tipo_retenciones_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_porcentaje();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_retenciones_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_retenciones_cta_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_cta_contable();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_cta_contable_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_tipo_retenciones_base_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_base();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_base_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_retenciones_aplica_cierre_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_aplica_cierre();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_aplica_cierre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_retenciones_aplica_cert_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_retenciones_mob_validate_aplica_cert();
  scCssBlur(oThis);
}

function sc_form_tipo_retenciones_aplica_cert_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("descripcion", "", status);
	displayChange_field("porcentaje", "", status);
	displayChange_field("base", "", status);
	displayChange_field("cta_contable", "", status);
	displayChange_field("aplica_cierre", "", status);
	displayChange_field("aplica_cert", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_descripcion(row, status);
	displayChange_field_porcentaje(row, status);
	displayChange_field_base(row, status);
	displayChange_field_cta_contable(row, status);
	displayChange_field_aplica_cierre(row, status);
	displayChange_field_aplica_cert(row, status);
}

function displayChange_field(field, row, status) {
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("porcentaje" == field) {
		displayChange_field_porcentaje(row, status);
	}
	if ("base" == field) {
		displayChange_field_base(row, status);
	}
	if ("cta_contable" == field) {
		displayChange_field_cta_contable(row, status);
	}
	if ("aplica_cierre" == field) {
		displayChange_field_aplica_cierre(row, status);
	}
	if ("aplica_cert" == field) {
		displayChange_field_aplica_cert(row, status);
	}
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_porcentaje(row, status) {
}

function displayChange_field_base(row, status) {
}

function displayChange_field_cta_contable(row, status) {
}

function displayChange_field_aplica_cierre(row, status) {
}

function displayChange_field_aplica_cert(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tipo_retenciones_mob_form" + pageNo).hide();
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

function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

