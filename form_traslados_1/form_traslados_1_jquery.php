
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
  scEventControl_data["cod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro_destinosol" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["consecutivo_inter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidad_trasladada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prod" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_und" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_codigo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantidades" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vir_atributo_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insetar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["user_autorizo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro_destinosol" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro_destinosol" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_inter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_inter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_trasladada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_trasladada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_und" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_und" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_codigo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_codigo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidades" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidades" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vir_atributo_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vir_atributo_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insetar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insetar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["user_autorizo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["user_autorizo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prod" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro_destinosol" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("virtual_und" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("vir_atributo_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("prod" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("virtual_codigo" + iSeq == fieldName) {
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
  $('#id_sc_field_id_soltraslado' + iSeqRow).bind('change', function() { sc_form_traslados_1_id_soltraslado_onchange(this, iSeqRow) });
  $('#id_sc_field_cod' + iSeqRow).bind('blur', function() { sc_form_traslados_1_cod_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_traslados_1_cod_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_traslados_1_cod_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_traslados_1_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_traslados_1_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_traslados_1_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_traslados_1_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_traslados_1_fecha_hora_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_1_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_origen' + iSeqRow).bind('change', function() { sc_form_traslados_1_centro_origen_onchange(this, iSeqRow) });
  $('#id_sc_field_centro_destino' + iSeqRow).bind('change', function() { sc_form_traslados_1_centro_destino_onchange(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_form_traslados_1_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_traslados_1_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_traslados_1_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_traslados_1_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_traslados_1_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_matriz' + iSeqRow).bind('change', function() { sc_form_traslados_1_matriz_onchange(this, iSeqRow) });
  $('#id_sc_field_fechaenvio' + iSeqRow).bind('change', function() { sc_form_traslados_1_fechaenvio_onchange(this, iSeqRow) });
  $('#id_sc_field_fechaenvio_hora' + iSeqRow).bind('change', function() { sc_form_traslados_1_fechaenvio_hora_onchange(this, iSeqRow) });
  $('#id_sc_field_user_autorizo' + iSeqRow).bind('blur', function() { sc_form_traslados_1_user_autorizo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_traslados_1_user_autorizo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_1_user_autorizo_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_traslados_1_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_traslados_1_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_traslados_1_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro_destinosol' + iSeqRow).bind('blur', function() { sc_form_traslados_1_subcentro_destinosol_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_traslados_1_subcentro_destinosol_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_traslados_1_subcentro_destinosol_onfocus(this, iSeqRow) });
  $('#id_sc_field_observ' + iSeqRow).bind('blur', function() { sc_form_traslados_1_observ_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_traslados_1_observ_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_traslados_1_observ_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo_inter' + iSeqRow).bind('blur', function() { sc_form_traslados_1_consecutivo_inter_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_traslados_1_consecutivo_inter_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_traslados_1_consecutivo_inter_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_total' + iSeqRow).bind('blur', function() { sc_form_traslados_1_valor_total_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_traslados_1_valor_total_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_traslados_1_valor_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_boton_insetar' + iSeqRow).bind('blur', function() { sc_form_traslados_1_boton_insetar_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_traslados_1_boton_insetar_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_traslados_1_boton_insetar_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidades' + iSeqRow).bind('blur', function() { sc_form_traslados_1_cantidades_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_traslados_1_cantidades_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_traslados_1_cantidades_onfocus(this, iSeqRow) });
  $('#id_sc_field_det' + iSeqRow).bind('blur', function() { sc_form_traslados_1_det_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_traslados_1_det_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_traslados_1_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_prod' + iSeqRow).bind('blur', function() { sc_form_traslados_1_prod_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_traslados_1_prod_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_traslados_1_prod_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_codigo' + iSeqRow).bind('blur', function() { sc_form_traslados_1_virtual_codigo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_traslados_1_virtual_codigo_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_traslados_1_virtual_codigo_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_und' + iSeqRow).bind('blur', function() { sc_form_traslados_1_virtual_und_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_traslados_1_virtual_und_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_traslados_1_virtual_und_onfocus(this, iSeqRow) });
  $('#id_sc_field_vir_atributo_id' + iSeqRow).bind('blur', function() { sc_form_traslados_1_vir_atributo_id_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_traslados_1_vir_atributo_id_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_traslados_1_vir_atributo_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_trasladada' + iSeqRow).bind('blur', function() { sc_form_traslados_1_cantidad_trasladada_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_traslados_1_cantidad_trasladada_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_traslados_1_cantidad_trasladada_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_traslados_1_id_soltraslado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_cod_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_cod();
  scCssBlur(oThis);
}

function sc_form_traslados_1_cod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_cod_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_1_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_traslados_1_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_fecha_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_centro_origen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_centro_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_traslados_1_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_matriz_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_fechaenvio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_fechaenvio_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_user_autorizo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_user_autorizo();
  scCssBlur(oThis);
}

function sc_form_traslados_1_user_autorizo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_user_autorizo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_traslados_1_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_subcentro_destinosol_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_subcentro_destinosol();
  scCssBlur(oThis);
}

function sc_form_traslados_1_subcentro_destinosol_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_subcentro_destinosol_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_observ_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_observ();
  scCssBlur(oThis);
}

function sc_form_traslados_1_observ_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_observ_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_consecutivo_inter_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_consecutivo_inter();
  scCssBlur(oThis);
}

function sc_form_traslados_1_consecutivo_inter_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_consecutivo_inter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_valor_total_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_valor_total();
  scCssBlur(oThis);
}

function sc_form_traslados_1_valor_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_valor_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_boton_insetar_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_boton_insetar();
  scCssBlur(oThis);
}

function sc_form_traslados_1_boton_insetar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_boton_insetar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_cantidades_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_cantidades();
  scCssBlur(oThis);
}

function sc_form_traslados_1_cantidades_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_cantidades_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_det_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_det();
  scCssBlur(oThis);
}

function sc_form_traslados_1_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_prod_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_prod();
  scCssBlur(oThis);
}

function sc_form_traslados_1_prod_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_1_event_prod_onchange();
}

function sc_form_traslados_1_prod_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_traslados_1_virtual_codigo_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_virtual_codigo();
  scCssBlur(oThis);
}

function sc_form_traslados_1_virtual_codigo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_traslados_1_event_virtual_codigo_onchange();
}

function sc_form_traslados_1_virtual_codigo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_virtual_und_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_virtual_und();
  scCssBlur(oThis);
}

function sc_form_traslados_1_virtual_und_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_virtual_und_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_vir_atributo_id_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_vir_atributo_id();
  scCssBlur(oThis);
}

function sc_form_traslados_1_vir_atributo_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_vir_atributo_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_traslados_1_cantidad_trasladada_onblur(oThis, iSeqRow) {
  do_ajax_form_traslados_1_validate_cantidad_trasladada();
  scCssBlur(oThis);
}

function sc_form_traslados_1_cantidad_trasladada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_traslados_1_cantidad_trasladada_onfocus(oThis, iSeqRow) {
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
}

function displayChange_block_0(status) {
	displayChange_field("cod", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("subcentro_destinosol", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("observ", "", status);
	displayChange_field("consecutivo_inter", "", status);
	displayChange_field("valor_total", "", status);
	displayChange_field("cantidad_trasladada", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("prod", "", status);
	displayChange_field("virtual_und", "", status);
	displayChange_field("virtual_codigo", "", status);
	displayChange_field("cantidades", "", status);
	displayChange_field("vir_atributo_id", "", status);
	displayChange_field("boton_insetar", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("det", "", status);
	displayChange_field("user_autorizo", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cod(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_subcentro_destinosol(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_observ(row, status);
	displayChange_field_consecutivo_inter(row, status);
	displayChange_field_valor_total(row, status);
	displayChange_field_cantidad_trasladada(row, status);
	displayChange_field_prod(row, status);
	displayChange_field_virtual_und(row, status);
	displayChange_field_virtual_codigo(row, status);
	displayChange_field_cantidades(row, status);
	displayChange_field_vir_atributo_id(row, status);
	displayChange_field_boton_insetar(row, status);
	displayChange_field_det(row, status);
	displayChange_field_user_autorizo(row, status);
}

function displayChange_field(field, row, status) {
	if ("cod" == field) {
		displayChange_field_cod(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("subcentro_destinosol" == field) {
		displayChange_field_subcentro_destinosol(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("observ" == field) {
		displayChange_field_observ(row, status);
	}
	if ("consecutivo_inter" == field) {
		displayChange_field_consecutivo_inter(row, status);
	}
	if ("valor_total" == field) {
		displayChange_field_valor_total(row, status);
	}
	if ("cantidad_trasladada" == field) {
		displayChange_field_cantidad_trasladada(row, status);
	}
	if ("prod" == field) {
		displayChange_field_prod(row, status);
	}
	if ("virtual_und" == field) {
		displayChange_field_virtual_und(row, status);
	}
	if ("virtual_codigo" == field) {
		displayChange_field_virtual_codigo(row, status);
	}
	if ("cantidades" == field) {
		displayChange_field_cantidades(row, status);
	}
	if ("vir_atributo_id" == field) {
		displayChange_field_vir_atributo_id(row, status);
	}
	if ("boton_insetar" == field) {
		displayChange_field_boton_insetar(row, status);
	}
	if ("det" == field) {
		displayChange_field_det(row, status);
	}
	if ("user_autorizo" == field) {
		displayChange_field_user_autorizo(row, status);
	}
}

function displayChange_field_cod(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_subcentro_destinosol(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro_destinosol__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro_destinosol" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro_destinosol");
	}
}

function displayChange_field_subcentro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro");
	}
}

function displayChange_field_observ(row, status) {
}

function displayChange_field_consecutivo_inter(row, status) {
}

function displayChange_field_valor_total(row, status) {
}

function displayChange_field_cantidad_trasladada(row, status) {
}

function displayChange_field_prod(row, status) {
}

function displayChange_field_virtual_und(row, status) {
}

function displayChange_field_virtual_codigo(row, status) {
}

function displayChange_field_cantidades(row, status) {
}

function displayChange_field_vir_atributo_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_vir_atributo_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_vir_atributo_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "vir_atributo_id");
	}
}

function displayChange_field_boton_insetar(row, status) {
}

function displayChange_field_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_trasladosdetalle_2")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_trasladosdetalle_2")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_user_autorizo(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro_destinosol("all", "on");
	displayChange_field_subcentro("all", "on");
	displayChange_field_vir_atributo_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_traslados_1_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fechaenvio" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaenvio" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fechaenvio']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaenvio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_traslados_1_validate_fechaenvio(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaenvio']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_traslados_1')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "subcentro_destinosol" == specificField) {
    scJQSelect2Add_subcentro_destinosol(seqRow);
  }
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "vir_atributo_id" == specificField) {
    scJQSelect2Add_vir_atributo_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_subcentro_destinosol(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_destinosol_obj" : "#id_sc_field_subcentro_destinosol" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_destinosol_obj',
      dropdownCssClass: 'css_subcentro_destinosol_obj',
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

function scJQSelect2Add_subcentro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_obj" : "#id_sc_field_subcentro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_obj',
      dropdownCssClass: 'css_subcentro_obj',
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

function scJQSelect2Add_vir_atributo_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_vir_atributo_id_obj" : "#id_sc_field_vir_atributo_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_vir_atributo_id_obj',
      dropdownCssClass: 'css_vir_atributo_id_obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro_destinosol) { displayChange_field_subcentro_destinosol(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_vir_atributo_id) { displayChange_field_vir_atributo_id(iLine, "on"); } }, 150);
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

