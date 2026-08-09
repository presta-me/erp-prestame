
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
  scEventControl_data["id_t" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porce_iva_modelo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_rete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_rete_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_fuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["indu_come" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_base_compra_gastos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_t" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_t" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porce_iva_modelo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porce_iva_modelo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_rete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_rete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_rete_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_rete_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rete_fuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_fuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["indu_come" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["indu_come" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_base_compra_gastos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_base_compra_gastos" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("porce_iva_modelo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_rete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("reteiva_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_rete_ingreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_fuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("indu_come" + iSeq == fieldName) {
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
  $('#id_sc_field_id_t' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_id_t_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_tipo_cuentas_id_t_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_tipo_cuentas_id_t_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_tipo_cuentas_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_tipo_cuentas_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_tipo_cuentas_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_tipo_cuentas_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_rete' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_iva_rete_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_tipo_cuentas_iva_rete_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_tipo_cuentas_iva_rete_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_fuente' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_rete_fuente_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_tipo_cuentas_rete_fuente_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tipo_cuentas_rete_fuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_indu_come' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_indu_come_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_tipo_cuentas_indu_come_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_tipo_cuentas_indu_come_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_retefuente' + iSeqRow).bind('change', function() { sc_form_tipo_cuentas_base_retefuente_onchange(this, iSeqRow) });
  $('#id_sc_field_base_reteiva' + iSeqRow).bind('change', function() { sc_form_tipo_cuentas_base_reteiva_onchange(this, iSeqRow) });
  $('#id_sc_field_base_reteica' + iSeqRow).bind('change', function() { sc_form_tipo_cuentas_base_reteica_onchange(this, iSeqRow) });
  $('#id_sc_field_total_concepto' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_total_concepto_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tipo_cuentas_total_concepto_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tipo_cuentas_total_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_porce_iva_modelo' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_porce_iva_modelo_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_tipo_cuentas_porce_iva_modelo_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_tipo_cuentas_porce_iva_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_rete_ingreso' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_iva_rete_ingreso_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_tipo_cuentas_iva_rete_ingreso_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_tipo_cuentas_iva_rete_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva_compra' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_reteiva_compra_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_tipo_cuentas_reteiva_compra_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_tipo_cuentas_reteiva_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_base_compra_gastos' + iSeqRow).bind('blur', function() { sc_form_tipo_cuentas_cta_base_compra_gastos_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_tipo_cuentas_cta_base_compra_gastos_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_tipo_cuentas_cta_base_compra_gastos_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-iva' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-total_concepto' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-cta_base_compra_gastos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_tipo_cuentas_id_t_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_id_t();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_id_t_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_id_t_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_iva();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_iva_rete_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_iva_rete();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_iva_rete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_iva_rete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_rete_fuente_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_rete_fuente();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_rete_fuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_rete_fuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_indu_come_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_indu_come();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_indu_come_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_indu_come_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_base_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_base_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_base_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_total_concepto_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_total_concepto();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_total_concepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_total_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_porce_iva_modelo_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_porce_iva_modelo();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_porce_iva_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_porce_iva_modelo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_iva_rete_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_iva_rete_ingreso();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_iva_rete_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_iva_rete_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_reteiva_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_reteiva_compra();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_reteiva_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_reteiva_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipo_cuentas_cta_base_compra_gastos_onblur(oThis, iSeqRow) {
  do_ajax_form_tipo_cuentas_validate_cta_base_compra_gastos();
  scCssBlur(oThis);
}

function sc_form_tipo_cuentas_cta_base_compra_gastos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_tipo_cuentas_cta_base_compra_gastos_onfocus(oThis, iSeqRow) {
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
	displayChange_field("id_t", "", status);
	displayChange_field("tipo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("iva", "", status);
	displayChange_field("porce_iva_modelo", "", status);
	displayChange_field("iva_rete", "", status);
	displayChange_field("reteiva_compra", "", status);
	displayChange_field("iva_rete_ingreso", "", status);
	displayChange_field("total_concepto", "", status);
	displayChange_field("rete_fuente", "", status);
	displayChange_field("indu_come", "", status);
	displayChange_field("cta_base_compra_gastos", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_t(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_porce_iva_modelo(row, status);
	displayChange_field_iva_rete(row, status);
	displayChange_field_reteiva_compra(row, status);
	displayChange_field_iva_rete_ingreso(row, status);
	displayChange_field_total_concepto(row, status);
	displayChange_field_rete_fuente(row, status);
	displayChange_field_indu_come(row, status);
	displayChange_field_cta_base_compra_gastos(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_t" == field) {
		displayChange_field_id_t(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("porce_iva_modelo" == field) {
		displayChange_field_porce_iva_modelo(row, status);
	}
	if ("iva_rete" == field) {
		displayChange_field_iva_rete(row, status);
	}
	if ("reteiva_compra" == field) {
		displayChange_field_reteiva_compra(row, status);
	}
	if ("iva_rete_ingreso" == field) {
		displayChange_field_iva_rete_ingreso(row, status);
	}
	if ("total_concepto" == field) {
		displayChange_field_total_concepto(row, status);
	}
	if ("rete_fuente" == field) {
		displayChange_field_rete_fuente(row, status);
	}
	if ("indu_come" == field) {
		displayChange_field_indu_come(row, status);
	}
	if ("cta_base_compra_gastos" == field) {
		displayChange_field_cta_base_compra_gastos(row, status);
	}
}

function displayChange_field_id_t(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_porce_iva_modelo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_porce_iva_modelo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_porce_iva_modelo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "porce_iva_modelo");
	}
}

function displayChange_field_iva_rete(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_rete__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_rete" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_rete");
	}
}

function displayChange_field_reteiva_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_reteiva_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_reteiva_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "reteiva_compra");
	}
}

function displayChange_field_iva_rete_ingreso(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_rete_ingreso__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_rete_ingreso" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_rete_ingreso");
	}
}

function displayChange_field_total_concepto(row, status) {
}

function displayChange_field_rete_fuente(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_rete_fuente__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_rete_fuente" + row).select2("destroy");
		}
		scJQSelect2Add(row, "rete_fuente");
	}
}

function displayChange_field_indu_come(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_indu_come__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_indu_come" + row).select2("destroy");
		}
		scJQSelect2Add(row, "indu_come");
	}
}

