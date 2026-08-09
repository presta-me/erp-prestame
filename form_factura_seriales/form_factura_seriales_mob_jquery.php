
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
  scEventControl_data["id_pack" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_hora" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_bodeguero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_cajero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["documento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cant_items" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_ptv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_pack" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_pack" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_hora" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_hora" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_bodeguero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_bodeguero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_cajero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_cajero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_ptv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_ptv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_bodeguero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_cajero" + iSeq == fieldName) {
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
  $('#id_sc_field_id_pack' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_id_pack_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_factura_seriales_id_pack_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_fecha_hora_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_factura_seriales_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora_hora' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_fecha_hora_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_factura_seriales_fecha_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_bodeguero' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_id_bodeguero_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_factura_seriales_id_bodeguero_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_cajero' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_id_cajero_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_factura_seriales_id_cajero_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_documento_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_factura_seriales_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_factura_seriales_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_factura_seriales_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_items' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_cant_items_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_factura_seriales_cant_items_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_subcentro_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_factura_seriales_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_ptv' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_id_ptv_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_factura_seriales_id_ptv_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_factura_seriales_detalle_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_factura_seriales_detalle_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_factura_seriales_id_pack_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_id_pack();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_id_pack_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_fecha_hora();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_fecha_hora_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_fecha_hora();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_fecha_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_id_bodeguero_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_id_bodeguero();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_id_bodeguero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_id_cajero_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_id_cajero();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_id_cajero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_documento_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_documento();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_documento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_factura_seriales_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_cant_items_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_cant_items();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_cant_items_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_id_ptv_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_id_ptv();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_id_ptv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_factura_seriales_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_factura_seriales_mob_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_factura_seriales_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_factura_seriales_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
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
