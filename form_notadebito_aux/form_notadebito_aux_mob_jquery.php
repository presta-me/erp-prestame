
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
      case 'fecha':
      case 'concepto':
      case 'idtfaltante':
      case 'iddevolucion':
      case 'proveedor':
      case 'tipo_cuenta':
      case 'subcentro':
      case 'mov_dinamico':
      case 'factura':
      case 'fechanotaprovee':
      case 'nota':
      case 'observacion':
      case 'cantitems':
      case 'descripcion':
      case 'centrocosto':
      case 'serial':
      case 'estado':
      case 'prefijo':
      case 'retefuente':
      case 'subtotal':
      case 'reteiva':
      case 'descuento':
      case 'reteica':
      case 'iva':
      case 'flete':
      case 'valor_nota':
      case 'v_letras':
      case 'detalle':
      case 'usuario':
        sc_exib_ocult_pag('form_notadebito_aux_mob_form0');
        break;
      case 'documento':
        sc_exib_ocult_pag('form_notadebito_aux_mob_form1');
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idtfaltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iddevolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechanotaprovee" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantitems" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["v_letras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["concepto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["concepto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idtfaltante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idtfaltante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iddevolucion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iddevolucion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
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
  if (scEventControl_data["factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechanotaprovee" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechanotaprovee" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cantitems" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cantitems" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocosto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_nota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subcentro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("centrocosto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("concepto" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("fechanotaprovee" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("iddevolucion" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("idtfaltante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("mov_dinamico" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("nota" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("retefuente" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("reteica" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("reteiva" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("subcentro" + iSeq == fieldName) {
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
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notadebito_aux_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_nota' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_nota_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_notadebito_aux_nota_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_notadebito_aux_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_factura_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_concepto_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notadebito_aux_concepto_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_aux_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_observacion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_aux_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_proveedor_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_aux_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_nota' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_valor_nota_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_aux_valor_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_idtfaltante' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_idtfaltante_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_aux_idtfaltante_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_aux_idtfaltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechanotaprovee' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_fechanotaprovee_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_notadebito_aux_fechanotaprovee_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_notadebito_aux_fechanotaprovee_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_documento_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_aux_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_aux_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_aux_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_aux_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_aux_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_flete_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notadebito_aux_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_iva_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_notadebito_aux_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_descuento_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_aux_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_aux_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_subtotal_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_aux_subtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_centrocosto_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_aux_centrocosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantitems' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_cantitems_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_aux_cantitems_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_letras' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_v_letras_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_aux_v_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_estado_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_aux_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_aux_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_aux_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_prefijo_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_descripcion_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_aux_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notadebito_aux_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notadebito_aux_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_serial_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_aux_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_iddevolucion' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_iddevolucion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notadebito_aux_iddevolucion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notadebito_aux_iddevolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_notadebito_aux_detalle_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_aux_detalle_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_notadebito_aux_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_nota();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_nota_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_nota_onchange();
}

function sc_form_notadebito_aux_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_factura();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_concepto_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_concepto();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_concepto_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_concepto_onchange();
}

function sc_form_notadebito_aux_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_proveedor_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_valor_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_valor_nota();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_valor_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_idtfaltante_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_idtfaltante();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_idtfaltante_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_idtfaltante_onchange();
}

function sc_form_notadebito_aux_idtfaltante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_fechanotaprovee_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_fechanotaprovee();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_fechanotaprovee_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_fechanotaprovee_onchange();
}

function sc_form_notadebito_aux_fechanotaprovee_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_documento_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_documento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_reteica();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_reteica_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_reteica_onchange();
}

function sc_form_notadebito_aux_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_reteiva_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_reteiva_onchange();
}

function sc_form_notadebito_aux_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_retefuente_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_retefuente_onchange();
}

function sc_form_notadebito_aux_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_flete_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_flete();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_iva();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_descuento_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_descuento();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_subtotal_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_subtotal();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_subtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_centrocosto_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_centrocosto();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_centrocosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_cantitems_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_cantitems();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_cantitems_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_v_letras_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_v_letras();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_v_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_estado();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_subcentro_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_subcentro_onchange();
}

function sc_form_notadebito_aux_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_mov_dinamico_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_mov_dinamico_onchange();
}

function sc_form_notadebito_aux_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_serial();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_iddevolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_iddevolucion();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_iddevolucion_onchange(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_event_iddevolucion_onchange();
}

function sc_form_notadebito_aux_iddevolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_aux_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_aux_mob_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_notadebito_aux_detalle_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_0(status) {
	displayChange_block("0", status);
	displayChange_block("1", status);
	displayChange_block("2", status);
}

