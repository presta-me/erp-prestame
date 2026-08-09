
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
  scEventControl_data["articulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["costo_prom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["bandera" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_incon" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["inconsistencia_maestro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_reportada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idcau" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["articulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["costo_prom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["costo_prom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["bandera" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["bandera" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_incon" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_incon" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia_maestro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia_maestro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reportada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_reportada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcau" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcau" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulo" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("articulo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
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
  $('#id_sc_field_inconsistencia_maestro' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_inconsistencia_maestro_onblur(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_inconsistencias_detalles_1_inconsistencia_maestro_onfocus(this, iSeqRow) });
  $('#id_sc_field_articulo' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_articulo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_inconsistencias_detalles_1_articulo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inconsistencias_detalles_1_articulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_cantidad_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inconsistencias_detalles_1_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_incon' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_tipo_incon_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inconsistencias_detalles_1_tipo_incon_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_inconsistencias_detalles_1_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_bandera' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_bandera_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inconsistencias_detalles_1_bandera_onfocus(this, iSeqRow) });
  $('#id_sc_field_idcau' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_idcau_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_inconsistencias_detalles_1_idcau_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_nombre_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inconsistencias_detalles_1_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_reportada' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_cantidad_reportada_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_inconsistencias_detalles_1_cantidad_reportada_onfocus(this, iSeqRow) });
  $('#id_sc_field_costo_prom' + iSeqRow).bind('blur', function() { sc_form_inconsistencias_detalles_1_costo_prom_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inconsistencias_detalles_1_costo_prom_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_inconsistencias_detalles_1_inconsistencia_maestro_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_inconsistencia_maestro();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_inconsistencia_maestro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_articulo_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_articulo();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_articulo_onchange(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_event_articulo_onchange();
}

function sc_form_inconsistencias_detalles_1_articulo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_cantidad();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_tipo_incon_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_tipo_incon();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_tipo_incon_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_bandera_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_bandera();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_bandera_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_idcau_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_idcau();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_idcau_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_cantidad_reportada_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_cantidad_reportada();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_cantidad_reportada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_inconsistencias_detalles_1_costo_prom_onblur(oThis, iSeqRow) {
  do_ajax_form_inconsistencias_detalles_1_mob_validate_costo_prom();
  scCssBlur(oThis);
}

function sc_form_inconsistencias_detalles_1_costo_prom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_inconsistencias_detalles_1_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(43);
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

var scBtnGrpStatus = {};
function scBtnGrpShow(sGroup) {
  if (typeof(scBtnGrpShowMobile) === typeof(function(){})) { return scBtnGrpShowMobile(sGroup); };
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
