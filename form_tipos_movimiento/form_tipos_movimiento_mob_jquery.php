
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
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fuente_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["consecutivo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_mov_inventario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fuente_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fuente_contable" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_inventario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_inventario" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("nombre" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("fuente_contable" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_mov_inventario" + iSeq == fieldName) {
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
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_tipos_movimiento_nombre_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_tipos_movimiento_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_fuente_contable' + iSeqRow).bind('blur', function() { sc_form_tipos_movimiento_fuente_contable_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_tipos_movimiento_fuente_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo' + iSeqRow).bind('blur', function() { sc_form_tipos_movimiento_consecutivo_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_tipos_movimiento_consecutivo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_mov_inventario' + iSeqRow).bind('blur', function() { sc_form_tipos_movimiento_tipo_mov_inventario_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_tipos_movimiento_tipo_mov_inventario_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_tipos_movimiento_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_tipos_movimiento_mob_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_tipos_movimiento_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipos_movimiento_fuente_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_tipos_movimiento_mob_validate_fuente_contable();
  scCssBlur(oThis);
}

function sc_form_tipos_movimiento_fuente_contable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipos_movimiento_consecutivo_onblur(oThis, iSeqRow) {
  do_ajax_form_tipos_movimiento_mob_validate_consecutivo();
  scCssBlur(oThis);
}

function sc_form_tipos_movimiento_consecutivo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_tipos_movimiento_tipo_mov_inventario_onblur(oThis, iSeqRow) {
  do_ajax_form_tipos_movimiento_mob_validate_tipo_mov_inventario();
  scCssBlur(oThis);
}

function sc_form_tipos_movimiento_tipo_mov_inventario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_tipos_movimiento_mob_form" + pageNo).hide();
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

