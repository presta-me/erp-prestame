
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
      case 'subcentro':
      case 'proveedor':
      case 'documento_factura':
      case 'idtfaltante':
      case 'iddevolucion':
      case 'tipo_cuenta':
      case 'mov_dinamico':
      case 'factura':
      case 'fechanotaprovee':
      case 'nota':
      case 'observacion':
      case 'cantitems':
      case 'descripcion':
      case 'centrocosto':
      case 'total_debito':
      case 'total_credito':
      case 'detalle_contable':
      case 'serial':
      case 'estado':
      case 'prefijo':
      case 'subtotal':
      case 'descuento':
      case 'iva':
      case 'flete':
      case 'iva_flete':
      case 'retefuente':
      case 'reteiva':
      case 'reteica':
      case 'imp_consumo':
      case 'sobretasa':
      case 'f_contra':
      case 'v_letras':
      case 'valor_nota':
      case 'detalle':
      case 'usuario':
      case 'inde':
        sc_exib_ocult_pag('form_notadebito_form0');
        break;
      case 'documento':
        sc_exib_ocult_pag('form_notadebito_form1');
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
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["concepto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["documento_factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idtfaltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iddevolucion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["tipo_cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechanotaprovee" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cantitems" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocosto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_debito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_contable" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subtotal" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imp_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["f_contra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["v_letras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valor_nota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inde" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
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
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["documento_factura" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["documento_factura" + iSeqRow]["change"]) {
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
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_cuenta" + iSeqRow]["change"]) {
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
  if (scEventControl_data["detalle_contable" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_contable" + iSeqRow]["change"]) {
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
  if (scEventControl_data["subtotal" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subtotal" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["change"]) {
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
  if (scEventControl_data["iva_flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteiva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["reteica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["f_contra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["f_contra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["v_letras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valor_nota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valor_nota" + iSeqRow]["change"]) {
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
  if (scEventControl_data["inde" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inde" + iSeqRow]["change"]) {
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
  if ("proveedor" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("documento_factura" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_cuenta" + iSeq == fieldName) {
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
  if ("documento_factura" + iSeq == fieldName) {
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
  $('#id_sc_field_idt' + iSeqRow).bind('change', function() { sc_form_notadebito_idt_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc_form_notadebito_fecha_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notadebito_fecha_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notadebito_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_nota' + iSeqRow).bind('blur', function() { sc_form_notadebito_nota_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_notadebito_nota_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_notadebito_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura' + iSeqRow).bind('blur', function() { sc_form_notadebito_factura_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_factura_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_concepto' + iSeqRow).bind('blur', function() { sc_form_notadebito_concepto_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notadebito_concepto_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_concepto_onfocus(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_form_notadebito_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedor' + iSeqRow).bind('blur', function() { sc_form_notadebito_proveedor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_proveedor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_nota' + iSeqRow).bind('blur', function() { sc_form_notadebito_valor_nota_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_valor_nota_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_valor_nota_onfocus(this, iSeqRow) });
  $('#id_sc_field_idtfaltante' + iSeqRow).bind('blur', function() { sc_form_notadebito_idtfaltante_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_idtfaltante_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_idtfaltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechanotaprovee' + iSeqRow).bind('blur', function() { sc_form_notadebito_fechanotaprovee_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_notadebito_fechanotaprovee_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_notadebito_fechanotaprovee_onfocus(this, iSeqRow) });
  $('#id_sc_field_documento' + iSeqRow).bind('blur', function() { sc_form_notadebito_documento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_documento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_documento_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_form_notadebito_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_form_notadebito_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_form_notadebito_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_notadebito_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_notadebito_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('blur', function() { sc_form_notadebito_flete_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_notadebito_flete_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_notadebito_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_form_notadebito_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_notadebito_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_notadebito_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc_form_notadebito_descuento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_descuento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('change', function() { sc_form_notadebito_base_onchange(this, iSeqRow) });
  $('#id_sc_field_base_sin_iva' + iSeqRow).bind('change', function() { sc_form_notadebito_base_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_cuenta' + iSeqRow).bind('blur', function() { sc_form_notadebito_tipo_cuenta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_tipo_cuenta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_tipo_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('blur', function() { sc_form_notadebito_subtotal_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notadebito_subtotal_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_subtotal_onfocus(this, iSeqRow) });
  $('#id_sc_field_centrocosto' + iSeqRow).bind('blur', function() { sc_form_notadebito_centrocosto_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_centrocosto_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_centrocosto_onfocus(this, iSeqRow) });
  $('#id_sc_field_cantitems' + iSeqRow).bind('blur', function() { sc_form_notadebito_cantitems_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_cantitems_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_cantitems_onfocus(this, iSeqRow) });
  $('#id_sc_field_v_letras' + iSeqRow).bind('blur', function() { sc_form_notadebito_v_letras_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notadebito_v_letras_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_v_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_valor_bruto' + iSeqRow).bind('change', function() { sc_form_notadebito_valor_bruto_onchange(this, iSeqRow) });
  $('#id_sc_field_base_calculo' + iSeqRow).bind('change', function() { sc_form_notadebito_base_calculo_onchange(this, iSeqRow) });
  $('#id_sc_field_base_con_iva' + iSeqRow).bind('change', function() { sc_form_notadebito_base_con_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_bruto_sin_iva' + iSeqRow).bind('change', function() { sc_form_notadebito_bruto_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_excento' + iSeqRow).bind('change', function() { sc_form_notadebito_otros_dscto_excento_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_gravado' + iSeqRow).bind('change', function() { sc_form_notadebito_otros_dscto_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_form_notadebito_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notadebito_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_form_notadebito_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_form_notadebito_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_notadebito_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc_form_notadebito_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notadebito_mov_dinamico_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notadebito_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_form_notadebito_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_notadebito_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_notadebito_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc_form_notadebito_usuario_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_usuario_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_iddevolucion' + iSeqRow).bind('blur', function() { sc_form_notadebito_iddevolucion_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notadebito_iddevolucion_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notadebito_iddevolucion_onfocus(this, iSeqRow) });
  $('#id_sc_field_saldo' + iSeqRow).bind('change', function() { sc_form_notadebito_saldo_onchange(this, iSeqRow) });
  $('#id_sc_field_documento_factura' + iSeqRow).bind('blur', function() { sc_form_notadebito_documento_factura_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_notadebito_documento_factura_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_notadebito_documento_factura_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_debito' + iSeqRow).bind('blur', function() { sc_form_notadebito_total_debito_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_form_notadebito_total_debito_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_form_notadebito_total_debito_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_credito' + iSeqRow).bind('blur', function() { sc_form_notadebito_total_credito_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_notadebito_total_credito_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_notadebito_total_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_flete' + iSeqRow).bind('blur', function() { sc_form_notadebito_iva_flete_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_iva_flete_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_iva_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_afecta_fact' + iSeqRow).bind('change', function() { sc_form_notadebito_afecta_fact_onchange(this, iSeqRow) });
  $('#id_sc_field_ajuste_pos' + iSeqRow).bind('change', function() { sc_form_notadebito_ajuste_pos_onchange(this, iSeqRow) });
  $('#id_sc_field_ajuste_neg' + iSeqRow).bind('change', function() { sc_form_notadebito_ajuste_neg_onchange(this, iSeqRow) });
  $('#id_sc_field_diferencia_nota_fact' + iSeqRow).bind('change', function() { sc_form_notadebito_diferencia_nota_fact_onchange(this, iSeqRow) });
  $('#id_sc_field_sald_fact' + iSeqRow).bind('change', function() { sc_form_notadebito_sald_fact_onchange(this, iSeqRow) });
  $('#id_sc_field_imp_consumo' + iSeqRow).bind('blur', function() { sc_form_notadebito_imp_consumo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_notadebito_imp_consumo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_notadebito_imp_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa' + iSeqRow).bind('blur', function() { sc_form_notadebito_sobretasa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_notadebito_sobretasa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_notadebito_sobretasa_onfocus(this, iSeqRow) });
  $('#id_sc_field_f_contra' + iSeqRow).bind('blur', function() { sc_form_notadebito_f_contra_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_notadebito_f_contra_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_notadebito_f_contra_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_notadebito_detalle_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_notadebito_detalle_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_contable' + iSeqRow).bind('blur', function() { sc_form_notadebito_detalle_contable_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_notadebito_detalle_contable_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_notadebito_detalle_contable_onfocus(this, iSeqRow) });
  $('#id_sc_field_inde' + iSeqRow).bind('blur', function() { sc_form_notadebito_inde_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc_form_notadebito_inde_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc_form_notadebito_inde_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_notadebito_idt_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_fecha_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_fecha();
  scCssBlur(oThis);
}

function sc_form_notadebito_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_nota();
  scCssBlur(oThis);
}

function sc_form_notadebito_nota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_factura();
  scCssBlur(oThis);
}

function sc_form_notadebito_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_concepto_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_concepto();
  scCssBlur(oThis);
}

function sc_form_notadebito_concepto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_concepto_onchange();
}

function sc_form_notadebito_concepto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_observacion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_observacion();
  scCssBlur(oThis);
}

function sc_form_notadebito_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_proveedor();
  scCssBlur(oThis);
}

function sc_form_notadebito_proveedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_refresh_proveedor();
}

function sc_form_notadebito_proveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_valor_nota_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_valor_nota();
  scCssBlur(oThis);
}

function sc_form_notadebito_valor_nota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_valor_nota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_idtfaltante_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_idtfaltante();
  scCssBlur(oThis);
}

function sc_form_notadebito_idtfaltante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_idtfaltante_onchange();
}

function sc_form_notadebito_idtfaltante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_fechanotaprovee_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_fechanotaprovee();
  scCssBlur(oThis);
}

function sc_form_notadebito_fechanotaprovee_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_fechanotaprovee_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_documento_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc_form_notadebito_documento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_documento_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_notadebito_reteica_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_reteica();
  scCssBlur(oThis);
}

function sc_form_notadebito_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_reteica_onchange();
}

function sc_form_notadebito_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_reteiva();
  scCssBlur(oThis);
}

function sc_form_notadebito_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_reteiva_onchange();
}

function sc_form_notadebito_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_retefuente();
  scCssBlur(oThis);
}

function sc_form_notadebito_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_retefuente_onchange();
}

function sc_form_notadebito_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_flete_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_flete();
  scCssBlur(oThis);
}

function sc_form_notadebito_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_iva_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_iva();
  scCssBlur(oThis);
}

function sc_form_notadebito_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_descuento_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_descuento();
  scCssBlur(oThis);
}

function sc_form_notadebito_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_base_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_tipo_cuenta_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_tipo_cuenta();
  scCssBlur(oThis);
}

function sc_form_notadebito_tipo_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_tipo_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_subtotal_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_subtotal();
  scCssBlur(oThis);
}

function sc_form_notadebito_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_subtotal_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_centrocosto_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_centrocosto();
  scCssBlur(oThis);
}

function sc_form_notadebito_centrocosto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_centrocosto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_cantitems_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_cantitems();
  scCssBlur(oThis);
}

function sc_form_notadebito_cantitems_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_cantitems_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_v_letras_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_v_letras();
  scCssBlur(oThis);
}

function sc_form_notadebito_v_letras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_v_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_valor_bruto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_base_calculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_base_con_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_bruto_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_otros_dscto_excento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_otros_dscto_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_estado_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_estado();
  scCssBlur(oThis);
}

function sc_form_notadebito_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_subcentro();
  scCssBlur(oThis);
}

function sc_form_notadebito_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_subcentro_onchange();
}

function sc_form_notadebito_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_prefijo();
  scCssBlur(oThis);
}

function sc_form_notadebito_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_prefijo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_notadebito_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc_form_notadebito_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_mov_dinamico_onchange();
}

function sc_form_notadebito_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_serial_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_serial();
  scCssBlur(oThis);
}

function sc_form_notadebito_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_usuario_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_usuario();
  scCssBlur(oThis);
}

function sc_form_notadebito_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_iddevolucion_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_iddevolucion();
  scCssBlur(oThis);
}

function sc_form_notadebito_iddevolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_iddevolucion_onchange();
}

function sc_form_notadebito_iddevolucion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_saldo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_documento_factura_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_documento_factura();
  scCssBlur(oThis);
}

function sc_form_notadebito_documento_factura_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_notadebito_event_documento_factura_onchange();
}

function sc_form_notadebito_documento_factura_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_total_debito_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_total_debito();
  scCssBlur(oThis);
}

function sc_form_notadebito_total_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_total_debito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_total_credito_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_total_credito();
  scCssBlur(oThis);
}

function sc_form_notadebito_total_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_total_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_iva_flete_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_iva_flete();
  scCssBlur(oThis);
}

