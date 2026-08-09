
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
      case 'fechacausacion':
      case 'fecha_limite':
      case 'subcentro':
      case 'proveedorid':
      case 'factura_proveedor':
      case 'fecha_facturap':
      case 'cond_pago':
      case 'dpp_porcentaje':
      case 'por_dsctogeneral':
      case 'anticipos_pendientes':
      case 'observacion':
      case 'redondear_total':
      case 'cant_items':
      case 'retefuente':
      case 'reteiva':
      case 'reteica':
      case 'valorbruto':
      case 'descuento':
      case 'base_calculo':
      case 'iva':
      case 'imp_consumo':
      case 'sobretasa':
      case 'dscto_condicionado':
      case 'total':
      case 'letras':
      case 'virtual_art':
      case 'exs':
      case 'und_virtual':
      case 'virtual_cant':
      case 'virtual_valor':
      case 'virtual_dscto':
      case 'virtual_color':
      case 'virtual_lote':
      case 'virtual_fechav':
      case 'boton_insertar':
      case 'detalle_causa':
      case 'descripcion_mov':
      case 'prefijo':
      case 'ofsolicita':
      case 'usuariocausacion':
      case 'ccostos':
      case 'pedido':
        sc_exib_ocult_pag('remisiones_compra_form0');
        break;
      case 'flete':
      case 'ivaflete':
      case 'rete_flete':
      case 'flete_contra':
      case 'identificaoc':
      case 'seguro':
      case 'ivaseguro':
      case 'rete_seguro':
      case 'dpp':
      case 'state':
      case 'acarreos':
      case 'iva_acarreo':
      case 'rete_acarreo':
      case 'id':
      case 'estado':
      case 'iva_costo':
      case 'flete_en_costo':
      case 'saldo_credito':
        sc_exib_ocult_pag('remisiones_compra_form1');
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
  scEventControl_data["fechacausacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_limite" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subcentro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["proveedorid" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["factura_proveedor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["fecha_facturap" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_pago" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp_porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["por_dsctogeneral" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["anticipos_pendientes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["redondear_total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cant_items" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteiva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["reteica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["valorbruto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descuento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_calculo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imp_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dscto_condicionado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["total" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["letras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_art" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["exs" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["und_virtual" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_cant" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_dscto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_color" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_lote" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["virtual_fechav" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["boton_insertar" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_causa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion_mov" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["prefijo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ofsolicita" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["usuariocausacion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ccostos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["pedido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ivaflete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_flete" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete_contra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["identificaoc" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ivaseguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_seguro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dpp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["state" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acarreos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_acarreo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_acarreo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["estado" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["flete_en_costo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["saldo_credito" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["serial" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["serial" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fechacausacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fechacausacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["fecha_limite" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["fecha_limite" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subcentro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["change"]) {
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
  if (scEventControl_data["cond_pago" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_pago" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpp_porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpp_porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["por_dsctogeneral" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["por_dsctogeneral" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["anticipos_pendientes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["anticipos_pendientes" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["redondear_total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["redondear_total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cant_items" + iSeqRow]["change"]) {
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
  if (scEventControl_data["valorbruto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["valorbruto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descuento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_calculo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_calculo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva" + iSeqRow]["change"]) {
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
  if (scEventControl_data["dscto_condicionado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dscto_condicionado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["total" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["letras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["letras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_art" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_art" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["exs" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["exs" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["und_virtual" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["und_virtual" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_cant" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_cant" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_dscto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_dscto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_color" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_color" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_lote" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_lote" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["virtual_fechav" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["virtual_fechav" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["boton_insertar" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_causa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_causa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion_mov" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion_mov" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ofsolicita" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ofsolicita" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["usuariocausacion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["usuariocausacion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ccostos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ccostos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["pedido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["pedido" + iSeqRow]["change"]) {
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
  if (scEventControl_data["rete_flete" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_flete" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["flete_contra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["flete_contra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["identificaoc" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["identificaoc" + iSeqRow]["change"]) {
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
  if (scEventControl_data["rete_seguro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_seguro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dpp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dpp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["state" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["state" + iSeqRow]["change"]) {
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
  if (scEventControl_data["rete_acarreo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_acarreo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["estado" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["flete_en_costo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["flete_en_costo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["saldo_credito" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["saldo_credito" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["proveedorid" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["prefijo" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["virtual_art" + iSeqRow]["autocomp"]) {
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
  if ("und_virtual" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("virtual_color" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ofsolicita" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("pedido" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaflete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_flete" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("ivaseguro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_seguro" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_acarreo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_acarreo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("dinero" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("destino" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cta_banc" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("proveedorid" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("virtual_art" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("virtual_cant" + iSeq == fieldName) {
    scEventControl_data[fieldName]["change"]   = true;
    scEventControl_data[fieldName]["original"] = $(oField).val();
    scEventControl_data[fieldName]["calculated"] = $(oField).val();
    return;
  }
  if ("virtual_valor" + iSeq == fieldName) {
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
  $('#id_sc_field_id' + iSeqRow).bind('blur', function() { sc_remisiones_compra_id_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_remisiones_compra_id_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_remisiones_compra_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_ccostos' + iSeqRow).bind('blur', function() { sc_remisiones_compra_ccostos_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_remisiones_compra_ccostos_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_remisiones_compra_ccostos_onfocus(this, iSeqRow) });
  $('#id_sc_field_pedido' + iSeqRow).bind('blur', function() { sc_remisiones_compra_pedido_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_remisiones_compra_pedido_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_remisiones_compra_pedido_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('change', function() { sc_remisiones_compra_fecha_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha_limite' + iSeqRow).bind('blur', function() { sc_remisiones_compra_fecha_limite_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_fecha_limite_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_fecha_limite_onfocus(this, iSeqRow) });
  $('#id_sc_field_proveedorid' + iSeqRow).bind('blur', function() { sc_remisiones_compra_proveedorid_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_proveedorid_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_proveedorid_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuario' + iSeqRow).bind('change', function() { sc_remisiones_compra_usuario_onchange(this, iSeqRow) });
  $('#id_sc_field_total' + iSeqRow).bind('blur', function() { sc_remisiones_compra_total_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_remisiones_compra_total_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_remisiones_compra_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_letras' + iSeqRow).bind('blur', function() { sc_remisiones_compra_letras_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_remisiones_compra_letras_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_remisiones_compra_letras_onfocus(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('blur', function() { sc_remisiones_compra_estado_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_remisiones_compra_estado_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_remisiones_compra_estado_onfocus(this, iSeqRow) });
  $('#id_sc_field_dinero' + iSeqRow).bind('change', function() { sc_remisiones_compra_dinero_onchange(this, iSeqRow) });
  $('#id_sc_field_trm' + iSeqRow).bind('change', function() { sc_remisiones_compra_trm_onchange(this, iSeqRow) });
  $('#id_sc_field_destino' + iSeqRow).bind('change', function() { sc_remisiones_compra_destino_onchange(this, iSeqRow) });
  $('#id_sc_field_base' + iSeqRow).bind('change', function() { sc_remisiones_compra_base_onchange(this, iSeqRow) });
  $('#id_sc_field_subtotal' + iSeqRow).bind('change', function() { sc_remisiones_compra_subtotal_onchange(this, iSeqRow) });
  $('#id_sc_field_descuento' + iSeqRow).bind('blur', function() { sc_remisiones_compra_descuento_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_descuento_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_descuento_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva' + iSeqRow).bind('blur', function() { sc_remisiones_compra_iva_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_remisiones_compra_iva_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_remisiones_compra_iva_onfocus(this, iSeqRow) });
  $('#id_sc_field_factura_proveedor' + iSeqRow).bind('blur', function() { sc_remisiones_compra_factura_proveedor_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_remisiones_compra_factura_proveedor_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_remisiones_compra_factura_proveedor_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete' + iSeqRow).bind('blur', function() { sc_remisiones_compra_flete_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_remisiones_compra_flete_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_remisiones_compra_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_ivaflete' + iSeqRow).bind('blur', function() { sc_remisiones_compra_ivaflete_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_remisiones_compra_ivaflete_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_remisiones_compra_ivaflete_onfocus(this, iSeqRow) });
  $('#id_sc_field_seguro' + iSeqRow).bind('blur', function() { sc_remisiones_compra_seguro_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_remisiones_compra_seguro_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_remisiones_compra_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_ivaseguro' + iSeqRow).bind('blur', function() { sc_remisiones_compra_ivaseguro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_ivaseguro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_ivaseguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteiva' + iSeqRow).bind('blur', function() { sc_remisiones_compra_reteiva_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_remisiones_compra_reteiva_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_remisiones_compra_reteiva_onfocus(this, iSeqRow) });
  $('#id_sc_field_reteica' + iSeqRow).bind('blur', function() { sc_remisiones_compra_reteica_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_remisiones_compra_reteica_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_remisiones_compra_reteica_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente' + iSeqRow).bind('blur', function() { sc_remisiones_compra_retefuente_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_remisiones_compra_retefuente_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_remisiones_compra_retefuente_onfocus(this, iSeqRow) });
  $('#id_sc_field_identificaoc' + iSeqRow).bind('blur', function() { sc_remisiones_compra_identificaoc_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_identificaoc_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_identificaoc_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechacausacion' + iSeqRow).bind('blur', function() { sc_remisiones_compra_fechacausacion_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_fechacausacion_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_fechacausacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_fechacausacion_hora' + iSeqRow).bind('blur', function() { sc_remisiones_compra_fechacausacion_hora_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_remisiones_compra_fechacausacion_hora_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_remisiones_compra_fechacausacion_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_usuariocausacion' + iSeqRow).bind('blur', function() { sc_remisiones_compra_usuariocausacion_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_remisiones_compra_usuariocausacion_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_remisiones_compra_usuariocausacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_ofsolicita' + iSeqRow).bind('blur', function() { sc_remisiones_compra_ofsolicita_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_remisiones_compra_ofsolicita_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_remisiones_compra_ofsolicita_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_facturap' + iSeqRow).bind('blur', function() { sc_remisiones_compra_fecha_facturap_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_fecha_facturap_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_fecha_facturap_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta' + iSeqRow).bind('change', function() { sc_remisiones_compra_cuenta_onchange(this, iSeqRow) });
  $('#id_sc_field_inconsistencia' + iSeqRow).bind('change', function() { sc_remisiones_compra_inconsistencia_onchange(this, iSeqRow) });
  $('#id_sc_field_state' + iSeqRow).bind('blur', function() { sc_remisiones_compra_state_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_remisiones_compra_state_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_remisiones_compra_state_onfocus(this, iSeqRow) });
  $('#id_sc_field_numinconsistencia' + iSeqRow).bind('change', function() { sc_remisiones_compra_numinconsistencia_onchange(this, iSeqRow) });
  $('#id_sc_field_numtraslados' + iSeqRow).bind('change', function() { sc_remisiones_compra_numtraslados_onchange(this, iSeqRow) });
  $('#id_sc_field_dpp' + iSeqRow).bind('blur', function() { sc_remisiones_compra_dpp_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_remisiones_compra_dpp_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_remisiones_compra_dpp_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_pronto_pago' + iSeqRow).bind('change', function() { sc_remisiones_compra_tipo_pronto_pago_onchange(this, iSeqRow) });
  $('#id_sc_field_dscto_condicionado' + iSeqRow).bind('blur', function() { sc_remisiones_compra_dscto_condicionado_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_remisiones_compra_dscto_condicionado_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_remisiones_compra_dscto_condicionado_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_pago' + iSeqRow).bind('blur', function() { sc_remisiones_compra_cond_pago_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_cond_pago_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_cond_pago_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_sin_iva' + iSeqRow).bind('change', function() { sc_remisiones_compra_base_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_con_ivamas_flete' + iSeqRow).bind('change', function() { sc_remisiones_compra_con_ivamas_flete_onchange(this, iSeqRow) });
  $('#id_sc_field_valorbruto' + iSeqRow).bind('blur', function() { sc_remisiones_compra_valorbruto_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_remisiones_compra_valorbruto_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_remisiones_compra_valorbruto_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_calculo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_base_calculo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_base_calculo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_base_calculo_onfocus(this, iSeqRow) });
  $('#id_sc_field_acarreos' + iSeqRow).bind('blur', function() { sc_remisiones_compra_acarreos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_remisiones_compra_acarreos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_remisiones_compra_acarreos_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_acarreo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_iva_acarreo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_iva_acarreo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_iva_acarreo_onfocus(this, iSeqRow) });
  $('#id_sc_field_anticipo' + iSeqRow).bind('change', function() { sc_remisiones_compra_anticipo_onchange(this, iSeqRow) });
  $('#id_sc_field_excento_masflete' + iSeqRow).bind('change', function() { sc_remisiones_compra_excento_masflete_onchange(this, iSeqRow) });
  $('#id_sc_field_base_con_iva' + iSeqRow).bind('change', function() { sc_remisiones_compra_base_con_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_bruto_sin_iva' + iSeqRow).bind('change', function() { sc_remisiones_compra_bruto_sin_iva_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_excento' + iSeqRow).bind('change', function() { sc_remisiones_compra_otros_dscto_excento_onchange(this, iSeqRow) });
  $('#id_sc_field_otros_dscto_gravado' + iSeqRow).bind('change', function() { sc_remisiones_compra_otros_dscto_gravado_onchange(this, iSeqRow) });
  $('#id_sc_field_saldo_credito' + iSeqRow).bind('blur', function() { sc_remisiones_compra_saldo_credito_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_remisiones_compra_saldo_credito_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_remisiones_compra_saldo_credito_onfocus(this, iSeqRow) });
  $('#id_sc_field_prefijo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_prefijo_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_remisiones_compra_prefijo_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_remisiones_compra_prefijo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cant_items' + iSeqRow).bind('blur', function() { sc_remisiones_compra_cant_items_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_remisiones_compra_cant_items_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_remisiones_compra_cant_items_onfocus(this, iSeqRow) });
  $('#id_sc_field_flete_contra' + iSeqRow).bind('blur', function() { sc_remisiones_compra_flete_contra_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_flete_contra_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_flete_contra_onfocus(this, iSeqRow) });
  $('#id_sc_field_dpp_porcentaje' + iSeqRow).bind('blur', function() { sc_remisiones_compra_dpp_porcentaje_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_dpp_porcentaje_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_dpp_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_idtrecepcion' + iSeqRow).bind('change', function() { sc_remisiones_compra_idtrecepcion_onchange(this, iSeqRow) });
  $('#id_sc_field_serial' + iSeqRow).bind('blur', function() { sc_remisiones_compra_serial_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_remisiones_compra_serial_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_remisiones_compra_serial_onfocus(this, iSeqRow) });
  $('#id_sc_field_subcentro' + iSeqRow).bind('blur', function() { sc_remisiones_compra_subcentro_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_subcentro_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_subcentro_onfocus(this, iSeqRow) });
  $('#id_sc_field_mov_dinamico' + iSeqRow).bind('change', function() { sc_remisiones_compra_mov_dinamico_onchange(this, iSeqRow) });
  $('#id_sc_field_anticipos_pendientes' + iSeqRow).bind('blur', function() { sc_remisiones_compra_anticipos_pendientes_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_remisiones_compra_anticipos_pendientes_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_remisiones_compra_anticipos_pendientes_onfocus(this, iSeqRow) });
  $('#id_sc_field_total_debito' + iSeqRow).bind('change', function() { sc_remisiones_compra_total_debito_onchange(this, iSeqRow) });
  $('#id_sc_field_total_credito' + iSeqRow).bind('change', function() { sc_remisiones_compra_total_credito_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_causacion' + iSeqRow).bind('change', function() { sc_remisiones_compra_tipo_causacion_onchange(this, iSeqRow) });
  $('#id_sc_field_flete_en_costo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_flete_en_costo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_flete_en_costo_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_flete_en_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion_mov' + iSeqRow).bind('blur', function() { sc_remisiones_compra_descripcion_mov_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_remisiones_compra_descripcion_mov_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_remisiones_compra_descripcion_mov_onfocus(this, iSeqRow) });
  $('#id_sc_field_comparado_maestro' + iSeqRow).bind('change', function() { sc_remisiones_compra_comparado_maestro_onchange(this, iSeqRow) });
  $('#id_sc_field_iva_costo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_iva_costo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_iva_costo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_iva_costo_onfocus(this, iSeqRow) });
  $('#id_sc_field_por_dsctogeneral' + iSeqRow).bind('blur', function() { sc_remisiones_compra_por_dsctogeneral_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_remisiones_compra_por_dsctogeneral_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_remisiones_compra_por_dsctogeneral_onfocus(this, iSeqRow) });
  $('#id_sc_field_prov_mandante' + iSeqRow).bind('change', function() { sc_remisiones_compra_prov_mandante_onchange(this, iSeqRow) });
  $('#id_sc_field_flat_mandatario' + iSeqRow).bind('change', function() { sc_remisiones_compra_flat_mandatario_onchange(this, iSeqRow) });
  $('#id_sc_field_rete_flete' + iSeqRow).bind('blur', function() { sc_remisiones_compra_rete_flete_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_remisiones_compra_rete_flete_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_remisiones_compra_rete_flete_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_seguro' + iSeqRow).bind('blur', function() { sc_remisiones_compra_rete_seguro_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_rete_seguro_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_rete_seguro_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_acarreo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_rete_acarreo_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_rete_acarreo_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_rete_acarreo_onfocus(this, iSeqRow) });
  $('#id_sc_field_devolucion' + iSeqRow).bind('change', function() { sc_remisiones_compra_devolucion_onchange(this, iSeqRow) });
  $('#id_sc_field_valor_devolucion' + iSeqRow).bind('change', function() { sc_remisiones_compra_valor_devolucion_onchange(this, iSeqRow) });
  $('#id_sc_field_costoprom_devoluciototal' + iSeqRow).bind('change', function() { sc_remisiones_compra_costoprom_devoluciototal_onchange(this, iSeqRow) });
  $('#id_sc_field_dscto_siniva_devolucion' + iSeqRow).bind('change', function() { sc_remisiones_compra_dscto_siniva_devolucion_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_rete_flete' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_rete_flete_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_rete_seg' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_rete_seg_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_rete_acarr' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_rete_acarr_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_iva_flete' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_iva_flete_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_iva_seg' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_iva_seg_onchange(this, iSeqRow) });
  $('#id_sc_field_vr_iva_acarr' + iSeqRow).bind('change', function() { sc_remisiones_compra_vr_iva_acarr_onchange(this, iSeqRow) });
  $('#id_sc_field_observacion' + iSeqRow).bind('blur', function() { sc_remisiones_compra_observacion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_observacion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_observacion_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomina' + iSeqRow).bind('change', function() { sc_remisiones_compra_nomina_onchange(this, iSeqRow) });
  $('#id_sc_field_cta_banc' + iSeqRow).bind('change', function() { sc_remisiones_compra_cta_banc_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_mov' + iSeqRow).bind('change', function() { sc_remisiones_compra_tipo_mov_onchange(this, iSeqRow) });
  $('#id_sc_field_id_doc' + iSeqRow).bind('change', function() { sc_remisiones_compra_id_doc_onchange(this, iSeqRow) });
  $('#id_sc_field_imp_consumo' + iSeqRow).bind('blur', function() { sc_remisiones_compra_imp_consumo_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_imp_consumo_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_imp_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa' + iSeqRow).bind('blur', function() { sc_remisiones_compra_sobretasa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_remisiones_compra_sobretasa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_remisiones_compra_sobretasa_onfocus(this, iSeqRow) });
  $('#id_sc_field_terc_nomina' + iSeqRow).bind('change', function() { sc_remisiones_compra_terc_nomina_onchange(this, iSeqRow) });
  $('#id_sc_field_ajuste_pos' + iSeqRow).bind('change', function() { sc_remisiones_compra_ajuste_pos_onchange(this, iSeqRow) });
  $('#id_sc_field_ajuste_neg' + iSeqRow).bind('change', function() { sc_remisiones_compra_ajuste_neg_onchange(this, iSeqRow) });
  $('#id_sc_field_redondear_total' + iSeqRow).bind('blur', function() { sc_remisiones_compra_redondear_total_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_remisiones_compra_redondear_total_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_remisiones_compra_redondear_total_onfocus(this, iSeqRow) });
  $('#id_sc_field_anulado' + iSeqRow).bind('change', function() { sc_remisiones_compra_anulado_onchange(this, iSeqRow) });
  $('#id_sc_field_boton_insertar' + iSeqRow).bind('blur', function() { sc_remisiones_compra_boton_insertar_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_boton_insertar_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_boton_insertar_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_causa' + iSeqRow).bind('blur', function() { sc_remisiones_compra_detalle_causa_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_remisiones_compra_detalle_causa_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_remisiones_compra_detalle_causa_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_contables' + iSeqRow).bind('change', function() { sc_remisiones_compra_detalle_contables_onchange(this, iSeqRow) });
  $('#id_sc_field_dir' + iSeqRow).bind('change', function() { sc_remisiones_compra_dir_onchange(this, iSeqRow) });
  $('#id_sc_field_exs' + iSeqRow).bind('blur', function() { sc_remisiones_compra_exs_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_remisiones_compra_exs_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_remisiones_compra_exs_onfocus(this, iSeqRow) });
  $('#id_sc_field_muni' + iSeqRow).bind('change', function() { sc_remisiones_compra_muni_onchange(this, iSeqRow) });
  $('#id_sc_field_und_virtual' + iSeqRow).bind('blur', function() { sc_remisiones_compra_und_virtual_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_und_virtual_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_und_virtual_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_art' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_art_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_remisiones_compra_virtual_art_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_remisiones_compra_virtual_art_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_cant' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_cant_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_virtual_cant_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_virtual_cant_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_dscto' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_dscto_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_remisiones_compra_virtual_dscto_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_remisiones_compra_virtual_dscto_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_fechav' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_fechav_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_remisiones_compra_virtual_fechav_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_remisiones_compra_virtual_fechav_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_lote' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_lote_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_remisiones_compra_virtual_lote_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_remisiones_compra_virtual_lote_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_valor' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_valor_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_remisiones_compra_virtual_valor_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_remisiones_compra_virtual_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_virtual_color' + iSeqRow).bind('blur', function() { sc_remisiones_compra_virtual_color_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_remisiones_compra_virtual_color_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_remisiones_compra_virtual_color_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-redondear_total' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-iva_costo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-flete_en_costo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-tipo_pronto_pago' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-flat_mandatario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_remisiones_compra_id_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_id();
  scCssBlur(oThis);
}

function sc_remisiones_compra_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_ccostos_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_ccostos();
  scCssBlur(oThis);
}

function sc_remisiones_compra_ccostos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  lookup_ccostos();
}

function sc_remisiones_compra_ccostos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_pedido_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_pedido();
  scCssBlur(oThis);
}

function sc_remisiones_compra_pedido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_pedido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_fecha_limite_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_fecha_limite();
  scCssBlur(oThis);
}

function sc_remisiones_compra_fecha_limite_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_fecha_limite_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_proveedorid_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_proveedorid();
  scCssBlur(oThis);
}

function sc_remisiones_compra_proveedorid_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_remisiones_compra_event_proveedorid_onchange();
}

function sc_remisiones_compra_proveedorid_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_remisiones_compra_usuario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_total_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_total();
  scCssBlur(oThis);
}

function sc_remisiones_compra_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_letras_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_letras();
  scCssBlur(oThis);
}

function sc_remisiones_compra_letras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_letras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_estado_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_estado();
  scCssBlur(oThis);
}

function sc_remisiones_compra_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_estado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_dinero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_trm_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_base_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_subtotal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_descuento_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_descuento();
  scCssBlur(oThis);
}

function sc_remisiones_compra_descuento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_descuento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_iva_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_iva();
  scCssBlur(oThis);
}

function sc_remisiones_compra_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_iva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_factura_proveedor_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_factura_proveedor();
  scCssBlur(oThis);
}

function sc_remisiones_compra_factura_proveedor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_factura_proveedor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_flete_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_flete();
  scCssBlur(oThis);
}

function sc_remisiones_compra_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_ivaflete_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_ivaflete();
  scCssBlur(oThis);
}

function sc_remisiones_compra_ivaflete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_ivaflete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_seguro_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_seguro();
  scCssBlur(oThis);
}

function sc_remisiones_compra_seguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_ivaseguro_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_ivaseguro();
  scCssBlur(oThis);
}

function sc_remisiones_compra_ivaseguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_ivaseguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_reteiva_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_reteiva();
  scCssBlur(oThis);
}

function sc_remisiones_compra_reteiva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_reteiva_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_reteica_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_reteica();
  scCssBlur(oThis);
}

function sc_remisiones_compra_reteica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_reteica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_retefuente_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_retefuente();
  scCssBlur(oThis);
}

function sc_remisiones_compra_retefuente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_retefuente_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_identificaoc_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_identificaoc();
  scCssBlur(oThis);
}

function sc_remisiones_compra_identificaoc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_identificaoc_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_fechacausacion_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_fechacausacion();
  scCssBlur(oThis);
}

function sc_remisiones_compra_fechacausacion_hora_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_fechacausacion();
  scCssBlur(oThis);
}

function sc_remisiones_compra_fechacausacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_fechacausacion_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_fechacausacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_fechacausacion_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_usuariocausacion_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_usuariocausacion();
  scCssBlur(oThis);
}

function sc_remisiones_compra_usuariocausacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_usuariocausacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_ofsolicita_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_ofsolicita();
  scCssBlur(oThis);
}

function sc_remisiones_compra_ofsolicita_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_ofsolicita_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_fecha_facturap_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_fecha_facturap();
  scCssBlur(oThis);
}

function sc_remisiones_compra_fecha_facturap_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_fecha_facturap_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_cuenta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_inconsistencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_state_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_state();
  scCssBlur(oThis);
}

function sc_remisiones_compra_state_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_state_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_numinconsistencia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_numtraslados_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dpp_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_dpp();
  scCssBlur(oThis);
}

function sc_remisiones_compra_dpp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dpp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_tipo_pronto_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dscto_condicionado_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_dscto_condicionado();
  scCssBlur(oThis);
}

function sc_remisiones_compra_dscto_condicionado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dscto_condicionado_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_cond_pago_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_cond_pago();
  scCssBlur(oThis);
}

function sc_remisiones_compra_cond_pago_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_cond_pago_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_base_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_con_ivamas_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_valorbruto_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_valorbruto();
  scCssBlur(oThis);
}

function sc_remisiones_compra_valorbruto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_valorbruto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_base_calculo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_base_calculo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_base_calculo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_base_calculo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_acarreos_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_acarreos();
  scCssBlur(oThis);
}

function sc_remisiones_compra_acarreos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_acarreos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_iva_acarreo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_iva_acarreo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_iva_acarreo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_iva_acarreo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_anticipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_excento_masflete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_base_con_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_bruto_sin_iva_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_otros_dscto_excento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_otros_dscto_gravado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_saldo_credito_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_saldo_credito();
  scCssBlur(oThis);
}

function sc_remisiones_compra_saldo_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_saldo_credito_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_prefijo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_prefijo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_prefijo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_prefijo_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_remisiones_compra_cant_items_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_cant_items();
  scCssBlur(oThis);
}

function sc_remisiones_compra_cant_items_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_cant_items_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_flete_contra_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_flete_contra();
  scCssBlur(oThis);
}

function sc_remisiones_compra_flete_contra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_flete_contra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_dpp_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_dpp_porcentaje();
  scCssBlur(oThis);
}

function sc_remisiones_compra_dpp_porcentaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dpp_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_idtrecepcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_serial_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_serial();
  scCssBlur(oThis);
}

function sc_remisiones_compra_serial_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_serial_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_subcentro_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_subcentro();
  scCssBlur(oThis);
}

function sc_remisiones_compra_subcentro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_subcentro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_mov_dinamico_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_anticipos_pendientes_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_anticipos_pendientes();
  scCssBlur(oThis);
}

function sc_remisiones_compra_anticipos_pendientes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_anticipos_pendientes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_total_debito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_total_credito_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_tipo_causacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_flete_en_costo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_flete_en_costo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_flete_en_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_flete_en_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_descripcion_mov_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_descripcion_mov();
  scCssBlur(oThis);
}

function sc_remisiones_compra_descripcion_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_descripcion_mov_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_comparado_maestro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_iva_costo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_iva_costo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_iva_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_iva_costo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_por_dsctogeneral_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_por_dsctogeneral();
  scCssBlur(oThis);
}

function sc_remisiones_compra_por_dsctogeneral_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_por_dsctogeneral_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_prov_mandante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_flat_mandatario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_rete_flete_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_rete_flete();
  scCssBlur(oThis);
}

function sc_remisiones_compra_rete_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_rete_flete_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_rete_seguro_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_rete_seguro();
  scCssBlur(oThis);
}

function sc_remisiones_compra_rete_seguro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_rete_seguro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_rete_acarreo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_rete_acarreo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_rete_acarreo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_rete_acarreo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_devolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_valor_devolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_costoprom_devoluciototal_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dscto_siniva_devolucion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_rete_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_rete_seg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_rete_acarr_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_iva_flete_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_iva_seg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_vr_iva_acarr_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_observacion_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_observacion();
  scCssBlur(oThis);
}

function sc_remisiones_compra_observacion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_observacion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_nomina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_cta_banc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_tipo_mov_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_id_doc_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_imp_consumo_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_imp_consumo();
  scCssBlur(oThis);
}

function sc_remisiones_compra_imp_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_imp_consumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_sobretasa_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_sobretasa();
  scCssBlur(oThis);
}

function sc_remisiones_compra_sobretasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_sobretasa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_terc_nomina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_ajuste_pos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_ajuste_neg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_redondear_total_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_redondear_total();
  scCssBlur(oThis);
}

function sc_remisiones_compra_redondear_total_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_redondear_total_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_anulado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_boton_insertar_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_boton_insertar();
  scCssBlur(oThis);
}

function sc_remisiones_compra_boton_insertar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_boton_insertar_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_detalle_causa_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_detalle_causa();
  scCssBlur(oThis);
}

function sc_remisiones_compra_detalle_causa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_detalle_causa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_detalle_contables_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_dir_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_exs_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_exs();
  scCssBlur(oThis);
}

function sc_remisiones_compra_exs_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_exs_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_muni_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_und_virtual_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_und_virtual();
  scCssBlur(oThis);
}

function sc_remisiones_compra_und_virtual_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_und_virtual_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_art_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_art();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_art_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_remisiones_compra_event_virtual_art_onchange();
}

function sc_remisiones_compra_virtual_art_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_cant_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_cant();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_cant_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_remisiones_compra_event_virtual_cant_onchange();
}

function sc_remisiones_compra_virtual_cant_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_dscto_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_dscto();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_dscto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_virtual_dscto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_fechav_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_fechav();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_fechav_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_virtual_fechav_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_lote_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_lote();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_lote_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_virtual_lote_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_valor_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_valor();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_remisiones_compra_event_virtual_valor_onchange();
}

function sc_remisiones_compra_virtual_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_remisiones_compra_virtual_color_onblur(oThis, iSeqRow) {
  do_ajax_remisiones_compra_validate_virtual_color();
  scCssBlur(oThis);
}

function sc_remisiones_compra_virtual_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_remisiones_compra_virtual_color_onfocus(oThis, iSeqRow) {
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
	displayChange_field("fechacausacion", "", status);
	displayChange_field("fecha_limite", "", status);
	displayChange_field("subcentro", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("proveedorid", "", status);
	displayChange_field("factura_proveedor", "", status);
	displayChange_field("fecha_facturap", "", status);
	displayChange_field("cond_pago", "", status);
	displayChange_field("dpp_porcentaje", "", status);
	displayChange_field("por_dsctogeneral", "", status);
	displayChange_field("anticipos_pendientes", "", status);
	displayChange_field("observacion", "", status);
	displayChange_field("redondear_total", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("cant_items", "", status);
	displayChange_field("retefuente", "", status);
	displayChange_field("reteiva", "", status);
	displayChange_field("reteica", "", status);
	displayChange_field("valorbruto", "", status);
	displayChange_field("descuento", "", status);
	displayChange_field("base_calculo", "", status);
	displayChange_field("iva", "", status);
	displayChange_field("imp_consumo", "", status);
	displayChange_field("sobretasa", "", status);
	displayChange_field("dscto_condicionado", "", status);
	displayChange_field("total", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("letras", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("virtual_art", "", status);
	displayChange_field("exs", "", status);
	displayChange_field("und_virtual", "", status);
	displayChange_field("virtual_cant", "", status);
	displayChange_field("virtual_valor", "", status);
	displayChange_field("virtual_dscto", "", status);
	displayChange_field("virtual_color", "", status);
	displayChange_field("virtual_lote", "", status);
	displayChange_field("virtual_fechav", "", status);
	displayChange_field("boton_insertar", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("detalle_causa", "", status);
	displayChange_field("descripcion_mov", "", status);
	displayChange_field("prefijo", "", status);
	displayChange_field("ofsolicita", "", status);
	displayChange_field("usuariocausacion", "", status);
	displayChange_field("ccostos", "", status);
	displayChange_field("pedido", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("flete", "", status);
	displayChange_field("ivaflete", "", status);
	displayChange_field("rete_flete", "", status);
	displayChange_field("flete_contra", "", status);
	displayChange_field("identificaoc", "", status);
	displayChange_field("seguro", "", status);
	displayChange_field("ivaseguro", "", status);
	displayChange_field("rete_seguro", "", status);
	displayChange_field("dpp", "", status);
	displayChange_field("state", "", status);
	displayChange_field("acarreos", "", status);
	displayChange_field("iva_acarreo", "", status);
	displayChange_field("rete_acarreo", "", status);
	displayChange_field("id", "", status);
	displayChange_field("estado", "", status);
	displayChange_field("iva_costo", "", status);
	displayChange_field("flete_en_costo", "", status);
	displayChange_field("saldo_credito", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_serial(row, status);
	displayChange_field_fechacausacion(row, status);
	displayChange_field_fecha_limite(row, status);
	displayChange_field_subcentro(row, status);
	displayChange_field_proveedorid(row, status);
	displayChange_field_factura_proveedor(row, status);
	displayChange_field_fecha_facturap(row, status);
	displayChange_field_cond_pago(row, status);
	displayChange_field_dpp_porcentaje(row, status);
	displayChange_field_por_dsctogeneral(row, status);
	displayChange_field_anticipos_pendientes(row, status);
	displayChange_field_observacion(row, status);
	displayChange_field_redondear_total(row, status);
	displayChange_field_cant_items(row, status);
	displayChange_field_retefuente(row, status);
	displayChange_field_reteiva(row, status);
	displayChange_field_reteica(row, status);
	displayChange_field_valorbruto(row, status);
	displayChange_field_descuento(row, status);
	displayChange_field_base_calculo(row, status);
	displayChange_field_iva(row, status);
	displayChange_field_imp_consumo(row, status);
	displayChange_field_sobretasa(row, status);
	displayChange_field_dscto_condicionado(row, status);
	displayChange_field_total(row, status);
	displayChange_field_letras(row, status);
	displayChange_field_virtual_art(row, status);
	displayChange_field_exs(row, status);
	displayChange_field_und_virtual(row, status);
	displayChange_field_virtual_cant(row, status);
	displayChange_field_virtual_valor(row, status);
	displayChange_field_virtual_dscto(row, status);
	displayChange_field_virtual_color(row, status);
	displayChange_field_virtual_lote(row, status);
	displayChange_field_virtual_fechav(row, status);
	displayChange_field_boton_insertar(row, status);
	displayChange_field_detalle_causa(row, status);
	displayChange_field_descripcion_mov(row, status);
	displayChange_field_prefijo(row, status);
	displayChange_field_ofsolicita(row, status);
	displayChange_field_usuariocausacion(row, status);
	displayChange_field_ccostos(row, status);
	displayChange_field_pedido(row, status);
	displayChange_field_flete(row, status);
	displayChange_field_ivaflete(row, status);
	displayChange_field_rete_flete(row, status);
	displayChange_field_flete_contra(row, status);
	displayChange_field_identificaoc(row, status);
	displayChange_field_seguro(row, status);
	displayChange_field_ivaseguro(row, status);
	displayChange_field_rete_seguro(row, status);
	displayChange_field_dpp(row, status);
	displayChange_field_state(row, status);
	displayChange_field_acarreos(row, status);
	displayChange_field_iva_acarreo(row, status);
	displayChange_field_rete_acarreo(row, status);
	displayChange_field_id(row, status);
	displayChange_field_estado(row, status);
	displayChange_field_iva_costo(row, status);
	displayChange_field_flete_en_costo(row, status);
	displayChange_field_saldo_credito(row, status);
}

function displayChange_field(field, row, status) {
	if ("serial" == field) {
		displayChange_field_serial(row, status);
	}
	if ("fechacausacion" == field) {
		displayChange_field_fechacausacion(row, status);
	}
	if ("fecha_limite" == field) {
		displayChange_field_fecha_limite(row, status);
	}
	if ("subcentro" == field) {
		displayChange_field_subcentro(row, status);
	}
	if ("proveedorid" == field) {
		displayChange_field_proveedorid(row, status);
	}
	if ("factura_proveedor" == field) {
		displayChange_field_factura_proveedor(row, status);
	}
	if ("fecha_facturap" == field) {
		displayChange_field_fecha_facturap(row, status);
	}
	if ("cond_pago" == field) {
		displayChange_field_cond_pago(row, status);
	}
	if ("dpp_porcentaje" == field) {
		displayChange_field_dpp_porcentaje(row, status);
	}
	if ("por_dsctogeneral" == field) {
		displayChange_field_por_dsctogeneral(row, status);
	}
	if ("anticipos_pendientes" == field) {
		displayChange_field_anticipos_pendientes(row, status);
	}
	if ("observacion" == field) {
		displayChange_field_observacion(row, status);
	}
	if ("redondear_total" == field) {
		displayChange_field_redondear_total(row, status);
	}
	if ("cant_items" == field) {
		displayChange_field_cant_items(row, status);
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
	if ("valorbruto" == field) {
		displayChange_field_valorbruto(row, status);
	}
	if ("descuento" == field) {
		displayChange_field_descuento(row, status);
	}
	if ("base_calculo" == field) {
		displayChange_field_base_calculo(row, status);
	}
	if ("iva" == field) {
		displayChange_field_iva(row, status);
	}
	if ("imp_consumo" == field) {
		displayChange_field_imp_consumo(row, status);
	}
	if ("sobretasa" == field) {
		displayChange_field_sobretasa(row, status);
	}
	if ("dscto_condicionado" == field) {
		displayChange_field_dscto_condicionado(row, status);
	}
	if ("total" == field) {
		displayChange_field_total(row, status);
	}
	if ("letras" == field) {
		displayChange_field_letras(row, status);
	}
	if ("virtual_art" == field) {
		displayChange_field_virtual_art(row, status);
	}
	if ("exs" == field) {
		displayChange_field_exs(row, status);
	}
	if ("und_virtual" == field) {
		displayChange_field_und_virtual(row, status);
	}
	if ("virtual_cant" == field) {
		displayChange_field_virtual_cant(row, status);
	}
	if ("virtual_valor" == field) {
		displayChange_field_virtual_valor(row, status);
	}
	if ("virtual_dscto" == field) {
		displayChange_field_virtual_dscto(row, status);
	}
	if ("virtual_color" == field) {
		displayChange_field_virtual_color(row, status);
	}
	if ("virtual_lote" == field) {
		displayChange_field_virtual_lote(row, status);
	}
	if ("virtual_fechav" == field) {
		displayChange_field_virtual_fechav(row, status);
	}
	if ("boton_insertar" == field) {
		displayChange_field_boton_insertar(row, status);
	}
	if ("detalle_causa" == field) {
		displayChange_field_detalle_causa(row, status);
	}
	if ("descripcion_mov" == field) {
		displayChange_field_descripcion_mov(row, status);
	}
	if ("prefijo" == field) {
		displayChange_field_prefijo(row, status);
	}
	if ("ofsolicita" == field) {
		displayChange_field_ofsolicita(row, status);
	}
	if ("usuariocausacion" == field) {
		displayChange_field_usuariocausacion(row, status);
	}
	if ("ccostos" == field) {
		displayChange_field_ccostos(row, status);
	}
	if ("pedido" == field) {
		displayChange_field_pedido(row, status);
	}
	if ("flete" == field) {
		displayChange_field_flete(row, status);
	}
	if ("ivaflete" == field) {
		displayChange_field_ivaflete(row, status);
	}
	if ("rete_flete" == field) {
		displayChange_field_rete_flete(row, status);
	}
	if ("flete_contra" == field) {
		displayChange_field_flete_contra(row, status);
	}
	if ("identificaoc" == field) {
		displayChange_field_identificaoc(row, status);
	}
	if ("seguro" == field) {
		displayChange_field_seguro(row, status);
	}
	if ("ivaseguro" == field) {
		displayChange_field_ivaseguro(row, status);
	}
	if ("rete_seguro" == field) {
		displayChange_field_rete_seguro(row, status);
	}
	if ("dpp" == field) {
		displayChange_field_dpp(row, status);
	}
	if ("state" == field) {
		displayChange_field_state(row, status);
	}
	if ("acarreos" == field) {
		displayChange_field_acarreos(row, status);
	}
	if ("iva_acarreo" == field) {
		displayChange_field_iva_acarreo(row, status);
	}
	if ("rete_acarreo" == field) {
		displayChange_field_rete_acarreo(row, status);
	}
	if ("id" == field) {
		displayChange_field_id(row, status);
	}
	if ("estado" == field) {
		displayChange_field_estado(row, status);
	}
	if ("iva_costo" == field) {
		displayChange_field_iva_costo(row, status);
	}
	if ("flete_en_costo" == field) {
		displayChange_field_flete_en_costo(row, status);
	}
	if ("saldo_credito" == field) {
		displayChange_field_saldo_credito(row, status);
	}
}

function displayChange_field_serial(row, status) {
}

function displayChange_field_fechacausacion(row, status) {
}

function displayChange_field_fecha_limite(row, status) {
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

function displayChange_field_proveedorid(row, status) {
}

function displayChange_field_factura_proveedor(row, status) {
}

function displayChange_field_fecha_facturap(row, status) {
}

function displayChange_field_cond_pago(row, status) {
}

function displayChange_field_dpp_porcentaje(row, status) {
}

function displayChange_field_por_dsctogeneral(row, status) {
}

function displayChange_field_anticipos_pendientes(row, status) {
}

function displayChange_field_observacion(row, status) {
}

function displayChange_field_redondear_total(row, status) {
}

function displayChange_field_cant_items(row, status) {
}

function displayChange_field_retefuente(row, status) {
}

function displayChange_field_reteiva(row, status) {
}

function displayChange_field_reteica(row, status) {
}

function displayChange_field_valorbruto(row, status) {
}

function displayChange_field_descuento(row, status) {
}

function displayChange_field_base_calculo(row, status) {
}

function displayChange_field_iva(row, status) {
}

function displayChange_field_imp_consumo(row, status) {
}

function displayChange_field_sobretasa(row, status) {
}

function displayChange_field_dscto_condicionado(row, status) {
}

function displayChange_field_total(row, status) {
}

function displayChange_field_letras(row, status) {
}

function displayChange_field_virtual_art(row, status) {
}

function displayChange_field_exs(row, status) {
}

function displayChange_field_und_virtual(row, status) {
}

function displayChange_field_virtual_cant(row, status) {
}

function displayChange_field_virtual_valor(row, status) {
}

function displayChange_field_virtual_dscto(row, status) {
}

function displayChange_field_virtual_color(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_virtual_color__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_virtual_color" + row).select2("destroy");
		}
		scJQSelect2Add(row, "virtual_color");
	}
}

function displayChange_field_virtual_lote(row, status) {
}

function displayChange_field_virtual_fechav(row, status) {
}

function displayChange_field_boton_insertar(row, status) {
}

function displayChange_field_detalle_causa(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_detalle_remisiones_compra")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_detalle_remisiones_compra")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_descripcion_mov(row, status) {
}

function displayChange_field_prefijo(row, status) {
}

function displayChange_field_ofsolicita(row, status) {
}

function displayChange_field_usuariocausacion(row, status) {
}

function displayChange_field_ccostos(row, status) {
}

function displayChange_field_pedido(row, status) {
}

function displayChange_field_flete(row, status) {
}

function displayChange_field_ivaflete(row, status) {
}

function displayChange_field_rete_flete(row, status) {
}

function displayChange_field_flete_contra(row, status) {
}

function displayChange_field_identificaoc(row, status) {
}

function displayChange_field_seguro(row, status) {
}

function displayChange_field_ivaseguro(row, status) {
}

function displayChange_field_rete_seguro(row, status) {
}

function displayChange_field_dpp(row, status) {
}

function displayChange_field_state(row, status) {
}

function displayChange_field_acarreos(row, status) {
}

function displayChange_field_iva_acarreo(row, status) {
}

function displayChange_field_rete_acarreo(row, status) {
}

function displayChange_field_id(row, status) {
}

function displayChange_field_estado(row, status) {
}

function displayChange_field_iva_costo(row, status) {
}

function displayChange_field_flete_en_costo(row, status) {
}

function displayChange_field_saldo_credito(row, status) {
}

function scRecreateSelect2() {
	displayChange_field_subcentro("all", "on");
	displayChange_field_virtual_color("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_remisiones_compra_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(25);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_facturap" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_facturap" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      setTimeout(function() { do_ajax_remisiones_compra_validate_fecha_facturap(iSeqRow); }, 200);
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
  $("#id_sc_field_virtual_fechav" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_virtual_fechav" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_remisiones_compra_validate_virtual_fechav(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['virtual_fechav']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'remisiones_compra')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "virtual_color" == specificField) {
    scJQSelect2Add_virtual_color(seqRow);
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

function scJQSelect2Add_virtual_color(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_virtual_color_obj" : "#id_sc_field_virtual_color" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_virtual_color_obj',
      dropdownCssClass: 'css_virtual_color_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_virtual_color) { displayChange_field_virtual_color(iLine, "on"); } }, 150);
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

