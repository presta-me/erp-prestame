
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
  scEventControl_data["fecha_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["metodo_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subnomina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_bancaria_org" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tercero_cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["numero_cheque" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["monto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_empleados" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nomina_liq" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleados_p" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_docu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["metodo_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["metodo_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subnomina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subnomina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_bancaria_org" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_bancaria_org" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero_cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero_cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_cheque" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_cheque" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_empleados" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_empleados" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nomina_liq" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nomina_liq" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleados_p" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleados_p" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_docu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_docu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_bancaria_org" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["tercero_cliente" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("metodo_pago" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subnomina" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("nomina_liq" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cta_bancaria_org" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("metodo_pago" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_rh_pagos_nomina_id_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_docu' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_fecha_docu_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_pagos_nomina_fecha_docu_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_pagos_nomina_fecha_docu_onfocus(this, iSeqRow) });
  $('#id_sc_field_metodo_pago' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_metodo_pago_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_pagos_nomina_metodo_pago_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_pagos_nomina_metodo_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomina_liq' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_nomina_liq_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_pagos_nomina_nomina_liq_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_pagos_nomina_nomina_liq_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_bancaria_org' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_cta_bancaria_org_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_rh_pagos_nomina_cta_bancaria_org_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_rh_pagos_nomina_cta_bancaria_org_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_pago' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_fecha_pago_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_pagos_nomina_fecha_pago_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_pagos_nomina_fecha_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_pagos_nomina_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_pagos_nomina_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_subnomina' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_subnomina_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_pagos_nomina_subnomina_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_pagos_nomina_subnomina_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_tipocuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_pagos_nomina_tipocuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_pagos_nomina_tipocuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_pagos_nomina_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_pagos_nomina_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_empleados' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_num_empleados_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_pagos_nomina_num_empleados_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_pagos_nomina_num_empleados_onfocus(this, iSeqRow) });
  $('#id_sc_field_monto' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_monto_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_rh_pagos_nomina_monto_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_rh_pagos_nomina_monto_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_cheque' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_numero_cheque_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_pagos_nomina_numero_cheque_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_pagos_nomina_numero_cheque_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero_cliente' + iSeqRow).bind('blur', function() { sc_form_rh_pagos_nomina_tercero_cliente_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_pagos_nomina_tercero_cliente_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_pagos_nomina_tercero_cliente_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_rh_pagos_nomina_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_fecha_docu_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_fecha_docu();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_fecha_docu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_fecha_docu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_metodo_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_metodo_pago();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_metodo_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_pagos_nomina_event_metodo_pago_onchange();
}

function sc_form_rh_pagos_nomina_metodo_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_nomina_liq_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_nomina_liq();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_nomina_liq_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_pagos_nomina_refresh_nomina_liq();
}

function sc_form_rh_pagos_nomina_nomina_liq_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_cta_bancaria_org_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_cta_bancaria_org();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_cta_bancaria_org_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_pagos_nomina_event_cta_bancaria_org_onchange();
}

function sc_form_rh_pagos_nomina_cta_bancaria_org_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_fecha_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_fecha_pago();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_fecha_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_fecha_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_empleados_p_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_empleados_p();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_empleados_p_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_empleados_p_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_subnomina_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_subnomina();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_subnomina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_subnomina_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_tipocuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_tipocuenta();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_tipocuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_tipocuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_estado();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_num_empleados_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_num_empleados();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_num_empleados_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_num_empleados_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_monto_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_monto();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_monto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_monto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_numero_cheque_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_numero_cheque();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_numero_cheque_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_numero_cheque_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_pagos_nomina_tercero_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_pagos_nomina_validate_tercero_cliente();
  scCssBlur(oThis);
}

function sc_form_rh_pagos_nomina_tercero_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_pagos_nomina_tercero_cliente_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_pago", "", status);
	displayChange_field("metodo_pago", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("subnomina", "", status);
	displayChange_field("tipocuenta", "", status);
	displayChange_field("cta_bancaria_org", "", status);
	displayChange_field("tercero_cliente", "", status);
	displayChange_field("numero_cheque", "", status);
	displayChange_field("monto", "", status);
	displayChange_field("num_empleados", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("nomina_liq", "", status);
	displayChange_field("empleados_p", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("fecha_docu", "", status);
	displayChange_field("estado", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_pago(row, status);
	displayChange_field_metodo_pago(row, status);
	displayChange_field_subnomina(row, status);
	displayChange_field_tipocuenta(row, status);
	displayChange_field_cta_bancaria_org(row, status);
	displayChange_field_tercero_cliente(row, status);
	displayChange_field_numero_cheque(row, status);
	displayChange_field_monto(row, status);
	displayChange_field_num_empleados(row, status);
	displayChange_field_nomina_liq(row, status);
	displayChange_field_empleados_p(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_fecha_docu(row, status);
	displayChange_field_estado(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_pago" == field) {
		displayChange_field_fecha_pago(row, status);
	}
	if ("metodo_pago" == field) {
		displayChange_field_metodo_pago(row, status);
	}
	if ("subnomina" == field) {
		displayChange_field_subnomina(row, status);
	}
	if ("tipocuenta" == field) {
		displayChange_field_tipocuenta(row, status);
	}
	if ("cta_bancaria_org" == field) {
		displayChange_field_cta_bancaria_org(row, status);
	}
	if ("tercero_cliente" == field) {
		displayChange_field_tercero_cliente(row, status);
	}
	if ("numero_cheque" == field) {
		displayChange_field_numero_cheque(row, status);
	}
	if ("monto" == field) {
		displayChange_field_monto(row, status);
	}
	if ("num_empleados" == field) {
		displayChange_field_num_empleados(row, status);
	}
	if ("nomina_liq" == field) {
		displayChange_field_nomina_liq(row, status);
	}
	if ("empleados_p" == field) {
		displayChange_field_empleados_p(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("fecha_docu" == field) {
		displayChange_field_fecha_docu(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
}

function displayChange_field_fecha_pago(row, status) {
}

function displayChange_field_metodo_pago(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_metodo_pago__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_metodo_pago" + row).select2("destroy");
		}
		scJQSelect2Add(row, "metodo_pago");
	}
}

function displayChange_field_subnomina(row, status) {
}

function displayChange_field_tipocuenta(row, status) {
}

function displayChange_field_cta_bancaria_org(row, status) {
}

function displayChange_field_tercero_cliente(row, status) {
}

function displayChange_field_numero_cheque(row, status) {
}

function displayChange_field_monto(row, status) {
}

function displayChange_field_num_empleados(row, status) {
}

function displayChange_field_nomina_liq(row, status) {
}

function displayChange_field_empleados_p(row, status) {
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_fecha_docu(row, status) {
}

function displayChange_field_estado(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_metodo_pago("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_pagos_nomina_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_pago" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_pago" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_pagos_nomina_validate_fecha_pago(iSeqRow); }, 200);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_pago']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_fecha_docu" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_docu" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_rh_pagos_nomina_validate_fecha_docu(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_docu']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_pagos_nomina')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "metodo_pago" == specificField) {
    scJQSelect2Add_metodo_pago(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_metodo_pago(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_metodo_pago_obj" : "#id_sc_field_metodo_pago" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_metodo_pago_obj',
      dropdownCssClass: 'css_metodo_pago_obj',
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
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_metodo_pago) { displayChange_field_metodo_pago(iLine, "on"); } }, 150);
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

