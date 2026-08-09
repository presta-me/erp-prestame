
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
      case 'fecha_proc':
      case 'empleado':
      case 'tipo_contrato':
      case 'causa':
      case 'tipo_salario':
      case 'base_minimo':
      case 'fecha_ingreso':
      case 'fecha_terminacion':
      case 'tiempo_contrato':
      case 'tot_tiempo_laborado':
      case 'salario_dev':
      case 'horas_sup':
      case 'dias_ano':
      case 'dias_vaca':
      case 'labor_sup_vaca':
      case 'incluye':
      case 'prenomina_ante':
      case 'total_debito':
      case 'total_credito':
      case 'ver':
      case 'sueldo_promedio':
      case 'sld_bas_cesa':
      case 'cesantias':
      case 'sld_base_prima':
      case 'cant_prima':
      case 'prima':
      case 'sld_base_vaca':
      case 'cant_vacas':
      case 'vacaciones':
      case 'dif_vacas':
      case 'intereses_cesantias':
      case 'indemnizacion':
      case 'cesa_x_pagar':
      case 'int_x_pagar':
        sc_exib_ocult_pag('form_rh_liquidacion_form0');
        break;
      case 'novedad':
      case 'usuario':
      case 'causa_cesa':
      case 'causa_int':
        sc_exib_ocult_pag('form_rh_liquidacion_form1');
        break;
      case 'causa_ret':
      case 'observ':
      case 'estado':
      case 'dif_prima':
      case 'dif_cesa':
      case 'dif_intcesa':
        sc_exib_ocult_pag('form_rh_liquidacion_form2');
        break;
    }
  }

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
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
  scEventControl_data["fecha_proc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_salario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_minimo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_terminacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tiempo_contrato" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tot_tiempo_laborado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["salario_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["horas_sup" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_ano" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dias_vaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["labor_sup_vaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["incluye" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prenomina_ante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ver" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sueldo_promedio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sld_bas_cesa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cesantias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sld_base_prima" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_prima" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prima" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sld_base_vaca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_vacas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vacaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dif_vacas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["intereses_cesantias" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["indemnizacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cesa_x_pagar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["int_x_pagar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["novedad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_cesa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_int" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["causa_ret" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observ" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dif_prima" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dif_cesa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dif_intcesa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_proc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_proc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_salario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_salario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_minimo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_minimo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_terminacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_terminacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tiempo_contrato" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tiempo_contrato" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tot_tiempo_laborado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tot_tiempo_laborado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["salario_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["salario_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["horas_sup" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["horas_sup" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_ano" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_ano" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dias_vaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dias_vaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["labor_sup_vaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["labor_sup_vaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["incluye" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["incluye" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prenomina_ante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prenomina_ante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_debito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_debito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ver" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ver" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sueldo_promedio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sueldo_promedio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sld_bas_cesa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sld_bas_cesa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cesantias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cesantias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sld_base_prima" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sld_base_prima" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_prima" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_prima" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prima" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prima" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sld_base_vaca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sld_base_vaca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_vacas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_vacas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vacaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vacaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dif_vacas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dif_vacas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["intereses_cesantias" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["intereses_cesantias" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["indemnizacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["indemnizacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cesa_x_pagar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cesa_x_pagar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["int_x_pagar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["int_x_pagar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["novedad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["novedad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_cesa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_cesa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_int" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_int" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["causa_ret" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["causa_ret" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observ" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dif_prima" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dif_prima" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dif_cesa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dif_cesa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dif_intcesa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dif_intcesa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_contrato" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("prenomina_ante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("empleado" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha_ingreso" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fecha_terminacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("prenomina_ante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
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
  $('#id_sc_field_id_liquidacion' + iSeqRow).bind('change', function() { sc_form_rh_liquidacion_id_liquidacion_onchange(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_liquidacion_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_liquidacion_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_liquidacion_fecha_ingreso_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_liquidacion_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_terminacion' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_fecha_terminacion_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_rh_liquidacion_fecha_terminacion_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_rh_liquidacion_fecha_terminacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_salario' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_tipo_salario_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_liquidacion_tipo_salario_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_liquidacion_tipo_salario_onfocus(this, iSeqRow) });
  $('#id_sc_field_incluye' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_incluye_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_liquidacion_incluye_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_liquidacion_incluye_onfocus(this, iSeqRow) });
  $('#id_sc_field_vacaciones' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_vacaciones_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_liquidacion_vacaciones_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_liquidacion_vacaciones_onfocus(this, iSeqRow) });
  $('#id_sc_field_prima' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_prima_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_rh_liquidacion_prima_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_rh_liquidacion_prima_onfocus(this, iSeqRow) });
  $('#id_sc_field_cesantias' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_cesantias_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_cesantias_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_cesantias_onfocus(this, iSeqRow) });
  $('#id_sc_field_intereses_cesantias' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_intereses_cesantias_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_rh_liquidacion_intereses_cesantias_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_rh_liquidacion_intereses_cesantias_onfocus(this, iSeqRow) });
  $('#id_sc_field_indemnizacion' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_indemnizacion_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_liquidacion_indemnizacion_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_liquidacion_indemnizacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_tot_tiempo_laborado' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_tot_tiempo_laborado_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_rh_liquidacion_tot_tiempo_laborado_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_rh_liquidacion_tot_tiempo_laborado_onfocus(this, iSeqRow) });
  $('#id_sc_field_prenomina_ante' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_prenomina_ante_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_liquidacion_prenomina_ante_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_liquidacion_prenomina_ante_onfocus(this, iSeqRow) });
  $('#id_sc_field_sueldo_promedio' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_sueldo_promedio_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_liquidacion_sueldo_promedio_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_liquidacion_sueldo_promedio_onfocus(this, iSeqRow) });
  $('#id_sc_field_sld_bas_cesa' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_sld_bas_cesa_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_liquidacion_sld_bas_cesa_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_liquidacion_sld_bas_cesa_onfocus(this, iSeqRow) });
  $('#id_sc_field_sld_base_vaca' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_sld_base_vaca_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_liquidacion_sld_base_vaca_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_liquidacion_sld_base_vaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_vacas' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_cant_vacas_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_liquidacion_cant_vacas_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_liquidacion_cant_vacas_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_prima' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_cant_prima_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_liquidacion_cant_prima_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_liquidacion_cant_prima_onfocus(this, iSeqRow) });
  $('#id_sc_field_sld_base_prima' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_sld_base_prima_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_liquidacion_sld_base_prima_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_liquidacion_sld_base_prima_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_contrato' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_tipo_contrato_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_liquidacion_tipo_contrato_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_liquidacion_tipo_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_causa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_rh_liquidacion_causa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_rh_liquidacion_causa_onfocus(this, iSeqRow) });
  $('#id_sc_field_observ' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_observ_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_liquidacion_observ_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_liquidacion_observ_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_rh_liquidacion_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_rh_liquidacion_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_proc' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_fecha_proc_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_liquidacion_fecha_proc_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_liquidacion_fecha_proc_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('change', function() { sc_form_rh_liquidacion_documento_onchange(this, iSeqRow) });
  $('#id_sc_field_causa_ret' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_causa_ret_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_causa_ret_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_causa_ret_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_debito' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_total_debito_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_liquidacion_total_debito_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_liquidacion_total_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_credito' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_total_credito_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_rh_liquidacion_total_credito_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_rh_liquidacion_total_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_dif_prima' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dif_prima_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_dif_prima_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_dif_prima_onfocus(this, iSeqRow) });
  $('#id_sc_field_dif_cesa' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dif_cesa_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_liquidacion_dif_cesa_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_liquidacion_dif_cesa_onfocus(this, iSeqRow) });
  $('#id_sc_field_dif_intcesa' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dif_intcesa_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_liquidacion_dif_intcesa_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_liquidacion_dif_intcesa_onfocus(this, iSeqRow) });
  $('#id_sc_field_dif_vacas' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dif_vacas_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_dif_vacas_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_dif_vacas_onfocus(this, iSeqRow) });
  $('#id_sc_field_tiempo_contrato' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_tiempo_contrato_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_rh_liquidacion_tiempo_contrato_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_rh_liquidacion_tiempo_contrato_onfocus(this, iSeqRow) });
  $('#id_sc_field_salario_dev' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_salario_dev_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_liquidacion_salario_dev_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_liquidacion_salario_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_horas_sup' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_horas_sup_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_horas_sup_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_horas_sup_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_ano' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dias_ano_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_rh_liquidacion_dias_ano_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_rh_liquidacion_dias_ano_onfocus(this, iSeqRow) });
  $('#id_sc_field_dias_vaca' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_dias_vaca_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_dias_vaca_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_dias_vaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_labor_sup_vaca' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_labor_sup_vaca_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_rh_liquidacion_labor_sup_vaca_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_rh_liquidacion_labor_sup_vaca_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_minimo' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_base_minimo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_liquidacion_base_minimo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_liquidacion_base_minimo_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_liquidacion_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_liquidacion_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_idprenomina_liq' + iSeqRow).bind('change', function() { sc_form_rh_liquidacion_idprenomina_liq_onchange(this, iSeqRow) });
  $('#id_sc_field_cesa_x_pagar' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_cesa_x_pagar_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_rh_liquidacion_cesa_x_pagar_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_rh_liquidacion_cesa_x_pagar_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa_cesa' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_causa_cesa_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_rh_liquidacion_causa_cesa_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_rh_liquidacion_causa_cesa_onfocus(this, iSeqRow) });
  $('#id_sc_field_int_x_pagar' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_int_x_pagar_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_rh_liquidacion_int_x_pagar_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_rh_liquidacion_int_x_pagar_onfocus(this, iSeqRow) });
  $('#id_sc_field_causa_int' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_causa_int_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_rh_liquidacion_causa_int_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_rh_liquidacion_causa_int_onfocus(this, iSeqRow) });
  $('#id_sc_field_novedad' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_novedad_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_rh_liquidacion_novedad_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_rh_liquidacion_novedad_onfocus(this, iSeqRow) });
  $('#id_sc_field_ver' + iSeqRow).bind('blur', function() { sc_form_rh_liquidacion_ver_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_rh_liquidacion_ver_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_rh_liquidacion_ver_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-causa' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_salario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-base_minimo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-incluye' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_rh_liquidacion_id_liquidacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_liquidacion_event_empleado_onchange();
}

function sc_form_rh_liquidacion_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_fecha_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_liquidacion_event_fecha_ingreso_onchange();
}

