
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
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["un_medida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recibida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codbar_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idcausacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["recibida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["recibida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpp_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpp_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codbar_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codbar_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcausacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcausacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["autocomp"]) {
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
  if ("un_medida_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("articulo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dpp_art_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("dscto_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("iva_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("recibida_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("valor_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_detalle_remisiones_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_detalle_remisiones_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcausacion_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_idcausacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_detalle_remisiones_idcausacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_detalle_remisiones_idcausacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_detalle_remisiones_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_detalle_remisiones_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_detalle_remisiones_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_detalle_remisiones_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_valor__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_remisiones_valor__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_remisiones_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_iva__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_detalle_remisiones_iva__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_detalle_remisiones_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_dscto__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_remisiones_dscto__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_remisiones_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_remisiones_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_remisiones_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_observacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_detalle_remisiones_observacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_detalle_remisiones_observacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_recibida_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_recibida__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_detalle_remisiones_recibida__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_detalle_remisiones_recibida__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_art_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_nombre_art__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_detalle_remisiones_nombre_art__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_detalle_remisiones_nombre_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_dpp_art_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_dpp_art__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_detalle_remisiones_dpp_art__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_detalle_remisiones_dpp_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_un_medida_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_un_medida__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_remisiones_un_medida__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_remisiones_un_medida__onfocus(this, iSeqRow) });
  $('#id_sc_field_codbar_' + iSeqRow).bind('blur', function() { sc_detalle_remisiones_codbar__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_detalle_remisiones_codbar__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_detalle_remisiones_codbar__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_detalle_remisiones_id__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_idcausacion__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_idcausacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_idcausacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_idcausacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_articulo__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_articulo__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_articulo__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_articulo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_cantidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_valor__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_valor__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_valor__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_iva__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_iva__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_iva__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
  do_ajax_detalle_remisiones_event_iva__onfocus(iSeqRow);
}

function sc_detalle_remisiones_dscto__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_dscto__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_dscto__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_total__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_total__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_observacion__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_observacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_observacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_observacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_recibida__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_recibida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_recibida__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_recibida__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_recibida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
  do_ajax_detalle_remisiones_event_recibida__onfocus(iSeqRow);
}

function sc_detalle_remisiones_nombre_art__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_nombre_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_nombre_art__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_nombre_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_dpp_art__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_dpp_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_dpp_art__onchange(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_event_dpp_art__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_dpp_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_un_medida__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_un_medida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_un_medida__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_un_medida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_remisiones_codbar__onblur(oThis, iSeqRow) {
  do_ajax_detalle_remisiones_validate_codbar_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_remisiones_codbar__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_detalle_remisiones_codbar__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_", "", status);
	displayChange_field("nombre_art_", "", status);
	displayChange_field("un_medida_", "", status);
	displayChange_field("cantidad_", "", status);
	displayChange_field("recibida_", "", status);
	displayChange_field("valor_", "", status);
	displayChange_field("dscto_", "", status);
	displayChange_field("dpp_art_", "", status);
	displayChange_field("iva_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("observacion_", "", status);
	displayChange_field("codbar_", "", status);
	displayChange_field("idcausacion_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_(row, status);
	displayChange_field_nombre_art_(row, status);
	displayChange_field_un_medida_(row, status);
	displayChange_field_cantidad_(row, status);
	displayChange_field_recibida_(row, status);
	displayChange_field_valor_(row, status);
	displayChange_field_dscto_(row, status);
	displayChange_field_dpp_art_(row, status);
	displayChange_field_iva_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_observacion_(row, status);
	displayChange_field_codbar_(row, status);
	displayChange_field_idcausacion_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("nombre_art_" == field) {
		displayChange_field_nombre_art_(row, status);
	}
	if ("un_medida_" == field) {
		displayChange_field_un_medida_(row, status);
	}
	if ("cantidad_" == field) {
		displayChange_field_cantidad_(row, status);
	}
	if ("recibida_" == field) {
		displayChange_field_recibida_(row, status);
	}
	if ("valor_" == field) {
		displayChange_field_valor_(row, status);
	}
	if ("dscto_" == field) {
		displayChange_field_dscto_(row, status);
	}
	if ("dpp_art_" == field) {
		displayChange_field_dpp_art_(row, status);
	}
	if ("iva_" == field) {
		displayChange_field_iva_(row, status);
	}
	if ("total_" == field) {
		displayChange_field_total_(row, status);
	}
	if ("observacion_" == field) {
		displayChange_field_observacion_(row, status);
	}
	if ("codbar_" == field) {
		displayChange_field_codbar_(row, status);
	}
	if ("idcausacion_" == field) {
		displayChange_field_idcausacion_(row, status);
	}
	if ("id_" == field) {
		displayChange_field_id_(row, status);
	}
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_nombre_art_(row, status) {
}

function displayChange_field_un_medida_(row, status) {
}

function displayChange_field_cantidad_(row, status) {
}

function displayChange_field_recibida_(row, status) {
}

function displayChange_field_valor_(row, status) {
}

function displayChange_field_dscto_(row, status) {
}

function displayChange_field_dpp_art_(row, status) {
}

function displayChange_field_iva_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_observacion_(row, status) {
}

function displayChange_field_codbar_(row, status) {
}

function displayChange_field_idcausacion_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_detalle_remisiones_form" + pageNo).hide();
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

