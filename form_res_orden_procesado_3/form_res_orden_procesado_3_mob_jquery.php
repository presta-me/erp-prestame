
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
  scEventControl_data["nom_producto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["peso_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["peso_fin" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["merma" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_vencimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["obs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_ord_pro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["lote" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalles" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nom_producto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nom_producto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peso_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peso_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["peso_fin" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["peso_fin" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["merma" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["merma" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_vencimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vencimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_ord_pro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_ord_pro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lote" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lote" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalles" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalles" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nom_producto" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("unidad_medida" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cantidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("nom_producto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("peso_fin" + iSeq == fieldName) {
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
  $('#id_sc_field_id_ord_pro' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_id_ord_pro_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_res_orden_procesado_3_id_ord_pro_onfocus(this, iSeqRow) });
  $('#id_sc_field_nom_producto' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_nom_producto_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_res_orden_procesado_3_nom_producto_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_res_orden_procesado_3_nom_producto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_cantidad_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_res_orden_procesado_3_cantidad_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_orden_procesado_3_cantidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_peso_rec' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_peso_rec_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_orden_procesado_3_peso_rec_onfocus(this, iSeqRow) });
  $('#id_sc_field_peso_fin' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_peso_fin_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_res_orden_procesado_3_peso_fin_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_orden_procesado_3_peso_fin_onfocus(this, iSeqRow) });
  $('#id_sc_field_merma' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_merma_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_res_orden_procesado_3_merma_onfocus(this, iSeqRow) });
  $('#id_sc_field_obs' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_obs_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_res_orden_procesado_3_obs_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_orden_procesado_3_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vencimiento' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_fecha_vencimiento_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_res_orden_procesado_3_fecha_vencimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_res_orden_procesado_3_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_lote' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_lote_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_res_orden_procesado_3_lote_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalles' + iSeqRow).bind('blur', function() { sc_form_res_orden_procesado_3_detalles_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_orden_procesado_3_detalles_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_res_orden_procesado_3_id_ord_pro_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_id_ord_pro();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_id_ord_pro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_nom_producto_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_nom_producto();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_nom_producto_onchange(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_event_nom_producto_onchange();
}

function sc_form_res_orden_procesado_3_nom_producto_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_cantidad_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_cantidad();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_cantidad_onchange(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_event_cantidad_onchange();
}

function sc_form_res_orden_procesado_3_cantidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_peso_rec_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_peso_rec();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_peso_rec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_peso_fin_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_peso_fin();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_peso_fin_onchange(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_event_peso_fin_onchange();
}

function sc_form_res_orden_procesado_3_peso_fin_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_merma_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_merma();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_merma_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_obs_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_obs();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_obs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_fecha_vencimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_fecha_vencimiento();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_fecha_vencimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_lote_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_lote();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_lote_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_orden_procesado_3_detalles_onblur(oThis, iSeqRow) {
  do_ajax_form_res_orden_procesado_3_mob_validate_detalles();
  scCssBlur(oThis);
}

function sc_form_res_orden_procesado_3_detalles_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_res_orden_procesado_3_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(38);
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
