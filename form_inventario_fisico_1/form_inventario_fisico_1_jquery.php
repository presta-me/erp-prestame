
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
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["centro_costo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_existe_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_mov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["articulos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["documento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cantidad_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_un_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["factura_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fechaopera_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["matriz_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_existe_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_existe_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_mov_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["articulos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantidad_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_un_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_un_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechaopera_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechaopera_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["matriz_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["matriz_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_existe_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_id_existe__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_inventario_fisico_1_id_existe__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inventario_fisico_1_id_existe__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_inventario_fisico_1_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inventario_fisico_1_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_mov_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_tipo_mov__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inventario_fisico_1_tipo_mov__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inventario_fisico_1_tipo_mov__onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_centro_costo__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_inventario_fisico_1_centro_costo__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_inventario_fisico_1_centro_costo__onfocus(this, iSeqRow) });
  $('#id_sc_field_articulos_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_articulos__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_inventario_fisico_1_articulos__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inventario_fisico_1_articulos__onfocus(this, iSeqRow) });
  $('#id_sc_field_documento_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_documento__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_inventario_fisico_1_documento__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_inventario_fisico_1_documento__onfocus(this, iSeqRow) });
  $('#id_sc_field_cantidad_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_cantidad__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inventario_fisico_1_cantidad__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inventario_fisico_1_cantidad__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_un_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_valor_un__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_inventario_fisico_1_valor_un__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_inventario_fisico_1_valor_un__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_inventario_fisico_1_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_inventario_fisico_1_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_factura__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_inventario_fisico_1_factura__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inventario_fisico_1_factura__onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaopera_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_fechaopera__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_inventario_fisico_1_fechaopera__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_inventario_fisico_1_fechaopera__onfocus(this, iSeqRow) });
  $('#id_sc_field_fechaopera__hora' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_fechaopera__hora_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_inventario_fisico_1_fechaopera__hora_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_inventario_fisico_1_fechaopera__hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_usuario__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_inventario_fisico_1_usuario__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_inventario_fisico_1_usuario__onfocus(this, iSeqRow) });
  $('#id_sc_field_matriz_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_matriz__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_inventario_fisico_1_matriz__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_inventario_fisico_1_matriz__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('blur', function() { sc_form_inventario_fisico_1_observacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_inventario_fisico_1_observacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_inventario_fisico_1_observacion__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_inventario_fisico_1_id_existe__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_id_existe_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_id_existe__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_id_existe__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fecha__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_tipo_mov__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_tipo_mov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_tipo_mov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_tipo_mov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_centro_costo__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_centro_costo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_centro_costo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_centro_costo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_articulos__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_articulos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_articulos__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_articulos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_documento__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_documento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_documento__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_documento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_cantidad__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_cantidad_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_cantidad__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_cantidad__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_valor_un__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_valor_un_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_valor_un__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_valor_un__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_total__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_total__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_factura__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_factura_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_factura__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_factura__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_fechaopera_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__hora_onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_fechaopera_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__hora_onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_fechaopera__hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_usuario__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_usuario_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_usuario__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_usuario__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_matriz__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_matriz_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_matriz__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_matriz__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_observacion__onblur(oThis, iSeqRow) {
  do_ajax_form_inventario_fisico_1_validate_observacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_inventario_fisico_1_observacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_inventario_fisico_1_observacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_inventario_fisico_1_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(32);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_inventario_fisico_1_validate_fecha_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

  $("#id_sc_field_fechaopera_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechaopera_" + iSeqRow] = $oField.val();
      if (2 == aParts.length) {
        sTime = " " + aParts[1];
      }
      if ('' == sTime || ' ' == sTime) {
        sTime = ' <?php echo $this->jqueryCalendarTimeStart($this->field_config['fechaopera_']['date_format']); ?>';
      }
      $oField.datepicker("option", "dateFormat", "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaopera_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>" + sTime);
    },
    onClose: function(dateText, inst) {
      do_ajax_form_inventario_fisico_1_validate_fechaopera_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechaopera_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

