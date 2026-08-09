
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
      case 'id_empresa':
      case 'ciudad':
      case 'area':
      case 'fecha_realiza':
      case 'hora_ini':
      case 'hora_fin':
      case 'altura_aprox':
      case 'ubicacion':
      case 'autoriza':
      case 'id':
      case 'herramientas':
      case 'descripcion_trabajo':
        sc_exib_ocult_pag('form_permiso_ta_mob_form0');
        break;
      case 'elemento_protec':
        sc_exib_ocult_pag('form_permiso_ta_mob_form1');
        break;
      case 'ta_personal':
        sc_exib_ocult_pag('form_permiso_ta_mob_form2');
        break;
      case 'sistema_acceso':
      case 'sistema_acceso_o':
      case 'tiene_tar':
      case 'lista_tar':
      case 'otro_tar':
      case 'procedimiento':
        sc_exib_ocult_pag('form_permiso_ta_mob_form3');
        break;
      case 'items':
        sc_exib_ocult_pag('form_permiso_ta_mob_form4');
        break;
      case 'evidencia':
        sc_exib_ocult_pag('form_permiso_ta_mob_form5');
        break;
    }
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
  scEventControl_data["id_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ciudad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["area" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_realiza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["hora_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["hora_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["altura_aprox" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ubicacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["autoriza" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["herramientas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["descripcion_trabajo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["elemento_protec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ta_personal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sistema_acceso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sistema_acceso_o" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tiene_tar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["lista_tar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["otro_tar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["procedimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["items" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["evidencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["area" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["area" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_realiza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_realiza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hora_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hora_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hora_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hora_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["altura_aprox" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["altura_aprox" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ubicacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ubicacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["autoriza" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["autoriza" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["herramientas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["herramientas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion_trabajo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion_trabajo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["elemento_protec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["elemento_protec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ta_personal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ta_personal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sistema_acceso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sistema_acceso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sistema_acceso_o" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sistema_acceso_o" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiene_tar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiene_tar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_tar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_tar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otro_tar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otro_tar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["procedimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["procedimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["items" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["items" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["evidencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["evidencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_empresa" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_id_onblur(this, iSeqRow) })
                                .bind('focus', function() { sc_form_permiso_ta_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_empresa' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_id_empresa_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_permiso_ta_id_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_ciudad_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_permiso_ta_ciudad_onfocus(this, iSeqRow) });
  $('#id_sc_field_area' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_area_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_permiso_ta_area_onfocus(this, iSeqRow) });
  $('#id_sc_field_ubicacion' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_ubicacion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_permiso_ta_ubicacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_realiza' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_fecha_realiza_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_permiso_ta_fecha_realiza_onfocus(this, iSeqRow) });
  $('#id_sc_field_hora_ini' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_hora_ini_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_permiso_ta_hora_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_hora_fin' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_hora_fin_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_permiso_ta_hora_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion_trabajo' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_descripcion_trabajo_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_permiso_ta_descripcion_trabajo_onfocus(this, iSeqRow) });
  $('#id_sc_field_altura_aprox' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_altura_aprox_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_permiso_ta_altura_aprox_onfocus(this, iSeqRow) });
  $('#id_sc_field_herramientas' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_herramientas_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_permiso_ta_herramientas_onfocus(this, iSeqRow) });
  $('#id_sc_field_sistema_acceso' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_sistema_acceso_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_permiso_ta_sistema_acceso_onfocus(this, iSeqRow) });
  $('#id_sc_field_sistema_acceso_o' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_sistema_acceso_o_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_permiso_ta_sistema_acceso_o_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiene_tar' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_tiene_tar_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_permiso_ta_tiene_tar_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_tar' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_lista_tar_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_permiso_ta_lista_tar_onfocus(this, iSeqRow) });
  $('#id_sc_field_otro_tar' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_otro_tar_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_permiso_ta_otro_tar_onfocus(this, iSeqRow) });
  $('#id_sc_field_procedimiento' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_procedimiento_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_permiso_ta_procedimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_elemento_protec' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_elemento_protec_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_permiso_ta_elemento_protec_onfocus(this, iSeqRow) });
  $('#id_sc_field_autoriza' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_autoriza_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_permiso_ta_autoriza_onfocus(this, iSeqRow) });
  $('#id_sc_field_items' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_items_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_permiso_ta_items_onfocus(this, iSeqRow) });
  $('#id_sc_field_evidencia' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_evidencia_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_permiso_ta_evidencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_ta_personal' + iSeqRow).bind('blur', function() { sc_form_permiso_ta_ta_personal_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_permiso_ta_ta_personal_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_permiso_ta_id_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_id();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_id_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_id_empresa();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_id_empresa_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_permiso_ta_ciudad_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_ciudad();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_ciudad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_area_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_area();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_area_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_ubicacion_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_ubicacion();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_ubicacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_fecha_realiza_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_fecha_realiza();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_fecha_realiza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_hora_ini_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_hora_ini();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_hora_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_hora_fin_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_hora_fin();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_hora_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_descripcion_trabajo_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_descripcion_trabajo();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_descripcion_trabajo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_altura_aprox_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_altura_aprox();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_altura_aprox_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_herramientas_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_herramientas();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_herramientas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_sistema_acceso_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_sistema_acceso();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_sistema_acceso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_sistema_acceso_o_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_sistema_acceso_o();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_sistema_acceso_o_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_tiene_tar_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_tiene_tar();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_tiene_tar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_lista_tar_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_lista_tar();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_lista_tar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_otro_tar_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_otro_tar();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_otro_tar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_procedimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_procedimiento();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_procedimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_elemento_protec_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_elemento_protec();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_elemento_protec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_autoriza_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_autoriza();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_autoriza_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_items_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_items();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_items_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_permiso_ta_evidencia_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_permiso_ta_evidencia_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_permiso_ta_ta_personal_onblur(oThis, iSeqRow) {
  do_ajax_form_permiso_ta_mob_validate_ta_personal();
  scCssBlur(oThis);
}

function sc_form_permiso_ta_ta_personal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_permiso_ta_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_realiza" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_realiza" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_permiso_ta_mob_validate_fecha_realiza(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_realiza']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

var sc_jq_timepicker_value = {};

function scJQTimePickerAdd(iSeqRow) {
  $("#id_sc_field_hora_ini" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_ini" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_ini" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_ini" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

  $("#id_sc_field_hora_fin" + iSeqRow).timepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_timepicker_value["#id_sc_field_hora_fin" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      if (sc_jq_timepicker_value["#id_sc_field_hora_fin" + iSeqRow] != dateText) {
        $("#id_sc_field_hora_fin" + iSeqRow).trigger('change');
      }
    },
    hourText: "<?php   echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_hour'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    minuteText: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_jscr_mint'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    timeSeparator: ":",
  });

} // scJQTimePickerAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_evidencia) && '' != $this->ul_info_evidencia)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_evidencia);
?>
var scUploadCount_evidencia = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_evidencia = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_evidencia = 0;
var scUploadQueue_evidencia = new Array();
<?php
}

?>
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_evidencia" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_permiso_ta_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_evidencia" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'evidencia'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_evidencia" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_evidencia" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_evidencia' style='padding: 1px 5px 1px 2px'>" + file.name + "</td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("evidencia");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_evidencia" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_evidencia" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $loader = $("#id_img_loader_evidencia" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_evidencia" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_evidencia" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_evidencia" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_evidencia" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_evidencia++;
        scUploadQueue_evidencia.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_evidencia);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_evidencia_" + scUploadCount_evidencia + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_evidencia' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_evidencia(" + scUploadCount_evidencia + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("evidencia");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_evidencia() {
  var i, $delItems = $(".id_mu_chkbx_evidencia:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_evidencia++;
    scUploadQueue_evidencia.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_evidencia);
  }
  return scUploadQueue_evidencia.join("@scl@");
} // scJQMultiUploadPrepare_evidencia

function scJQMultiUploadCancel_evidencia(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_evidencia.length; i++) {
    ulInfo = scUploadQueue_evidencia[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_evidencia.splice(i, 1);
      $("#id_sc_fileok_evidencia_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_evidencia


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQTimePickerAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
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
