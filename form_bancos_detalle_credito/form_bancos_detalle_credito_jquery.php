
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
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_bancos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["saldo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["capital_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["interes_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["seguros_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["gastos_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["total_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["estado_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idcausa_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idmov_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_bancos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_bancos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["capital_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["capital_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["interes_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["interes_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguros_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguros_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gastos_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gastos_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcausa_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcausa_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idmov_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_bancos_detalle_credito_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_bancos_detalle_credito_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_id_bancos_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_id_bancos__onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_bancos_detalle_credito_id_bancos__onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_bancos_detalle_credito_id_bancos__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_bancos_detalle_credito_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_bancos_detalle_credito_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_saldo__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_bancos_detalle_credito_saldo__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_bancos_detalle_credito_saldo__onfocus(this, iSeqRow) });
  $('#id_sc_field_capital_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_capital__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_detalle_credito_capital__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_detalle_credito_capital__onfocus(this, iSeqRow) });
  $('#id_sc_field_interes_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_interes__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_detalle_credito_interes__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_detalle_credito_interes__onfocus(this, iSeqRow) });
  $('#id_sc_field_seguros_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_seguros__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_detalle_credito_seguros__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_detalle_credito_seguros__onfocus(this, iSeqRow) });
  $('#id_sc_field_gastos_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_gastos__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_detalle_credito_gastos__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_detalle_credito_gastos__onfocus(this, iSeqRow) });
  $('#id_sc_field_total_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_total__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_bancos_detalle_credito_total__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_bancos_detalle_credito_total__onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_estado__onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_bancos_detalle_credito_estado__onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_bancos_detalle_credito_estado__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcausa_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_idcausa__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_bancos_detalle_credito_idcausa__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_bancos_detalle_credito_idcausa__onfocus(this, iSeqRow) });
  $('#id_sc_field_idmov_' + iSeqRow).bind('blur', function() { sc_form_bancos_detalle_credito_idmov__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_bancos_detalle_credito_idmov__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_bancos_detalle_credito_idmov__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_bancos_detalle_credito_id__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_id_bancos__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_id_bancos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_id_bancos__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_id_bancos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_fecha__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_saldo__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_saldo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_saldo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_saldo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_capital__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_capital_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_capital__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_capital__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_interes__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_interes_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_interes__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_interes__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_seguros__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_seguros_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_seguros__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_seguros__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_gastos__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_gastos_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_gastos__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_gastos__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_total__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_total_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_total__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_total__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_estado__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_estado_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_estado__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_estado__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_idcausa__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_idcausa_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_idcausa__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_idcausa__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_idmov__onblur(oThis, iSeqRow) {
  do_ajax_form_bancos_detalle_credito_validate_idmov_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_bancos_detalle_credito_idmov__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_bancos_detalle_credito_idmov__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_bancos_detalle_credito_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(35);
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
      do_ajax_form_bancos_detalle_credito_validate_fecha_(iSeqRow);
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

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

