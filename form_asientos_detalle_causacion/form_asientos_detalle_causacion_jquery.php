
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
  scEventControl_data["id_maestro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["debito_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["credito_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocosto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_rete_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto_iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idt_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_maestro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_maestro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["debito_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["debito_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["credito_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["credito_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocosto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocosto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_rete_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_rete_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idt_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["tercero_" + iSeqRow]["autocomp"]) {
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
  if ("subcentro_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_rete_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_iva_" + iSeq == fieldName) {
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
  $('#id_sc_field_idt_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_idt__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_asientos_detalle_causacion_idt__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_asientos_detalle_causacion_idt__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_maestro_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_id_maestro__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_asientos_detalle_causacion_id_maestro__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_asientos_detalle_causacion_id_maestro__onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_cuenta__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_asientos_detalle_causacion_cuenta__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_asientos_detalle_causacion_cuenta__onfocus(this, iSeqRow) });
  $('#id_sc_field_debito_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_debito__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_asientos_detalle_causacion_debito__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_asientos_detalle_causacion_debito__onfocus(this, iSeqRow) });
  $('#id_sc_field_credito_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_credito__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_asientos_detalle_causacion_credito__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_asientos_detalle_causacion_credito__onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_centrocosto__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_asientos_detalle_causacion_centrocosto__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_asientos_detalle_causacion_centrocosto__onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_tercero__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_asientos_detalle_causacion_tercero__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_asientos_detalle_causacion_tercero__onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_subcentro__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_asientos_detalle_causacion_subcentro__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_asientos_detalle_causacion_subcentro__onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo_tipo_mov_' + iSeqRow).bind('change', function() { sc_form_asientos_detalle_causacion_consecutivo_tipo_mov__onchange(this, iSeqRow) });
  $('#id_sc_field_concepto_rete_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_concepto_rete__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_asientos_detalle_causacion_concepto_rete__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_asientos_detalle_causacion_concepto_rete__onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_iva_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_concepto_iva__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_asientos_detalle_causacion_concepto_iva__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_asientos_detalle_causacion_concepto_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_base_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_base__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_asientos_detalle_causacion_base__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_asientos_detalle_causacion_base__onfocus(this, iSeqRow) });
  $('#id_sc_field_new_' + iSeqRow).bind('blur', function() { sc_form_asientos_detalle_causacion_new__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_asientos_detalle_causacion_new__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_asientos_detalle_causacion_new__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_asientos_detalle_causacion_idt__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_idt_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_idt__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_idt__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_id_maestro__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_id_maestro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_id_maestro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_id_maestro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_cuenta__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_cuenta_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_cuenta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_cuenta__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_debito__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_debito_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_debito__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_debito__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_credito__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_credito_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_credito__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_credito__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_centrocosto__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_centrocosto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_centrocosto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_centrocosto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_tercero__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_tercero_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_tercero__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_tercero__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_subcentro__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_subcentro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_subcentro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_subcentro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_consecutivo_tipo_mov__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_asientos_detalle_causacion_concepto_rete__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_concepto_rete_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_concepto_rete__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_concepto_rete__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_concepto_iva__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_concepto_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_concepto_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_concepto_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_base__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_base_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_base__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_base__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_new__onblur(oThis, iSeqRow) {
  do_ajax_form_asientos_detalle_causacion_validate_new_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_asientos_detalle_causacion_new__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_asientos_detalle_causacion_new__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_maestro_", "", status);
	displayChange_field("cuenta_", "", status);
	displayChange_field("new_", "", status);
	displayChange_field("subcentro_", "", status);
	displayChange_field("tercero_", "", status);
	displayChange_field("debito_", "", status);
	displayChange_field("credito_", "", status);
	displayChange_field("centrocosto_", "", status);
	displayChange_field("concepto_rete_", "", status);
	displayChange_field("concepto_iva_", "", status);
	displayChange_field("base_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_maestro_(row, status);
	displayChange_field_cuenta_(row, status);
	displayChange_field_new_(row, status);
	displayChange_field_subcentro_(row, status);
	displayChange_field_tercero_(row, status);
	displayChange_field_debito_(row, status);
	displayChange_field_credito_(row, status);
	displayChange_field_centrocosto_(row, status);
	displayChange_field_concepto_rete_(row, status);
	displayChange_field_concepto_iva_(row, status);
	displayChange_field_base_(row, status);
	displayChange_field_idt_(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_maestro_" == field) {
		displayChange_field_id_maestro_(row, status);
	}
	if ("cuenta_" == field) {
		displayChange_field_cuenta_(row, status);
	}
	if ("new_" == field) {
		displayChange_field_new_(row, status);
	}
	if ("subcentro_" == field) {
		displayChange_field_subcentro_(row, status);
	}
	if ("tercero_" == field) {
		displayChange_field_tercero_(row, status);
	}
	if ("debito_" == field) {
		displayChange_field_debito_(row, status);
	}
	if ("credito_" == field) {
		displayChange_field_credito_(row, status);
	}
	if ("centrocosto_" == field) {
		displayChange_field_centrocosto_(row, status);
	}
	if ("concepto_rete_" == field) {
		displayChange_field_concepto_rete_(row, status);
	}
	if ("concepto_iva_" == field) {
		displayChange_field_concepto_iva_(row, status);
	}
	if ("base_" == field) {
		displayChange_field_base_(row, status);
	}
	if ("idt_" == field) {
		displayChange_field_idt_(row, status);
	}
}

function displayChange_field_id_maestro_(row, status) {
}

function displayChange_field_cuenta_(row, status) {
}

function displayChange_field_new_(row, status) {
}

function displayChange_field_subcentro_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro_");
	}
}

function displayChange_field_tercero_(row, status) {
}

function displayChange_field_debito_(row, status) {
}

function displayChange_field_credito_(row, status) {
}

function displayChange_field_centrocosto_(row, status) {
}

function displayChange_field_concepto_rete_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_concepto_rete___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_concepto_rete_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "concepto_rete_");
	}
}

function displayChange_field_concepto_iva_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_concepto_iva___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_concepto_iva_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "concepto_iva_");
	}
}

function displayChange_field_base_(row, status) {
}

function displayChange_field_idt_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro_("all", "on");
	displayChange_field_concepto_rete_("all", "on");
	displayChange_field_concepto_iva_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_asientos_detalle_causacion_form" + pageNo).hide();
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

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_asientos_detalle_causacion')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "subcentro_" == specificField) {
    scJQSelect2Add_subcentro_(seqRow);
  }
  if (null == specificField || "concepto_rete_" == specificField) {
    scJQSelect2Add_concepto_rete_(seqRow);
  }
  if (null == specificField || "concepto_iva_" == specificField) {
    scJQSelect2Add_concepto_iva_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_subcentro_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro__obj" : "#id_sc_field_subcentro_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro__obj',
      dropdownCssClass: 'css_subcentro__obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_concepto_rete_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_concepto_rete__obj" : "#id_sc_field_concepto_rete_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_concepto_rete__obj',
      dropdownCssClass: 'css_concepto_rete__obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_concepto_iva_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_concepto_iva__obj" : "#id_sc_field_concepto_iva_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_concepto_iva__obj',
      dropdownCssClass: 'css_concepto_iva__obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro_) { displayChange_field_subcentro_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_concepto_rete_) { displayChange_field_concepto_rete_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_concepto_iva_) { displayChange_field_concepto_iva_(iLine, "on"); } }, 150);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

