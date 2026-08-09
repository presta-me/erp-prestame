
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
  scEventControl_data["prefijo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["resolucion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_vence_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["movimiento_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["idcentrocosto_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["consecutivo_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_inicial_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["valor_final_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["observacion_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["id_factp_" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["prefijo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["resolucion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["resolucion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_vence_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["movimiento_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["movimiento_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idcentrocosto_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idcentrocosto_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["consecutivo_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_inicial_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_inicial_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_final_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_final_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion_" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_factp_" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_factp_" + iSeqRow]["change"]) {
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
  $('#id_sc_field_id_factp_' + iSeqRow).bind('blur', function() { sc_factura_parametros_id_factp__onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_factura_parametros_id_factp__onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_factura_parametros_id_factp__onfocus(this, iSeqRow) });
  $('#id_sc_field_idcentrocosto_' + iSeqRow).bind('blur', function() { sc_factura_parametros_idcentrocosto__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_factura_parametros_idcentrocosto__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_factura_parametros_idcentrocosto__onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo_' + iSeqRow).bind('blur', function() { sc_factura_parametros_prefijo__onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_factura_parametros_prefijo__onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_factura_parametros_prefijo__onfocus(this, iSeqRow) });
  $('#id_sc_field_resolucion_' + iSeqRow).bind('blur', function() { sc_factura_parametros_resolucion__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_factura_parametros_resolucion__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_factura_parametros_resolucion__onfocus(this, iSeqRow) });
  $('#id_sc_field_movimiento_' + iSeqRow).bind('blur', function() { sc_factura_parametros_movimiento__onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_factura_parametros_movimiento__onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_factura_parametros_movimiento__onfocus(this, iSeqRow) });
  $('#id_sc_field_consecutivo_' + iSeqRow).bind('blur', function() { sc_factura_parametros_consecutivo__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_factura_parametros_consecutivo__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_factura_parametros_consecutivo__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_inicial_' + iSeqRow).bind('blur', function() { sc_factura_parametros_valor_inicial__onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_factura_parametros_valor_inicial__onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_factura_parametros_valor_inicial__onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_final_' + iSeqRow).bind('blur', function() { sc_factura_parametros_valor_final__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_factura_parametros_valor_final__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_factura_parametros_valor_final__onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_vence_' + iSeqRow).bind('blur', function() { sc_factura_parametros_fecha_vence__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_factura_parametros_fecha_vence__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_factura_parametros_fecha_vence__onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion_' + iSeqRow).bind('blur', function() { sc_factura_parametros_observacion__onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_factura_parametros_observacion__onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_factura_parametros_observacion__onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_factura_parametros_id_factp__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_id_factp_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_id_factp__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_id_factp__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_idcentrocosto__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_idcentrocosto_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_idcentrocosto__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_idcentrocosto__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_prefijo__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_prefijo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_prefijo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_prefijo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_resolucion__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_resolucion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_resolucion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_resolucion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_movimiento__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_movimiento_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_movimiento__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_movimiento__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_consecutivo__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_consecutivo_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_consecutivo__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_consecutivo__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_valor_inicial__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_valor_inicial_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_valor_inicial__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_valor_inicial__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_valor_final__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_valor_final_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_valor_final__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_valor_final__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_fecha_vence__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_fecha_vence_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_fecha_vence__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_fecha_vence__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function sc_factura_parametros_observacion__onblur(oThis, iSeqRow) {
  do_ajax_factura_parametros_validate_observacion_(iSeqRow);
  scCssBlur(oThis, iSeqRow);
}

function sc_factura_parametros_observacion__onchange(oThis, iSeqRow) {
  nm_check_insert(iSeqRow);
}

function sc_factura_parametros_observacion__onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis, iSeqRow);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_factura_parametros_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(26);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_vence_" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_vence_" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_factura_parametros_validate_fecha_vence_(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_vence_']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

