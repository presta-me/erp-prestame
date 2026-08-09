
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
      case 'fecha_ingreso':
      case 'tipo':
      case 'act_inac':
      case 'tipo_identi':
      case 'identificacion_extranjeros':
      case 'identificacion':
      case 'digito_verifica':
      case 'primer_nom':
      case 'segundo_nom':
      case 'primer_apell':
      case 'segundo_apell':
      case 'razon_social':
      case 'nombre_comer':
      case 'pais':
      case 'departamento':
      case 'municipio':
      case 'corregimiento_vereda':
      case 'direccion':
      case 'barrio':
      case 'zona_postal':
      case 'celular':
      case 'telefono':
      case 'mail':
      case 'sexo':
      case 'fecha_nacimiento':
      case 'estado_civil':
      case 'tipo_asesor':
      case 'profesion_id':
      case 'asesor':
      case 'asesor_int':
      case 'zona':
        sc_exib_ocult_pag('form_clientes_form0');
        break;
      case 'tipocuenta':
      case 'impuestos':
      case 'actividad_eco':
      case 'regimen':
      case 'dscto_pago':
      case 'new_dsctopp':
      case 'cupo':
      case 'plazo':
      case 'id_mandante':
      case 'lista_precios':
      case 'exento_iva':
      case 'sinanimodelucro':
      case 'aplica_aiu':
      case 'enviar_saldos':
      case 'enviar_factura':
      case 'admon_aiu':
      case 'imprev_aiu':
      case 'utilidad_aiu':
      case 'iva_aiu':
      case 'reteiva_aiu':
      case 'compra_aiu':
      case 'cod_fidelizar':
      case 'usuario':
      case 'tributos':
      case 'obligaciones':
      case 'cuentas_banc':
        sc_exib_ocult_pag('form_clientes_form1');
        break;
      case 'sucur':
        sc_exib_ocult_pag('form_clientes_form2');
        break;
      case 'documento':
        sc_exib_ocult_pag('form_clientes_form3');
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
  scEventControl_data["fecha_ingreso" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["act_inac" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_identi" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion_extranjeros" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["digito_verifica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_nom" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["primer_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["segundo_apell" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["razon_social" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre_comer" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pais" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["departamento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["municipio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["corregimiento_vereda" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["direccion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["barrio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["zona_postal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["celular" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["telefono" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mail" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sexo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_nacimiento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado_civil" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_asesor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["profesion_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["asesor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["asesor_int" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["zona" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipocuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuestos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["actividad_eco" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["regimen" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["new_dsctopp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["plazo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id_mandante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_precios" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exento_iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sinanimodelucro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aplica_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enviar_saldos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["enviar_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["admon_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imprev_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["utilidad_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["compra_aiu" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_fidelizar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tributos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["obligaciones" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuentas_banc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sucur" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_ingreso" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["act_inac" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_identi" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificacion_extranjeros" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificacion_extranjeros" + iSeqRow]["change"]) {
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
  if (scEventControl_data["primer_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_nom" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["primer_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["segundo_apell" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["razon_social" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre_comer" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre_comer" + iSeqRow]["change"]) {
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
  if (scEventControl_data["corregimiento_vereda" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["corregimiento_vereda" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["direccion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["barrio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["barrio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["zona_postal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["zona_postal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["celular" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["telefono" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["mail" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sexo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sexo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_nacimiento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado_civil" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado_civil" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_asesor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_asesor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["profesion_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["profesion_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["asesor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["asesor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["asesor_int" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["asesor_int" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["zona" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["zona" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipocuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["actividad_eco" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["actividad_eco" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["regimen" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["new_dsctopp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["new_dsctopp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["plazo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["plazo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id_mandante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_mandante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_precios" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_precios" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exento_iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exento_iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sinanimodelucro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sinanimodelucro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aplica_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aplica_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enviar_saldos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enviar_saldos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["enviar_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["enviar_factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["admon_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["admon_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imprev_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imprev_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["utilidad_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["utilidad_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["compra_aiu" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["compra_aiu" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_fidelizar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_fidelizar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tributos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tributos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["obligaciones" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["obligaciones" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuentas_banc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuentas_banc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sucur" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sucur" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["actividad_eco" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["pais" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["id_mandante" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["barrio" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_identi" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("departamento" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("corregimiento_vereda" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("sexo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("estado_civil" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_asesor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("profesion_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("asesor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("asesor_int" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("zona" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipocuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("regimen" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("new_dsctopp" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("lista_precios" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_aiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("reteiva_aiu" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("identificacion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("municipio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_asesor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("tipo_identi" + iSeq == fieldName) {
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
  $('#id_sc_field_id_cliente' + iSeqRow).bind('change', function() { sc_form_clientes_id_cliente_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('blur', function() { sc_form_clientes_tipo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_tipo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_identi' + iSeqRow).bind('blur', function() { sc_form_clientes_tipo_identi_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_tipo_identi_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_tipo_identi_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion' + iSeqRow).bind('blur', function() { sc_form_clientes_identificacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_clientes_identificacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_clientes_identificacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_nom' + iSeqRow).bind('blur', function() { sc_form_clientes_primer_nom_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_primer_nom_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_primer_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_nom' + iSeqRow).bind('blur', function() { sc_form_clientes_segundo_nom_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_segundo_nom_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_segundo_nom_onfocus(this, iSeqRow) });
  $('#id_sc_field_primer_apell' + iSeqRow).bind('blur', function() { sc_form_clientes_primer_apell_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_primer_apell_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_primer_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_segundo_apell' + iSeqRow).bind('blur', function() { sc_form_clientes_segundo_apell_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_segundo_apell_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_segundo_apell_onfocus(this, iSeqRow) });
  $('#id_sc_field_razon_social' + iSeqRow).bind('blur', function() { sc_form_clientes_razon_social_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_razon_social_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_razon_social_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre_comer' + iSeqRow).bind('blur', function() { sc_form_clientes_nombre_comer_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_nombre_comer_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_nombre_comer_onfocus(this, iSeqRow) });
  $('#id_sc_field_direccion' + iSeqRow).bind('blur', function() { sc_form_clientes_direccion_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_clientes_direccion_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_clientes_direccion_onfocus(this, iSeqRow) });
  $('#id_sc_field_departamento' + iSeqRow).bind('blur', function() { sc_form_clientes_departamento_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_departamento_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_departamento_onfocus(this, iSeqRow) });
  $('#id_sc_field_municipio' + iSeqRow).bind('blur', function() { sc_form_clientes_municipio_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_clientes_municipio_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_clientes_municipio_onfocus(this, iSeqRow) });
  $('#id_sc_field_telefono' + iSeqRow).bind('blur', function() { sc_form_clientes_telefono_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_clientes_telefono_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_clientes_telefono_onfocus(this, iSeqRow) });
  $('#id_sc_field_mail' + iSeqRow).bind('blur', function() { sc_form_clientes_mail_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_mail_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_mail_onfocus(this, iSeqRow) });
  $('#id_sc_field_actividad_eco' + iSeqRow).bind('blur', function() { sc_form_clientes_actividad_eco_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_actividad_eco_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_actividad_eco_onfocus(this, iSeqRow) });
  $('#id_sc_field_act_inac' + iSeqRow).bind('blur', function() { sc_form_clientes_act_inac_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_clientes_act_inac_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_clientes_act_inac_onfocus(this, iSeqRow) });
  $('#id_sc_field_regimen' + iSeqRow).bind('blur', function() { sc_form_clientes_regimen_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_clientes_regimen_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_clientes_regimen_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos' + iSeqRow).bind('blur', function() { sc_form_clientes_impuestos_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_clientes_impuestos_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_clientes_impuestos_onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_pago' + iSeqRow).bind('blur', function() { sc_form_clientes_dscto_pago_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_dscto_pago_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_dscto_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_cupo' + iSeqRow).bind('blur', function() { sc_form_clientes_cupo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_cupo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_cupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_plazo' + iSeqRow).bind('blur', function() { sc_form_clientes_plazo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_clientes_plazo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_clientes_plazo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_fidelizar' + iSeqRow).bind('blur', function() { sc_form_clientes_cod_fidelizar_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_cod_fidelizar_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_cod_fidelizar_onfocus(this, iSeqRow) });
  $('#id_sc_field_digito_verifica' + iSeqRow).bind('blur', function() { sc_form_clientes_digito_verifica_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_clientes_digito_verifica_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_clientes_digito_verifica_onfocus(this, iSeqRow) });
  $('#id_sc_field_asesor' + iSeqRow).bind('blur', function() { sc_form_clientes_asesor_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_clientes_asesor_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_clientes_asesor_onfocus(this, iSeqRow) });
  $('#id_sc_field_celular' + iSeqRow).bind('blur', function() { sc_form_clientes_celular_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_clientes_celular_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_clientes_celular_onfocus(this, iSeqRow) });
  $('#id_sc_field_referido_por' + iSeqRow).bind('change', function() { sc_form_clientes_referido_por_onchange(this, iSeqRow) });
  $('#id_sc_field_celular_referido' + iSeqRow).bind('change', function() { sc_form_clientes_celular_referido_onchange(this, iSeqRow) });
  $('#id_sc_field_exp_licencia' + iSeqRow).bind('change', function() { sc_form_clientes_exp_licencia_onchange(this, iSeqRow) });
  $('#id_sc_field_vence_licencia' + iSeqRow).bind('change', function() { sc_form_clientes_vence_licencia_onchange(this, iSeqRow) });
  $('#id_sc_field_tarjeta_control' + iSeqRow).bind('change', function() { sc_form_clientes_tarjeta_control_onchange(this, iSeqRow) });
  $('#id_sc_field_tipocuenta' + iSeqRow).bind('blur', function() { sc_form_clientes_tipocuenta_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_tipocuenta_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_tipocuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_conductor' + iSeqRow).bind('change', function() { sc_form_clientes_conductor_onchange(this, iSeqRow) });
  $('#id_sc_field_sinanimodelucro' + iSeqRow).bind('blur', function() { sc_form_clientes_sinanimodelucro_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_clientes_sinanimodelucro_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_clientes_sinanimodelucro_onfocus(this, iSeqRow) });
  $('#id_sc_field_exento_iva' + iSeqRow).bind('blur', function() { sc_form_clientes_exento_iva_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_exento_iva_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_exento_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_zona' + iSeqRow).bind('blur', function() { sc_form_clientes_zona_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_zona_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_zona_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_ingreso' + iSeqRow).bind('blur', function() { sc_form_clientes_fecha_ingreso_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_fecha_ingreso_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_fecha_ingreso_onfocus(this, iSeqRow) });
  $('#id_sc_field_sexo' + iSeqRow).bind('blur', function() { sc_form_clientes_sexo_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_sexo_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_sexo_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_nacimiento' + iSeqRow).bind('blur', function() { sc_form_clientes_fecha_nacimiento_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_clientes_fecha_nacimiento_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_clientes_fecha_nacimiento_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado_civil' + iSeqRow).bind('blur', function() { sc_form_clientes_estado_civil_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_estado_civil_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_estado_civil_onfocus(this, iSeqRow) });
  $('#id_sc_field_aplica_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_aplica_aiu_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_aplica_aiu_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_aplica_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_admon_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_admon_aiu_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_clientes_admon_aiu_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_clientes_admon_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_imprev_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_imprev_aiu_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_imprev_aiu_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_imprev_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_utilidad_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_utilidad_aiu_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_utilidad_aiu_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_utilidad_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_iva_aiu_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_clientes_iva_aiu_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_clientes_iva_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_reteiva_aiu_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_reteiva_aiu_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_reteiva_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_compra_aiu' + iSeqRow).bind('blur', function() { sc_form_clientes_compra_aiu_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_compra_aiu_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_compra_aiu_onfocus(this, iSeqRow) });
  $('#id_sc_field_tributos' + iSeqRow).bind('blur', function() { sc_form_clientes_tributos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_clientes_tributos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_clientes_tributos_onfocus(this, iSeqRow) });
  $('#id_sc_field_zona_postal' + iSeqRow).bind('blur', function() { sc_form_clientes_zona_postal_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_zona_postal_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_zona_postal_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_clientes_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_clientes_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_clientes_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_pais' + iSeqRow).bind('blur', function() { sc_form_clientes_pais_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_clientes_pais_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_clientes_pais_onfocus(this, iSeqRow) });
  $('#id_sc_field_id_mandante' + iSeqRow).bind('blur', function() { sc_form_clientes_id_mandante_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_id_mandante_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_id_mandante_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_sanguineo_gs' + iSeqRow).bind('change', function() { sc_form_clientes_grupo_sanguineo_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_usuario_gs' + iSeqRow).bind('change', function() { sc_form_clientes_tipo_usuario_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_nivel_estudio_gs' + iSeqRow).bind('change', function() { sc_form_clientes_nivel_estudio_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_ocupacion_gs' + iSeqRow).bind('change', function() { sc_form_clientes_ocupacion_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_eps_gs' + iSeqRow).bind('change', function() { sc_form_clientes_eps_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_fondo_pensiones_gs' + iSeqRow).bind('change', function() { sc_form_clientes_fondo_pensiones_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_arl_gs' + iSeqRow).bind('change', function() { sc_form_clientes_arl_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_pais_nacimiento_gs' + iSeqRow).bind('change', function() { sc_form_clientes_pais_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_dep_nacimiento_gs' + iSeqRow).bind('change', function() { sc_form_clientes_dep_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_mun_nacimiento_gs' + iSeqRow).bind('change', function() { sc_form_clientes_mun_nacimiento_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_contactoemergencia_gs' + iSeqRow).bind('change', function() { sc_form_clientes_contactoemergencia_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_tel_contacto_gs' + iSeqRow).bind('change', function() { sc_form_clientes_tel_contacto_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_foto_gs' + iSeqRow).bind('change', function() { sc_form_clientes_foto_gs_onchange(this, iSeqRow) });
  $('#id_sc_field_lista_precios' + iSeqRow).bind('blur', function() { sc_form_clientes_lista_precios_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_lista_precios_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_lista_precios_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_asesor' + iSeqRow).bind('blur', function() { sc_form_clientes_tipo_asesor_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_tipo_asesor_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_tipo_asesor_onfocus(this, iSeqRow) });
  $('#id_sc_field_asesor_int' + iSeqRow).bind('blur', function() { sc_form_clientes_asesor_int_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_clientes_asesor_int_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_clientes_asesor_int_onfocus(this, iSeqRow) });
  $('#id_sc_field_new_dsctopp' + iSeqRow).bind('blur', function() { sc_form_clientes_new_dsctopp_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_clientes_new_dsctopp_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_clientes_new_dsctopp_onfocus(this, iSeqRow) });
  $('#id_sc_field_fl_centro_costo' + iSeqRow).bind('change', function() { sc_form_clientes_fl_centro_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_apl_puntos' + iSeqRow).bind('change', function() { sc_form_clientes_apl_puntos_onchange(this, iSeqRow) });
  $('#id_sc_field_pass' + iSeqRow).bind('change', function() { sc_form_clientes_pass_onchange(this, iSeqRow) });
  $('#id_sc_field_enviar_saldos' + iSeqRow).bind('blur', function() { sc_form_clientes_enviar_saldos_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_clientes_enviar_saldos_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_clientes_enviar_saldos_onfocus(this, iSeqRow) });
  $('#id_sc_field_profesion_id' + iSeqRow).bind('blur', function() { sc_form_clientes_profesion_id_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_profesion_id_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_profesion_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_corregimiento_vereda' + iSeqRow).bind('blur', function() { sc_form_clientes_corregimiento_vereda_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_clientes_corregimiento_vereda_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_clientes_corregimiento_vereda_onfocus(this, iSeqRow) });
  $('#id_sc_field_barrio' + iSeqRow).bind('blur', function() { sc_form_clientes_barrio_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_clientes_barrio_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_clientes_barrio_onfocus(this, iSeqRow) });
  $('#id_sc_field_enviar_factura' + iSeqRow).bind('blur', function() { sc_form_clientes_enviar_factura_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_clientes_enviar_factura_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_clientes_enviar_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuentas_banc' + iSeqRow).bind('blur', function() { sc_form_clientes_cuentas_banc_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_clientes_cuentas_banc_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_clientes_cuentas_banc_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_clientes_documento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_clientes_documento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_clientes_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificacion_extranjeros' + iSeqRow).bind('blur', function() { sc_form_clientes_identificacion_extranjeros_onblur(this, iSeqRow) })
                                                        .bind('change', function() { sc_form_clientes_identificacion_extranjeros_onchange(this, iSeqRow) })
                                                        .bind('focus', function() { sc_form_clientes_identificacion_extranjeros_onfocus(this, iSeqRow) });
  $('#id_sc_field_sucur' + iSeqRow).bind('blur', function() { sc_form_clientes_sucur_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_clientes_sucur_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_clientes_sucur_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-act_inac' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-impuestos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-exento_iva' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-sinanimodelucro' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-aplica_aiu' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-enviar_saldos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-enviar_factura' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-compra_aiu' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tributos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_clientes_id_cliente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_tipo();
  scCssBlur(oThis);
}

function sc_form_clientes_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_tipo_identi_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_tipo_identi();
  scCssBlur(oThis);
}

function sc_form_clientes_tipo_identi_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_clientes_event_tipo_identi_onchange();
}

function sc_form_clientes_tipo_identi_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_identificacion_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_identificacion();
  scCssBlur(oThis);
}

function sc_form_clientes_identificacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_clientes_event_identificacion_onchange();
}

function sc_form_clientes_identificacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_primer_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_primer_nom();
  scCssBlur(oThis);
}

function sc_form_clientes_primer_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_primer_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_segundo_nom_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_segundo_nom();
  scCssBlur(oThis);
}

function sc_form_clientes_segundo_nom_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_segundo_nom_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_primer_apell_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_primer_apell();
  scCssBlur(oThis);
}

function sc_form_clientes_primer_apell_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_primer_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_segundo_apell_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_segundo_apell();
  scCssBlur(oThis);
}

function sc_form_clientes_segundo_apell_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_segundo_apell_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_razon_social_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_razon_social();
  scCssBlur(oThis);
}

function sc_form_clientes_razon_social_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_razon_social_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_nombre_comer_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_nombre_comer();
  scCssBlur(oThis);
}

function sc_form_clientes_nombre_comer_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_nombre_comer_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_direccion_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_direccion();
  scCssBlur(oThis);
}

function sc_form_clientes_direccion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_direccion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_departamento_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_departamento();
  scCssBlur(oThis);
}

function sc_form_clientes_departamento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_clientes_refresh_departamento();
}

function sc_form_clientes_departamento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_municipio_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_municipio();
  scCssBlur(oThis);
}

function sc_form_clientes_municipio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_clientes_event_municipio_onchange();
}

function sc_form_clientes_municipio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_telefono_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_telefono();
  scCssBlur(oThis);
}

function sc_form_clientes_telefono_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_telefono_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_mail_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_mail();
  scCssBlur(oThis);
}

function sc_form_clientes_mail_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_mail_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_actividad_eco_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_actividad_eco();
  scCssBlur(oThis);
}

function sc_form_clientes_actividad_eco_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_actividad_eco_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_clientes_act_inac_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_act_inac();
  scCssBlur(oThis);
}

function sc_form_clientes_act_inac_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_act_inac_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_regimen_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_regimen();
  scCssBlur(oThis);
}

function sc_form_clientes_regimen_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_regimen_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_impuestos_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_impuestos();
  scCssBlur(oThis);
}

function sc_form_clientes_impuestos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_impuestos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_dscto_pago_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_dscto_pago();
  scCssBlur(oThis);
}

function sc_form_clientes_dscto_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_dscto_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_cupo_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_cupo();
  scCssBlur(oThis);
}

function sc_form_clientes_cupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_cupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_plazo_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_plazo();
  scCssBlur(oThis);
}

function sc_form_clientes_plazo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_plazo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_cod_fidelizar_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_cod_fidelizar();
  scCssBlur(oThis);
}

function sc_form_clientes_cod_fidelizar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_cod_fidelizar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_digito_verifica_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_digito_verifica();
  scCssBlur(oThis);
}

function sc_form_clientes_digito_verifica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_digito_verifica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_asesor_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_asesor();
  scCssBlur(oThis);
}

function sc_form_clientes_asesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_asesor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_celular_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_celular();
  scCssBlur(oThis);
}

function sc_form_clientes_celular_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_celular_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_referido_por_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_celular_referido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_exp_licencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_vence_licencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tarjeta_control_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tipocuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_tipocuenta();
  scCssBlur(oThis);
}

function sc_form_clientes_tipocuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tipocuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_conductor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_sinanimodelucro_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_sinanimodelucro();
  scCssBlur(oThis);
}

function sc_form_clientes_sinanimodelucro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_sinanimodelucro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_exento_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_exento_iva();
  scCssBlur(oThis);
}

function sc_form_clientes_exento_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_exento_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_zona_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_zona();
  scCssBlur(oThis);
}

function sc_form_clientes_zona_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_zona_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_fecha_ingreso_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_fecha_ingreso();
  scCssBlur(oThis);
}

function sc_form_clientes_fecha_ingreso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_fecha_ingreso_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_sexo_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_sexo();
  scCssBlur(oThis);
}

function sc_form_clientes_sexo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_sexo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_fecha_nacimiento_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_fecha_nacimiento();
  scCssBlur(oThis);
}

function sc_form_clientes_fecha_nacimiento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_fecha_nacimiento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_estado_civil_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_estado_civil();
  scCssBlur(oThis);
}

function sc_form_clientes_estado_civil_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_estado_civil_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_aplica_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_aplica_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_aplica_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_aplica_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_admon_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_admon_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_admon_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_admon_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_imprev_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_imprev_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_imprev_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_imprev_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_utilidad_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_utilidad_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_utilidad_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_utilidad_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_iva_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_iva_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_iva_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_iva_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_reteiva_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_reteiva_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_reteiva_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_reteiva_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_compra_aiu_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_compra_aiu();
  scCssBlur(oThis);
}

function sc_form_clientes_compra_aiu_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_compra_aiu_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_obligaciones_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_obligaciones();
  scCssBlur(oThis);
}

function sc_form_clientes_obligaciones_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_obligaciones_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_tributos_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_tributos();
  scCssBlur(oThis);
}

function sc_form_clientes_tributos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tributos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_zona_postal_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_zona_postal();
  scCssBlur(oThis);
}

function sc_form_clientes_zona_postal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_zona_postal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_clientes_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_pais_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_pais();
  scCssBlur(oThis);
}

function sc_form_clientes_pais_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_pais_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_clientes_id_mandante_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_id_mandante();
  scCssBlur(oThis);
}

function sc_form_clientes_id_mandante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_id_mandante_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_clientes_grupo_sanguineo_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tipo_usuario_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_nivel_estudio_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_ocupacion_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_eps_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_fondo_pensiones_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_arl_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_pais_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_dep_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_mun_nacimiento_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_contactoemergencia_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_tel_contacto_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_foto_gs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_lista_precios_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_lista_precios();
  scCssBlur(oThis);
}

function sc_form_clientes_lista_precios_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_lista_precios_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_tipo_asesor_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_tipo_asesor();
  scCssBlur(oThis);
}

function sc_form_clientes_tipo_asesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_clientes_event_tipo_asesor_onchange();
}

function sc_form_clientes_tipo_asesor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_asesor_int_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_asesor_int();
  scCssBlur(oThis);
}

function sc_form_clientes_asesor_int_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_asesor_int_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_new_dsctopp_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_new_dsctopp();
  scCssBlur(oThis);
}

function sc_form_clientes_new_dsctopp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_new_dsctopp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_fl_centro_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_apl_puntos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_pass_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_enviar_saldos_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_enviar_saldos();
  scCssBlur(oThis);
}

function sc_form_clientes_enviar_saldos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_enviar_saldos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_profesion_id_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_profesion_id();
  scCssBlur(oThis);
}

function sc_form_clientes_profesion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_profesion_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_corregimiento_vereda_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_corregimiento_vereda();
  scCssBlur(oThis);
}

function sc_form_clientes_corregimiento_vereda_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_corregimiento_vereda_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_barrio_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_barrio();
  scCssBlur(oThis);
}

function sc_form_clientes_barrio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_barrio_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_clientes_enviar_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_enviar_factura();
  scCssBlur(oThis);
}

function sc_form_clientes_enviar_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_enviar_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_cuentas_banc_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_cuentas_banc();
  scCssBlur(oThis);
}

function sc_form_clientes_cuentas_banc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_cuentas_banc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_documento_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_clientes_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_documento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_clientes_identificacion_extranjeros_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_identificacion_extranjeros();
  scCssBlur(oThis);
}

function sc_form_clientes_identificacion_extranjeros_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_identificacion_extranjeros_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_clientes_sucur_onblur(oThis, iSeqRow) {
  do_ajax_form_clientes_validate_sucur();
  scCssBlur(oThis);
}

function sc_form_clientes_sucur_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_clientes_sucur_onfocus(oThis, iSeqRow) {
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
	if ("3" == page) {
		displayChange_page_3(status);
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
	displayChange_block("6", status);
	displayChange_block("7", status);
	displayChange_block("8", status);
}

function displayChange_page_2(status) {
	displayChange_block("9", status);
}

function displayChange_page_3(status) {
	displayChange_block("10", status);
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
	if ("7" == block) {
		displayChange_block_7(status);
	}
	if ("8" == block) {
		displayChange_block_8(status);
	}
	if ("9" == block) {
		displayChange_block_9(status);
	}
	if ("10" == block) {
		displayChange_block_10(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("fecha_ingreso", "", status);
	displayChange_field("tipo", "", status);
	displayChange_field("act_inac", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("tipo_identi", "", status);
	displayChange_field("identificacion_extranjeros", "", status);
	displayChange_field("identificacion", "", status);
	displayChange_field("digito_verifica", "", status);
	displayChange_field("primer_nom", "", status);
	displayChange_field("segundo_nom", "", status);
	displayChange_field("primer_apell", "", status);
	displayChange_field("segundo_apell", "", status);
	displayChange_field("razon_social", "", status);
	displayChange_field("nombre_comer", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("pais", "", status);
	displayChange_field("departamento", "", status);
	displayChange_field("municipio", "", status);
	displayChange_field("corregimiento_vereda", "", status);
	displayChange_field("direccion", "", status);
	displayChange_field("barrio", "", status);
	displayChange_field("zona_postal", "", status);
	displayChange_field("celular", "", status);
	displayChange_field("telefono", "", status);
	displayChange_field("mail", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("sexo", "", status);
	displayChange_field("fecha_nacimiento", "", status);
	displayChange_field("estado_civil", "", status);
	displayChange_field("tipo_asesor", "", status);
	displayChange_field("profesion_id", "", status);
	displayChange_field("asesor", "", status);
	displayChange_field("asesor_int", "", status);
	displayChange_field("zona", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("tipocuenta", "", status);
	displayChange_field("impuestos", "", status);
	displayChange_field("actividad_eco", "", status);
	displayChange_field("regimen", "", status);
	displayChange_field("dscto_pago", "", status);
	displayChange_field("new_dsctopp", "", status);
	displayChange_field("cupo", "", status);
	displayChange_field("plazo", "", status);
	displayChange_field("id_mandante", "", status);
	displayChange_field("lista_precios", "", status);
	displayChange_field("exento_iva", "", status);
	displayChange_field("sinanimodelucro", "", status);
	displayChange_field("aplica_aiu", "", status);
	displayChange_field("enviar_saldos", "", status);
	displayChange_field("enviar_factura", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("admon_aiu", "", status);
	displayChange_field("imprev_aiu", "", status);
	displayChange_field("utilidad_aiu", "", status);
	displayChange_field("iva_aiu", "", status);
	displayChange_field("reteiva_aiu", "", status);
	displayChange_field("compra_aiu", "", status);
	displayChange_field("cod_fidelizar", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("tributos", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("obligaciones", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("cuentas_banc", "", status);
}

function displayChange_block_9(status) {
	displayChange_field("sucur", "", status);
}

function displayChange_block_10(status) {
	displayChange_field("documento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha_ingreso(row, status);
	displayChange_field_tipo(row, status);
	displayChange_field_act_inac(row, status);
	displayChange_field_tipo_identi(row, status);
	displayChange_field_identificacion_extranjeros(row, status);
	displayChange_field_identificacion(row, status);
	displayChange_field_digito_verifica(row, status);
	displayChange_field_primer_nom(row, status);
	displayChange_field_segundo_nom(row, status);
	displayChange_field_primer_apell(row, status);
	displayChange_field_segundo_apell(row, status);
	displayChange_field_razon_social(row, status);
	displayChange_field_nombre_comer(row, status);
	displayChange_field_pais(row, status);
	displayChange_field_departamento(row, status);
	displayChange_field_municipio(row, status);
	displayChange_field_corregimiento_vereda(row, status);
	displayChange_field_direccion(row, status);
	displayChange_field_barrio(row, status);
	displayChange_field_zona_postal(row, status);
	displayChange_field_celular(row, status);
	displayChange_field_telefono(row, status);
	displayChange_field_mail(row, status);
	displayChange_field_sexo(row, status);
	displayChange_field_fecha_nacimiento(row, status);
	displayChange_field_estado_civil(row, status);
	displayChange_field_tipo_asesor(row, status);
	displayChange_field_profesion_id(row, status);
	displayChange_field_asesor(row, status);
	displayChange_field_asesor_int(row, status);
	displayChange_field_zona(row, status);
	displayChange_field_tipocuenta(row, status);
	displayChange_field_impuestos(row, status);
	displayChange_field_actividad_eco(row, status);
	displayChange_field_regimen(row, status);
	displayChange_field_dscto_pago(row, status);
	displayChange_field_new_dsctopp(row, status);
	displayChange_field_cupo(row, status);
	displayChange_field_plazo(row, status);
	displayChange_field_id_mandante(row, status);
	displayChange_field_lista_precios(row, status);
	displayChange_field_exento_iva(row, status);
	displayChange_field_sinanimodelucro(row, status);
	displayChange_field_aplica_aiu(row, status);
	displayChange_field_enviar_saldos(row, status);
	displayChange_field_enviar_factura(row, status);
	displayChange_field_admon_aiu(row, status);
	displayChange_field_imprev_aiu(row, status);
	displayChange_field_utilidad_aiu(row, status);
	displayChange_field_iva_aiu(row, status);
	displayChange_field_reteiva_aiu(row, status);
	displayChange_field_compra_aiu(row, status);
	displayChange_field_cod_fidelizar(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_tributos(row, status);
	displayChange_field_obligaciones(row, status);
	displayChange_field_cuentas_banc(row, status);
	displayChange_field_sucur(row, status);
	displayChange_field_documento(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha_ingreso" == field) {
		displayChange_field_fecha_ingreso(row, status);
	}
	if ("tipo" == field) {
		displayChange_field_tipo(row, status);
	}
	if ("act_inac" == field) {
		displayChange_field_act_inac(row, status);
	}
	if ("tipo_identi" == field) {
		displayChange_field_tipo_identi(row, status);
	}
	if ("identificacion_extranjeros" == field) {
		displayChange_field_identificacion_extranjeros(row, status);
	}
	if ("identificacion" == field) {
		displayChange_field_identificacion(row, status);
	}
	if ("digito_verifica" == field) {
		displayChange_field_digito_verifica(row, status);
	}
	if ("primer_nom" == field) {
		displayChange_field_primer_nom(row, status);
	}
	if ("segundo_nom" == field) {
		displayChange_field_segundo_nom(row, status);
	}
	if ("primer_apell" == field) {
		displayChange_field_primer_apell(row, status);
	}
	if ("segundo_apell" == field) {
		displayChange_field_segundo_apell(row, status);
	}
	if ("razon_social" == field) {
		displayChange_field_razon_social(row, status);
	}
	if ("nombre_comer" == field) {
		displayChange_field_nombre_comer(row, status);
	}
	if ("pais" == field) {
		displayChange_field_pais(row, status);
	}
	if ("departamento" == field) {
		displayChange_field_departamento(row, status);
	}
	if ("municipio" == field) {
		displayChange_field_municipio(row, status);
	}
	if ("corregimiento_vereda" == field) {
		displayChange_field_corregimiento_vereda(row, status);
	}
	if ("direccion" == field) {
		displayChange_field_direccion(row, status);
	}
	if ("barrio" == field) {
		displayChange_field_barrio(row, status);
	}
	if ("zona_postal" == field) {
		displayChange_field_zona_postal(row, status);
	}
	if ("celular" == field) {
		displayChange_field_celular(row, status);
	}
	if ("telefono" == field) {
		displayChange_field_telefono(row, status);
	}
	if ("mail" == field) {
		displayChange_field_mail(row, status);
	}
	if ("sexo" == field) {
		displayChange_field_sexo(row, status);
	}
	if ("fecha_nacimiento" == field) {
		displayChange_field_fecha_nacimiento(row, status);
	}
	if ("estado_civil" == field) {
		displayChange_field_estado_civil(row, status);
	}
	if ("tipo_asesor" == field) {
		displayChange_field_tipo_asesor(row, status);
	}
	if ("profesion_id" == field) {
		displayChange_field_profesion_id(row, status);
	}
	if ("asesor" == field) {
		displayChange_field_asesor(row, status);
	}
	if ("asesor_int" == field) {
		displayChange_field_asesor_int(row, status);
	}
	if ("zona" == field) {
		displayChange_field_zona(row, status);
	}
	if ("tipocuenta" == field) {
		displayChange_field_tipocuenta(row, status);
	}
	if ("impuestos" == field) {
		displayChange_field_impuestos(row, status);
	}
	if ("actividad_eco" == field) {
		displayChange_field_actividad_eco(row, status);
	}
	if ("regimen" == field) {
		displayChange_field_regimen(row, status);
	}
	if ("dscto_pago" == field) {
		displayChange_field_dscto_pago(row, status);
	}
	if ("new_dsctopp" == field) {
		displayChange_field_new_dsctopp(row, status);
	}
	if ("cupo" == field) {
		displayChange_field_cupo(row, status);
	}
	if ("plazo" == field) {
		displayChange_field_plazo(row, status);
	}
	if ("id_mandante" == field) {
		displayChange_field_id_mandante(row, status);
	}
	if ("lista_precios" == field) {
		displayChange_field_lista_precios(row, status);
	}
	if ("exento_iva" == field) {
		displayChange_field_exento_iva(row, status);
	}
	if ("sinanimodelucro" == field) {
		displayChange_field_sinanimodelucro(row, status);
	}
	if ("aplica_aiu" == field) {
		displayChange_field_aplica_aiu(row, status);
	}
	if ("enviar_saldos" == field) {
		displayChange_field_enviar_saldos(row, status);
	}
	if ("enviar_factura" == field) {
		displayChange_field_enviar_factura(row, status);
	}
	if ("admon_aiu" == field) {
		displayChange_field_admon_aiu(row, status);
	}
	if ("imprev_aiu" == field) {
		displayChange_field_imprev_aiu(row, status);
	}
	if ("utilidad_aiu" == field) {
		displayChange_field_utilidad_aiu(row, status);
	}
	if ("iva_aiu" == field) {
		displayChange_field_iva_aiu(row, status);
	}
	if ("reteiva_aiu" == field) {
		displayChange_field_reteiva_aiu(row, status);
	}
	if ("compra_aiu" == field) {
		displayChange_field_compra_aiu(row, status);
	}
	if ("cod_fidelizar" == field) {
		displayChange_field_cod_fidelizar(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("tributos" == field) {
		displayChange_field_tributos(row, status);
	}
	if ("obligaciones" == field) {
		displayChange_field_obligaciones(row, status);
	}
	if ("cuentas_banc" == field) {
		displayChange_field_cuentas_banc(row, status);
	}
	if ("sucur" == field) {
		displayChange_field_sucur(row, status);
	}
	if ("documento" == field) {
		displayChange_field_documento(row, status);
	}
}

function displayChange_field_fecha_ingreso(row, status) {
}

function displayChange_field_tipo(row, status) {
}

function displayChange_field_act_inac(row, status) {
}

function displayChange_field_tipo_identi(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_identi__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_identi" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_identi");
	}
}

function displayChange_field_identificacion_extranjeros(row, status) {
}

function displayChange_field_identificacion(row, status) {
}

function displayChange_field_digito_verifica(row, status) {
}

function displayChange_field_primer_nom(row, status) {
}

function displayChange_field_segundo_nom(row, status) {
}

function displayChange_field_primer_apell(row, status) {
}

function displayChange_field_segundo_apell(row, status) {
}

function displayChange_field_razon_social(row, status) {
}

function displayChange_field_nombre_comer(row, status) {
}

function displayChange_field_pais(row, status) {
}

function displayChange_field_departamento(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_departamento__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_departamento" + row).select2("destroy");
		}
		scJQSelect2Add(row, "departamento");
	}
}

function displayChange_field_municipio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_municipio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_municipio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "municipio");
	}
}

function displayChange_field_corregimiento_vereda(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_corregimiento_vereda__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_corregimiento_vereda" + row).select2("destroy");
		}
		scJQSelect2Add(row, "corregimiento_vereda");
	}
}

function displayChange_field_direccion(row, status) {
}

function displayChange_field_barrio(row, status) {
}

function displayChange_field_zona_postal(row, status) {
}

function displayChange_field_celular(row, status) {
}

function displayChange_field_telefono(row, status) {
}

function displayChange_field_mail(row, status) {
}

function displayChange_field_sexo(row, status) {
}

function displayChange_field_fecha_nacimiento(row, status) {
}

function displayChange_field_estado_civil(row, status) {
}

function displayChange_field_tipo_asesor(row, status) {
}

function displayChange_field_profesion_id(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_profesion_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_profesion_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "profesion_id");
	}
}

function displayChange_field_asesor(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_asesor__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_asesor" + row).select2("destroy");
		}
		scJQSelect2Add(row, "asesor");
	}
}

function displayChange_field_asesor_int(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_asesor_int__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_asesor_int" + row).select2("destroy");
		}
		scJQSelect2Add(row, "asesor_int");
	}
}

function displayChange_field_zona(row, status) {
}

function displayChange_field_tipocuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipocuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipocuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipocuenta");
	}
}

function displayChange_field_impuestos(row, status) {
}

function displayChange_field_actividad_eco(row, status) {
}

function displayChange_field_regimen(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_regimen__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_regimen" + row).select2("destroy");
		}
		scJQSelect2Add(row, "regimen");
	}
}

function displayChange_field_dscto_pago(row, status) {
}

function displayChange_field_new_dsctopp(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_new_dsctopp__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_new_dsctopp" + row).select2("destroy");
		}
		scJQSelect2Add(row, "new_dsctopp");
	}
}

function displayChange_field_cupo(row, status) {
}

function displayChange_field_plazo(row, status) {
}

function displayChange_field_id_mandante(row, status) {
}

function displayChange_field_lista_precios(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_lista_precios__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_lista_precios" + row).select2("destroy");
		}
		scJQSelect2Add(row, "lista_precios");
	}
}

function displayChange_field_exento_iva(row, status) {
}

function displayChange_field_sinanimodelucro(row, status) {
}

function displayChange_field_aplica_aiu(row, status) {
}

function displayChange_field_enviar_saldos(row, status) {
}

function displayChange_field_enviar_factura(row, status) {
}

function displayChange_field_admon_aiu(row, status) {
}

function displayChange_field_imprev_aiu(row, status) {
}

function displayChange_field_utilidad_aiu(row, status) {
}

function displayChange_field_iva_aiu(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_aiu__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_aiu" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_aiu");
	}
}

function displayChange_field_reteiva_aiu(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_reteiva_aiu__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_reteiva_aiu" + row).select2("destroy");
		}
		scJQSelect2Add(row, "reteiva_aiu");
	}
}

function displayChange_field_compra_aiu(row, status) {
}

function displayChange_field_cod_fidelizar(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_tributos(row, status) {
}

function displayChange_field_obligaciones(row, status) {
}

function displayChange_field_cuentas_banc(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_cuentas_bancarias_cliente")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_cuentas_bancarias_cliente")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_sucur(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_clientes_sucursales")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_clientes_sucursales")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_documento(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_tipo_identi("all", "on");
	displayChange_field_departamento("all", "on");
	displayChange_field_municipio("all", "on");
	displayChange_field_corregimiento_vereda("all", "on");
	displayChange_field_profesion_id("all", "on");
	displayChange_field_asesor("all", "on");
	displayChange_field_asesor_int("all", "on");
	displayChange_field_tipocuenta("all", "on");
	displayChange_field_regimen("all", "on");
	displayChange_field_new_dsctopp("all", "on");
	displayChange_field_lista_precios("all", "on");
	displayChange_field_iva_aiu("all", "on");
	displayChange_field_reteiva_aiu("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_clientes_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_ingreso" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_ingreso" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_clientes_validate_fecha_ingreso(iSeqRow);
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
  $("#id_sc_field_fecha_nacimiento" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_nacimiento" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_clientes_validate_fecha_nacimiento(iSeqRow);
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
  $("#id_sc_field_exp_licencia" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_exp_licencia" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_clientes_validate_exp_licencia(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['exp_licencia']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
  $("#id_sc_field_vence_licencia" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_vence_licencia" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_clientes_validate_vence_licencia(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['vence_licencia']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_clientes')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
});<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_documento) && '' != $this->ul_info_documento)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_documento);
?>
var scUploadCount_documento = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_documento = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_documento = 0;
var scUploadQueue_documento = new Array();
<?php
}

?>
var scUploadFiles_documento = 0;
var scFileQ_documento = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_clientes_ul_save.php",
    dropZone: $("#id_sc_dragdrop_documento" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'documento'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_documento" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_documento" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_documento_' + scUploadFiles_documento;
        scFileQ_documento.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_documento' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_documento(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_documento++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("documento");
    },
    send: function (e, data) {
      if (scFileQ_documento.includes(data.files[0].name)) {
        scFileQ_documento.splice(scFileQ_documento.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_documento" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_documento" + iSeqRow);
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
        $loader = $("#id_img_loader_documento" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_documento" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_documento" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_documento" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_documento" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_documento++;
        scUploadQueue_documento.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_documento);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_documento_" + scUploadCount_documento + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_documento' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_documento(" + scUploadCount_documento + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("documento");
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

function scJQMultiUploadPrepare_documento() {
  var i, $delItems = $(".id_mu_chkbx_documento:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_documento++;
    scUploadQueue_documento.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_documento);
  }
  return scUploadQueue_documento.join("@scl@");
} // scJQMultiUploadPrepare_documento

function scJQMultiUploadCancel_documento(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_documento.length; i++) {
    ulInfo = scUploadQueue_documento[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_documento.splice(i, 1);
      $("#id_sc_fileok_documento_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_documento

function scJQMultiUploadRemove_documento(tableRow, fileName) {
  if (scFileQ_documento.includes(fileName)) {
    scFileQ_documento.splice(scFileQ_documento.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_documento

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipo_identi" == specificField) {
    scJQSelect2Add_tipo_identi(seqRow);
  }
  if (null == specificField || "departamento" == specificField) {
    scJQSelect2Add_departamento(seqRow);
  }
  if (null == specificField || "municipio" == specificField) {
    scJQSelect2Add_municipio(seqRow);
  }
  if (null == specificField || "corregimiento_vereda" == specificField) {
    scJQSelect2Add_corregimiento_vereda(seqRow);
  }
  if (null == specificField || "profesion_id" == specificField) {
    scJQSelect2Add_profesion_id(seqRow);
  }
  if (null == specificField || "asesor" == specificField) {
    scJQSelect2Add_asesor(seqRow);
  }
  if (null == specificField || "asesor_int" == specificField) {
    scJQSelect2Add_asesor_int(seqRow);
  }
  if (null == specificField || "tipocuenta" == specificField) {
    scJQSelect2Add_tipocuenta(seqRow);
  }
  if (null == specificField || "regimen" == specificField) {
    scJQSelect2Add_regimen(seqRow);
  }
  if (null == specificField || "new_dsctopp" == specificField) {
    scJQSelect2Add_new_dsctopp(seqRow);
  }
  if (null == specificField || "lista_precios" == specificField) {
    scJQSelect2Add_lista_precios(seqRow);
  }
  if (null == specificField || "iva_aiu" == specificField) {
    scJQSelect2Add_iva_aiu(seqRow);
  }
  if (null == specificField || "reteiva_aiu" == specificField) {
    scJQSelect2Add_reteiva_aiu(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_identi(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_identi_obj" : "#id_sc_field_tipo_identi" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_identi_obj',
      dropdownCssClass: 'css_tipo_identi_obj',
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

function scJQSelect2Add_departamento(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_departamento_obj" : "#id_sc_field_departamento" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_departamento_obj',
      dropdownCssClass: 'css_departamento_obj',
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

function scJQSelect2Add_municipio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_municipio_obj" : "#id_sc_field_municipio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_municipio_obj',
      dropdownCssClass: 'css_municipio_obj',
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

function scJQSelect2Add_corregimiento_vereda(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_corregimiento_vereda_obj" : "#id_sc_field_corregimiento_vereda" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_corregimiento_vereda_obj',
      dropdownCssClass: 'css_corregimiento_vereda_obj',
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

function scJQSelect2Add_profesion_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_profesion_id_obj" : "#id_sc_field_profesion_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_profesion_id_obj',
      dropdownCssClass: 'css_profesion_id_obj',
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

function scJQSelect2Add_asesor(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_asesor_obj" : "#id_sc_field_asesor" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_asesor_obj',
      dropdownCssClass: 'css_asesor_obj',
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

function scJQSelect2Add_asesor_int(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_asesor_int_obj" : "#id_sc_field_asesor_int" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_asesor_int_obj',
      dropdownCssClass: 'css_asesor_int_obj',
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

function scJQSelect2Add_tipocuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipocuenta_obj" : "#id_sc_field_tipocuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipocuenta_obj',
      dropdownCssClass: 'css_tipocuenta_obj',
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

function scJQSelect2Add_regimen(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_regimen_obj" : "#id_sc_field_regimen" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_regimen_obj',
      dropdownCssClass: 'css_regimen_obj',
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

function scJQSelect2Add_new_dsctopp(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_new_dsctopp_obj" : "#id_sc_field_new_dsctopp" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_new_dsctopp_obj',
      dropdownCssClass: 'css_new_dsctopp_obj',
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

function scJQSelect2Add_lista_precios(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_lista_precios_obj" : "#id_sc_field_lista_precios" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_lista_precios_obj',
      dropdownCssClass: 'css_lista_precios_obj',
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

function scJQSelect2Add_iva_aiu(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_aiu_obj" : "#id_sc_field_iva_aiu" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_aiu_obj',
      dropdownCssClass: 'css_iva_aiu_obj',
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

function scJQSelect2Add_reteiva_aiu(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_reteiva_aiu_obj" : "#id_sc_field_reteiva_aiu" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_reteiva_aiu_obj',
      dropdownCssClass: 'css_reteiva_aiu_obj',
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
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_identi) { displayChange_field_tipo_identi(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_departamento) { displayChange_field_departamento(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_municipio) { displayChange_field_municipio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_corregimiento_vereda) { displayChange_field_corregimiento_vereda(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_profesion_id) { displayChange_field_profesion_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_asesor) { displayChange_field_asesor(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_asesor_int) { displayChange_field_asesor_int(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipocuenta) { displayChange_field_tipocuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_regimen) { displayChange_field_regimen(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_new_dsctopp) { displayChange_field_new_dsctopp(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_lista_precios) { displayChange_field_lista_precios(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_aiu) { displayChange_field_iva_aiu(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_reteiva_aiu) { displayChange_field_reteiva_aiu(iLine, "on"); } }, 150);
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