function displayChange_page_1(status) {
	displayChange_block("3", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("fecha", "", status);
	displayChange_field("concepto", "", status);
	displayChange_field("idtfaltante", "", status);
	displayChange_field("iddevolucion", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("factura", "", status);
	displayChange_field("fechanotaprovee", "", status);
	displayChange_field("nota", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("cantitems", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("centrocosto", "", status);
	displayChange_field("serial", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("prefijo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("retefuente", "", status);
	displayChange_field("subtotal", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("descuento", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("flete", "", status);
	displayChange_field("valor_nota", "", status);
	displayChange_field("v_letras", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("detalle", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("documento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_concepto(row, status);
	displayChange_field_idtfaltante(row, status);
	displayChange_field_iddevolucion(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_factura(row, status);
	displayChange_field_fechanotaprovee(row, status);
	displayChange_field_nota(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_cantitems(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_centrocosto(row, status);
	displayChange_field_serial(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_subtotal(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_flete(row, status);
	displayChange_field_valor_nota(row, status);
	displayChange_field_v_letras(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_documento(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("concepto" == field) {
		displayChange_field_concepto(row, status);
	}
	if ("idtfaltante" == field) {
		displayChange_field_idtfaltante(row, status);
	}
	if ("iddevolucion" == field) {
		displayChange_field_iddevolucion(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("factura" == field) {
		displayChange_field_factura(row, status);
	}
	if ("fechanotaprovee" == field) {
		displayChange_field_fechanotaprovee(row, status);
	}
	if ("nota" == field) {
		displayChange_field_nota(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("cantitems" == field) {
		displayChange_field_cantitems(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("centrocosto" == field) {
		displayChange_field_centrocosto(row, status);
	}
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("retefuente" == field) {
		displayChange_field_retefuente(row, status);
	}
	if ("subtotal" == field) {
		displayChange_field_subtotal(row, status);
	}
	if ("reteiva" == field) {
		displayChange_field_reteiva(row, status);
	}
	if ("descuento" == field) {
		displayChange_field_descuento(row, status);
	}
	if ("reteica" == field) {
		displayChange_field_reteica(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("flete" == field) {
		displayChange_field_flete(row, status);
	}
	if ("valor_nota" == field) {
		displayChange_field_valor_nota(row, status);
	}
	if ("v_letras" == field) {
		displayChange_field_v_letras(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("documento" == field) {
		displayChange_field_documento(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_concepto(row, status) {
}

function displayChange_field_idtfaltante(row, status) {
}

function displayChange_field_iddevolucion(row, status) {
}

function displayChange_field_proveedor(row, status) {
}

function displayChange_field_tipo_cuenta(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_factura(row, status) {
}

function displayChange_field_fechanotaprovee(row, status) {
}

function displayChange_field_nota(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_cantitems(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_centrocosto(row, status) {
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_subtotal(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_flete(row, status) {
}

function displayChange_field_valor_nota(row, status) {
}

function displayChange_field_v_letras(row, status) {
}

function displayChange_field_detalle(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_documento(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_notadebito_aux_mob_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(31);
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
      setTimeout(function() { do_ajax_form_notadebito_aux_mob_validate_fecha(iSeqRow); }, 200);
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

  $("#id_sc_field_fechanotaprovee" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechanotaprovee" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_notadebito_aux_mob_validate_fechanotaprovee(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fechanotaprovee']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

} // scJQCalendarAdd

function scJQUploadAdd(iSeqRow) {
  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_notadebito_aux_mob_ul_save.php",
    dropZone: $("#hidden_field_data_documento" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'documento'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    progress: function(e, data) {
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
        $("#id_img_loader_documento" + iSeqRow).hide();
      }
      else
      {
        $("#id_ajax_loader_documento" + iSeqRow).hide();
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
      $("#id_sc_field_documento" + iSeqRow).val("");
      $("#id_sc_field_documento_ul_name" + iSeqRow).val(fileData[0].sc_ul_name);
      $("#id_sc_field_documento_ul_type" + iSeqRow).val(fileData[0].type);
      $("#id_ajax_doc_documento" + iSeqRow).html(fileData[0].name);
      $("#id_ajax_doc_documento" + iSeqRow).css("display", "");
      checkDisplay = ("" == fileData[0].sc_random_prot.substr(12)) ? "none" : "";
      $("#chk_ajax_img_documento" + iSeqRow).css("display", checkDisplay);
      $("#id_ajax_link_documento" + iSeqRow).html(fileData[0].sc_random_prot.substr(12));
    }
  });

} // scJQUploadAdd


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
} // scJQElementsAdd

