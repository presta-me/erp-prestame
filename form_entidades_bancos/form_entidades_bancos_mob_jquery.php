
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

  if ($oField.length > 0) {
    switch ($oField[0].name) {
      case 'razon_social':
      case 'cod_banco':
      case 'tipoidentificacion':
      case 'identificacion':
      case 'digito_verifica':
      case 'tipo_cuenta_compra':
      case 'pais':
      case 'departamento':
      case 'municipio':
      case 'contacto':
      case 'cargo_contacto':
      case 'telefono_contacto':
      case 'correo_contacto':
      case 'telefono_empresa':
      case 'pagina_web':
        sc_exib_ocult_pag('form_entidades_bancos_mob_form0');
        break;
      case 'otras':
        sc_exib_ocult_pag('form_entidades_bancos_mob_form1');
        break;
    }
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
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cod_banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipoidentificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_cuenta_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["cargo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["correo_contacto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_empresa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pagina_web" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["otras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipoidentificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["digito_verifica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cargo_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["correo_contacto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["correo_contacto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_empresa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pagina_web" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["departamento" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["cod_banco" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipoidentificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pais" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("actividad_ciiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cod_banco" + iSeq == fieldName) {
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
  $('#id_sc_field_tipoidentificacion' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_tipoidentificacion_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_entidades_bancos_tipoidentificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_identificacion_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_entidades_bancos_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_entidades_bancos_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_razon_social_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_entidades_bancos_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_entidades_bancos_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_entidades_bancos_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_entidades_bancos_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_entidades_bancos_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_municipio_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_entidades_bancos_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_empresa' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_telefono_empresa_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_entidades_bancos_telefono_empresa_onfocus(this, iSeqRow) });
  $('#id_sc_field_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_contacto_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_entidades_bancos_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cargo_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_cargo_contacto_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_entidades_bancos_cargo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_telefono_contacto_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_entidades_bancos_telefono_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_correo_contacto' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_correo_contacto_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_entidades_bancos_correo_contacto_onfocus(this, iSeqRow) });
  $('#id_sc_field_pagina_web' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_pagina_web_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_entidades_bancos_pagina_web_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta_compra' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_tipo_cuenta_compra_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_entidades_bancos_tipo_cuenta_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_banco' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_cod_banco_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_entidades_bancos_cod_banco_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_entidades_bancos_cod_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_otras' + iSeqRow).bind('blur', function() { sc_form_entidades_bancos_otras_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_entidades_bancos_otras_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_entidades_bancos_tipoidentificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_tipoidentificacion();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_tipoidentificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_identificacion();
  scCssBlur(oThis);
  do_ajax_form_entidades_bancos_mob_event_identificacion_onblur();
}

function sc_form_entidades_bancos_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_razon_social();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_pais();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_pais_onchange(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_refresh_pais();
}

function sc_form_entidades_bancos_pais_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_departamento_onchange(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_refresh_departamento();
}

function sc_form_entidades_bancos_departamento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_municipio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_telefono_empresa_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_telefono_empresa();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_telefono_empresa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_cargo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_cargo_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_cargo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_telefono_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_telefono_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_telefono_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_correo_contacto_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_correo_contacto();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_correo_contacto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_pagina_web_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_pagina_web();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_pagina_web_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_tipo_cuenta_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_tipo_cuenta_compra();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_tipo_cuenta_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_cod_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_cod_banco();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_cod_banco_onchange(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_event_cod_banco_onchange();
}

function sc_form_entidades_bancos_cod_banco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_entidades_bancos_otras_onblur(oThis, iSeqRow) {
  do_ajax_form_entidades_bancos_mob_validate_otras();
  scCssBlur(oThis);
}

function sc_form_entidades_bancos_otras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_entidades_bancos_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(33);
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
      do_ajax_form_entidades_bancos_mob_validate_fecha(iSeqRow);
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

function scJQPopupAdd(iSeqRow) {
  $('.scFormPopupBubble' + iSeqRow).each(function() {
    var distance = 10;
    var time = 250;
    var hideDelay = 500;
    var hideDelayTimer = null;
    var beingShown = false;
    var shown = false;
    var trigger = $('.scFormPopupTrigger', this);
    var info = $('.scFormPopup', this).css('opacity', 0);
    $([trigger.get(0), info.get(0)]).mouseover(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      if (beingShown || shown) {
        // don't trigger the animation again
        return;
      } else {
        // reset position of info box
        beingShown = true;
        info.css({
          top: trigger.position().top - (info.height() - trigger.height()),
          left: trigger.position().left - ((info.width() - trigger.width()) / 2),
          display: 'block'
        }).animate({
          top: '-=' + distance + 'px',
          opacity: 1
        }, time, 'swing', function() {
          beingShown = false;
          shown = true;
        });
      }
      return false;
      }).mouseout(function() {
      if (hideDelayTimer) clearTimeout(hideDelayTimer);
      hideDelayTimer = setTimeout(function() {
        hideDelayTimer = null;
        info.animate({
          top: '-=' + distance + 'px',
          opacity: 0
        }, time, 'swing', function() {
          shown = false;
          info.css('display', 'none');
        });
      }, hideDelay);
      return false;
    });
  });
} // scJQPopupAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_docu) && '' != $this->ul_info_docu)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_docu);
?>
var scUploadCount_docu = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_docu = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_docu = 0;
var scUploadQueue_docu = new Array();
<?php
}

?>
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_docu" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_entidades_bancos_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_docu" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'docu'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_docu" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_docu" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("docu");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_docu" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_docu" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var i, fileData, respData, respPos, respMsg, $loader, $elemSubmit, $divUploadTodo, $divUploadDone, oTemp;
      fileData = null;
      respMsg = "";
      if (data && data.result && data.result[0] && data.result[0].body) {
        respData = data.result[0].body.innerText;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = $.parseJSON(respData);
        }
        else {
          respMsg = respData;
        }
      }
      else {
        respData = data.result;
        respPos = respData.indexOf("[{");
        if (-1 !== respPos) {
          respMsg = respData.substr(0, respPos);
          respData = respData.substr(respPos);
          fileData = eval(respData);
        }
        else {
          respMsg = respData;
        }
      }
      if (window.FormData !== undefined)
      {
        $loader = $("#id_img_loader_docu" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_docu" + iSeqRow);
        $loader.hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = fileData[0].error;
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $elemSubmit = $("#id_sc_submit_docu" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_docu" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_docu" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_docu++;
        scUploadQueue_docu.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_docu);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_docu_" + scUploadCount_docu + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_docu' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_docu(" + scUploadCount_docu + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("docu");
    }
  });

} // scJQMultiUploadAdd

function scJQMultiFixStatus(fieldName) {
  var i, maxWidth = 0, $itemList;
  $itemList = $(".sc_ui_mu_status_" + fieldName);
  for (i = 0; i < $itemList.length; i++) {
    maxWidth = Math.max(maxWidth, $($itemList[i]).width());
  }
  if (0 < maxWidth) {
    $itemList.css("width", maxWidth + "px");
  }
} // scJQMultiFixStatus

function scJQMultiUploadPrepare_docu() {
  var i, $delItems = $(".id_mu_chkbx_docu:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_docu++;
    scUploadQueue_docu.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_docu);
  }
  return scUploadQueue_docu.join("@scl@");
} // scJQMultiUploadPrepare_docu

function scJQMultiUploadCancel_docu(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_docu.length; i++) {
    ulInfo = scUploadQueue_docu[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_docu.splice(i, 1);
      $("#id_sc_fileok_docu_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_docu


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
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