function displayChange_field_cta_base_compra_gastos(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_porce_iva_modelo("all", "on");
	displayChange_field_iva_rete("all", "on");
	displayChange_field_reteiva_compra("all", "on");
	displayChange_field_iva_rete_ingreso("all", "on");
	displayChange_field_rete_fuente("all", "on");
	displayChange_field_indu_come("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_tipo_cuentas_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_tipo_cuentas')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "porce_iva_modelo" == specificField) {
    scJQSelect2Add_porce_iva_modelo(seqRow);
  }
  if (null == specificField || "iva_rete" == specificField) {
    scJQSelect2Add_iva_rete(seqRow);
  }
  if (null == specificField || "reteiva_compra" == specificField) {
    scJQSelect2Add_reteiva_compra(seqRow);
  }
  if (null == specificField || "iva_rete_ingreso" == specificField) {
    scJQSelect2Add_iva_rete_ingreso(seqRow);
  }
  if (null == specificField || "rete_fuente" == specificField) {
    scJQSelect2Add_rete_fuente(seqRow);
  }
  if (null == specificField || "indu_come" == specificField) {
    scJQSelect2Add_indu_come(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_porce_iva_modelo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_porce_iva_modelo_obj" : "#id_sc_field_porce_iva_modelo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_porce_iva_modelo_obj',
      dropdownCssClass: 'css_porce_iva_modelo_obj',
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

function scJQSelect2Add_iva_rete(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_rete_obj" : "#id_sc_field_iva_rete" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_rete_obj',
      dropdownCssClass: 'css_iva_rete_obj',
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

function scJQSelect2Add_reteiva_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_reteiva_compra_obj" : "#id_sc_field_reteiva_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_reteiva_compra_obj',
      dropdownCssClass: 'css_reteiva_compra_obj',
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

function scJQSelect2Add_iva_rete_ingreso(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_rete_ingreso_obj" : "#id_sc_field_iva_rete_ingreso" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_rete_ingreso_obj',
      dropdownCssClass: 'css_iva_rete_ingreso_obj',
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

function scJQSelect2Add_rete_fuente(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_rete_fuente_obj" : "#id_sc_field_rete_fuente" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_rete_fuente_obj',
      dropdownCssClass: 'css_rete_fuente_obj',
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

function scJQSelect2Add_indu_come(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_indu_come_obj" : "#id_sc_field_indu_come" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_indu_come_obj',
      dropdownCssClass: 'css_indu_come_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_porce_iva_modelo) { displayChange_field_porce_iva_modelo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_rete) { displayChange_field_iva_rete(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_reteiva_compra) { displayChange_field_reteiva_compra(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_rete_ingreso) { displayChange_field_iva_rete_ingreso(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_rete_fuente) { displayChange_field_rete_fuente(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_indu_come) { displayChange_field_indu_come(iLine, "on"); } }, 150);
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

