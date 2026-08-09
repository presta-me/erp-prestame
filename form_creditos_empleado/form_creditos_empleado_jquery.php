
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
      case 'serial':
      case 'fecha':
      case 'subcentro':
      case 'mov_dinamico':
      case 'cuenta':
      case 'empleado':
      case 'concep_nomina':
      case 'banco':
      case 'mod_credito':
      case 'modalidad':
      case 'plazo':
      case 'tipo_cuota':
      case 'num_credito':
      case 'tipo_des':
      case 'tasa_interes':
      case 'tasa_pactada':
      case 'tir':
      case 'proyec':
      case 'vista1':
      case 'vista2':
      case 'tipo_interes':
      case 'monto':
      case 'addi':
      case 'gastos':
      case 'seguro':
      case 'iva':
      case 'retefuente':
      case 'saldo':
      case 'gmf':
      case 'interes':
      case 'ahorro':
      case 'fecha_add':
      case 'adicion':
      case 'id':
      case 'det':
        sc_exib_ocult_pag('form_creditos_empleado_form0');
        break;
      case 'proy':
      case 'proy1':
        sc_exib_ocult_pag('form_creditos_empleado_form1');
        break;
      case 'add':
        sc_exib_ocult_pag('form_creditos_empleado_form2');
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
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["empleado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concep_nomina" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["banco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mod_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["modalidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plazo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["num_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_des" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tasa_interes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tasa_pactada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tir" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proyec" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vista1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vista2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_interes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["monto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["addi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gastos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["gmf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["interes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ahorro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["adicion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["det" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proy" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proy1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["add" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mov_dinamico" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["empleado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concep_nomina" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concep_nomina" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["banco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mod_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mod_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["modalidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modalidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plazo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plazo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["num_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["num_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_des" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_des" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tasa_interes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tasa_interes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tasa_pactada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tasa_pactada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tir" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tir" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proyec" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proyec" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vista1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vista1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vista2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vista2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_interes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_interes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["monto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["addi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["addi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gastos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gastos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["gmf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["gmf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["interes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["interes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ahorro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ahorro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["adicion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["adicion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["det" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proy" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proy" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proy1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proy1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["add" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["add" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concep_nomina" + iSeqRow]["autocomp"]) {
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
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mod_credito" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("modalidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuota" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_des" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_interes" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ibr_val" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("mod_credito" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("modalidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("sprid" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_interes" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_id_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_creditos_empleado_id_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_creditos_empleado_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_banco' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_banco_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_banco_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_banco_onfocus(this, iSeqRow) });
  $('#id_sc_field_plazo' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_plazo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_plazo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_plazo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_interes' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tipo_interes_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_creditos_empleado_tipo_interes_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_creditos_empleado_tipo_interes_onfocus(this, iSeqRow) });
  $('#id_sc_field_ibr' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_ibr_onchange(this, iSeqRow) });
  $('#id_sc_field_ibr_val' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_ibr_val_onchange(this, iSeqRow) });
  $('#id_sc_field_sprid' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_sprid_onchange(this, iSeqRow) });
  $('#id_sc_field_tasa_interes' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tasa_interes_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_creditos_empleado_tasa_interes_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_creditos_empleado_tasa_interes_onfocus(this, iSeqRow) });
  $('#id_sc_field_tasa_pactada' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tasa_pactada_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_creditos_empleado_tasa_pactada_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_creditos_empleado_tasa_pactada_onfocus(this, iSeqRow) });
  $('#id_sc_field_modalidad' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_modalidad_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_creditos_empleado_modalidad_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_creditos_empleado_modalidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_mod_credito' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_mod_credito_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_creditos_empleado_mod_credito_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_creditos_empleado_mod_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_num_credito' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_num_credito_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_creditos_empleado_num_credito_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_creditos_empleado_num_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_monto' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_monto_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_monto_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_monto_onfocus(this, iSeqRow) });
  $('#id_sc_field_gastos' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_gastos_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_gastos_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_gastos_onfocus(this, iSeqRow) });
  $('#id_sc_field_seguro' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_seguro_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_seguro_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_saldo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_saldo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_saldo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_ban' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_cuenta_ban_onchange(this, iSeqRow) });
  $('#id_sc_field_cuenta_contable' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_cuenta_contable_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_tir' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tir_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_creditos_empleado_tir_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_empleado_tir_onfocus(this, iSeqRow) });
  $('#id_sc_field_ahorro' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_ahorro_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_ahorro_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_ahorro_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuota' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tipo_cuota_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_creditos_empleado_tipo_cuota_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_creditos_empleado_tipo_cuota_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_creditos_empleado_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_creditos_empleado_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_creditos_empleado_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_empleado_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_creditos_empleado_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_creditos_empleado_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_gmf' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_gmf_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_creditos_empleado_gmf_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_empleado_gmf_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_creditos_empleado_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_creditos_empleado_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_cuenta_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_cuenta_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_des' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_tipo_des_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_creditos_empleado_tipo_des_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_empleado_tipo_des_onfocus(this, iSeqRow) });
  $('#id_sc_field_concep_nomina' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_concep_nomina_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_creditos_empleado_concep_nomina_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_creditos_empleado_concep_nomina_onfocus(this, iSeqRow) });
  $('#id_sc_field_interes' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_interes_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_creditos_empleado_interes_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_creditos_empleado_interes_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_auto_usuario' + iSeqRow).bind('change', function() { sc_form_creditos_empleado_auto_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_proyec' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_proyec_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_proyec_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_proyec_onfocus(this, iSeqRow) });
  $('#id_sc_field_empleado' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_empleado_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_creditos_empleado_empleado_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_creditos_empleado_empleado_onfocus(this, iSeqRow) });
  $('#id_sc_field_add' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_add_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_creditos_empleado_add_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_empleado_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_addi' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_addi_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_creditos_empleado_addi_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_creditos_empleado_addi_onfocus(this, iSeqRow) });
  $('#id_sc_field_adicion' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_adicion_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_creditos_empleado_adicion_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_creditos_empleado_adicion_onfocus(this, iSeqRow) });
  $('#id_sc_field_det' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_det_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_creditos_empleado_det_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_creditos_empleado_det_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_add' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_fecha_add_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_creditos_empleado_fecha_add_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_creditos_empleado_fecha_add_onfocus(this, iSeqRow) });
  $('#id_sc_field_proy' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_proy_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_creditos_empleado_proy_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_creditos_empleado_proy_onfocus(this, iSeqRow) });
  $('#id_sc_field_proy1' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_proy1_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_creditos_empleado_proy1_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_creditos_empleado_proy1_onfocus(this, iSeqRow) });
  $('#id_sc_field_vista1' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_vista1_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_vista1_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_vista1_onfocus(this, iSeqRow) });
  $('#id_sc_field_vista2' + iSeqRow).bind('blur', function() { sc_form_creditos_empleado_vista2_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_creditos_empleado_vista2_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_creditos_empleado_vista2_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-proyec' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-ibr' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_creditos_empleado_id_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_id();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_banco_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_banco();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_banco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_banco_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_plazo_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_plazo();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_plazo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_plazo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_tipo_interes_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tipo_interes();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tipo_interes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_creditos_empleado_event_tipo_interes_onchange();
}

function sc_form_creditos_empleado_tipo_interes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_ibr_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_ibr_val_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_sprid_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tasa_interes_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tasa_interes();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tasa_interes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tasa_interes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_tasa_pactada_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tasa_pactada();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tasa_pactada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tasa_pactada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_modalidad_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_modalidad();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_modalidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_creditos_empleado_event_modalidad_onchange();
}

function sc_form_creditos_empleado_modalidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_mod_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_mod_credito();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_mod_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_creditos_empleado_event_mod_credito_onchange();
}

function sc_form_creditos_empleado_mod_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_num_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_num_credito();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_num_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_num_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_monto_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_monto();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_monto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_monto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_gastos_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_gastos();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_gastos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_gastos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_seguro_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_seguro();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_seguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_saldo_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_saldo();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_saldo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_cuenta_ban_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_cuenta_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tir_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tir();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tir_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tir_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_ahorro_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_ahorro();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_ahorro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_ahorro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_tipo_cuota_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tipo_cuota();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tipo_cuota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tipo_cuota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_iva();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_gmf_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_gmf();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_gmf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_gmf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_cuenta();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_tipo_des_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_tipo_des();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_tipo_des_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_tipo_des_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_concep_nomina_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_concep_nomina();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_concep_nomina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_concep_nomina_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_interes_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_interes();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_interes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_interes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_serial();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_auto_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_proyec_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_proyec();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_proyec_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_proyec_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_empleado_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_empleado();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_empleado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_empleado_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_add_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_add();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_addi_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_addi();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_addi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_addi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_adicion_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_adicion();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_adicion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_adicion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_det_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_det();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_det_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_det_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_fecha_add_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_fecha_add();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_fecha_add_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_fecha_add_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_proy_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_proy();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_proy_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_proy_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_proy1_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_proy1();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_proy1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_proy1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_vista1_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_vista1();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_vista1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_vista1_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_creditos_empleado_vista2_onblur(oThis, iSeqRow) {
  do_ajax_form_creditos_empleado_validate_vista2();
  scCssBlur(oThis);
}

function sc_form_creditos_empleado_vista2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_creditos_empleado_vista2_onfocus(oThis, iSeqRow) {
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
	displayChange_block("5", status);
}

function displayChange_page_2(status) {
	displayChange_block("6", status);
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
	if ("6" == block) {
		displayChange_block_6(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("serial", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("cuenta", "", status);
	displayChange_field("empleado", "", status);
	displayChange_field("concep_nomina", "", status);
	displayChange_field("banco", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("mod_credito", "", status);
	displayChange_field("modalidad", "", status);
	displayChange_field("plazo", "", status);
	displayChange_field("tipo_cuota", "", status);
	displayChange_field("num_credito", "", status);
	displayChange_field("tipo_des", "", status);
	displayChange_field("tasa_interes", "", status);
	displayChange_field("tasa_pactada", "", status);
	displayChange_field("tir", "", status);
	displayChange_field("proyec", "", status);
	displayChange_field("vista1", "", status);
	displayChange_field("vista2", "", status);
	displayChange_field("tipo_interes", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("monto", "", status);
	displayChange_field("addi", "", status);
	displayChange_field("gastos", "", status);
	displayChange_field("seguro", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("saldo", "", status);
	displayChange_field("gmf", "", status);
	displayChange_field("interes", "", status);
	displayChange_field("ahorro", "", status);
	displayChange_field("fecha_add", "", status);
	displayChange_field("adicion", "", status);
	displayChange_field("id", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("det", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("proy", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("proy1", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("add", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_cuenta(row, status);
	displayChange_field_empleado(row, status);
	displayChange_field_concep_nomina(row, status);
	displayChange_field_banco(row, status);
	displayChange_field_mod_credito(row, status);
	displayChange_field_modalidad(row, status);
	displayChange_field_plazo(row, status);
	displayChange_field_tipo_cuota(row, status);
	displayChange_field_num_credito(row, status);
	displayChange_field_tipo_des(row, status);
	displayChange_field_tasa_interes(row, status);
	displayChange_field_tasa_pactada(row, status);
	displayChange_field_tir(row, status);
	displayChange_field_proyec(row, status);
	displayChange_field_vista1(row, status);
	displayChange_field_vista2(row, status);
	displayChange_field_tipo_interes(row, status);
	displayChange_field_monto(row, status);
	displayChange_field_addi(row, status);
	displayChange_field_gastos(row, status);
	displayChange_field_seguro(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_saldo(row, status);
	displayChange_field_gmf(row, status);
	displayChange_field_interes(row, status);
	displayChange_field_ahorro(row, status);
	displayChange_field_fecha_add(row, status);
	displayChange_field_adicion(row, status);
	displayChange_field_id(row, status);
	displayChange_field_det(row, status);
	displayChange_field_proy(row, status);
	displayChange_field_proy1(row, status);
	displayChange_field_add(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("cuenta" == field) {
		displayChange_field_cuenta(row, status);
	}
	if ("empleado" == field) {
		displayChange_field_empleado(row, status);
	}
	if ("concep_nomina" == field) {
		displayChange_field_concep_nomina(row, status);
	}
	if ("banco" == field) {
		displayChange_field_banco(row, status);
	}
	if ("mod_credito" == field) {
		displayChange_field_mod_credito(row, status);
	}
	if ("modalidad" == field) {
		displayChange_field_modalidad(row, status);
	}
	if ("plazo" == field) {
		displayChange_field_plazo(row, status);
	}
	if ("tipo_cuota" == field) {
		displayChange_field_tipo_cuota(row, status);
	}
	if ("num_credito" == field) {
		displayChange_field_num_credito(row, status);
	}
	if ("tipo_des" == field) {
		displayChange_field_tipo_des(row, status);
	}
	if ("tasa_interes" == field) {
		displayChange_field_tasa_interes(row, status);
	}
	if ("tasa_pactada" == field) {
		displayChange_field_tasa_pactada(row, status);
	}
	if ("tir" == field) {
		displayChange_field_tir(row, status);
	}
	if ("proyec" == field) {
		displayChange_field_proyec(row, status);
	}
	if ("vista1" == field) {
		displayChange_field_vista1(row, status);
	}
	if ("vista2" == field) {
		displayChange_field_vista2(row, status);
	}
	if ("tipo_interes" == field) {
		displayChange_field_tipo_interes(row, status);
	}
	if ("monto" == field) {
		displayChange_field_monto(row, status);
	}
	if ("addi" == field) {
		displayChange_field_addi(row, status);
	}
	if ("gastos" == field) {
		displayChange_field_gastos(row, status);
	}
	if ("seguro" == field) {
		displayChange_field_seguro(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("retefuente" == field) {
		displayChange_field_retefuente(row, status);
	}
	if ("saldo" == field) {
		displayChange_field_saldo(row, status);
	}
	if ("gmf" == field) {
		displayChange_field_gmf(row, status);
	}
	if ("interes" == field) {
		displayChange_field_interes(row, status);
	}
	if ("ahorro" == field) {
		displayChange_field_ahorro(row, status);
	}
	if ("fecha_add" == field) {
		displayChange_field_fecha_add(row, status);
	}
	if ("adicion" == field) {
		displayChange_field_adicion(row, status);
	}
	if ("id" == field) {
		displayChange_field_id(row, status);
	}
	if ("det" == field) {
		displayChange_field_det(row, status);
	}
	if ("proy" == field) {
		displayChange_field_proy(row, status);
	}
	if ("proy1" == field) {
		displayChange_field_proy1(row, status);
	}
	if ("add" == field) {
		displayChange_field_add(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_subcentro(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subcentro__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subcentro" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subcentro");
	}
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_cuenta(row, status) {
}

function displayChange_field_empleado(row, status) {
}

function displayChange_field_concep_nomina(row, status) {
}

function displayChange_field_banco(row, status) {
}

function displayChange_field_mod_credito(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_mod_credito__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_mod_credito" + row).select2("destroy");
		}
		scJQSelect2Add(row, "mod_credito");
	}
}

function displayChange_field_modalidad(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_modalidad__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_modalidad" + row).select2("destroy");
		}
		scJQSelect2Add(row, "modalidad");
	}
}

function displayChange_field_plazo(row, status) {
}

function displayChange_field_tipo_cuota(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuota__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuota" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuota");
	}
}

function displayChange_field_num_credito(row, status) {
}

function displayChange_field_tipo_des(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_des__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_des" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_des");
	}
}

function displayChange_field_tasa_interes(row, status) {
}

function displayChange_field_tasa_pactada(row, status) {
}

function displayChange_field_tir(row, status) {
}

function displayChange_field_proyec(row, status) {
}

function displayChange_field_vista1(row, status) {
}

function displayChange_field_vista2(row, status) {
}

function displayChange_field_tipo_interes(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_interes__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_interes" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_interes");
	}
}

function displayChange_field_monto(row, status) {
}

function displayChange_field_addi(row, status) {
}

function displayChange_field_gastos(row, status) {
}

function displayChange_field_seguro(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_saldo(row, status) {
}

function displayChange_field_gmf(row, status) {
}

function displayChange_field_interes(row, status) {
}

function displayChange_field_ahorro(row, status) {
}

function displayChange_field_fecha_add(row, status) {
}

function displayChange_field_adicion(row, status) {
}

function displayChange_field_id(row, status) {
}

function displayChange_field_det(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_creditos_banco_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_creditos_banco_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_proy(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_grid_creditos_banco_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_grid_creditos_banco_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_proy1(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_grid_creditos_banco_detalle2")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_grid_creditos_banco_detalle2")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_add(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_creditos_adicionales")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_creditos_adicionales")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_mod_credito("all", "on");
	displayChange_field_modalidad("all", "on");
	displayChange_field_tipo_cuota("all", "on");
	displayChange_field_tipo_des("all", "on");
	displayChange_field_tipo_interes("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_creditos_empleado_form" + pageNo).hide();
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
      setTimeout(function() { do_ajax_form_creditos_empleado_validate_fecha(iSeqRow); }, 200);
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
  $("#id_sc_field_fecha_add" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_add" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_creditos_empleado_validate_fecha_add(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_add']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_creditos_empleado')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "subcentro" == specificField) {
    scJQSelect2Add_subcentro(seqRow);
  }
  if (null == specificField || "mod_credito" == specificField) {
    scJQSelect2Add_mod_credito(seqRow);
  }
  if (null == specificField || "modalidad" == specificField) {
    scJQSelect2Add_modalidad(seqRow);
  }
  if (null == specificField || "tipo_cuota" == specificField) {
    scJQSelect2Add_tipo_cuota(seqRow);
  }
  if (null == specificField || "tipo_des" == specificField) {
    scJQSelect2Add_tipo_des(seqRow);
  }
  if (null == specificField || "tipo_interes" == specificField) {
    scJQSelect2Add_tipo_interes(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_subcentro(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subcentro_obj" : "#id_sc_field_subcentro" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subcentro_obj',
      dropdownCssClass: 'css_subcentro_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_mod_credito(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_mod_credito_obj" : "#id_sc_field_mod_credito" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_mod_credito_obj',
      dropdownCssClass: 'css_mod_credito_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_modalidad(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_modalidad_obj" : "#id_sc_field_modalidad" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_modalidad_obj',
      dropdownCssClass: 'css_modalidad_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_tipo_cuota(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuota_obj" : "#id_sc_field_tipo_cuota" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_cuota_obj',
      dropdownCssClass: 'css_tipo_cuota_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_tipo_des(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_des_obj" : "#id_sc_field_tipo_des" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_tipo_des_obj',
      dropdownCssClass: 'css_tipo_des_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_tipo_interes(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_interes_obj" : "#id_sc_field_tipo_interes" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_interes_obj',
      dropdownCssClass: 'css_tipo_interes_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_subcentro) { displayChange_field_subcentro(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_mod_credito) { displayChange_field_mod_credito(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_modalidad) { displayChange_field_modalidad(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuota) { displayChange_field_tipo_cuota(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_des) { displayChange_field_tipo_des(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_interes) { displayChange_field_tipo_interes(iLine, "on"); } }, 150);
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

