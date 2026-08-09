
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

  if (false == scSetFocusOnField($oField) && $("#id_ac_" + sField).length > 0) {
    if (false == scSetFocusOnField($("#id_ac_" + sField))) {
      setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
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
  scEventControl_data["fecha_soli" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario_sol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centro_cost" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_fact" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cliente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resp_auto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_soli" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_soli" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_sol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_sol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_cost" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_cost" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_fact" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_fact" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cliente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp_auto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp_auto" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("centro_cost" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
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
  $('#id_sc_field_id_fact' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_id_fact_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_anulacion_fact_venta_id_fact_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_anulacion_fact_venta_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_anulacion_fact_venta_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_cliente_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_anulacion_fact_venta_cliente_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_anulacion_fact_venta_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_anulacion_fact_venta_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_anulacion_fact_venta_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_soli' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_fecha_soli_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_anulacion_fact_venta_fecha_soli_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_soli_hora' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_fecha_soli_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_anulacion_fact_venta_fecha_soli_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_sol' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_usuario_sol_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_anulacion_fact_venta_usuario_sol_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_cost' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_centro_cost_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_anulacion_fact_venta_centro_cost_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp_auto' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_resp_auto_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_anulacion_fact_venta_resp_auto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cliente_2' + iSeqRow).bind('blur', function() { sc_form_anulacion_fact_venta_cliente_2_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_anulacion_fact_venta_cliente_2_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_anulacion_fact_venta_id_fact_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_id_fact();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_id_fact_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_cliente_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_cliente();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_cliente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_subcentro_onchange(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_event_subcentro_onchange();
}

function sc_form_anulacion_fact_venta_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_fecha_soli_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_fecha_soli();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_fecha_soli_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_fecha_soli();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_fecha_soli_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_fecha_soli_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_usuario_sol_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_usuario_sol();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_usuario_sol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_centro_cost_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_centro_cost();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_centro_cost_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_resp_auto_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_resp_auto();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_resp_auto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_anulacion_fact_venta_cliente_2_onblur(oThis, iSeqRow) {
  do_ajax_form_anulacion_fact_venta_mob_validate_cliente_2();
  scCssBlur(oThis);
}

function sc_form_anulacion_fact_venta_cliente_2_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fecha_soli", "", status);
	displayChange_field("usuario_sol", "", status);
	displayChange_field("centro_cost", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("cliente_2", "", status);
	displayChange_field("id_fact", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("cliente", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("observacion", "", status);
	displayChange_field("resp_auto", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_soli(row, status);
	displayChange_field_usuario_sol(row, status);
	displayChange_field_centro_cost(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_cliente_2(row, status);
	displayChange_field_id_fact(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_cliente(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_resp_auto(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_soli" == field) {
		displayChange_field_fecha_soli(row, status);
	}
	if ("usuario_sol" == field) {
		displayChange_field_usuario_sol(row, status);
	}
	if ("centro_cost" == field) {
		displayChange_field_centro_cost(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("cliente_2" == field) {
		displayChange_field_cliente_2(row, status);
	}
	if ("id_fact" == field) {
		displayChange_field_id_fact(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("cliente" == field) {
		displayChange_field_cliente(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("resp_auto" == field) {
		displayChange_field_resp_auto(row, status);
	}
}

function displayChange_field_fecha_soli(row, status) {
}

function displayChange_field_usuario_sol(row, status) {
}

function displayChange_field_centro_cost(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_cliente_2(row, status) {
}

function displayChange_field_id_fact(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_cliente(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_resp_auto(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_anulacion_fact_venta_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(37);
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

