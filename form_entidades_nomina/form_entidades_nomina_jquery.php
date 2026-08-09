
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'tipoidentificacion':
      case 'identificacion':
      case 'digito_verifica':
      case 'tipo_entidad':
      case 'razon_social':
      case 'cod_pila':
      case 'pais':
      case 'deparamento':
      case 'municipio':
      case 'contacto':
      case 'cargo_contacto':
      case 'telefono_contacto':
      case 'email':
      case 'telefono_empresa':
      case 'pagina_web':
      case 'cta_aux':
        sc_exib_ocult_pag('form_entidades_nomina_form0');
        break;
      case 'sucursal':
        sc_exib_ocult_pag('form_entidades_nomina_form1');
        break;
    }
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
  scEventControl_data["tipoidentificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_entidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_pila" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["deparamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cargo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pagina_web" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cta_aux" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sucursal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_entidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_entidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_pila" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_pila" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deparamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deparamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cta_aux" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cta_aux" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sucursal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sucursal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["deparamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cta_aux" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipoidentificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_entidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("identificacion" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('change', function() { sc_form_entidades_nomina_id_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_entidad' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_tipo_entidad_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_entidades_nomina_tipo_entidad_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_entidades_nomina_tipo_entidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_razon_social_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_entidades_nomina_razon_social_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_entidades_nomina_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_pila' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_cod_pila_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_entidades_nomina_cod_pila_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_entidades_nomina_cod_pila_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipoidentificacion' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_tipoidentificacion_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_entidades_nomina_tipoidentificacion_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_entidades_nomina_tipoidentificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_entidades_nomina_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_entidades_nomina_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_entidades_nomina_digito_verifica_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_entidades_nomina_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_entidades_nomina_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_entidades_nomina_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_deparamento' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_deparamento_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_entidades_nomina_deparamento_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_entidades_nomina_deparamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_entidades_nomina_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_entidades_nomina_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_contacto_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_entidades_nomina_contacto_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_entidades_nomina_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_cargo_contacto_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_entidades_nomina_cargo_contacto_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_entidades_nomina_cargo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_telefono_contacto_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_entidades_nomina_telefono_contacto_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_entidades_nomina_telefono_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_email' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_email_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_entidades_nomina_email_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_entidades_nomina_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_empresa' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_telefono_empresa_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_entidades_nomina_telefono_empresa_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_entidades_nomina_telefono_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina_web' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_pagina_web_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_entidades_nomina_pagina_web_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_entidades_nomina_pagina_web_onfocus(this, iSeqRow) });
  $('#id_sc_field_cta_aux' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_cta_aux_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_entidades_nomina_cta_aux_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_entidades_nomina_cta_aux_onfocus(this, iSeqRow) });
  $('#id_sc_field_sucursal' + iSeqRow).bind('blur', function() { sc_form_entidades_nomina_sucursal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_entidades_nomina_sucursal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_entidades_nomina_sucursal_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_entidades_nomina_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_tipo_entidad_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_tipo_entidad();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_tipo_entidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_tipo_entidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_razon_social();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_razon_social_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_cod_pila_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_cod_pila();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_cod_pila_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_cod_pila_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_tipoidentificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_tipoidentificacion();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_tipoidentificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_tipoidentificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_identificacion();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_entidades_nomina_event_identificacion_onchange();
}

function sc_form_entidades_nomina_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_digito_verifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_pais();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_pais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_pais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_deparamento_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_deparamento();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_deparamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_deparamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_cargo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_cargo_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_cargo_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_cargo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_telefono_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_telefono_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_telefono_contacto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_telefono_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_email_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_email();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_telefono_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_telefono_empresa();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_telefono_empresa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_telefono_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_pagina_web_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_pagina_web();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_pagina_web_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_pagina_web_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_cta_aux_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_cta_aux();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_cta_aux_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_cta_aux_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_nomina_sucursal_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_nomina_validate_sucursal();
  scCssBlur(oThis);
}

function sc_form_entidades_nomina_sucursal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_entidades_nomina_sucursal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
}

function displayChange_page_1(status) {
	displayChange_block("4", status);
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
	displayChange_field("tipoidentificacion", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("digito_verifica", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tipo_entidad", "", status);
	displayChange_field("razon_social", "", status);
	displayChange_field("cod_pila", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("pais", "", status);
	displayChange_field("deparamento", "", status);
	displayChange_field("municipio", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("contacto", "", status);
	displayChange_field("cargo_contacto", "", status);
	displayChange_field("telefono_contacto", "", status);
	displayChange_field("email", "", status);
	displayChange_field("telefono_empresa", "", status);
	displayChange_field("pagina_web", "", status);
	displayChange_field("cta_aux", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("sucursal", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipoidentificacion(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_digito_verifica(row, status);
	displayChange_field_tipo_entidad(row, status);
	displayChange_field_razon_social(row, status);
	displayChange_field_cod_pila(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_deparamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_contacto(row, status);
	displayChange_field_cargo_contacto(row, status);
	displayChange_field_telefono_contacto(row, status);
	displayChange_field_email(row, status);
	displayChange_field_telefono_empresa(row, status);
	displayChange_field_pagina_web(row, status);
	displayChange_field_cta_aux(row, status);
	displayChange_field_sucursal(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipoidentificacion" == field) {
		displayChange_field_tipoidentificacion(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("digito_verifica" == field) {
		displayChange_field_digito_verifica(row, status);
	}
	if ("tipo_entidad" == field) {
		displayChange_field_tipo_entidad(row, status);
	}
	if ("razon_social" == field) {
		displayChange_field_razon_social(row, status);
	}
	if ("cod_pila" == field) {
		displayChange_field_cod_pila(row, status);
	}
	if ("pais" == field) {
		displayChange_field_pais(row, status);
	}
	if ("deparamento" == field) {
		displayChange_field_deparamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("contacto" == field) {
		displayChange_field_contacto(row, status);
	}
	if ("cargo_contacto" == field) {
		displayChange_field_cargo_contacto(row, status);
	}
	if ("telefono_contacto" == field) {
		displayChange_field_telefono_contacto(row, status);
	}
	if ("email" == field) {
		displayChange_field_email(row, status);
	}
	if ("telefono_empresa" == field) {
		displayChange_field_telefono_empresa(row, status);
	}
	if ("pagina_web" == field) {
		displayChange_field_pagina_web(row, status);
	}
	if ("cta_aux" == field) {
		displayChange_field_cta_aux(row, status);
	}
	if ("sucursal" == field) {
		displayChange_field_sucursal(row, status);
	}
}

function displayChange_field_tipoidentificacion(row, status) {
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_digito_verifica(row, status) {
}

function displayChange_field_tipo_entidad(row, status) {
}

function displayChange_field_razon_social(row, status) {
}

function displayChange_field_cod_pila(row, status) {
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_deparamento(row, status) {
}

function displayChange_field_municipio(row, status) {
}

function displayChange_field_contacto(row, status) {
}

function displayChange_field_cargo_contacto(row, status) {
}

function displayChange_field_telefono_contacto(row, status) {
}

function displayChange_field_email(row, status) {
}

function displayChange_field_telefono_empresa(row, status) {
}

function displayChange_field_pagina_web(row, status) {
}

function displayChange_field_cta_aux(row, status) {
}

function displayChange_field_sucursal(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_sucursal_entidad")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_sucursal_entidad")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_entidades_nomina_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(29);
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_entidades_nomina')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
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

