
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
  scEventControl_data["valor_comer_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_tribu_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valorizacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["m_depreciacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_depre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tiempo_depre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_depre_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_salva_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["uni_pro_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["res_mes_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["base_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_comer_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_comer_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_tribu_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_tribu_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valorizacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valorizacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["m_depreciacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["m_depreciacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_depre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_depre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_depre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_depre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_depre_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_depre_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_salva_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_salva_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["uni_pro_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["uni_pro_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["res_mes_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["res_mes_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_" + iSeqRow]["change"]) {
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
  if ("m_depreciacion_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_depre_" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("m_depreciacion_" + iSeq == fieldName) {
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
  $('#id_sc_field_id_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_id__onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_activo_fijo_tributario_id__onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_activo_fijo_tributario_id__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_comer_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_valor_comer__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_activo_fijo_tributario_valor_comer__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_tributario_valor_comer__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_tribu_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_valor_tribu__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_activo_fijo_tributario_valor_tribu__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_tributario_valor_tribu__onfocus(this, iSeqRow) });
  $('#id_sc_field_valorizacion_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_valorizacion__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_activo_fijo_tributario_valorizacion__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_activo_fijo_tributario_valorizacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_m_depreciacion_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_m_depreciacion__onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_activo_fijo_tributario_m_depreciacion__onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_activo_fijo_tributario_m_depreciacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_depre_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_tipo_depre__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_activo_fijo_tributario_tipo_depre__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_activo_fijo_tributario_tipo_depre__onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_depre_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_tiempo_depre__onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_activo_fijo_tributario_tiempo_depre__onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_activo_fijo_tributario_tiempo_depre__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_depre_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_valor_depre__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_activo_fijo_tributario_valor_depre__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_tributario_valor_depre__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_salva_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_valor_salva__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_activo_fijo_tributario_valor_salva__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_tributario_valor_salva__onfocus(this, iSeqRow) });
  $('#id_sc_field_uni_pro_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_uni_pro__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_activo_fijo_tributario_uni_pro__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_tributario_uni_pro__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_observacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_activo_fijo_tributario_observacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_activo_fijo_tributario_observacion__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_fecha__onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_activo_fijo_tributario_fecha__onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_activo_fijo_tributario_fecha__onfocus(this, iSeqRow) });
  $('#id_sc_field_res_mes_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_res_mes__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_activo_fijo_tributario_res_mes__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_activo_fijo_tributario_res_mes__onfocus(this, iSeqRow) });
  $('#id_sc_field_base_' + iSeqRow).bind('blur', function() { sc_form_activo_fijo_tributario_base__onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_activo_fijo_tributario_base__onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_activo_fijo_tributario_base__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_activo_fijo_tributario_id__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_id_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_id__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_id__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_comer__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_valor_comer_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_comer__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_comer__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_tribu__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_valor_tribu_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_tribu__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_tribu__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valorizacion__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_valorizacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valorizacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_valorizacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_m_depreciacion__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_m_depreciacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_m_depreciacion__onchange(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_event_m_depreciacion__onchange(iSeqRow);
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_m_depreciacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_tipo_depre__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_tipo_depre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_tipo_depre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_tipo_depre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_tiempo_depre__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_tiempo_depre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_tiempo_depre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_tiempo_depre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_depre__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_valor_depre_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_depre__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_depre__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_salva__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_valor_salva_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_salva__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_valor_salva__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_uni_pro__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_uni_pro_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_uni_pro__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_uni_pro__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_observacion__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_observacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_observacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_observacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_fecha__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_fecha_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_fecha__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_fecha__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_res_mes__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_res_mes_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_res_mes__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_res_mes__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_base__onblur(oThis, iSeqRow) {
  do_ajax_form_activo_fijo_tributario_validate_base_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_form_activo_fijo_tributario_base__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_form_activo_fijo_tributario_base__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_activo_fijo_tributario_form" + pageNo).hide();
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
      do_ajax_form_activo_fijo_tributario_validate_fecha_(iSeqRow);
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

