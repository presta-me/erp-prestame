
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
      case 'usuariocausacion':
      case 'fechacausacion':
      case 'subcentro':
      case 'mov_dinamico':
      case 'pedido':
      case 'factura_proveedor':
      case 'fecha_facturap':
      case 'ofsolicita':
      case 'ccostos':
      case 'fecha':
      case 'prefijo':
      case 'usuario':
      case 'proveedorid':
      case 'nit':
      case 'ciup':
      case 'cond_pago':
      case 'cuenta':
      case 'dpp_porcentaje':
      case 'dpp':
      case 'flete_contra':
      case 'flete':
      case 'ivaflete':
      case 'seguro':
      case 'ivaseguro':
      case 'acarreos':
      case 'iva_acarreo':
      case 'anticipos_pendientes':
      case 'anticipo':
      case 'faltante':
      case 'inconsistencia':
      case 'retefuente':
      case 'valorbruto':
      case 'reteiva':
      case 'descuento':
      case 'reteica':
      case 'base_calculo':
      case 'cant_items':
      case 'iva':
      case 'relleno1':
      case 'dscto_condicionado':
      case 'letras':
      case 'total':
      case 'detalleoc':
        sc_exib_ocult_pag('_tmp_remisiones_mob_form0');
        break;
      case 'doc':
      case 'identificaoc':
        sc_exib_ocult_pag('_tmp_remisiones_mob_form1');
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
  scEventControl_data["serial" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuariocausacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fechacausacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["mov_dinamico" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pedido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_facturap" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ofsolicita" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ccostos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuario" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedorid" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nit" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ciup" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp_porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete_contra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ivaflete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ivaseguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acarreos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_acarreo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipos_pendientes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["faltante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inconsistencia" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valorbruto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_calculo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_items" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["relleno1" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_condicionado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["letras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalleoc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["doc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificaoc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuariocausacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuariocausacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechacausacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechacausacion" + iSeqRow]["change"]) {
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
  if (scEventControl_data["pedido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pedido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["factura_proveedor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["factura_proveedor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_facturap" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_facturap" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ofsolicita" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ofsolicita" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ccostos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ccostos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuario" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nit" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nit" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ciup" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ciup" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpp_porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpp_porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["flete_contra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["flete_contra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ivaflete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ivaflete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ivaseguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ivaseguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acarreos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acarreos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_acarreo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_acarreo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipos_pendientes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipos_pendientes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["faltante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["faltante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inconsistencia" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["valorbruto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valorbruto" + iSeqRow]["change"]) {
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
  if (scEventControl_data["base_calculo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_calculo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["relleno1" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["relleno1" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dscto_condicionado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_condicionado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["letras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["letras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalleoc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalleoc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["doc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificaoc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificaoc" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ccostos" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["ofsolicita" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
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
  if ("pedido" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaflete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaseguro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_acarreo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("dinero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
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
  $('#id_sc_field_ccostos' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_ccostos_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc__tmp_remisiones_ccostos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pedido' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_pedido_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc__tmp_remisiones_pedido_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_fecha_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc__tmp_remisiones_fecha_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedorid' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_proveedorid_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc__tmp_remisiones_proveedorid_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_usuario_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc__tmp_remisiones_usuario_onfocus(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_total_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc__tmp_remisiones_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_letras' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_letras_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc__tmp_remisiones_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_descuento_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc__tmp_remisiones_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_iva_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc__tmp_remisiones_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_proveedor' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_factura_proveedor_onblur(this, iSeqRow) })
                                               .bind('focus', function() { sc__tmp_remisiones_factura_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_flete_onblur(this, iSeqRow) })
                                   .bind('focus', function() { sc__tmp_remisiones_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_ivaflete' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_ivaflete_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc__tmp_remisiones_ivaflete_onfocus(this, iSeqRow) });
  $('#id_sc_field_seguro' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_seguro_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc__tmp_remisiones_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_ivaseguro' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_ivaseguro_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc__tmp_remisiones_ivaseguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_reteiva_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc__tmp_remisiones_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_reteica_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc__tmp_remisiones_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_retefuente_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc__tmp_remisiones_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificaoc' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_identificaoc_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc__tmp_remisiones_identificaoc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechacausacion' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_fechacausacion_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc__tmp_remisiones_fechacausacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechacausacion_hora' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_fechacausacion_onblur(this, iSeqRow) })
                                                 .bind('focus', function() { sc__tmp_remisiones_fechacausacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuariocausacion' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_usuariocausacion_onblur(this, iSeqRow) })
                                              .bind('focus', function() { sc__tmp_remisiones_usuariocausacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ofsolicita' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_ofsolicita_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc__tmp_remisiones_ofsolicita_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_facturap' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_fecha_facturap_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc__tmp_remisiones_fecha_facturap_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_cuenta_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc__tmp_remisiones_cuenta_onfocus(this, iSeqRow) });
  $('#id_sc_field_inconsistencia' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_inconsistencia_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc__tmp_remisiones_inconsistencia_onfocus(this, iSeqRow) });
  $('#id_sc_field_dpp' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_dpp_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc__tmp_remisiones_dpp_onfocus(this, iSeqRow) });
  $('#id_sc_field_dscto_condicionado' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_dscto_condicionado_onblur(this, iSeqRow) })
                                                .bind('focus', function() { sc__tmp_remisiones_dscto_condicionado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_pago' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_cond_pago_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc__tmp_remisiones_cond_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_valorbruto' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_valorbruto_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc__tmp_remisiones_valorbruto_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_calculo' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_base_calculo_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc__tmp_remisiones_base_calculo_onfocus(this, iSeqRow) });
  $('#id_sc_field_acarreos' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_acarreos_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc__tmp_remisiones_acarreos_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_acarreo' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_iva_acarreo_onblur(this, iSeqRow) })
                                         .bind('focus', function() { sc__tmp_remisiones_iva_acarreo_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipo' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_anticipo_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc__tmp_remisiones_anticipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_prefijo_onblur(this, iSeqRow) })
                                     .bind('focus', function() { sc__tmp_remisiones_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_items' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_cant_items_onblur(this, iSeqRow) })
                                        .bind('focus', function() { sc__tmp_remisiones_cant_items_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete_contra' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_flete_contra_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc__tmp_remisiones_flete_contra_onfocus(this, iSeqRow) });
  $('#id_sc_field_dpp_porcentaje' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_dpp_porcentaje_onblur(this, iSeqRow) })
                                            .bind('focus', function() { sc__tmp_remisiones_dpp_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_serial_onblur(this, iSeqRow) })
                                    .bind('focus', function() { sc__tmp_remisiones_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc__tmp_remisiones_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc__tmp_remisiones_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_mov_dinamico_onblur(this, iSeqRow) })
                                          .bind('focus', function() { sc__tmp_remisiones_mov_dinamico_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipos_pendientes' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_anticipos_pendientes_onblur(this, iSeqRow) })
                                                  .bind('focus', function() { sc__tmp_remisiones_anticipos_pendientes_onfocus(this, iSeqRow) });
  $('#id_sc_field_faltante' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_faltante_onblur(this, iSeqRow) })
                                      .bind('click', function() { sc__tmp_remisiones_faltante_onclick(this, iSeqRow) })
                                      .bind('focus', function() { sc__tmp_remisiones_faltante_onfocus(this, iSeqRow) });
  $('#id_sc_field_ciup' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_ciup_onblur(this, iSeqRow) })
                                  .bind('change', function() { sc__tmp_remisiones_ciup_onchange(this, iSeqRow) })
                                  .bind('focus', function() { sc__tmp_remisiones_ciup_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalleoc' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_detalleoc_onblur(this, iSeqRow) })
                                       .bind('focus', function() { sc__tmp_remisiones_detalleoc_onfocus(this, iSeqRow) });
  $('#id_sc_field_doc' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_doc_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc__tmp_remisiones_doc_onfocus(this, iSeqRow) });
  $('#id_sc_field_nit' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_nit_onblur(this, iSeqRow) })
                                 .bind('focus', function() { sc__tmp_remisiones_nit_onfocus(this, iSeqRow) });
  $('#id_sc_field_relleno1' + iSeqRow).bind('blur', function() { sc__tmp_remisiones_relleno1_onblur(this, iSeqRow) })
                                      .bind('focus', function() { sc__tmp_remisiones_relleno1_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc__tmp_remisiones_ccostos_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_ccostos();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_ccostos_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc__tmp_remisiones_pedido_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_pedido();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_pedido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_fecha_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_fecha();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_fecha_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_proveedorid_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_proveedorid();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_proveedorid_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc__tmp_remisiones_usuario_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_usuario();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_usuario_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_total_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_total();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_letras_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_letras();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_descuento_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_descuento();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_iva_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_iva();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_factura_proveedor_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_factura_proveedor();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_factura_proveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_flete_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_flete();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_ivaflete_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_ivaflete();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_ivaflete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_seguro_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_seguro();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_ivaseguro_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_ivaseguro();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_ivaseguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_reteiva_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_reteiva();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_reteica_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_reteica();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_retefuente_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_retefuente();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_identificaoc_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_identificaoc();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_identificaoc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_fechacausacion_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_fechacausacion();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_fechacausacion_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_fechacausacion();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_fechacausacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_fechacausacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_usuariocausacion_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_usuariocausacion();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_usuariocausacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_ofsolicita_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_ofsolicita();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_ofsolicita_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc__tmp_remisiones_fecha_facturap_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_fecha_facturap();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_fecha_facturap_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_cuenta_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_cuenta();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_cuenta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_inconsistencia_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_inconsistencia();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_inconsistencia_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_dpp_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_dpp();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_dpp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_dscto_condicionado_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_dscto_condicionado();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_dscto_condicionado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_cond_pago_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_cond_pago();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_cond_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_valorbruto_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_valorbruto();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_valorbruto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_base_calculo_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_base_calculo();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_base_calculo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_acarreos_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_acarreos();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_acarreos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_iva_acarreo_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_iva_acarreo();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_iva_acarreo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_anticipo_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_anticipo();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_anticipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_prefijo_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_prefijo();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc__tmp_remisiones_cant_items_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_cant_items();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_cant_items_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_flete_contra_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_flete_contra();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_flete_contra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_dpp_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_dpp_porcentaje();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_dpp_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_serial_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_serial();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_subcentro_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_subcentro();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_subcentro_onchange(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_event_subcentro_onchange();
}

function sc__tmp_remisiones_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_mov_dinamico_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_mov_dinamico();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_mov_dinamico_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_anticipos_pendientes_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_anticipos_pendientes();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_anticipos_pendientes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_faltante_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_faltante();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_faltante_onclick(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_event_faltante_onclick();
}

function sc__tmp_remisiones_faltante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_ciup_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_ciup();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_ciup_onchange(oThis, iSeqRow) {
  lookup_ciup();
}

function sc__tmp_remisiones_ciup_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_detalleoc_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_detalleoc();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_detalleoc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_doc_onblur(oThis, iSeqRow) {
  scCssBlur(oThis);
}

function sc__tmp_remisiones_doc_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc__tmp_remisiones_nit_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_nit();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_nit_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc__tmp_remisiones_relleno1_onblur(oThis, iSeqRow) {
  do_ajax__tmp_remisiones_mob_validate_relleno1();
  scCssBlur(oThis);
}

function sc__tmp_remisiones_relleno1_onfocus(oThis, iSeqRow) {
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
	displayChange_block("5", status);
}

function displayChange_page_1(status) {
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
	displayChange_field("usuariocausacion", "", status);
	displayChange_field("fechacausacion", "", status);
	displayChange_field("subcentro", "", status);
	displayChange_field("mov_dinamico", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("pedido", "", status);
	displayChange_field("factura_proveedor", "", status);
	displayChange_field("fecha_facturap", "", status);
	displayChange_field("ofsolicita", "", status);
	displayChange_field("ccostos", "", status);
	displayChange_field("fecha", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("usuario", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("proveedorid", "", status);
	displayChange_field("nit", "", status);
	displayChange_field("ciup", "", status);
	displayChange_field("cond_pago", "", status);
	displayChange_field("cuenta", "", status);
	displayChange_field("dpp_porcentaje", "", status);
	displayChange_field("dpp", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("flete_contra", "", status);
	displayChange_field("flete", "", status);
	displayChange_field("ivaflete", "", status);
	displayChange_field("seguro", "", status);
	displayChange_field("ivaseguro", "", status);
	displayChange_field("acarreos", "", status);
	displayChange_field("iva_acarreo", "", status);
	displayChange_field("anticipos_pendientes", "", status);
	displayChange_field("anticipo", "", status);
	displayChange_field("faltante", "", status);
	displayChange_field("inconsistencia", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("retefuente", "", status);
	displayChange_field("valorbruto", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("descuento", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("base_calculo", "", status);
	displayChange_field("cant_items", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("relleno1", "", status);
	displayChange_field("dscto_condicionado", "", status);
	displayChange_field("letras", "", status);
	displayChange_field("total", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("detalleoc", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("doc", "", status);
	displayChange_field("identificaoc", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_usuariocausacion(row, status);
	displayChange_field_fechacausacion(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_mov_dinamico(row, status);
	displayChange_field_pedido(row, status);
	displayChange_field_factura_proveedor(row, status);
	displayChange_field_fecha_facturap(row, status);
	displayChange_field_ofsolicita(row, status);
	displayChange_field_ccostos(row, status);
	displayChange_field_fecha(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_usuario(row, status);
	displayChange_field_proveedorid(row, status);
	displayChange_field_nit(row, status);
	displayChange_field_ciup(row, status);
	displayChange_field_cond_pago(row, status);
	displayChange_field_cuenta(row, status);
	displayChange_field_dpp_porcentaje(row, status);
	displayChange_field_dpp(row, status);
	displayChange_field_flete_contra(row, status);
	displayChange_field_flete(row, status);
	displayChange_field_ivaflete(row, status);
	displayChange_field_seguro(row, status);
	displayChange_field_ivaseguro(row, status);
	displayChange_field_acarreos(row, status);
	displayChange_field_iva_acarreo(row, status);
	displayChange_field_anticipos_pendientes(row, status);
	displayChange_field_anticipo(row, status);
	displayChange_field_faltante(row, status);
	displayChange_field_inconsistencia(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_valorbruto(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_base_calculo(row, status);
	displayChange_field_cant_items(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_relleno1(row, status);
	displayChange_field_dscto_condicionado(row, status);
	displayChange_field_letras(row, status);
	displayChange_field_total(row, status);
	displayChange_field_detalleoc(row, status);
	displayChange_field_doc(row, status);
	displayChange_field_identificaoc(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("usuariocausacion" == field) {
		displayChange_field_usuariocausacion(row, status);
	}
	if ("fechacausacion" == field) {
		displayChange_field_fechacausacion(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("mov_dinamico" == field) {
		displayChange_field_mov_dinamico(row, status);
	}
	if ("pedido" == field) {
		displayChange_field_pedido(row, status);
	}
	if ("factura_proveedor" == field) {
		displayChange_field_factura_proveedor(row, status);
	}
	if ("fecha_facturap" == field) {
		displayChange_field_fecha_facturap(row, status);
	}
	if ("ofsolicita" == field) {
		displayChange_field_ofsolicita(row, status);
	}
	if ("ccostos" == field) {
		displayChange_field_ccostos(row, status);
	}
	if ("fecha" == field) {
		displayChange_field_fecha(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("usuario" == field) {
		displayChange_field_usuario(row, status);
	}
	if ("proveedorid" == field) {
		displayChange_field_proveedorid(row, status);
	}
	if ("nit" == field) {
		displayChange_field_nit(row, status);
	}
	if ("ciup" == field) {
		displayChange_field_ciup(row, status);
	}
	if ("cond_pago" == field) {
		displayChange_field_cond_pago(row, status);
	}
	if ("cuenta" == field) {
		displayChange_field_cuenta(row, status);
	}
	if ("dpp_porcentaje" == field) {
		displayChange_field_dpp_porcentaje(row, status);
	}
	if ("dpp" == field) {
		displayChange_field_dpp(row, status);
	}
	if ("flete_contra" == field) {
		displayChange_field_flete_contra(row, status);
	}
	if ("flete" == field) {
		displayChange_field_flete(row, status);
	}
	if ("ivaflete" == field) {
		displayChange_field_ivaflete(row, status);
	}
	if ("seguro" == field) {
		displayChange_field_seguro(row, status);
	}
	if ("ivaseguro" == field) {
		displayChange_field_ivaseguro(row, status);
	}
	if ("acarreos" == field) {
		displayChange_field_acarreos(row, status);
	}
	if ("iva_acarreo" == field) {
		displayChange_field_iva_acarreo(row, status);
	}
	if ("anticipos_pendientes" == field) {
		displayChange_field_anticipos_pendientes(row, status);
	}
	if ("anticipo" == field) {
		displayChange_field_anticipo(row, status);
	}
	if ("faltante" == field) {
		displayChange_field_faltante(row, status);
	}
	if ("inconsistencia" == field) {
		displayChange_field_inconsistencia(row, status);
	}
	if ("retefuente" == field) {
		displayChange_field_retefuente(row, status);
	}
	if ("valorbruto" == field) {
		displayChange_field_valorbruto(row, status);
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
	if ("base_calculo" == field) {
		displayChange_field_base_calculo(row, status);
	}
	if ("cant_items" == field) {
		displayChange_field_cant_items(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("relleno1" == field) {
		displayChange_field_relleno1(row, status);
	}
	if ("dscto_condicionado" == field) {
		displayChange_field_dscto_condicionado(row, status);
	}
	if ("letras" == field) {
		displayChange_field_letras(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("detalleoc" == field) {
		displayChange_field_detalleoc(row, status);
	}
	if ("doc" == field) {
		displayChange_field_doc(row, status);
	}
	if ("identificaoc" == field) {
		displayChange_field_identificaoc(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_usuariocausacion(row, status) {
}

function displayChange_field_fechacausacion(row, status) {
}

function displayChange_field_subcentro(row, status) {
}

function displayChange_field_mov_dinamico(row, status) {
}

function displayChange_field_pedido(row, status) {
}

function displayChange_field_factura_proveedor(row, status) {
}

function displayChange_field_fecha_facturap(row, status) {
}

function displayChange_field_ofsolicita(row, status) {
}

function displayChange_field_ccostos(row, status) {
}

function displayChange_field_fecha(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_usuario(row, status) {
}

function displayChange_field_proveedorid(row, status) {
}

function displayChange_field_nit(row, status) {
}

function displayChange_field_ciup(row, status) {
}

function displayChange_field_cond_pago(row, status) {
}

function displayChange_field_cuenta(row, status) {
}

function displayChange_field_dpp_porcentaje(row, status) {
}

function displayChange_field_dpp(row, status) {
}

function displayChange_field_flete_contra(row, status) {
}

function displayChange_field_flete(row, status) {
}

function displayChange_field_ivaflete(row, status) {
}

function displayChange_field_seguro(row, status) {
}

function displayChange_field_ivaseguro(row, status) {
}

function displayChange_field_acarreos(row, status) {
}

function displayChange_field_iva_acarreo(row, status) {
}

function displayChange_field_anticipos_pendientes(row, status) {
}

function displayChange_field_anticipo(row, status) {
}

function displayChange_field_faltante(row, status) {
}

function displayChange_field_inconsistencia(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_valorbruto(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_base_calculo(row, status) {
}

function displayChange_field_cant_items(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_relleno1(row, status) {
}

function displayChange_field_dscto_condicionado(row, status) {
}

function displayChange_field_letras(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_detalleoc(row, status) {
}

function displayChange_field_doc(row, status) {
}

function displayChange_field_identificaoc(row, status) {
}

function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id__tmp_remisiones_mob_form" + pageNo).hide();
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
  $("#id_sc_field_fechacausacion" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fechacausacion" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax__tmp_remisiones_mob_validate_fechacausacion(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', 'hh', 'ii', 'ss', ':', ';', $_SESSION['scriptcase']['reg_conf']['date_sep'], $_SESSION['scriptcase']['reg_conf']['time_sep']), array('', 'yyyy', '','','', '', '', '', ''), $this->field_config['fechacausacion']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
    buttonImage: "<?php echo $this->jqueryIconFile('calendar'); ?>",
    buttonImageOnly: true,
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });

  $("#id_sc_field_fecha_facturap" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_facturap" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax__tmp_remisiones_mob_validate_fecha_facturap(iSeqRow); }, 200);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_facturap']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_doc) && '' != $this->ul_info_doc)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_doc);
?>
var scUploadCount_doc = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_doc = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_doc = 0;
var scUploadQueue_doc = new Array();
<?php
}

?>
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_doc" + iSeqRow).fileupload({
    datatype: "json",
    url: "_tmp_remisiones_mob_ul_save.php",
    dropZone: $("#id_sc_dragdrop_doc" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'doc'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_doc" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_doc" + iSeqRow);
      $.each(data.files, function (index, file) {
        htmlUpload = $("<table id='id_sc_file_" + file.name + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px'>" + file.name + "</td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("doc");
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_doc" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_doc" + iSeqRow);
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
        $loader = $("#id_img_loader_doc" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_doc" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_doc" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_doc" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_doc" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_doc++;
        scUploadQueue_doc.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_doc);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_doc_" + scUploadCount_doc + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_doc(" + scUploadCount_doc + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("doc");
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

function scJQMultiUploadPrepare_doc() {
  var i, $delItems = $(".id_mu_chkbx_doc:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_doc++;
    scUploadQueue_doc.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_doc);
  }
  return scUploadQueue_doc.join("@scl@");
} // scJQMultiUploadPrepare_doc

function scJQMultiUploadCancel_doc(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_doc.length; i++) {
    ulInfo = scUploadQueue_doc[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_doc.splice(i, 1);
      $("#id_sc_fileok_doc_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_doc


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
} // scJQElementsAdd

