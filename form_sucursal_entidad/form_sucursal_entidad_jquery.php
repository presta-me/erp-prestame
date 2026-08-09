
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
  scEventControl_data["nombre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["representante_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["direccion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["ciudad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["correo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["contacto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idsucursal_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["representante_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["representante_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciudad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciudad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contacto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contacto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idsucursal_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idsucursal_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_idsucursal_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_idsucursal__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_sucursal_entidad_idsucursal__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_sucursal_entidad_idsucursal__onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_nombre__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_sucursal_entidad_nombre__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_sucursal_entidad_nombre__onfocus(this, iSeqRow) });
  $('#id_sc_field_representante_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_representante__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_sucursal_entidad_representante__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_sucursal_entidad_representante__onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_direccion__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_sucursal_entidad_direccion__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_sucursal_entidad_direccion__onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_telefono__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_sucursal_entidad_telefono__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_sucursal_entidad_telefono__onfocus(this, iSeqRow) });
  $('#id_sc_field_ciudad_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_ciudad__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_sucursal_entidad_ciudad__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_sucursal_entidad_ciudad__onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_correo__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_sucursal_entidad_correo__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_sucursal_entidad_correo__onfocus(this, iSeqRow) });
  $('#id_sc_field_contacto_' + iSeqRow).bind('blur', function() { sc_form_sucursal_entidad_contacto__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_sucursal_entidad_contacto__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_sucursal_entidad_contacto__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_sucursal_entidad_idsucursal__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_idsucursal_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_idsucursal__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_idsucursal__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_nombre__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_nombre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_nombre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_nombre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_representante__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_representante_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_representante__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_representante__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_direccion__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_direccion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_direccion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_direccion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_telefono__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_telefono_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_telefono__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_telefono__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_ciudad__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_ciudad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_ciudad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_ciudad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_correo__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_correo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_correo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_correo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_contacto__onblur(oThis, iSeqRow) {
  do_ajax_form_sucursal_entidad_validate_contacto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_sucursal_entidad_contacto__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_sucursal_entidad_contacto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_sucursal_entidad_form" + pageNo).hide();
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


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

