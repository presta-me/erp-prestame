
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
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ref_pro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["un_medida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["recibida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje_dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["color_new_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_atributos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subc_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa_new_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["comparado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imp_consumo_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["porcentaje_iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["codlote_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_rem_compra_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["ref_pro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ref_pro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["change"]) {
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
  if (scEventControl_data["porcentaje_dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_dscto_" + iSeqRow]["change"]) {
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
  if (scEventControl_data["color_new_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["color_new_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_atributos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_atributos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subc_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subc_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa_new_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa_new_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["comparado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["comparado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobretasa_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobretasa_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_iva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje_iva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["codlote_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["codlote_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_rem_compra_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_rem_compra_" + iSeqRow]["change"]) {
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
  if ("subc_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("placa_new_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("articulo_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("un_medida_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_detalle_causacion_sin_oc_rename_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcausacion_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_idcausacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_detalle_causacion_sin_oc_rename_idcausacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_idcausacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_detalle_causacion_sin_oc_rename_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_cantidad__onchange(this, iSeqRow) });
  $('#id_sc_field_valor_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_valor__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_causacion_sin_oc_rename_valor__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_iva__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_detalle_causacion_sin_oc_rename_iva__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_dscto__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_causacion_sin_oc_rename_dscto__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_detalle_causacion_sin_oc_rename_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_observacion__onchange(this, iSeqRow) });
  $('#id_sc_field_recibida_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_recibida__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_detalle_causacion_sin_oc_rename_recibida__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_recibida__onfocus(this, iSeqRow) });
  $('#id_sc_field_faltante_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_faltante__onchange(this, iSeqRow) });
  $('#id_sc_field_sobrante_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_sobrante__onchange(this, iSeqRow) });
  $('#id_sc_field_consecutivotmp_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_consecutivotmp__onchange(this, iSeqRow) });
  $('#id_sc_field_genera_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_genera__onchange(this, iSeqRow) });
  $('#id_sc_field_nombre_art_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_nombre_art__onchange(this, iSeqRow) });
  $('#id_sc_field_ref_pro_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_ref_pro__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_detalle_causacion_sin_oc_rename_ref_pro__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_ref_pro__onfocus(this, iSeqRow) });
  $('#id_sc_field_dpp_art_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_dpp_art__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_detalle_causacion_sin_oc_rename_dpp_art__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_dpp_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_ordenc_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_id_ordenc__onchange(this, iSeqRow) });
  $('#id_sc_field_un_medida_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_un_medida__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_causacion_sin_oc_rename_un_medida__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_un_medida__onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_art_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_grupo_art__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_causacion_sin_oc_rename_grupo_art__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_grupo_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_comparado_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_comparado__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_causacion_sin_oc_rename_comparado__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_comparado__onfocus(this, iSeqRow) });
  $('#id_sc_field_devolucion_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_devolucion__onchange(this, iSeqRow) });
  $('#id_sc_field_valor_devolucion_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_valor_devolucion__onchange(this, iSeqRow) });
  $('#id_sc_field_vr_costopromedio_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_vr_costopromedio__onchange(this, iSeqRow) });
  $('#id_sc_field_dscto_siniva_devolucion_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_dscto_siniva_devolucion__onchange(this, iSeqRow) });
  $('#id_sc_field_porcentaje_dscto_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_imp_consumo_valor_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa_valor_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_rem_compra_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_id_rem_compra__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_detalle_causacion_sin_oc_rename_id_rem_compra__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_id_rem_compra__onfocus(this, iSeqRow) });
  $('#id_sc_field_placa_new_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_placa_new__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_causacion_sin_oc_rename_placa_new__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_placa_new__onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_iva_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_color_new_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_color_new__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_detalle_causacion_sin_oc_rename_color_new__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_color_new__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_presenta_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_cant_presenta__onchange(this, iSeqRow) });
  $('#id_sc_field_ultimo_costo_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_ultimo_costo__onchange(this, iSeqRow) });
  $('#id_sc_field_compra_und_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_compra_und__onchange(this, iSeqRow) });
  $('#id_sc_field_devo_und_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_devo_und__onchange(this, iSeqRow) });
  $('#id_sc_field_subc_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_subc__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_detalle_causacion_sin_oc_rename_subc__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_subc__onfocus(this, iSeqRow) });
  $('#id_sc_field_codbar_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_codbar__onchange(this, iSeqRow) });
  $('#id_sc_field_codlote_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_codlote__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_detalle_causacion_sin_oc_rename_codlote__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_codlote__onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_atributos_' + iSeqRow).bind('blur', function() { sc_detalle_causacion_sin_oc_rename_virtual_atributos__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_detalle_causacion_sin_oc_rename_virtual_atributos__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_detalle_causacion_sin_oc_rename_virtual_atributos__onfocus(this, iSeqRow) });
  $('#id_sc_field_editar_atributos_' + iSeqRow).bind('change', function() { sc_detalle_causacion_sin_oc_rename_editar_atributos__onchange(this, iSeqRow) });
} // scJQEventsAdd

function sc_detalle_causacion_sin_oc_rename_id__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_id__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_idcausacion__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_idcausacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_idcausacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_idcausacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_articulo__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_articulo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_detalle_causacion_sin_oc_rename_event_articulo__onchange(iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_articulo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_cantidad__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_valor__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_iva__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_dscto__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_total__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_total__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_observacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_recibida__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_recibida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_recibida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_recibida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_faltante__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_sobrante__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_consecutivotmp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_genera__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_nombre_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_ref_pro__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_ref_pro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_ref_pro__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_ref_pro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_dpp_art__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_dpp_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_dpp_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_dpp_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_id_ordenc__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_un_medida__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_un_medida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_un_medida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_detalle_causacion_sin_oc_rename_event_un_medida__onchange(iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_un_medida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_grupo_art__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_grupo_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_grupo_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_grupo_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_comparado__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_comparado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_comparado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_comparado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_devolucion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_valor_devolucion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_vr_costopromedio__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_dscto_siniva_devolucion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_porcentaje_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_imp_consumo_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_imp_consumo_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_sobretasa_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_sobretasa_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_id_rem_compra__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_id_rem_compra_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_id_rem_compra__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_id_rem_compra__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_placa_new__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_placa_new_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_placa_new__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_placa_new__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_porcentaje_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_porcentaje_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_color_new__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_color_new_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_color_new__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_color_new__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_cant_presenta__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_ultimo_costo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_compra_und__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_devo_und__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_subc__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_subc_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_subc__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_subc__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_codbar__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_codlote__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_codlote_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_codlote__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_codlote__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_virtual_atributos__onblur(oThis, iSeqRow) {
  do_ajax_detalle_causacion_sin_oc_rename_validate_virtual_atributos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_virtual_atributos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_detalle_causacion_sin_oc_rename_virtual_atributos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_detalle_causacion_sin_oc_rename_editar_atributos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("articulo_", "", status);
	displayChange_field("ref_pro_", "", status);
	displayChange_field("un_medida_", "", status);
	displayChange_field("recibida_", "", status);
	displayChange_field("valor_", "", status);
	displayChange_field("porcentaje_dscto_", "", status);
	displayChange_field("dpp_art_", "", status);
	displayChange_field("iva_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("color_new_", "", status);
	displayChange_field("virtual_atributos_", "", status);
	displayChange_field("subc_", "", status);
	displayChange_field("placa_new_", "", status);
	displayChange_field("dscto_", "", status);
	displayChange_field("grupo_art_", "", status);
	displayChange_field("comparado_", "", status);
	displayChange_field("imp_consumo_valor_", "", status);
	displayChange_field("sobretasa_valor_", "", status);
	displayChange_field("porcentaje_iva_", "", status);
	displayChange_field("codlote_", "", status);
	displayChange_field("id_rem_compra_", "", status);
	displayChange_field("idcausacion_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_articulo_(row, status);
	displayChange_field_ref_pro_(row, status);
	displayChange_field_un_medida_(row, status);
	displayChange_field_recibida_(row, status);
	displayChange_field_valor_(row, status);
	displayChange_field_porcentaje_dscto_(row, status);
	displayChange_field_dpp_art_(row, status);
	displayChange_field_iva_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_color_new_(row, status);
	displayChange_field_virtual_atributos_(row, status);
	displayChange_field_subc_(row, status);
	displayChange_field_placa_new_(row, status);
	displayChange_field_dscto_(row, status);
	displayChange_field_grupo_art_(row, status);
	displayChange_field_comparado_(row, status);
	displayChange_field_imp_consumo_valor_(row, status);
	displayChange_field_sobretasa_valor_(row, status);
	displayChange_field_porcentaje_iva_(row, status);
	displayChange_field_codlote_(row, status);
	displayChange_field_id_rem_compra_(row, status);
	displayChange_field_idcausacion_(row, status);
	displayChange_field_id_(row, status);
}

function displayChange_field(field, row, status) {
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("ref_pro_" == field) {
		displayChange_field_ref_pro_(row, status);
	}
	if ("un_medida_" == field) {
		displayChange_field_un_medida_(row, status);
	}
	if ("recibida_" == field) {
		displayChange_field_recibida_(row, status);
	}
	if ("valor_" == field) {
		displayChange_field_valor_(row, status);
	}
	if ("porcentaje_dscto_" == field) {
		displayChange_field_porcentaje_dscto_(row, status);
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
	if ("color_new_" == field) {
		displayChange_field_color_new_(row, status);
	}
	if ("virtual_atributos_" == field) {
		displayChange_field_virtual_atributos_(row, status);
	}
	if ("subc_" == field) {
		displayChange_field_subc_(row, status);
	}
	if ("placa_new_" == field) {
		displayChange_field_placa_new_(row, status);
	}
	if ("dscto_" == field) {
		displayChange_field_dscto_(row, status);
	}
	if ("grupo_art_" == field) {
		displayChange_field_grupo_art_(row, status);
	}
	if ("comparado_" == field) {
		displayChange_field_comparado_(row, status);
	}
	if ("imp_consumo_valor_" == field) {
		displayChange_field_imp_consumo_valor_(row, status);
	}
	if ("sobretasa_valor_" == field) {
		displayChange_field_sobretasa_valor_(row, status);
	}
	if ("porcentaje_iva_" == field) {
		displayChange_field_porcentaje_iva_(row, status);
	}
	if ("codlote_" == field) {
		displayChange_field_codlote_(row, status);
	}
	if ("id_rem_compra_" == field) {
		displayChange_field_id_rem_compra_(row, status);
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

function displayChange_field_ref_pro_(row, status) {
}

function displayChange_field_un_medida_(row, status) {
}

function displayChange_field_recibida_(row, status) {
}

function displayChange_field_valor_(row, status) {
}

function displayChange_field_porcentaje_dscto_(row, status) {
}

function displayChange_field_dpp_art_(row, status) {
}

function displayChange_field_iva_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_color_new_(row, status) {
}

function displayChange_field_virtual_atributos_(row, status) {
}

function displayChange_field_subc_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subc___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subc_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subc_");
	}
}

function displayChange_field_placa_new_(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_placa_new___obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_placa_new_" + row).select2("destroy");
		}
		scJQSelect2Add(row, "placa_new_");
	}
}

function displayChange_field_dscto_(row, status) {
}

function displayChange_field_grupo_art_(row, status) {
}

function displayChange_field_comparado_(row, status) {
}

function displayChange_field_imp_consumo_valor_(row, status) {
}

function displayChange_field_sobretasa_valor_(row, status) {
}

function displayChange_field_porcentaje_iva_(row, status) {
}

function displayChange_field_codlote_(row, status) {
}

function displayChange_field_id_rem_compra_(row, status) {
}

function displayChange_field_idcausacion_(row, status) {
}

function displayChange_field_id_(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subc_("all", "on");
	displayChange_field_placa_new_("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_detalle_causacion_sin_oc_rename_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(39);
		}
	}
}
<?php

$formWidthCorrection = '';
if (false !== strpos($this->Ini->form_table_width, 'calc')) {
	$formWidthCalc = substr($this->Ini->form_table_width, strpos($this->Ini->form_table_width, '(') + 1);
	$formWidthCalc = substr($formWidthCalc, 0, strpos($formWidthCalc, ')'));
	$formWidthParts = explode(' ', $formWidthCalc);
	if (3 == count($formWidthParts) && 'px' == substr($formWidthParts[2], -2)) {
		$formWidthParts[2] = substr($formWidthParts[2], 0, -2) / 2;
		$formWidthCorrection = $formWidthParts[1] . ' ' . $formWidthParts[2];
	}
}

?>

$(window).scroll(function() {
	scSetFixedHeaders();
});

var rerunHeaderDisplay = 1;

function scSetFixedHeaders(forceDisplay) {
	if (null == forceDisplay) {
		forceDisplay = false;
	}
	var divScroll, formHeaders, headerPlaceholder;
	formHeaders = scGetHeaderRow();
	headerPlaceholder = $("#sc-id-fixedheaders-placeholder");
	if (!formHeaders) {
		headerPlaceholder.hide();
	}
	else {
		if (scIsHeaderVisible(formHeaders)) {
			headerPlaceholder.hide();
		}
		else {
			if (!headerPlaceholder.filter(":visible").length || forceDisplay) {
				scSetFixedHeadersContents(formHeaders, headerPlaceholder);
				scSetFixedHeadersSize(formHeaders);
				headerPlaceholder.show();
			}
			scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
			if (0 < rerunHeaderDisplay) {
				rerunHeaderDisplay--;
				setTimeout(function() {
					scSetFixedHeadersContents(formHeaders, headerPlaceholder);
					scSetFixedHeadersSize(formHeaders);
					headerPlaceholder.show();
					scSetFixedHeadersPosition(formHeaders, headerPlaceholder);
				}, 5);
			}
		}
	}
}

function scSetFixedHeadersPosition(formHeaders, headerPlaceholder) {
	if (formHeaders) {
		headerPlaceholder.css({"top": 0<?php echo $formWidthCorrection ?>, "left": (Math.floor(formHeaders.offset().left) - $(document).scrollLeft()<?php echo $formWidthCorrection ?>) + "px"});
	}
}

function scIsHeaderVisible(formHeaders) {
	if (typeof(scIsHeaderVisibleMobile) === typeof(function(){})) { return scIsHeaderVisibleMobile(formHeaders); }
	return formHeaders.offset().top > $(document).scrollTop();
}

function scGetHeaderRow() {
	var formHeaders = $(".sc-ui-header-row").filter(":visible");
	if (!formHeaders.length) {
		formHeaders = false;
	}
	return formHeaders;
}

function scSetFixedHeadersContents(formHeaders, headerPlaceholder) {
	var i, htmlContent;
	htmlContent = "<table id=\"sc-id-fixed-headers\" class=\"scFormTable\">";
	for (i = 0; i < formHeaders.length; i++) {
		htmlContent += "<tr class=\"scFormLabelOddMult\" id=\"sc-id-headers-row-" + i + "\">" + $(formHeaders[i]).html() + "</tr>";
	}
	htmlContent += "</table>";
	headerPlaceholder.html(htmlContent);
}

function scSetFixedHeadersSize(formHeaders) {
	var i, j, headerColumns, formColumns, cellHeight, cellWidth, tableOriginal, tableHeaders;
	tableOriginal = $("#hidden_bloco_0");
	tableHeaders = document.getElementById("sc-id-fixed-headers");
	$(tableHeaders).css("width", $(tableOriginal).outerWidth());
	for (i = 0; i < formHeaders.length; i++) {
		headerColumns = $("#sc-id-fixed-headers-row-" + i).find("td");
		formColumns = $(formHeaders[i]).find("td");
		for (j = 0; j < formColumns.length; j++) {
			if (window.getComputedStyle(formColumns[j])) {
				cellWidth = window.getComputedStyle(formColumns[j]).width;
				cellHeight = window.getComputedStyle(formColumns[j]).height;
			}
			else {
				cellWidth = $(formColumns[j]).width() + "px";
				cellHeight = $(formColumns[j]).height() + "px";
			}
			$(headerColumns[j]).css({
				"width": cellWidth,
				"height": cellHeight
			});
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'detalle_causacion_sin_oc_rename')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "subc_" == specificField) {
    scJQSelect2Add_subc_(seqRow);
  }
  if (null == specificField || "placa_new_" == specificField) {
    scJQSelect2Add_placa_new_(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_subc_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subc__obj" : "#id_sc_field_subc_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subc__obj',
      dropdownCssClass: 'css_subc__obj',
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

function scJQSelect2Add_placa_new_(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_placa_new__obj" : "#id_sc_field_placa_new_" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_placa_new__obj',
      dropdownCssClass: 'css_placa_new__obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_subc_) { displayChange_field_subc_(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_placa_new_) { displayChange_field_placa_new_(iLine, "on"); } }, 150);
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

