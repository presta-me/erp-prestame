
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
  scEventControl_data["id_modulo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nombre_estandar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalles_items" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_modulo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_modulo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_estandar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_estandar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalles_items" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalles_items" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_modulo' + iSeqRow).bind('blur', function() { sc_form_estandares_id_modulo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_estandares_id_modulo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_estandares_id_modulo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_estandar' + iSeqRow).bind('blur', function() { sc_form_estandares_nombre_estandar_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_estandares_nombre_estandar_onfocus(this, iSeqRow) });
  $('#id_sc_field_porcentaje' + iSeqRow).bind('blur', function() { sc_form_estandares_porcentaje_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_estandares_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalles_items' + iSeqRow).bind('blur', function() { sc_form_estandares_detalles_items_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_estandares_detalles_items_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_estandares_id_modulo_onblur(oThis, iSeqRow) {
  do_ajax_form_estandares_mob_validate_id_modulo();
  scCssBlur(oThis);
}

function sc_form_estandares_id_modulo_onchange(oThis, iSeqRow) {
  lookup_id_modulo();
}

function sc_form_estandares_id_modulo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_estandares_nombre_estandar_onblur(oThis, iSeqRow) {
  do_ajax_form_estandares_mob_validate_nombre_estandar();
  scCssBlur(oThis);
}

function sc_form_estandares_nombre_estandar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_estandares_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_form_estandares_mob_validate_porcentaje();
  scCssBlur(oThis);
}

function sc_form_estandares_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_estandares_detalles_items_onblur(oThis, iSeqRow) {
  do_ajax_form_estandares_mob_validate_detalles_items();
  scCssBlur(oThis);
}

function sc_form_estandares_detalles_items_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_estandares_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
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
