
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
  scEventControl_data["refp_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["undmedida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["costopromedio_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["preciototal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["venta_mes_actual_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["venta_mes_ant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["bodega_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_pendiente_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ultima_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idrequi_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["refp_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["refp_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["undmedida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["undmedida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["costopromedio_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["costopromedio_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["preciototal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["preciototal_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_actual_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_actual_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_ant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["venta_mes_ant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bodega_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bodega_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_pendiente_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_pendiente_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ultima_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ultima_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idrequi_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idrequi_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["undmedida_" + iSeqRow]["autocomp"]) {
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
  if ("cantidad_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_articulo_req_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_articulo_req_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_idrequi_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_idrequi__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_articulo_req_idrequi__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_articulo_req_idrequi__onfocus(this, iSeqRow) });
  $('#id_sc_field_producto_' + iSeqRow).bind('change', function() { sc_form_articulo_req_producto__onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_articulo_req_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_articulo_req_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto_' + iSeqRow).bind('change', function() { sc_form_articulo_req_centrocosto__onchange(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('change', function() { sc_form_articulo_req_observacion__onchange(this, iSeqRow) });
  $('#id_sc_field_costopromedio_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_costopromedio__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_req_costopromedio__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_req_costopromedio__onfocus(this, iSeqRow) });
  $('#id_sc_field_preciototal_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_preciototal__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_articulo_req_preciototal__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_articulo_req_preciototal__onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera_' + iSeqRow).bind('change', function() { sc_form_articulo_req_bandera__onchange(this, iSeqRow) });
  $('#id_sc_field_contadorbandera_' + iSeqRow).bind('change', function() { sc_form_articulo_req_contadorbandera__onchange(this, iSeqRow) });
  $('#id_sc_field_creal_' + iSeqRow).bind('change', function() { sc_form_articulo_req_creal__onchange(this, iSeqRow) });
  $('#id_sc_field_contadortmp_' + iSeqRow).bind('change', function() { sc_form_articulo_req_contadortmp__onchange(this, iSeqRow) });
  $('#id_sc_field_venta_mes_actual_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_venta_mes_actual__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_articulo_req_venta_mes_actual__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_articulo_req_venta_mes_actual__onfocus(this, iSeqRow) });
  $('#id_sc_field_venta_mes_ant_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_venta_mes_ant__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_articulo_req_venta_mes_ant__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_articulo_req_venta_mes_ant__onfocus(this, iSeqRow) });
  $('#id_sc_field_bodega_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_bodega__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_req_bodega__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_req_bodega__onfocus(this, iSeqRow) });
  $('#id_sc_field_undmedida_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_undmedida__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_articulo_req_undmedida__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_articulo_req_undmedida__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_pendiente_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_cant_pendiente__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_articulo_req_cant_pendiente__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_articulo_req_cant_pendiente__onfocus(this, iSeqRow) });
  $('#id_sc_field_ordenid_' + iSeqRow).bind('change', function() { sc_form_articulo_req_ordenid__onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_articulo_req_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_articulo_req_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ultima_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_fecha_ultima__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_articulo_req_fecha_ultima__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_articulo_req_fecha_ultima__onfocus(this, iSeqRow) });
  $('#id_sc_field_refp_' + iSeqRow).bind('blur', function() { sc_form_articulo_req_refp__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_articulo_req_refp__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_articulo_req_refp__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_articulo_req_id__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_idrequi__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_idrequi_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_idrequi__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_idrequi__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_producto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_cantidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_articulo_req_event_cantidad__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_centrocosto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_observacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_costopromedio__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_costopromedio_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_costopromedio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_costopromedio__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_preciototal__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_preciototal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_preciototal__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_preciototal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_bandera__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_contadorbandera__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_creal__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_contadortmp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_venta_mes_actual__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_venta_mes_actual_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_venta_mes_actual__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_venta_mes_actual__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_venta_mes_ant__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_venta_mes_ant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_venta_mes_ant__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_venta_mes_ant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_bodega__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_bodega_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_bodega__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_bodega__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_undmedida__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_undmedida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_undmedida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_undmedida__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_cant_pendiente__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_cant_pendiente_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_cant_pendiente__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_cant_pendiente__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_ordenid__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_articulo_req_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_nombre__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_fecha_ultima__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_fecha_ultima_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_fecha_ultima__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_fecha_ultima__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_articulo_req_refp__onblur(oThis, iSeqRow) {
  do_ajax_form_articulo_req_validate_refp_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_articulo_req_refp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  lookup_refp_(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_articulo_req_refp__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("refp_", "", status);
	displayChange_field("nombre_", "", status);
	displayChange_field("undmedida_", "", status);
	displayChange_field("cantidad_", "", status);
	displayChange_field("costopromedio_", "", status);
	displayChange_field("preciototal_", "", status);
	displayChange_field("venta_mes_actual_", "", status);
	displayChange_field("venta_mes_ant_", "", status);
	displayChange_field("bodega_", "", status);
	displayChange_field("cant_pendiente_", "", status);
	displayChange_field("fecha_ultima_", "", status);
	displayChange_field("idrequi_", "", status);
	displayChange_field("id_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_refp_(row, status);
	displayChange_field_nombre_(row, status);
	displayChange_field_undmedida_(row, status);
	displayChange_field_cantidad_(row, status);
	displayChange_field_costopromedio_(row, status);
	displayChange_field_preciototal_(row, status);
	displayChange_field_venta_mes_actual_(row, status);
	displayChange_field_venta_mes_ant_(row, status);
	displayChange_field_bodega_(row, status);
	displayChange_field_cant_pendiente_(row, status);
	displayChange_field_fecha_ultima_(row, status);
	displayChange_field_idrequi_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("refp_" == field) {
		displayChange_field_refp_(row, status);
	}
	if ("nombre_" == field) {
		displayChange_field_nombre_(row, status);
	}
	if ("undmedida_" == field) {
		displayChange_field_undmedida_(row, status);
	}
	if ("cantidad_" == field) {
		displayChange_field_cantidad_(row, status);
	}
	if ("costopromedio_" == field) {
		displayChange_field_costopromedio_(row, status);
	}
	if ("preciototal_" == field) {
		displayChange_field_preciototal_(row, status);
	}
	if ("venta_mes_actual_" == field) {
		displayChange_field_venta_mes_actual_(row, status);
	}
	if ("venta_mes_ant_" == field) {
		displayChange_field_venta_mes_ant_(row, status);
	}
	if ("bodega_" == field) {
		displayChange_field_bodega_(row, status);
	}
	if ("cant_pendiente_" == field) {
		displayChange_field_cant_pendiente_(row, status);
	}
	if ("fecha_ultima_" == field) {
		displayChange_field_fecha_ultima_(row, status);
	}
	if ("idrequi_" == field) {
		displayChange_field_idrequi_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
}

function displayChange_field_refp_(row, status) {
}

function displayChange_field_nombre_(row, status) {
}

function displayChange_field_undmedida_(row, status) {
}

function displayChange_field_cantidad_(row, status) {
}

function displayChange_field_costopromedio_(row, status) {
}

function displayChange_field_preciototal_(row, status) {
}

function displayChange_field_venta_mes_actual_(row, status) {
}

function displayChange_field_venta_mes_ant_(row, status) {
}

function displayChange_field_bodega_(row, status) {
}

function displayChange_field_cant_pendiente_(row, status) {
}

function displayChange_field_fecha_ultima_(row, status) {
}

function displayChange_field_idrequi_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_articulo_req_form" + pageNo).hide();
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
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + img_name +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_articulo_req')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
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

