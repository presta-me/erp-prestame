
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
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["link" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["icono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_sup" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_ord" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["link" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["link" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["icono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["icono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_sup" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_sup" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_ord" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_ord" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_ord" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_sup" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("descripcion" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_id_onblur(this, iSeqRow) })
                                .bind('focus', function() { sc_form_menu_dinamico_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_menu_dinamico_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_menu_dinamico_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_link' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_link_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_menu_dinamico_link_onfocus(this, iSeqRow) });
  $('#id_sc_field_icono' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_icono_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_menu_dinamico_icono_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_ord' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_id_ord_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_menu_dinamico_id_ord_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_sup' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_id_sup_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_menu_dinamico_id_sup_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_menu_dinamico_id_sup_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_menu_dinamico_detalle_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_menu_dinamico_detalle_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_menu_dinamico_id_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_id();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_descripcion_onchange(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_event_descripcion_onchange();
}

function sc_form_menu_dinamico_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_link_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_link();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_link_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_icono_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_icono();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_icono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_id_ord_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_id_ord();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_id_ord_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_id_sup_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_id_sup();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_id_sup_onchange(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_refresh_id_sup();
}

function sc_form_menu_dinamico_id_sup_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_menu_dinamico_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_menu_dinamico_mob_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_menu_dinamico_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_menu_dinamico_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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
