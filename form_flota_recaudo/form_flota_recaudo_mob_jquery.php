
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
  scEventControl_data["programacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tarifa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["concepto_des" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_des" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["extra_concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["extra_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["abon" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["abono_concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["deuda_cli" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["abono_deuda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["k_anter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["kilometraje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["imaestro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["programacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["programacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tarifa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tarifa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto_des" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto_des" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_des" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_des" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extra_concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extra_concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["extra_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["extra_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abon" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abon" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abono_concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abono_concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["deuda_cli" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["deuda_cli" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["abono_deuda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["abono_deuda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["k_anter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["k_anter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["kilometraje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["kilometraje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imaestro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imaestro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("programacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto_des" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("extra_concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("abono_concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("abono_concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("kilometraje" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    return;
  }
  if ("programacion" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_id_onblur(this, iSeqRow) })
                                .bind('focus', function() { sc_form_flota_recaudo_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_programacion' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_programacion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_flota_recaudo_programacion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_recaudo_programacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tarifa' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_tarifa_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_flota_recaudo_tarifa_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto_des' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_concepto_des_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_flota_recaudo_concepto_des_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_des' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_valor_des_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_recaudo_valor_des_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_rec' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_valor_rec_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_recaudo_valor_rec_onfocus(this, iSeqRow) });
  $('#id_sc_field_extra_concepto' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_extra_concepto_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_flota_recaudo_extra_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_extra_valor' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_extra_valor_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_recaudo_extra_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_abono_concepto' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_abono_concepto_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_flota_recaudo_abono_concepto_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_flota_recaudo_abono_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_abono_deuda' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_abono_deuda_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_recaudo_abono_deuda_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_recaudo_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_imaestro' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_imaestro_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_flota_recaudo_imaestro_onfocus(this, iSeqRow) });
  $('#id_sc_field_kilometraje' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_kilometraje_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_flota_recaudo_kilometraje_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_flota_recaudo_kilometraje_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_flota_recaudo_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_deuda_cli' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_deuda_cli_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_flota_recaudo_deuda_cli_onfocus(this, iSeqRow) });
  $('#id_sc_field_k_anter' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_k_anter_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_flota_recaudo_k_anter_onfocus(this, iSeqRow) });
  $('#id_sc_field_abon' + iSeqRow).bind('blur', function() { sc_form_flota_recaudo_abon_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_flota_recaudo_abon_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_flota_recaudo_id_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_id();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_programacion_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_programacion();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_programacion_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_event_programacion_onchange();
}

function sc_form_flota_recaudo_programacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_tarifa_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_tarifa();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_tarifa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_concepto_des_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_concepto_des();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_concepto_des_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_valor_des_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_valor_des();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_valor_des_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_valor_rec_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_valor_rec();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_valor_rec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_extra_concepto_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_extra_concepto();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_extra_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_extra_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_extra_valor();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_extra_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_abono_concepto_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_abono_concepto();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_abono_concepto_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_event_abono_concepto_onchange();
}

function sc_form_flota_recaudo_abono_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_abono_deuda_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_abono_deuda();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_abono_deuda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_imaestro_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_imaestro();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_imaestro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_kilometraje_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_kilometraje();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_kilometraje_onchange(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_event_kilometraje_onchange();
}

function sc_form_flota_recaudo_kilometraje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_deuda_cli_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_deuda_cli();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_deuda_cli_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_k_anter_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_k_anter();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_k_anter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_flota_recaudo_abon_onblur(oThis, iSeqRow) {
  do_ajax_form_flota_recaudo_mob_validate_abon();
  scCssBlur(oThis);
}

function sc_form_flota_recaudo_abon_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_flota_recaudo_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(30);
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
      do_ajax_form_flota_recaudo_mob_validate_fecha(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