function sc_form_notadebito_iva_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_iva_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_afecta_fact_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_ajuste_pos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_ajuste_neg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_diferencia_nota_fact_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_sald_fact_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_imp_consumo_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_imp_consumo();
  scCssBlur(oThis);
}

function sc_form_notadebito_imp_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_imp_consumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_sobretasa_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_sobretasa();
  scCssBlur(oThis);
}

function sc_form_notadebito_sobretasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_sobretasa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_f_contra_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_f_contra();
  scCssBlur(oThis);
}

function sc_form_notadebito_f_contra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_f_contra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_detalle_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_detalle();
  scCssBlur(oThis);
}

function sc_form_notadebito_detalle_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_detalle_contable_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_detalle_contable();
  scCssBlur(oThis);
}

function sc_form_notadebito_detalle_contable_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_detalle_contable_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_notadebito_inde_onblur(oThis, iSeqRow) {
  do_ajax_form_notadebito_validate_inde();
  scCssBlur(oThis);
}

function sc_form_notadebito_inde_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_notadebito_inde_onfocus(oThis, iSeqRow) {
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
	displayChange_block("3", status);
	displayChange_block("4", status);
}

function displayChange_page_1(status) {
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
	displayChange_field("fecha", "", status);
	displayChange_field("concepto", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("proveedor", "", status);
	displayChange_field("documento_factura", "", status);
	displayChange_field("idtfaltante", "", status);
	displayChange_field("iddevolucion", "", status);
	displayChange_field("tipo_cuenta", "", status);
	displayChange_field("mov_dinamico", "", status);
	displayChange_field("factura", "", status);
	displayChange_field("fechanotaprovee", "", status);
	displayChange_field("nota", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("cantitems", "", status);
	displayChange_field("descripcion", "", status);
	displayChange_field("centrocosto", "", status);
	displayChange_field("total_debito", "", status);
	displayChange_field("total_credito", "", status);
	displayChange_field("detalle_contable", "", status);
	displayChange_field("serial", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("prefijo", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("subtotal", "", status);
	displayChange_field("descuento", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("flete", "", status);
	displayChange_field("iva_flete", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("imp_consumo", "", status);
	displayChange_field("sobretasa", "", status);
	displayChange_field("f_contra", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("v_letras", "", status);
	displayChange_field("valor_nota", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("detalle", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("inde", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("documento", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_fecha(row, status);
	displayChange_field_concepto(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_proveedor(row, status);
	displayChange_field_documento_factura(row, status);
	displayChange_field_idtfaltante(row, status);
	displayChange_field_iddevolucion(row, status);
	displayChange_field_tipo_cuenta(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_factura(row, status);
	displayChange_field_fechanotaprovee(row, status);
	displayChange_field_nota(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_cantitems(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_centrocosto(row, status);
	displayChange_field_total_debito(row, status);
	displayChange_field_total_credito(row, status);
	displayChange_field_detalle_contable(row, status);
	displayChange_field_serial(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_subtotal(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_flete(row, status);
	displayChange_field_iva_flete(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_imp_consumo(row, status);
	displayChange_field_sobretasa(row, status);
	displayChange_field_f_contra(row, status);
	displayChange_field_v_letras(row, status);
	displayChange_field_valor_nota(row, status);
	displayChange_field_detalle(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_inde(row, status);
	displayChange_field_documento(row, status);
}

function displayChange_field(field, row, status) {
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("concepto" == field) {
		displayChange_field_concepto(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("proveedor" == field) {
		displayChange_field_proveedor(row, status);
	}
	if ("documento_factura" == field) {
		displayChange_field_documento_factura(row, status);
	}
	if ("idtfaltante" == field) {
		displayChange_field_idtfaltante(row, status);
	}
	if ("iddevolucion" == field) {
		displayChange_field_iddevolucion(row, status);
	}
	if ("tipo_cuenta" == field) {
		displayChange_field_tipo_cuenta(row, status);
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
	if ("total_debito" == field) {
		displayChange_field_total_debito(row, status);
	}
	if ("total_credito" == field) {
		displayChange_field_total_credito(row, status);
	}
	if ("detalle_contable" == field) {
		displayChange_field_detalle_contable(row, status);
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
	if ("subtotal" == field) {
		displayChange_field_subtotal(row, status);
	}
	if ("descuento" == field) {
		displayChange_field_descuento(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("flete" == field) {
		displayChange_field_flete(row, status);
	}
	if ("iva_flete" == field) {
		displayChange_field_iva_flete(row, status);
	}
	if ("retefuente" == field) {
		displayChange_field_retefuente(row, status);
	}
	if ("reteiva" == field) {
		displayChange_field_reteiva(row, status);
	}
	if ("reteica" == field) {
		displayChange_field_reteica(row, status);
	}
	if ("imp_consumo" == field) {
		displayChange_field_imp_consumo(row, status);
	}
	if ("sobretasa" == field) {
		displayChange_field_sobretasa(row, status);
	}
	if ("f_contra" == field) {
		displayChange_field_f_contra(row, status);
	}
	if ("v_letras" == field) {
		displayChange_field_v_letras(row, status);
	}
	if ("valor_nota" == field) {
		displayChange_field_valor_nota(row, status);
	}
	if ("detalle" == field) {
		displayChange_field_detalle(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("inde" == field) {
		displayChange_field_inde(row, status);
	}
	if ("documento" == field) {
		displayChange_field_documento(row, status);
	}
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_concepto(row, status) {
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

function displayChange_field_proveedor(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_proveedor__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_proveedor" + row).select2("destroy");
		}
		scJQSelect2Add(row, "proveedor");
	}
}

function displayChange_field_documento_factura(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_documento_factura__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_documento_factura" + row).select2("destroy");
		}
		scJQSelect2Add(row, "documento_factura");
	}
}

function displayChange_field_idtfaltante(row, status) {
}

function displayChange_field_iddevolucion(row, status) {
}

function displayChange_field_tipo_cuenta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_cuenta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_cuenta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_cuenta");
	}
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
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_centrocosto__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_centrocosto" + row).select2("destroy");
		}
		scJQSelect2Add(row, "centrocosto");
	}
}

function displayChange_field_total_debito(row, status) {
}

function displayChange_field_total_credito(row, status) {
}

function displayChange_field_detalle_contable(row, status) {
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_subtotal(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_flete(row, status) {
}

function displayChange_field_iva_flete(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_imp_consumo(row, status) {
}

function displayChange_field_sobretasa(row, status) {
}

function displayChange_field_f_contra(row, status) {
}

function displayChange_field_v_letras(row, status) {
}

function displayChange_field_valor_nota(row, status) {
}

function displayChange_field_detalle(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_notadebito_detalle")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_notadebito_detalle")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_inde(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_notas_independientes_detalles")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_notas_independientes_detalles")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_documento(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_proveedor("all", "on");
	displayChange_field_documento_factura("all", "on");
	displayChange_field_tipo_cuenta("all", "on");
	displayChange_field_centrocosto("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_notadebito_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(23);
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
      setTimeout(function() { do_ajax_form_notadebito_validate_fecha(iSeqRow); }, 200);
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
  $("#id_sc_field_fechanotaprovee" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechanotaprovee" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_form_notadebito_validate_fechanotaprovee(iSeqRow); }, 200);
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
  $("#id_sc_field_documento" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_notadebito_ul_save.php",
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
        loaderContent = $("#id_img_loader_documento" + iSeqRow + " .scProgressBarLoading");
        loaderContent.html("&nbsp;");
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_notadebito')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "proveedor" == specificField) {
    scJQSelect2Add_proveedor(seqRow);
  }
  if (null == specificField || "documento_factura" == specificField) {
    scJQSelect2Add_documento_factura(seqRow);
  }
  if (null == specificField || "tipo_cuenta" == specificField) {
    scJQSelect2Add_tipo_cuenta(seqRow);
  }
  if (null == specificField || "centrocosto" == specificField) {
    scJQSelect2Add_centrocosto(seqRow);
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

function scJQSelect2Add_proveedor(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_proveedor_obj" : "#id_sc_field_proveedor" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_proveedor_obj',
      dropdownCssClass: 'css_proveedor_obj',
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

function scJQSelect2Add_documento_factura(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_documento_factura_obj" : "#id_sc_field_documento_factura" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_documento_factura_obj',
      dropdownCssClass: 'css_documento_factura_obj',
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

function scJQSelect2Add_tipo_cuenta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_cuenta_obj" : "#id_sc_field_tipo_cuenta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_cuenta_obj',
      dropdownCssClass: 'css_tipo_cuenta_obj',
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

function scJQSelect2Add_centrocosto(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_centrocosto_obj" : "#id_sc_field_centrocosto" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_centrocosto_obj',
      dropdownCssClass: 'css_centrocosto_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_proveedor) { displayChange_field_proveedor(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_documento_factura) { displayChange_field_documento_factura(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_cuenta) { displayChange_field_tipo_cuenta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_centrocosto) { displayChange_field_centrocosto(iLine, "on"); } }, 150);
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

