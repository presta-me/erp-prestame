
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
  scEventControl_data["notacreditoid_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["articulo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["un_medida_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_dev_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vruni_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otro_dscto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_art_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_detalle_incons_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_nd_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impoconsumo_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa_valor_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_atributos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_presentacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["notacreditoid_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["notacreditoid_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["un_medida_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_dev_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_dev_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vruni_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vruni_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otro_dscto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otro_dscto_" + iSeqRow]["change"]) {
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
  if (scEventControl_data["grupo_art_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_art_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_detalle_incons_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_detalle_incons_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_nd_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_nd_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impoconsumo_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impoconsumo_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobretasa_valor_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobretasa_valor_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_atributos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_atributos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_presentacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_presentacion_" + iSeqRow]["change"]) {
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
  if ("cant_" + iSeq == fieldName) {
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
  if ("vruni_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_nd_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_id_nd__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notadebito_detalle_id_nd__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_detalle_id_nd__onfocus(this, iSeqRow) });
  $('#id_sc_field_notacreditoid_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_notacreditoid__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_notadebito_detalle_notacreditoid__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_notadebito_detalle_notacreditoid__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_articulo__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_detalle_articulo__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_detalle_articulo__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_cant__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notadebito_detalle_cant__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notadebito_detalle_cant__onfocus(this, iSeqRow) });
  $('#id_sc_field_vruni_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_vruni__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notadebito_detalle_vruni__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_detalle_vruni__onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_descuento__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_detalle_descuento__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_detalle_descuento__onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_iva__onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_notadebito_detalle_iva__onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_notadebito_detalle_iva__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notadebito_detalle_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_detalle_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_art_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_grupo_art__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_detalle_grupo_art__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_detalle_grupo_art__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_detalle_incons_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_id_detalle_incons__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_notadebito_detalle_id_detalle_incons__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_notadebito_detalle_id_detalle_incons__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_dev_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_cant_dev__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_detalle_cant_dev__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_detalle_cant_dev__onfocus(this, iSeqRow) });
  $('#id_sc_field_otro_dscto_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_otro_dscto__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_detalle_otro_dscto__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_detalle_otro_dscto__onfocus(this, iSeqRow) });
  $('#id_sc_field_impoconsumo_valor_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_impoconsumo_valor__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_notadebito_detalle_impoconsumo_valor__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_notadebito_detalle_impoconsumo_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa_valor_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_sobretasa_valor__onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_notadebito_detalle_sobretasa_valor__onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_notadebito_detalle_sobretasa_valor__onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje_iva_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_porcentaje_iva__onchange(this, iSeqRow) });
  $('#id_sc_field_id_remision_compra_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_id_remision_compra__onchange(this, iSeqRow) });
  $('#id_sc_field_color_nota_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_color_nota__onchange(this, iSeqRow) });
  $('#id_sc_field_un_medida_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_un_medida__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_detalle_un_medida__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_detalle_un_medida__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_presentacion_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_cant_presentacion__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_notadebito_detalle_cant_presentacion__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_notadebito_detalle_cant_presentacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_comprada_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_cant_comprada__onchange(this, iSeqRow) });
  $('#id_sc_field_un_medida_comprada_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_un_medida_comprada__onchange(this, iSeqRow) });
  $('#id_sc_field_valor_uni_comprado_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_valor_uni_comprado__onchange(this, iSeqRow) });
  $('#id_sc_field_descuento_comp_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_descuento_comp__onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_compra_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_otros_dscto_compra__onchange(this, iSeqRow) });
  $('#id_sc_field_unidades_devueltas_' + iSeqRow).bind('change', function() { sc_form_notadebito_detalle_unidades_devueltas__onchange(this, iSeqRow) });
  $('#id_sc_field_virtual_atributos_' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_virtual_atributos__onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_notadebito_detalle_virtual_atributos__onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_notadebito_detalle_virtual_atributos__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_notadebito_detalle_id_nd__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_id_nd_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_id_nd__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_id_nd__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_notacreditoid__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_notacreditoid_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_notacreditoid__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_notacreditoid__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_articulo__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_articulo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_articulo__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_detalle_event_articulo__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_articulo__onfocus(oThis, iSeqRow) {
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_cant_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_detalle_event_cant__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_cant__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_vruni__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_vruni_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_vruni__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_detalle_event_vruni__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_vruni__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_descuento__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_descuento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_descuento__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_descuento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_iva__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_iva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_iva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_total__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_total__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_grupo_art__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_grupo_art_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_grupo_art__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_grupo_art__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_id_detalle_incons__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_id_detalle_incons_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_id_detalle_incons__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_id_detalle_incons__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant_dev__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_cant_dev_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant_dev__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_cant_dev__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_otro_dscto__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_otro_dscto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_otro_dscto__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_otro_dscto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_impoconsumo_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_impoconsumo_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_impoconsumo_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_impoconsumo_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_sobretasa_valor__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_sobretasa_valor_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_sobretasa_valor__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_sobretasa_valor__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_porcentaje_iva__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_id_remision_compra__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_color_nota__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_un_medida__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_un_medida_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_un_medida__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_detalle_event_un_medida__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_un_medida__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant_presentacion__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_cant_presentacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant_presentacion__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_cant_presentacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_cant_comprada__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_un_medida_comprada__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_valor_uni_comprado__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_descuento_comp__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_otros_dscto_compra__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_unidades_devueltas__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_virtual_atributos__onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_detalle_validate_virtual_atributos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_notadebito_detalle_virtual_atributos__onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  nm_check_insert(iSeqRow);
}

function sc_form_notadebito_detalle_virtual_atributos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("notacreditoid_", "", status);
	displayChange_field("articulo_", "", status);
	displayChange_field("un_medida_", "", status);
	displayChange_field("cant_dev_", "", status);
	displayChange_field("cant_", "", status);
	displayChange_field("vruni_", "", status);
	displayChange_field("descuento_", "", status);
	displayChange_field("otro_dscto_", "", status);
	displayChange_field("iva_", "", status);
	displayChange_field("total_", "", status);
	displayChange_field("grupo_art_", "", status);
	displayChange_field("id_detalle_incons_", "", status);
	displayChange_field("id_nd_", "", status);
	displayChange_field("impoconsumo_valor_", "", status);
	displayChange_field("sobretasa_valor_", "", status);
	displayChange_field("virtual_atributos_", "", status);
	displayChange_field("cant_presentacion_", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_notacreditoid_(row, status);
	displayChange_field_articulo_(row, status);
	displayChange_field_un_medida_(row, status);
	displayChange_field_cant_dev_(row, status);
	displayChange_field_cant_(row, status);
	displayChange_field_vruni_(row, status);
	displayChange_field_descuento_(row, status);
	displayChange_field_otro_dscto_(row, status);
	displayChange_field_iva_(row, status);
	displayChange_field_total_(row, status);
	displayChange_field_grupo_art_(row, status);
	displayChange_field_id_detalle_incons_(row, status);
	displayChange_field_id_nd_(row, status);
	displayChange_field_impoconsumo_valor_(row, status);
	displayChange_field_sobretasa_valor_(row, status);
	displayChange_field_virtual_atributos_(row, status);
	displayChange_field_cant_presentacion_(row, status);
}

function displayChange_field(field, row, status) {
	if ("notacreditoid_" == field) {
		displayChange_field_notacreditoid_(row, status);
	}
	if ("articulo_" == field) {
		displayChange_field_articulo_(row, status);
	}
	if ("un_medida_" == field) {
		displayChange_field_un_medida_(row, status);
	}
	if ("cant_dev_" == field) {
		displayChange_field_cant_dev_(row, status);
	}
	if ("cant_" == field) {
		displayChange_field_cant_(row, status);
	}
	if ("vruni_" == field) {
		displayChange_field_vruni_(row, status);
	}
	if ("descuento_" == field) {
		displayChange_field_descuento_(row, status);
	}
	if ("otro_dscto_" == field) {
		displayChange_field_otro_dscto_(row, status);
	}
	if ("iva_" == field) {
		displayChange_field_iva_(row, status);
	}
	if ("total_" == field) {
		displayChange_field_total_(row, status);
	}
	if ("grupo_art_" == field) {
		displayChange_field_grupo_art_(row, status);
	}
	if ("id_detalle_incons_" == field) {
		displayChange_field_id_detalle_incons_(row, status);
	}
	if ("id_nd_" == field) {
		displayChange_field_id_nd_(row, status);
	}
	if ("impoconsumo_valor_" == field) {
		displayChange_field_impoconsumo_valor_(row, status);
	}
	if ("sobretasa_valor_" == field) {
		displayChange_field_sobretasa_valor_(row, status);
	}
	if ("virtual_atributos_" == field) {
		displayChange_field_virtual_atributos_(row, status);
	}
	if ("cant_presentacion_" == field) {
		displayChange_field_cant_presentacion_(row, status);
	}
}

function displayChange_field_notacreditoid_(row, status) {
}

function displayChange_field_articulo_(row, status) {
}

function displayChange_field_un_medida_(row, status) {
}

function displayChange_field_cant_dev_(row, status) {
}

function displayChange_field_cant_(row, status) {
}

function displayChange_field_vruni_(row, status) {
}

function displayChange_field_descuento_(row, status) {
}

function displayChange_field_otro_dscto_(row, status) {
}

function displayChange_field_iva_(row, status) {
}

function displayChange_field_total_(row, status) {
}

function displayChange_field_grupo_art_(row, status) {
}

function displayChange_field_id_detalle_incons_(row, status) {
}

function displayChange_field_id_nd_(row, status) {
}

function displayChange_field_impoconsumo_valor_(row, status) {
}

function displayChange_field_sobretasa_valor_(row, status) {
}

function displayChange_field_virtual_atributos_(row, status) {
}

function displayChange_field_cant_presentacion_(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_notadebito_detalle_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_notadebito_detalle')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