function sc_form_rh_liquidacion_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_fecha_terminacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_fecha_terminacion();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_fecha_terminacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_liquidacion_event_fecha_terminacion_onchange();
}

function sc_form_rh_liquidacion_fecha_terminacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_tipo_salario_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_tipo_salario();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_tipo_salario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_tipo_salario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_incluye_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_incluye();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_incluye_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_incluye_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_vacaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_vacaciones();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_vacaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_vacaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_prima_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_prima();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_prima_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_prima_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_cesantias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_cesantias();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_cesantias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_cesantias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_intereses_cesantias_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_intereses_cesantias();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_intereses_cesantias_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_intereses_cesantias_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_indemnizacion_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_indemnizacion();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_indemnizacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_indemnizacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_tot_tiempo_laborado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_tot_tiempo_laborado();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_tot_tiempo_laborado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_tot_tiempo_laborado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_prenomina_ante_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_prenomina_ante();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_prenomina_ante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_rh_liquidacion_event_prenomina_ante_onchange();
}

function sc_form_rh_liquidacion_prenomina_ante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_sueldo_promedio_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_sueldo_promedio();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_sueldo_promedio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_sueldo_promedio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_sld_bas_cesa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_sld_bas_cesa();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_sld_bas_cesa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_sld_bas_cesa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_sld_base_vaca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_sld_base_vaca();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_sld_base_vaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_sld_base_vaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_cant_vacas_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_cant_vacas();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_cant_vacas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_cant_vacas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_cant_prima_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_cant_prima();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_cant_prima_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_cant_prima_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_sld_base_prima_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_sld_base_prima();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_sld_base_prima_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_sld_base_prima_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_tipo_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_tipo_contrato();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_tipo_contrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_tipo_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_causa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_causa();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_causa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_causa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_observ_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_observ();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_observ_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_observ_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_estado();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_fecha_proc_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_fecha_proc();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_fecha_proc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_fecha_proc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_causa_ret_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_causa_ret();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_causa_ret_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_causa_ret_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_total_debito_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_total_debito();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_total_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_total_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_total_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_total_credito();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_total_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_total_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dif_prima_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dif_prima();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dif_prima_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dif_prima_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dif_cesa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dif_cesa();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dif_cesa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dif_cesa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dif_intcesa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dif_intcesa();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dif_intcesa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dif_intcesa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dif_vacas_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dif_vacas();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dif_vacas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dif_vacas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_tiempo_contrato_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_tiempo_contrato();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_tiempo_contrato_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_tiempo_contrato_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_salario_dev_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_salario_dev();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_salario_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_salario_dev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_horas_sup_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_horas_sup();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_horas_sup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_horas_sup_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dias_ano_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dias_ano();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dias_ano_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dias_ano_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_dias_vaca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_dias_vaca();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_dias_vaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_dias_vaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_labor_sup_vaca_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_labor_sup_vaca();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_labor_sup_vaca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_labor_sup_vaca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_base_minimo_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_base_minimo();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_base_minimo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_base_minimo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_idprenomina_liq_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_cesa_x_pagar_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_cesa_x_pagar();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_cesa_x_pagar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_cesa_x_pagar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_causa_cesa_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_causa_cesa();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_causa_cesa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_causa_cesa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_int_x_pagar_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_int_x_pagar();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_int_x_pagar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_int_x_pagar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_causa_int_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_causa_int();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_causa_int_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_causa_int_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_novedad_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_novedad();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_novedad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_novedad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_rh_liquidacion_ver_onblur(oThis, iSeqRow) {
  do_ajax_form_rh_liquidacion_validate_ver();
  scCssBlur(oThis);
}

