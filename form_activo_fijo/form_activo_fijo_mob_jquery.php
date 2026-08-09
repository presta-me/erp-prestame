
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
  scEventControl_data["tipo_de_activo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["producto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_producto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_pro_act" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["f_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["centrocosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado_act" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["metodo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["garantia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tiempo_garantia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["state" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["poliza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["numero_p" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["empresa_p" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tiempo_poliza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_poliza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["depre_acu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valori_acu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["deteri_acu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_neto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["depre_acu_tri" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valori_acu_tri" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["deteri_acu_tri" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_neto_tri" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["forence" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tributario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["resp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["hijos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["histo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["histo2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_de_activo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_de_activo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["producto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["producto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_producto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_producto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_pro_act" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_pro_act" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["f_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["f_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_act" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_act" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["metodo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["metodo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["garantia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["garantia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_garantia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_garantia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["state" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["state" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["poliza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["poliza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["numero_p" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["numero_p" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empresa_p" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empresa_p" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_poliza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_poliza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_poliza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_poliza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["depre_acu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["depre_acu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valori_acu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valori_acu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deteri_acu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deteri_acu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_neto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_neto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["depre_acu_tri" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["depre_acu_tri" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valori_acu_tri" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valori_acu_tri" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deteri_acu_tri" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deteri_acu_tri" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_neto_tri" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_neto_tri" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["forence" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["forence" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tributario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tributario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hijos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hijos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["histo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["histo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["histo2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["histo2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["producto" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_de_activo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centrocosto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado_act" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("metodo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("state" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_id_onblur(this, iSeqRow) })
                                .bind('focus', function() { sc_form_activo_fijo_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_producto' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_producto_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_producto_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_proveedor_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_activo_fijo_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_de_activo' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tipo_de_activo_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_activo_fijo_tipo_de_activo_onfocus(this, iSeqRow) });
  $('#id_sc_field_garantia' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_garantia_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc_form_activo_fijo_garantia_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_garantia_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_garantia' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tiempo_garantia_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_activo_fijo_tiempo_garantia_onfocus(this, iSeqRow) });
  $('#id_sc_field_poliza' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_poliza_onblur(this, iSeqRow) })
                                    .bind('click', function() { sc_form_activo_fijo_poliza_onclick(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_activo_fijo_poliza_onfocus(this, iSeqRow) });
  $('#id_sc_field_numero_p' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_numero_p_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_numero_p_onfocus(this, iSeqRow) });
  $('#id_sc_field_empresa_p' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_empresa_p_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_activo_fijo_empresa_p_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_poliza' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tiempo_poliza_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_activo_fijo_tiempo_poliza_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_poliza' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valor_poliza_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_valor_poliza_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_compra' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valor_compra_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_valor_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_depre_acu' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_depre_acu_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_activo_fijo_depre_acu_onfocus(this, iSeqRow) });
  $('#id_sc_field_valori_acu' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valori_acu_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_valori_acu_onfocus(this, iSeqRow) });
  $('#id_sc_field_deteri_acu' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_deteri_acu_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_deteri_acu_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_neto' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valor_neto_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_valor_neto_onfocus(this, iSeqRow) });
  $('#id_sc_field_depre_acu_tri' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_depre_acu_tri_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_activo_fijo_depre_acu_tri_onfocus(this, iSeqRow) });
  $('#id_sc_field_valori_acu_tri' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valori_acu_tri_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_activo_fijo_valori_acu_tri_onfocus(this, iSeqRow) });
  $('#id_sc_field_deteri_acu_tri' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_deteri_acu_tri_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_activo_fijo_deteri_acu_tri_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_neto_tri' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_valor_neto_tri_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_activo_fijo_valor_neto_tri_onfocus(this, iSeqRow) });
  $('#id_sc_field_metodo' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_metodo_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_activo_fijo_metodo_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_producto' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_id_producto_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_activo_fijo_id_producto_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_pro_act' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_id_pro_act_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_id_pro_act_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_centrocosto_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_activo_fijo_centrocosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_f_compra' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_f_compra_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_f_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_act' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_estado_act_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_estado_act_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_activo_fijo_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_state' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_state_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_activo_fijo_state_onfocus(this, iSeqRow) });
  $('#id_sc_field_forence' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_forence_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_activo_fijo_forence_onfocus(this, iSeqRow) });
  $('#id_sc_field_hijos' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_hijos_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_activo_fijo_hijos_onfocus(this, iSeqRow) });
  $('#id_sc_field_histo' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_histo_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_activo_fijo_histo_onfocus(this, iSeqRow) });
  $('#id_sc_field_resp' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_resp_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_activo_fijo_resp_onfocus(this, iSeqRow) });
  $('#id_sc_field_tributario' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_activo_fijo_tributario_onfocus(this, iSeqRow) });
  $('#id_sc_field_histo2' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_histo2_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_activo_fijo_histo2_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_activo_fijo_id_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_id();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_producto_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_producto();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_producto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_activo_fijo_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_activo_fijo_tipo_de_activo_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_tipo_de_activo();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_tipo_de_activo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_garantia_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_garantia();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_garantia_onclick(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_event_garantia_onclick();
}

function sc_form_activo_fijo_garantia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_tiempo_garantia_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_tiempo_garantia();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_tiempo_garantia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_poliza_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_poliza();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_poliza_onclick(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_event_poliza_onclick();
}

function sc_form_activo_fijo_poliza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_numero_p_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_numero_p();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_numero_p_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_empresa_p_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_empresa_p();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_empresa_p_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_tiempo_poliza_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_tiempo_poliza();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_tiempo_poliza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valor_poliza_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valor_poliza();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valor_poliza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valor_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valor_compra();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valor_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_depre_acu_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_depre_acu();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_depre_acu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valori_acu_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valori_acu();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valori_acu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_deteri_acu_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_deteri_acu();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_deteri_acu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valor_neto_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valor_neto();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valor_neto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_depre_acu_tri_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_depre_acu_tri();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_depre_acu_tri_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valori_acu_tri_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valori_acu_tri();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valori_acu_tri_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_deteri_acu_tri_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_deteri_acu_tri();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_deteri_acu_tri_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_valor_neto_tri_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_valor_neto_tri();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_valor_neto_tri_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_metodo_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_metodo();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_metodo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_id_producto_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_id_producto();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_id_producto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_id_pro_act_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_id_pro_act();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_id_pro_act_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_centrocosto_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_centrocosto();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_centrocosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_f_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_f_compra();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_f_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_estado_act_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_estado_act();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_estado_act_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_state_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_state();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_state_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_forence_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_forence();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_forence_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_hijos_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_hijos();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_hijos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_histo_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_histo();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_histo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_resp_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_resp();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_resp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_tributario_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_tributario();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_tributario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_activo_fijo_histo2_onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_mob_validate_histo2();
  scCssBlur(oThis);
}

function sc_form_activo_fijo_histo2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_activo_fijo_mob_form" + pageNo).hide();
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
  $("#id_sc_field_f_compra" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_f_compra" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_activo_fijo_mob_validate_f_compra(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['f_compra']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  var btnPos = $('#sc_btgp_btn_' + sGroup).offset();
  scBtnGrpStatus[sGroup] = 'open';
  $('#sc_btgp_btn_' + sGroup).mouseout(function() {
    scBtnGrpStatus[sGroup] = '';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  }).mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  });
  $('#sc_btgp_div_' + sGroup + ' span a').click(function() {
    scBtnGrpStatus[sGroup] = 'out';
    scBtnGrpHide(sGroup);
  });
  $('#sc_btgp_div_' + sGroup).css({
    'left': btnPos.left
  })
  .mouseover(function() {
    scBtnGrpStatus[sGroup] = 'over';
  })
  .mouseleave(function() {
    scBtnGrpStatus[sGroup] = 'out';
    setTimeout(function() {
      scBtnGrpHide(sGroup);
    }, 1000);
  })
  .show('fast');
}
function scBtnGrpHide(sGroup) {
  if ('over' != scBtnGrpStatus[sGroup]) {
    $('#sc_btgp_div_' + sGroup).hide('fast');
  }
}
