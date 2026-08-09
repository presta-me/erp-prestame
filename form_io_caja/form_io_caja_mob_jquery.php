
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["centro_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tercero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pagar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["caja_detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_desc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_abono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tot_saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["caja_pagos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_reteica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_reteica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_desc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_desc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_abono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_abono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["caja_pagos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["caja_pagos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centro_costo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["tercero" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_tercero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("prefijo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("tercero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("tipo_tercero" + iSeq == fieldName) {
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
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_io_caja_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_io_caja_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_hora' + iSeqRow).bind('blur', function() { sc_form_io_caja_fecha_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_io_caja_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_centro_costo' + iSeqRow).bind('blur', function() { sc_form_io_caja_centro_costo_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_io_caja_centro_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tercero' + iSeqRow).bind('blur', function() { sc_form_io_caja_tercero_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_io_caja_tercero_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_io_caja_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_io_caja_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_io_caja_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_io_caja_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_tercero' + iSeqRow).bind('blur', function() { sc_form_io_caja_tipo_tercero_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_io_caja_tipo_tercero_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_io_caja_tipo_tercero_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_io_caja_serial_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_io_caja_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_io_caja_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_io_caja_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_retefuente' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_retefuente_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_io_caja_tot_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_reteiva' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_reteiva_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_io_caja_tot_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_reteica' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_reteica_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_io_caja_tot_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_desc' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_desc_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_io_caja_tot_desc_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_abono' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_abono_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_io_caja_tot_abono_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_form_io_caja_total_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_io_caja_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_saldo' + iSeqRow).bind('blur', function() { sc_form_io_caja_tot_saldo_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_io_caja_tot_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_io_caja_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_io_caja_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja_detalle' + iSeqRow).bind('blur', function() { sc_form_io_caja_caja_detalle_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_io_caja_caja_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_caja_pagos' + iSeqRow).bind('blur', function() { sc_form_io_caja_caja_pagos_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_io_caja_caja_pagos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagar' + iSeqRow).bind('blur', function() { sc_form_io_caja_pagar_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_io_caja_pagar_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_io_caja_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_io_caja_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_io_caja_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_centro_costo_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_centro_costo();
  scCssBlur(oThis);
}

function sc_form_io_caja_centro_costo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_io_caja_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tercero();
  scCssBlur(oThis);
}

function sc_form_io_caja_tercero_onchange(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_event_tercero_onchange();
}

function sc_form_io_caja_tercero_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_io_caja_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_io_caja_prefijo_onchange(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_event_prefijo_onchange();
}

function sc_form_io_caja_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_io_caja_tipo_tercero_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tipo_tercero();
  scCssBlur(oThis);
}

function sc_form_io_caja_tipo_tercero_onchange(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_event_tipo_tercero_onchange();
}

function sc_form_io_caja_tipo_tercero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_serial();
  scCssBlur(oThis);
}

function sc_form_io_caja_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_io_caja_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_retefuente();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_reteiva();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_reteica();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_desc_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_desc();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_desc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_abono_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_abono();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_abono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_total_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_total();
  scCssBlur(oThis);
}

function sc_form_io_caja_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tot_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tot_saldo();
  scCssBlur(oThis);
}

function sc_form_io_caja_tot_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_io_caja_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_caja_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_caja_detalle();
  scCssBlur(oThis);
}

function sc_form_io_caja_caja_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_caja_pagos_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_caja_pagos();
  scCssBlur(oThis);
}

function sc_form_io_caja_caja_pagos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_io_caja_pagar_onblur(oThis, iSeqRow) {
  do_ajax_form_io_caja_mob_validate_pagar();
  scCssBlur(oThis);
}

function sc_form_io_caja_pagar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_io_caja_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(24);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_io_caja_mob_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

