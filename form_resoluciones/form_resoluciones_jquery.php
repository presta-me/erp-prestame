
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
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["resolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["n_resolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_exp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vigencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_vence" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["res_electronica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["es_pos_electronico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_cloudx" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["parametro_cont" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pc_usar_automaticamente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pc_mostrar_impresion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pc_qr_pos_a_fel" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_inicial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_final" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["conse_temp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["noti_dias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["noti_consecu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["movimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idcentrocosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["n_resolucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["n_resolucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_exp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_exp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vigencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vigencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["res_electronica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["res_electronica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["es_pos_electronico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["es_pos_electronico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_cloudx" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_cloudx" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["parametro_cont" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["parametro_cont" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pc_usar_automaticamente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pc_usar_automaticamente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pc_mostrar_impresion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pc_mostrar_impresion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pc_qr_pos_a_fel" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pc_qr_pos_a_fel" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_inicial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_inicial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_final" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_final" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["conse_temp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["conse_temp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["noti_dias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["noti_dias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["noti_consecu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["noti_consecu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcentrocosto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcentrocosto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("res_electronica" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("idcentrocosto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("activar" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fecha_exp" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("vigencia" + iSeq == fieldName) {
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
  $('#id_sc_field_id_factp' + iSeqRow).bind('change', function() { sc_form_resoluciones_id_factp_onchange(this, iSeqRow) });
  $('#id_sc_field_idcentrocosto' + iSeqRow).bind('blur', function() { sc_form_resoluciones_idcentrocosto_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_resoluciones_idcentrocosto_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_resoluciones_idcentrocosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_resoluciones_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_resoluciones_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_resoluciones_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_resolucion' + iSeqRow).bind('blur', function() { sc_form_resoluciones_resolucion_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_resoluciones_resolucion_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_resoluciones_resolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_movimiento' + iSeqRow).bind('blur', function() { sc_form_resoluciones_movimiento_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_resoluciones_movimiento_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_resoluciones_movimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo' + iSeqRow).bind('change', function() { sc_form_resoluciones_consecutivo_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_inicial' + iSeqRow).bind('blur', function() { sc_form_resoluciones_valor_inicial_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_resoluciones_valor_inicial_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_resoluciones_valor_inicial_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_final' + iSeqRow).bind('blur', function() { sc_form_resoluciones_valor_final_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_resoluciones_valor_final_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_resoluciones_valor_final_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vence' + iSeqRow).bind('blur', function() { sc_form_resoluciones_fecha_vence_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_resoluciones_fecha_vence_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_resoluciones_fecha_vence_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_resoluciones_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_resoluciones_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_resoluciones_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_noti_dias' + iSeqRow).bind('blur', function() { sc_form_resoluciones_noti_dias_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_resoluciones_noti_dias_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_resoluciones_noti_dias_onfocus(this, iSeqRow) });
  $('#id_sc_field_noti_consecu' + iSeqRow).bind('blur', function() { sc_form_resoluciones_noti_consecu_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_resoluciones_noti_consecu_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_resoluciones_noti_consecu_onfocus(this, iSeqRow) });
  $('#id_sc_field_res_electronica' + iSeqRow).bind('blur', function() { sc_form_resoluciones_res_electronica_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_resoluciones_res_electronica_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_resoluciones_res_electronica_onfocus(this, iSeqRow) });
  $('#id_sc_field_n_resolucion' + iSeqRow).bind('blur', function() { sc_form_resoluciones_n_resolucion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_resoluciones_n_resolucion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_resoluciones_n_resolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_activar' + iSeqRow).bind('change', function() { sc_form_resoluciones_activar_onchange(this, iSeqRow) });
  $('#id_sc_field_vigencia' + iSeqRow).bind('blur', function() { sc_form_resoluciones_vigencia_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_resoluciones_vigencia_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_resoluciones_vigencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_exp' + iSeqRow).bind('blur', function() { sc_form_resoluciones_fecha_exp_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_resoluciones_fecha_exp_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_resoluciones_fecha_exp_onfocus(this, iSeqRow) });
  $('#id_sc_field_parametro_cont' + iSeqRow).bind('blur', function() { sc_form_resoluciones_parametro_cont_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_resoluciones_parametro_cont_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_resoluciones_parametro_cont_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_doc' + iSeqRow).bind('blur', function() { sc_form_resoluciones_cant_doc_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_resoluciones_cant_doc_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_resoluciones_cant_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_cloud' + iSeqRow).bind('change', function() { sc_form_resoluciones_id_cloud_onchange(this, iSeqRow) });
  $('#id_sc_field_es_pos_electronico' + iSeqRow).bind('blur', function() { sc_form_resoluciones_es_pos_electronico_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_resoluciones_es_pos_electronico_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_resoluciones_es_pos_electronico_onfocus(this, iSeqRow) });
  $('#id_sc_field_pc_usar_automaticamente' + iSeqRow).bind('blur', function() { sc_form_resoluciones_pc_usar_automaticamente_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_resoluciones_pc_usar_automaticamente_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_resoluciones_pc_usar_automaticamente_onfocus(this, iSeqRow) });
  $('#id_sc_field_pc_mostrar_impresion' + iSeqRow).bind('blur', function() { sc_form_resoluciones_pc_mostrar_impresion_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_resoluciones_pc_mostrar_impresion_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_resoluciones_pc_mostrar_impresion_onfocus(this, iSeqRow) });
  $('#id_sc_field_pc_qr_pos_a_fel' + iSeqRow).bind('blur', function() { sc_form_resoluciones_pc_qr_pos_a_fel_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_resoluciones_pc_qr_pos_a_fel_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_resoluciones_pc_qr_pos_a_fel_onfocus(this, iSeqRow) });
  $('#id_sc_field_conse_temp' + iSeqRow).bind('blur', function() { sc_form_resoluciones_conse_temp_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_resoluciones_conse_temp_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_resoluciones_conse_temp_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_cloudx' + iSeqRow).bind('blur', function() { sc_form_resoluciones_id_cloudx_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_resoluciones_id_cloudx_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_resoluciones_id_cloudx_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-es_pos_electronico' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-id_cloudx' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-parametro_cont' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pc_usar_automaticamente' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pc_mostrar_impresion' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-pc_qr_pos_a_fel' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-movimiento' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-id_cloud' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_resoluciones_id_factp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_idcentrocosto_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_idcentrocosto();
  scCssBlur(oThis);
}

function sc_form_resoluciones_idcentrocosto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_idcentrocosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_resoluciones_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_resolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_resolucion();
  scCssBlur(oThis);
}

function sc_form_resoluciones_resolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_resolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_movimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_movimiento();
  scCssBlur(oThis);
}

function sc_form_resoluciones_movimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_movimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_consecutivo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_valor_inicial_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_valor_inicial();
  scCssBlur(oThis);
}

function sc_form_resoluciones_valor_inicial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_valor_inicial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_valor_final_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_valor_final();
  scCssBlur(oThis);
}

function sc_form_resoluciones_valor_final_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_valor_final_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_fecha_vence_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_fecha_vence();
  scCssBlur(oThis);
}

function sc_form_resoluciones_fecha_vence_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_fecha_vence_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_resoluciones_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_noti_dias_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_noti_dias();
  scCssBlur(oThis);
}

function sc_form_resoluciones_noti_dias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_noti_dias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_noti_consecu_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_noti_consecu();
  scCssBlur(oThis);
}

function sc_form_resoluciones_noti_consecu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_noti_consecu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_res_electronica_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_res_electronica();
  scCssBlur(oThis);
}

function sc_form_resoluciones_res_electronica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_res_electronica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_n_resolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_n_resolucion();
  scCssBlur(oThis);
}

function sc_form_resoluciones_n_resolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_n_resolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_activar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_vigencia_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_vigencia();
  scCssBlur(oThis);
}

function sc_form_resoluciones_vigencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_resoluciones_event_vigencia_onchange();
}

function sc_form_resoluciones_vigencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_fecha_exp_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_fecha_exp();
  scCssBlur(oThis);
}

function sc_form_resoluciones_fecha_exp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_resoluciones_event_fecha_exp_onchange();
}

function sc_form_resoluciones_fecha_exp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_parametro_cont_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_parametro_cont();
  scCssBlur(oThis);
}

function sc_form_resoluciones_parametro_cont_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_parametro_cont_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_cant_doc_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_cant_doc();
  scCssBlur(oThis);
}

function sc_form_resoluciones_cant_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_cant_doc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_id_cloud_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_es_pos_electronico_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_es_pos_electronico();
  scCssBlur(oThis);
}

function sc_form_resoluciones_es_pos_electronico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_es_pos_electronico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_pc_usar_automaticamente_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_pc_usar_automaticamente();
  scCssBlur(oThis);
}

function sc_form_resoluciones_pc_usar_automaticamente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_pc_usar_automaticamente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_pc_mostrar_impresion_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_pc_mostrar_impresion();
  scCssBlur(oThis);
}

function sc_form_resoluciones_pc_mostrar_impresion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_pc_mostrar_impresion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_pc_qr_pos_a_fel_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_pc_qr_pos_a_fel();
  scCssBlur(oThis);
}

function sc_form_resoluciones_pc_qr_pos_a_fel_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_pc_qr_pos_a_fel_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_conse_temp_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_conse_temp();
  scCssBlur(oThis);
}

function sc_form_resoluciones_conse_temp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_conse_temp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_resoluciones_id_cloudx_onblur(oThis, iSeqRow) {
  do_ajax_form_resoluciones_validate_id_cloudx();
  scCssBlur(oThis);
}

function sc_form_resoluciones_id_cloudx_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_resoluciones_id_cloudx_onfocus(oThis, iSeqRow) {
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
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("prefijo", "", status);
	displayChange_field("resolucion", "", status);
	displayChange_field("n_resolucion", "", status);
	displayChange_field("fecha_exp", "", status);
	displayChange_field("vigencia", "", status);
	displayChange_field("fecha_vence", "", status);
	displayChange_field("res_electronica", "", status);
	displayChange_field("es_pos_electronico", "", status);
	displayChange_field("id_cloudx", "", status);
	displayChange_field("cant_doc", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("parametro_cont", "", status);
	displayChange_field("pc_usar_automaticamente", "", status);
	displayChange_field("pc_mostrar_impresion", "", status);
	displayChange_field("pc_qr_pos_a_fel", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("valor_inicial", "", status);
	displayChange_field("valor_final", "", status);
	displayChange_field("conse_temp", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("noti_dias", "", status);
	displayChange_field("noti_consecu", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("movimiento", "", status);
	displayChange_field("idcentrocosto", "", status);
	displayChange_field("observacion", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_prefijo(row, status);
	displayChange_field_resolucion(row, status);
	displayChange_field_n_resolucion(row, status);
	displayChange_field_fecha_exp(row, status);
	displayChange_field_vigencia(row, status);
	displayChange_field_fecha_vence(row, status);
	displayChange_field_res_electronica(row, status);
	displayChange_field_es_pos_electronico(row, status);
	displayChange_field_id_cloudx(row, status);
	displayChange_field_cant_doc(row, status);
	displayChange_field_parametro_cont(row, status);
	displayChange_field_pc_usar_automaticamente(row, status);
	displayChange_field_pc_mostrar_impresion(row, status);
	displayChange_field_pc_qr_pos_a_fel(row, status);
	displayChange_field_valor_inicial(row, status);
	displayChange_field_valor_final(row, status);
	displayChange_field_conse_temp(row, status);
	displayChange_field_noti_dias(row, status);
	displayChange_field_noti_consecu(row, status);
	displayChange_field_movimiento(row, status);
	displayChange_field_idcentrocosto(row, status);
	displayChange_field_observacion(row, status);
}

function displayChange_field(field, row, status) {
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("resolucion" == field) {
		displayChange_field_resolucion(row, status);
	}
	if ("n_resolucion" == field) {
		displayChange_field_n_resolucion(row, status);
	}
	if ("fecha_exp" == field) {
		displayChange_field_fecha_exp(row, status);
	}
	if ("vigencia" == field) {
		displayChange_field_vigencia(row, status);
	}
	if ("fecha_vence" == field) {
		displayChange_field_fecha_vence(row, status);
	}
	if ("res_electronica" == field) {
		displayChange_field_res_electronica(row, status);
	}
	if ("es_pos_electronico" == field) {
		displayChange_field_es_pos_electronico(row, status);
	}
	if ("id_cloudx" == field) {
		displayChange_field_id_cloudx(row, status);
	}
	if ("cant_doc" == field) {
		displayChange_field_cant_doc(row, status);
	}
	if ("parametro_cont" == field) {
		displayChange_field_parametro_cont(row, status);
	}
	if ("pc_usar_automaticamente" == field) {
		displayChange_field_pc_usar_automaticamente(row, status);
	}
	if ("pc_mostrar_impresion" == field) {
		displayChange_field_pc_mostrar_impresion(row, status);
	}
	if ("pc_qr_pos_a_fel" == field) {
		displayChange_field_pc_qr_pos_a_fel(row, status);
	}
	if ("valor_inicial" == field) {
		displayChange_field_valor_inicial(row, status);
	}
	if ("valor_final" == field) {
		displayChange_field_valor_final(row, status);
	}
	if ("conse_temp" == field) {
		displayChange_field_conse_temp(row, status);
	}
	if ("noti_dias" == field) {
		displayChange_field_noti_dias(row, status);
	}
	if ("noti_consecu" == field) {
		displayChange_field_noti_consecu(row, status);
	}
	if ("movimiento" == field) {
		displayChange_field_movimiento(row, status);
	}
	if ("idcentrocosto" == field) {
		displayChange_field_idcentrocosto(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_resolucion(row, status) {
}

function displayChange_field_n_resolucion(row, status) {
}

function displayChange_field_fecha_exp(row, status) {
}

function displayChange_field_vigencia(row, status) {
}

function displayChange_field_fecha_vence(row, status) {
}

function displayChange_field_res_electronica(row, status) {
}

function displayChange_field_es_pos_electronico(row, status) {
}

function displayChange_field_id_cloudx(row, status) {
}

function displayChange_field_cant_doc(row, status) {
}

function displayChange_field_parametro_cont(row, status) {
}

function displayChange_field_pc_usar_automaticamente(row, status) {
}

function displayChange_field_pc_mostrar_impresion(row, status) {
}

function displayChange_field_pc_qr_pos_a_fel(row, status) {
}

function displayChange_field_valor_inicial(row, status) {
}

function displayChange_field_valor_final(row, status) {
}

function displayChange_field_conse_temp(row, status) {
}

function displayChange_field_noti_dias(row, status) {
}

function displayChange_field_noti_consecu(row, status) {
}

function displayChange_field_movimiento(row, status) {
}

function displayChange_field_idcentrocosto(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_resoluciones_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_exp" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_exp" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_resoluciones_validate_fecha_exp(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_exp']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_fecha_vence" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_vence" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_resoluciones_validate_fecha_vence(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_vence']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_resoluciones')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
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