function sc_form_rh_liquidacion_ver_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_rh_liquidacion_ver_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_page(page, status) {
	if ("0" == page) {
		displayChange_page_0(status);
	}
	if ("1" == page) {
		displayChange_page_1(status);
	}
	if ("2" == page) {
		displayChange_page_2(status);
	}
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
	displayChange_block("3", status);
}

function displayChange_page_1(status) {
	displayChange_block("4", status);
}

function displayChange_page_2(status) {
	displayChange_block("5", status);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
	if ("4" == block) {
		displayChange_block_4(status);
	}
	if ("5" == block) {
		displayChange_block_5(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_proc", "", status);
	displayChange_field("empleado", "", status);
	displayChange_field("tipo_contrato", "", status);
	displayChange_field("causa", "", status);
	displayChange_field("tipo_salario", "", status);
	displayChange_field("base_minimo", "", status);
	displayChange_field("fecha_ingreso", "", status);
	displayChange_field("fecha_terminacion", "", status);
	displayChange_field("tiempo_contrato", "", status);
	displayChange_field("tot_tiempo_laborado", "", status);
	displayChange_field("salario_dev", "", status);
	displayChange_field("horas_sup", "", status);
	displayChange_field("dias_ano", "", status);
	displayChange_field("dias_vaca", "", status);
	displayChange_field("labor_sup_vaca", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("incluye", "", status);
	displayChange_field("prenomina_ante", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("total_debito", "", status);
	displayChange_field("total_credito", "", status);
	displayChange_field("ver", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("sueldo_promedio", "", status);
	displayChange_field("sld_bas_cesa", "", status);
	displayChange_field("cesantias", "", status);
	displayChange_field("sld_base_prima", "", status);
	displayChange_field("cant_prima", "", status);
	displayChange_field("prima", "", status);
	displayChange_field("sld_base_vaca", "", status);
	displayChange_field("cant_vacas", "", status);
	displayChange_field("vacaciones", "", status);
	displayChange_field("dif_vacas", "", status);
	displayChange_field("intereses_cesantias", "", status);
	displayChange_field("indemnizacion", "", status);
	displayChange_field("cesa_x_pagar", "", status);
	displayChange_field("int_x_pagar", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("novedad", "", status);
	displayChange_field("usuario", "", status);
	displayChange_field("causa_cesa", "", status);
	displayChange_field("causa_int", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("causa_ret", "", status);
	displayChange_field("observ", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("dif_prima", "", status);
	displayChange_field("dif_cesa", "", status);
	displayChange_field("dif_intcesa", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_proc(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_tipo_contrato(row, status);
	displayChange_field_causa(row, status);
	displayChange_field_tipo_salario(row, status);
	displayChange_field_base_minimo(row, status);
	displayChange_field_fecha_ingreso(row, status);
	displayChange_field_fecha_terminacion(row, status);
	displayChange_field_tiempo_contrato(row, status);
	displayChange_field_tot_tiempo_laborado(row, status);
	displayChange_field_salario_dev(row, status);
	displayChange_field_horas_sup(row, status);
	displayChange_field_dias_ano(row, status);
	displayChange_field_dias_vaca(row, status);
	displayChange_field_labor_sup_vaca(row, status);
	displayChange_field_incluye(row, status);
	displayChange_field_prenomina_ante(row, status);
	displayChange_field_total_debito(row, status);
	displayChange_field_total_credito(row, status);
	displayChange_field_ver(row, status);
	displayChange_field_sueldo_promedio(row, status);
	displayChange_field_sld_bas_cesa(row, status);
	displayChange_field_cesantias(row, status);
	displayChange_field_sld_base_prima(row, status);
	displayChange_field_cant_prima(row, status);
	displayChange_field_prima(row, status);
	displayChange_field_sld_base_vaca(row, status);
	displayChange_field_cant_vacas(row, status);
	displayChange_field_vacaciones(row, status);
	displayChange_field_dif_vacas(row, status);
	displayChange_field_intereses_cesantias(row, status);
	displayChange_field_indemnizacion(row, status);
	displayChange_field_cesa_x_pagar(row, status);
	displayChange_field_int_x_pagar(row, status);
	displayChange_field_novedad(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_causa_cesa(row, status);
	displayChange_field_causa_int(row, status);
	displayChange_field_causa_ret(row, status);
	displayChange_field_observ(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_dif_prima(row, status);
	displayChange_field_dif_cesa(row, status);
	displayChange_field_dif_intcesa(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_proc" == field) {
		displayChange_field_fecha_proc(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("tipo_contrato" == field) {
		displayChange_field_tipo_contrato(row, status);
	}
	if ("causa" == field) {
		displayChange_field_causa(row, status);
	}
	if ("tipo_salario" == field) {
		displayChange_field_tipo_salario(row, status);
	}
	if ("base_minimo" == field) {
		displayChange_field_base_minimo(row, status);
	}
	if ("fecha_ingreso" == field) {
		displayChange_field_fecha_ingreso(row, status);
	}
	if ("fecha_terminacion" == field) {
		displayChange_field_fecha_terminacion(row, status);
	}
	if ("tiempo_contrato" == field) {
		displayChange_field_tiempo_contrato(row, status);
	}
	if ("tot_tiempo_laborado" == field) {
		displayChange_field_tot_tiempo_laborado(row, status);
	}
	if ("salario_dev" == field) {
		displayChange_field_salario_dev(row, status);
	}
	if ("horas_sup" == field) {
		displayChange_field_horas_sup(row, status);
	}
	if ("dias_ano" == field) {
		displayChange_field_dias_ano(row, status);
	}
	if ("dias_vaca" == field) {
		displayChange_field_dias_vaca(row, status);
	}
	if ("labor_sup_vaca" == field) {
		displayChange_field_labor_sup_vaca(row, status);
	}
	if ("incluye" == field) {
		displayChange_field_incluye(row, status);
	}
	if ("prenomina_ante" == field) {
		displayChange_field_prenomina_ante(row, status);
	}
	if ("total_debito" == field) {
		displayChange_field_total_debito(row, status);
	}
	if ("total_credito" == field) {
		displayChange_field_total_credito(row, status);
	}
	if ("ver" == field) {
		displayChange_field_ver(row, status);
	}
	if ("sueldo_promedio" == field) {
		displayChange_field_sueldo_promedio(row, status);
	}
	if ("sld_bas_cesa" == field) {
		displayChange_field_sld_bas_cesa(row, status);
	}
	if ("cesantias" == field) {
		displayChange_field_cesantias(row, status);
	}
	if ("sld_base_prima" == field) {
		displayChange_field_sld_base_prima(row, status);
	}
	if ("cant_prima" == field) {
		displayChange_field_cant_prima(row, status);
	}
	if ("prima" == field) {
		displayChange_field_prima(row, status);
	}
	if ("sld_base_vaca" == field) {
		displayChange_field_sld_base_vaca(row, status);
	}
	if ("cant_vacas" == field) {
		displayChange_field_cant_vacas(row, status);
	}
	if ("vacaciones" == field) {
		displayChange_field_vacaciones(row, status);
	}
	if ("dif_vacas" == field) {
		displayChange_field_dif_vacas(row, status);
	}
	if ("intereses_cesantias" == field) {
		displayChange_field_intereses_cesantias(row, status);
	}
	if ("indemnizacion" == field) {
		displayChange_field_indemnizacion(row, status);
	}
	if ("cesa_x_pagar" == field) {
		displayChange_field_cesa_x_pagar(row, status);
	}
	if ("int_x_pagar" == field) {
		displayChange_field_int_x_pagar(row, status);
	}
	if ("novedad" == field) {
		displayChange_field_novedad(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("causa_cesa" == field) {
		displayChange_field_causa_cesa(row, status);
	}
	if ("causa_int" == field) {
		displayChange_field_causa_int(row, status);
	}
	if ("causa_ret" == field) {
		displayChange_field_causa_ret(row, status);
	}
	if ("observ" == field) {
		displayChange_field_observ(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("dif_prima" == field) {
		displayChange_field_dif_prima(row, status);
	}
	if ("dif_cesa" == field) {
		displayChange_field_dif_cesa(row, status);
	}
	if ("dif_intcesa" == field) {
		displayChange_field_dif_intcesa(row, status);
	}
}

function displayChange_field_fecha_proc(row, status) {
}

function displayChange_field_empleado(row, status) {
}

function displayChange_field_tipo_contrato(row, status) {
}

function displayChange_field_causa(row, status) {
}

function displayChange_field_tipo_salario(row, status) {
}

function displayChange_field_base_minimo(row, status) {
}

function displayChange_field_fecha_ingreso(row, status) {
}

function displayChange_field_fecha_terminacion(row, status) {
}

function displayChange_field_tiempo_contrato(row, status) {
}

function displayChange_field_tot_tiempo_laborado(row, status) {
}

function displayChange_field_salario_dev(row, status) {
}

function displayChange_field_horas_sup(row, status) {
}

function displayChange_field_dias_ano(row, status) {
}

function displayChange_field_dias_vaca(row, status) {
}

function displayChange_field_labor_sup_vaca(row, status) {
}

function displayChange_field_incluye(row, status) {
}

function displayChange_field_prenomina_ante(row, status) {
}

function displayChange_field_total_debito(row, status) {
}

function displayChange_field_total_credito(row, status) {
}

function displayChange_field_ver(row, status) {
}

function displayChange_field_sueldo_promedio(row, status) {
}

function displayChange_field_sld_bas_cesa(row, status) {
}

function displayChange_field_cesantias(row, status) {
}

function displayChange_field_sld_base_prima(row, status) {
}

function displayChange_field_cant_prima(row, status) {
}

function displayChange_field_prima(row, status) {
}

function displayChange_field_sld_base_vaca(row, status) {
}

function displayChange_field_cant_vacas(row, status) {
}

function displayChange_field_vacaciones(row, status) {
}

function displayChange_field_dif_vacas(row, status) {
}

function displayChange_field_intereses_cesantias(row, status) {
}

function displayChange_field_indemnizacion(row, status) {
}

function displayChange_field_cesa_x_pagar(row, status) {
}

function displayChange_field_int_x_pagar(row, status) {
}

function displayChange_field_novedad(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_rh_liquidacion_novedad")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_rh_liquidacion_novedad")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_causa_cesa(row, status) {
}

function displayChange_field_causa_int(row, status) {
}

function displayChange_field_causa_ret(row, status) {
}

function displayChange_field_observ(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_dif_prima(row, status) {
}

function displayChange_field_dif_cesa(row, status) {
}

function displayChange_field_dif_intcesa(row, status) {
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_rh_liquidacion_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_proc" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_proc" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_rh_liquidacion_validate_fecha_proc(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_proc']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_fecha_ingreso" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_ingreso" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_rh_liquidacion_validate_fecha_ingreso(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_ingreso']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
  $("#id_sc_field_fecha_terminacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_terminacion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_rh_liquidacion_validate_fecha_terminacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_terminacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_rh_liquidacion')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});function scJQSelect2Add(seqRow, specificField) {
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

