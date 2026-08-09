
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
  scEventControl_data["nombes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["apellidos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["tipo_documentos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["sexo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["nacionalidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["fecha_nacimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pais_nac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dpt_o_provincia_nac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["municipio_nac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["telefono_celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["pais_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["dpt_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["municipio_rec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
  scEventControl_data["hoja_de_vida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["nombes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["apellidos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["apellidos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_documentos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_documentos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sexo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sexo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nacionalidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nacionalidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais_nac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais_nac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpt_o_provincia_nac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpt_o_provincia_nac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio_nac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio_nac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono_celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono_celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pais_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pais_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpt_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpt_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["municipio_rec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["municipio_rec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nacionalidad" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais_nac" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["dpt_o_provincia_nac" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio_nac" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais_rec" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["dpt_rec" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["municipio_rec" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_documentos" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sexo" + iSeq == fieldName) {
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
  $('#id_sc_field_nombes' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_nombes_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_aspirantes_convocatoria_nombes_onfocus(this, iSeqRow) });
  $('#id_sc_field_apellidos' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_apellidos_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_aspirantes_convocatoria_apellidos_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_direccion_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_aspirantes_convocatoria_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono_celular' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_telefono_celular_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_aspirantes_convocatoria_telefono_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_hoja_de_vida' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_hoja_de_vida_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_aspirantes_convocatoria_hoja_de_vida_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_documentos' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_tipo_documentos_onblur(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_aspirantes_convocatoria_tipo_documentos_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_identificacion_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_aspirantes_convocatoria_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_sexo' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_sexo_onblur(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_aspirantes_convocatoria_sexo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nacionalidad' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_nacionalidad_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_aspirantes_convocatoria_nacionalidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_nacimiento' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_fecha_nacimiento_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_aspirantes_convocatoria_fecha_nacimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais_nac' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_pais_nac_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_aspirantes_convocatoria_pais_nac_onfocus(this, iSeqRow) });
  $('#id_sc_field_dpt_o_provincia_nac' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_dpt_o_provincia_nac_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_aspirantes_convocatoria_dpt_o_provincia_nac_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio_nac' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_municipio_nac_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_aspirantes_convocatoria_municipio_nac_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais_rec' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_pais_rec_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_aspirantes_convocatoria_pais_rec_onfocus(this, iSeqRow) });
  $('#id_sc_field_dpt_rec' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_dpt_rec_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_aspirantes_convocatoria_dpt_rec_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio_rec' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_municipio_rec_onblur(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_aspirantes_convocatoria_municipio_rec_onfocus(this, iSeqRow) });
  $('#id_sc_field_email' + iSeqRow).bind('blur', function() { sc_form_aspirantes_convocatoria_email_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_aspirantes_convocatoria_email_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_aspirantes_convocatoria_nombes_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_nombes();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_nombes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_apellidos_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_apellidos();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_apellidos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_telefono_celular_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_telefono_celular();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_telefono_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_hoja_de_vida_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_hoja_de_vida_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_tipo_documentos_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_tipo_documentos();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_tipo_documentos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_identificacion();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_sexo_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_sexo();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_sexo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_nacionalidad_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_nacionalidad();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_nacionalidad_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_fecha_nacimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_fecha_nacimiento();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_fecha_nacimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_pais_nac_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_pais_nac();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_pais_nac_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_dpt_o_provincia_nac_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_dpt_o_provincia_nac();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_dpt_o_provincia_nac_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_municipio_nac_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_municipio_nac();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_municipio_nac_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_pais_rec_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_pais_rec();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_pais_rec_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_dpt_rec_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_dpt_rec();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_dpt_rec_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_municipio_rec_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_municipio_rec();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_municipio_rec_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_aspirantes_convocatoria_email_onblur(oThis, iSeqRow) {
  do_ajax_form_aspirantes_convocatoria_mob_validate_email();
  scCssBlur(oThis);
}

function sc_form_aspirantes_convocatoria_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function scResetPagesDisplay() {
        $(".sc-form-page").show();
}

function scHidePage(pageNo) {
        $("#id_form_aspirantes_convocatoria_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
        if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
                var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
                if (inactiveTabs.length) {
                        var tabNo = $(inactiveTabs[0]).attr("id").substr(40);
                }
        }
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_dummy_fecha_nacimiento" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var sFormat = "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_nacimiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
          sSep = "<?php echo "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""; ?>",
          aParts = sFormat.split(sSep),
          aValue = new Array(),
          i, sPart;
      for (i = 0; i < aParts.length; i++) {
        switch (aParts[i]) {
          case "dd":
            sPart = "_dia";
            break;
          case "mm":
            sPart = "_mes";
            break;
          case "yy":
            sPart = "_ano";
            break;
        }
        aValue[i] = $("#id_sc_field_fecha_nacimiento" + iSeqRow + sPart).val();
      }
      $("#id_sc_dummy_fecha_nacimiento" + iSeqRow).val(aValue.join(sSep));
    },
    onClose: function(dateText, inst) {
      var sFormat = "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_nacimiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
          sSep = "<?php echo "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""; ?>",
          aParts = sFormat.split(sSep),
          aValue = dateText.split(sSep),
          i;
      for (i = 0; i < aParts.length; i++) {
        switch (aParts[i]) {
          case "dd":
            sPart = "_dia";
            break;
          case "mm":
            sPart = "_mes";
            break;
          case "yy":
            sPart = "_ano";
            break;
        }
        $("#id_sc_field_fecha_nacimiento" + iSeqRow + sPart).val(aValue[i]);
      }
      do_ajax_form_aspirantes_convocatoria_mob_validate_fecha_nacimiento(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_nacimiento']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_hoja_de_vida" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_aspirantes_convocatoria_mob_ul_save.php",
    dropZone: $("#hidden_field_data_hoja_de_vida" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'hoja_de_vida'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_hoja_de_vida" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_hoja_de_vida" + iSeqRow);
        loader.show();
      }
    },
    done: function(e, data) {
      var fileData, respData, respPos, respMsg, thumbDisplay, checkDisplay, var_ajax_img_thumb, oTemp;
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
        $("#id_img_loader_hoja_de_vida" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_hoja_de_vida" + iSeqRow).hide();
      }
      if (null == fileData) {
        if ("" != respMsg) {
          oTemp = {"htmOutput" : "<?php echo $this->Ini->Nm_lang['lang_errm_upld_admn']; ?>"};
          scAjaxShowDebug(oTemp);
        }
        return;
      }
      if (fileData[0].error && "" != fileData[0].error) {
        var uploadErrorMessage = "";
        oResp = {};
        if ("acceptFileTypes" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_invl']) ?>";
        }
        else if ("maxFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("minFileSize" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_size']) ?>";
        }
        else if ("emptyFile" == fileData[0].error) {
          uploadErrorMessage = "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_errm_file_empty']) ?>";
        }
        scAjaxShowErrorDisplay("table", uploadErrorMessage);
        return;
      }
      $("#id_sc_field_hoja_de_vida" + iSeqRow).val("");
      $("#id_sc_field_hoja_de_vida_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_hoja_de_vida_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_hoja_de_vida" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_hoja_de_vida" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_hoja_de_vida" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_hoja_de_vida" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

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
