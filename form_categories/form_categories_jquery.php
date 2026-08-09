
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
      case 'linea_negocio':
      case 'grupo_tipo':
      case 'nombre':
      case 'cod_interno':
      case 'control_inv':
      case 'manejo_contol_inv':
      case 'impuesto_bolsa':
      case 'excluido':
      case 'ocultar_venta':
      case 'g_gastos':
      case 'descripcion':
        sc_exib_ocult_pag('form_categories_form0');
        break;
      case 'retegrupo':
      case 'retefuente_compras':
      case 'iva_compra':
      case 'aux_iva_compras':
      case 'base_grav_sinflecomp':
      case 'imp_consumo_compra':
      case 'sob_tasa_compra':
      case 'impuestos_compra':
      case 'retegrupo_vta':
      case 'retefuente_vta':
      case 'iva_grupo':
      case 'aux_iva_ventas':
      case 'base_grav_ventas':
      case 'costos_grava_ventas':
      case 'inv_costvta_grav':
      case 'otros_imp_ventas':
      case 'otros_imp_ventas2':
      case 'impuestos_venta':
        sc_exib_ocult_pag('form_categories_form1');
        break;
      case 'rete_dev_compra':
      case 'retefuente_compdev':
      case 'iva_dev_compra':
      case 'aux_iva_comprasdev':
      case 'base_grav_sinflecompdev':
      case 'imp_consumo_devcompra':
      case 'sob_tasa_devcompra':
      case 'impuestos_devcompra':
      case 'retegrupo_dev':
      case 'retefuente_vtadev':
      case 'iva_dev':
      case 'aux_iva_devventas':
      case 'base_grav_ventasdev':
      case 'costos_grava_ventasdev':
      case 'inv_costvta_gravdev':
      case 'otros_imp_dev':
      case 'otros_imp_dev2':
        sc_exib_ocult_pag('form_categories_form2');
        break;
      case 'cuenta_consumo':
      case 'idgrupo_aux':
      case 'base_gastos_compra':
        sc_exib_ocult_pag('form_categories_form3');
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
  scEventControl_data["linea_negocio" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_tipo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cod_interno" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["control_inv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["manejo_contol_inv" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuesto_bolsa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["excluido" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ocultar_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["g_gastos" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["descripcion" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retegrupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente_compras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_iva_compras" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_grav_sinflecomp" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imp_consumo_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sob_tasa_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuestos_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retegrupo_vta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente_vta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_iva_ventas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_grav_ventas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["costos_grava_ventas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inv_costvta_grav" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_imp_ventas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_imp_ventas2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuestos_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["rete_dev_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente_compdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_dev_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_iva_comprasdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_grav_sinflecompdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["imp_consumo_devcompra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sob_tasa_devcompra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["impuestos_devcompra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retegrupo_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["retefuente_vtadev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["iva_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["aux_iva_devventas" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_grav_ventasdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["costos_grava_ventasdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inv_costvta_gravdev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_imp_dev" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["otros_imp_dev2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cuenta_consumo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["idgrupo_aux" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["base_gastos_compra" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["linea_negocio" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["linea_negocio" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_tipo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_tipo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cod_interno" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cod_interno" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["control_inv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["control_inv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["manejo_contol_inv" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["manejo_contol_inv" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuesto_bolsa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuesto_bolsa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["excluido" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["excluido" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ocultar_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ocultar_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["g_gastos" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["g_gastos" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["descripcion" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retegrupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retegrupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente_compras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente_compras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_compras" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_compras" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_grav_sinflecomp" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_grav_sinflecomp" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retegrupo_vta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retegrupo_vta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente_vta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente_vta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_ventas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_ventas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_grav_ventas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_grav_ventas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["costos_grava_ventas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["costos_grava_ventas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inv_costvta_grav" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inv_costvta_grav" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["rete_dev_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["rete_dev_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente_compdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente_compdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_dev_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_dev_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_comprasdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_comprasdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_grav_sinflecompdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_grav_sinflecompdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_devcompra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_devcompra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_devcompra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_devcompra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["impuestos_devcompra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["impuestos_devcompra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retegrupo_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retegrupo_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["retefuente_vtadev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["retefuente_vtadev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["iva_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["iva_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_devventas" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["aux_iva_devventas" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_grav_ventasdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_grav_ventasdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["costos_grava_ventasdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["costos_grava_ventasdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inv_costvta_gravdev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inv_costvta_gravdev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_dev" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_dev" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_dev2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_dev2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cuenta_consumo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cuenta_consumo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["idgrupo_aux" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["idgrupo_aux" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["base_gastos_compra" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["base_gastos_compra" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_ventas2" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["otros_imp_dev2" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_compra" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["imp_consumo_devcompra" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_compra" + iSeqRow]["autocomp"]) {
    return true;
  }
  if (scEventControl_data["sob_tasa_devcompra" + iSeqRow]["autocomp"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("linea_negocio" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo_tipo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("manejo_contol_inv" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retegrupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retefuente_compras" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("aux_iva_compras" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("base_grav_sinflecomp" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retegrupo_vta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retefuente_vta" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_grupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("aux_iva_ventas" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("base_grav_ventas" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("costos_grava_ventas" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("inv_costvta_grav" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("rete_dev_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retefuente_compdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_dev_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("aux_iva_comprasdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("base_grav_sinflecompdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retegrupo_dev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("retefuente_vtadev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("iva_dev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("aux_iva_devventas" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("base_grav_ventasdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("costos_grava_ventasdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("inv_costvta_gravdev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("otros_imp_dev" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cuenta_consumo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("idgrupo_aux" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("base_gastos_compra" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("cod_interno" + iSeq == fieldName) {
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
  $('#id_sc_field_idgrupo' + iSeqRow).bind('change', function() { sc_form_categories_idgrupo_onchange(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_categories_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_categories_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_categories_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_descripcion' + iSeqRow).bind('blur', function() { sc_form_categories_descripcion_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_categories_descripcion_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_categories_descripcion_onfocus(this, iSeqRow) });
  $('#id_sc_field_linea_negocio' + iSeqRow).bind('blur', function() { sc_form_categories_linea_negocio_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_categories_linea_negocio_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_categories_linea_negocio_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo' + iSeqRow).bind('change', function() { sc_form_categories_tipo_onchange(this, iSeqRow) });
  $('#id_sc_field_base_grav_ventas' + iSeqRow).bind('blur', function() { sc_form_categories_base_grav_ventas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_categories_base_grav_ventas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_categories_base_grav_ventas_onfocus(this, iSeqRow) });
  $('#id_sc_field_costos_grava_ventas' + iSeqRow).bind('blur', function() { sc_form_categories_costos_grava_ventas_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_categories_costos_grava_ventas_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_categories_costos_grava_ventas_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_grav_sinflecomp' + iSeqRow).bind('blur', function() { sc_form_categories_base_grav_sinflecomp_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_categories_base_grav_sinflecomp_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_categories_base_grav_sinflecomp_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente_compras' + iSeqRow).bind('blur', function() { sc_form_categories_retefuente_compras_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_retefuente_compras_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_retefuente_compras_onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_iva_compras' + iSeqRow).bind('blur', function() { sc_form_categories_aux_iva_compras_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_categories_aux_iva_compras_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_categories_aux_iva_compras_onfocus(this, iSeqRow) });
  $('#id_sc_field_inv_costvta_grav' + iSeqRow).bind('blur', function() { sc_form_categories_inv_costvta_grav_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_categories_inv_costvta_grav_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_categories_inv_costvta_grav_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_grav_ventasdev' + iSeqRow).bind('blur', function() { sc_form_categories_base_grav_ventasdev_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_categories_base_grav_ventasdev_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_categories_base_grav_ventasdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_costos_grava_ventasdev' + iSeqRow).bind('blur', function() { sc_form_categories_costos_grava_ventasdev_onblur(this, iSeqRow) })
                                                    .bind('change', function() { sc_form_categories_costos_grava_ventasdev_onchange(this, iSeqRow) })
                                                    .bind('focus', function() { sc_form_categories_costos_grava_ventasdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_grav_sinflecompdev' + iSeqRow).bind('blur', function() { sc_form_categories_base_grav_sinflecompdev_onblur(this, iSeqRow) })
                                                     .bind('change', function() { sc_form_categories_base_grav_sinflecompdev_onchange(this, iSeqRow) })
                                                     .bind('focus', function() { sc_form_categories_base_grav_sinflecompdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente_compdev' + iSeqRow).bind('blur', function() { sc_form_categories_retefuente_compdev_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_retefuente_compdev_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_retefuente_compdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_iva_comprasdev' + iSeqRow).bind('blur', function() { sc_form_categories_aux_iva_comprasdev_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_aux_iva_comprasdev_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_aux_iva_comprasdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_inv_costvta_gravdev' + iSeqRow).bind('blur', function() { sc_form_categories_inv_costvta_gravdev_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_categories_inv_costvta_gravdev_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_categories_inv_costvta_gravdev_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_grupo' + iSeqRow).bind('blur', function() { sc_form_categories_iva_grupo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_categories_iva_grupo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_categories_iva_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_retegrupo' + iSeqRow).bind('blur', function() { sc_form_categories_retegrupo_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_categories_retegrupo_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_categories_retegrupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_retegrupo' + iSeqRow).bind('change', function() { sc_form_categories_base_retegrupo_onchange(this, iSeqRow) });
  $('#id_sc_field_aux_iva_ventas' + iSeqRow).bind('blur', function() { sc_form_categories_aux_iva_ventas_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_aux_iva_ventas_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_aux_iva_ventas_onfocus(this, iSeqRow) });
  $('#id_sc_field_aux_iva_devventas' + iSeqRow).bind('blur', function() { sc_form_categories_aux_iva_devventas_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_categories_aux_iva_devventas_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_categories_aux_iva_devventas_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente_vta' + iSeqRow).bind('blur', function() { sc_form_categories_retefuente_vta_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_retefuente_vta_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_retefuente_vta_onfocus(this, iSeqRow) });
  $('#id_sc_field_retefuente_vtadev' + iSeqRow).bind('blur', function() { sc_form_categories_retefuente_vtadev_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_categories_retefuente_vtadev_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_categories_retefuente_vtadev_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_tipo' + iSeqRow).bind('blur', function() { sc_form_categories_grupo_tipo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_categories_grupo_tipo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_categories_grupo_tipo_onfocus(this, iSeqRow) });
  $('#id_sc_field_retegrupo_vta' + iSeqRow).bind('blur', function() { sc_form_categories_retegrupo_vta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_categories_retegrupo_vta_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_categories_retegrupo_vta_onfocus(this, iSeqRow) });
  $('#id_sc_field_retegrupo_dev' + iSeqRow).bind('blur', function() { sc_form_categories_retegrupo_dev_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_categories_retegrupo_dev_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_categories_retegrupo_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_compra' + iSeqRow).bind('blur', function() { sc_form_categories_iva_compra_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_categories_iva_compra_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_categories_iva_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_dev' + iSeqRow).bind('blur', function() { sc_form_categories_iva_dev_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_categories_iva_dev_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_categories_iva_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_rete_dev_compra' + iSeqRow).bind('blur', function() { sc_form_categories_rete_dev_compra_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_categories_rete_dev_compra_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_categories_rete_dev_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_iva_dev_compra' + iSeqRow).bind('blur', function() { sc_form_categories_iva_dev_compra_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_iva_dev_compra_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_iva_dev_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_imp_ventas' + iSeqRow).bind('blur', function() { sc_form_categories_otros_imp_ventas_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_categories_otros_imp_ventas_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_categories_otros_imp_ventas_onfocus(this, iSeqRow) });
  $('#id_sc_field_cod_interno' + iSeqRow).bind('blur', function() { sc_form_categories_cod_interno_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_categories_cod_interno_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_categories_cod_interno_onfocus(this, iSeqRow) });
  $('#id_sc_field_control_inv' + iSeqRow).bind('blur', function() { sc_form_categories_control_inv_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_categories_control_inv_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_categories_control_inv_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuesto_bolsa' + iSeqRow).bind('blur', function() { sc_form_categories_impuesto_bolsa_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_impuesto_bolsa_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_impuesto_bolsa_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_imp_dev' + iSeqRow).bind('blur', function() { sc_form_categories_otros_imp_dev_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_categories_otros_imp_dev_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_categories_otros_imp_dev_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_imp_ventas2' + iSeqRow).bind('blur', function() { sc_form_categories_otros_imp_ventas2_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_categories_otros_imp_ventas2_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_categories_otros_imp_ventas2_onfocus(this, iSeqRow) });
  $('#id_sc_field_otros_imp_dev2' + iSeqRow).bind('blur', function() { sc_form_categories_otros_imp_dev2_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_otros_imp_dev2_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_otros_imp_dev2_onfocus(this, iSeqRow) });
  $('#id_sc_field_imp_consumo_compra' + iSeqRow).bind('blur', function() { sc_form_categories_imp_consumo_compra_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_imp_consumo_compra_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_imp_consumo_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_imp_consumo_devcompra' + iSeqRow).bind('blur', function() { sc_form_categories_imp_consumo_devcompra_onblur(this, iSeqRow) })
                                                   .bind('change', function() { sc_form_categories_imp_consumo_devcompra_onchange(this, iSeqRow) })
                                                   .bind('focus', function() { sc_form_categories_imp_consumo_devcompra_onfocus(this, iSeqRow) });
  $('#id_sc_field_sob_tasa_compra' + iSeqRow).bind('blur', function() { sc_form_categories_sob_tasa_compra_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_categories_sob_tasa_compra_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_categories_sob_tasa_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_sob_tasa_devcompra' + iSeqRow).bind('blur', function() { sc_form_categories_sob_tasa_devcompra_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_sob_tasa_devcompra_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_sob_tasa_devcompra_onfocus(this, iSeqRow) });
  $('#id_sc_field_manejo_contol_inv' + iSeqRow).bind('blur', function() { sc_form_categories_manejo_contol_inv_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_categories_manejo_contol_inv_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_categories_manejo_contol_inv_onfocus(this, iSeqRow) });
  $('#id_sc_field_excluido' + iSeqRow).bind('blur', function() { sc_form_categories_excluido_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_categories_excluido_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_categories_excluido_onfocus(this, iSeqRow) });
  $('#id_sc_field_ocultar_venta' + iSeqRow).bind('blur', function() { sc_form_categories_ocultar_venta_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_categories_ocultar_venta_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_categories_ocultar_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos_compra' + iSeqRow).bind('blur', function() { sc_form_categories_impuestos_compra_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_categories_impuestos_compra_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_categories_impuestos_compra_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos_devcompra' + iSeqRow).bind('blur', function() { sc_form_categories_impuestos_devcompra_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_form_categories_impuestos_devcompra_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_form_categories_impuestos_devcompra_onfocus(this, iSeqRow) });
  $('#id_sc_field_impuestos_venta' + iSeqRow).bind('blur', function() { sc_form_categories_impuestos_venta_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_categories_impuestos_venta_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_categories_impuestos_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_g_gastos' + iSeqRow).bind('blur', function() { sc_form_categories_g_gastos_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_categories_g_gastos_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_categories_g_gastos_onfocus(this, iSeqRow) });
  $('#id_sc_field_cuenta_consumo' + iSeqRow).bind('blur', function() { sc_form_categories_cuenta_consumo_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_categories_cuenta_consumo_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_categories_cuenta_consumo_onfocus(this, iSeqRow) });
  $('#id_sc_field_idgrupo_aux' + iSeqRow).bind('blur', function() { sc_form_categories_idgrupo_aux_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_categories_idgrupo_aux_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_categories_idgrupo_aux_onfocus(this, iSeqRow) });
  $('#id_sc_field_base_gastos_compra' + iSeqRow).bind('blur', function() { sc_form_categories_base_gastos_compra_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_form_categories_base_gastos_compra_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_form_categories_base_gastos_compra_onfocus(this, iSeqRow) });
  $('.sc-ui-radio-control_inv' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-impuesto_bolsa' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-excluido' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-ocultar_venta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-g_gastos' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-impuestos_compra' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-impuestos_venta' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-impuestos_devcompra' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_categories_idgrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_categories_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_descripcion_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_descripcion();
  scCssBlur(oThis);
}

function sc_form_categories_descripcion_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_descripcion_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_linea_negocio_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_linea_negocio();
  scCssBlur(oThis);
}

function sc_form_categories_linea_negocio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_linea_negocio_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_grav_ventas_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_base_grav_ventas();
  scCssBlur(oThis);
}

function sc_form_categories_base_grav_ventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_grav_ventas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_costos_grava_ventas_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_costos_grava_ventas();
  scCssBlur(oThis);
}

function sc_form_categories_costos_grava_ventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_costos_grava_ventas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_base_grav_sinflecomp_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_base_grav_sinflecomp();
  scCssBlur(oThis);
}

function sc_form_categories_base_grav_sinflecomp_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_grav_sinflecomp_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retefuente_compras_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retefuente_compras();
  scCssBlur(oThis);
}

function sc_form_categories_retefuente_compras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_retefuente_compras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_aux_iva_compras_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_aux_iva_compras();
  scCssBlur(oThis);
}

function sc_form_categories_aux_iva_compras_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_aux_iva_compras_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_inv_costvta_grav_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_inv_costvta_grav();
  scCssBlur(oThis);
}

function sc_form_categories_inv_costvta_grav_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_inv_costvta_grav_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_base_grav_ventasdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_base_grav_ventasdev();
  scCssBlur(oThis);
}

function sc_form_categories_base_grav_ventasdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_grav_ventasdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_costos_grava_ventasdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_costos_grava_ventasdev();
  scCssBlur(oThis);
}

function sc_form_categories_costos_grava_ventasdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_costos_grava_ventasdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_base_grav_sinflecompdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_base_grav_sinflecompdev();
  scCssBlur(oThis);
}

function sc_form_categories_base_grav_sinflecompdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_grav_sinflecompdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retefuente_compdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retefuente_compdev();
  scCssBlur(oThis);
}

function sc_form_categories_retefuente_compdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_retefuente_compdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_aux_iva_comprasdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_aux_iva_comprasdev();
  scCssBlur(oThis);
}

function sc_form_categories_aux_iva_comprasdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_aux_iva_comprasdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_inv_costvta_gravdev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_inv_costvta_gravdev();
  scCssBlur(oThis);
}

function sc_form_categories_inv_costvta_gravdev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_inv_costvta_gravdev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_iva_grupo_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_iva_grupo();
  scCssBlur(oThis);
}

function sc_form_categories_iva_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_iva_grupo();
}

function sc_form_categories_iva_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retegrupo_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retegrupo();
  scCssBlur(oThis);
}

function sc_form_categories_retegrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_retegrupo();
}

function sc_form_categories_retegrupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_base_retegrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_aux_iva_ventas_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_aux_iva_ventas();
  scCssBlur(oThis);
}

function sc_form_categories_aux_iva_ventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_aux_iva_ventas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_aux_iva_devventas_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_aux_iva_devventas();
  scCssBlur(oThis);
}

function sc_form_categories_aux_iva_devventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_aux_iva_devventas_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retefuente_vta_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retefuente_vta();
  scCssBlur(oThis);
}

function sc_form_categories_retefuente_vta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_retefuente_vta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retefuente_vtadev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retefuente_vtadev();
  scCssBlur(oThis);
}

function sc_form_categories_retefuente_vtadev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_retefuente_vtadev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_grupo_tipo_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_grupo_tipo();
  scCssBlur(oThis);
}

function sc_form_categories_grupo_tipo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_grupo_tipo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retegrupo_vta_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retegrupo_vta();
  scCssBlur(oThis);
}

function sc_form_categories_retegrupo_vta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_retegrupo_vta();
}

function sc_form_categories_retegrupo_vta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_retegrupo_dev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_retegrupo_dev();
  scCssBlur(oThis);
}

function sc_form_categories_retegrupo_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_retegrupo_dev();
}

function sc_form_categories_retegrupo_dev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_iva_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_iva_compra();
  scCssBlur(oThis);
}

function sc_form_categories_iva_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_iva_compra();
}

function sc_form_categories_iva_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_iva_dev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_iva_dev();
  scCssBlur(oThis);
}

function sc_form_categories_iva_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_iva_dev();
}

function sc_form_categories_iva_dev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_rete_dev_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_rete_dev_compra();
  scCssBlur(oThis);
}

function sc_form_categories_rete_dev_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_rete_dev_compra();
}

function sc_form_categories_rete_dev_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_iva_dev_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_iva_dev_compra();
  scCssBlur(oThis);
}

function sc_form_categories_iva_dev_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_refresh_iva_dev_compra();
}

function sc_form_categories_iva_dev_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_otros_imp_ventas_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_otros_imp_ventas();
  scCssBlur(oThis);
}

function sc_form_categories_otros_imp_ventas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_otros_imp_ventas_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_cod_interno_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_cod_interno();
  scCssBlur(oThis);
}

function sc_form_categories_cod_interno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_categories_event_cod_interno_onchange();
}

function sc_form_categories_cod_interno_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_control_inv_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_control_inv();
  scCssBlur(oThis);
}

function sc_form_categories_control_inv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_control_inv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_impuesto_bolsa_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_impuesto_bolsa();
  scCssBlur(oThis);
}

function sc_form_categories_impuesto_bolsa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_impuesto_bolsa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_otros_imp_dev_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_otros_imp_dev();
  scCssBlur(oThis);
}

function sc_form_categories_otros_imp_dev_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_otros_imp_dev_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_otros_imp_ventas2_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_otros_imp_ventas2();
  scCssBlur(oThis);
}

function sc_form_categories_otros_imp_ventas2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_otros_imp_ventas2_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_otros_imp_dev2_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_otros_imp_dev2();
  scCssBlur(oThis);
}

function sc_form_categories_otros_imp_dev2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_otros_imp_dev2_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_imp_consumo_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_imp_consumo_compra();
  scCssBlur(oThis);
}

function sc_form_categories_imp_consumo_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_imp_consumo_compra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_imp_consumo_devcompra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_imp_consumo_devcompra();
  scCssBlur(oThis);
}

function sc_form_categories_imp_consumo_devcompra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_imp_consumo_devcompra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_sob_tasa_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_sob_tasa_compra();
  scCssBlur(oThis);
}

function sc_form_categories_sob_tasa_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_sob_tasa_compra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_sob_tasa_devcompra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_sob_tasa_devcompra();
  scCssBlur(oThis);
}

function sc_form_categories_sob_tasa_devcompra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_sob_tasa_devcompra_onfocus(oThis, iSeqRow) {
  scCssFocus(oThis);
}

function sc_form_categories_manejo_contol_inv_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_manejo_contol_inv();
  scCssBlur(oThis);
}

function sc_form_categories_manejo_contol_inv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_manejo_contol_inv_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_excluido_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_excluido();
  scCssBlur(oThis);
}

function sc_form_categories_excluido_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_excluido_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_ocultar_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_ocultar_venta();
  scCssBlur(oThis);
}

function sc_form_categories_ocultar_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_ocultar_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_impuestos_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_impuestos_compra();
  scCssBlur(oThis);
}

function sc_form_categories_impuestos_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_impuestos_compra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_impuestos_devcompra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_impuestos_devcompra();
  scCssBlur(oThis);
}

function sc_form_categories_impuestos_devcompra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_impuestos_devcompra_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_impuestos_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_impuestos_venta();
  scCssBlur(oThis);
}

function sc_form_categories_impuestos_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_impuestos_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_g_gastos_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_g_gastos();
  scCssBlur(oThis);
}

function sc_form_categories_g_gastos_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_g_gastos_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_cuenta_consumo_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_cuenta_consumo();
  scCssBlur(oThis);
}

function sc_form_categories_cuenta_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_cuenta_consumo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_idgrupo_aux_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_idgrupo_aux();
  scCssBlur(oThis);
}

function sc_form_categories_idgrupo_aux_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_idgrupo_aux_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_categories_base_gastos_compra_onblur(oThis, iSeqRow) {
  do_ajax_form_categories_validate_base_gastos_compra();
  scCssBlur(oThis);
}

function sc_form_categories_base_gastos_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_categories_base_gastos_compra_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_1(status) {
	displayChange_block("2", status);
	displayChange_block("3", status);
}

function displayChange_page_2(status) {
	displayChange_block("4", status);
	displayChange_block("5", status);
}

function displayChange_page_3(status) {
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
	displayChange_field("linea_negocio", "", status);
	displayChange_field("grupo_tipo", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("cod_interno", "", status);
	displayChange_field("control_inv", "", status);
	displayChange_field("manejo_contol_inv", "", status);
	displayChange_field("impuesto_bolsa", "", status);
	displayChange_field("excluido", "", status);
	displayChange_field("ocultar_venta", "", status);
	displayChange_field("g_gastos", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("descripcion", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("retegrupo", "", status);
	displayChange_field("retefuente_compras", "", status);
	displayChange_field("iva_compra", "", status);
	displayChange_field("aux_iva_compras", "", status);
	displayChange_field("base_grav_sinflecomp", "", status);
	displayChange_field("imp_consumo_compra", "", status);
	displayChange_field("sob_tasa_compra", "", status);
	displayChange_field("impuestos_compra", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("retegrupo_vta", "", status);
	displayChange_field("retefuente_vta", "", status);
	displayChange_field("iva_grupo", "", status);
	displayChange_field("aux_iva_ventas", "", status);
	displayChange_field("base_grav_ventas", "", status);
	displayChange_field("costos_grava_ventas", "", status);
	displayChange_field("inv_costvta_grav", "", status);
	displayChange_field("otros_imp_ventas", "", status);
	displayChange_field("otros_imp_ventas2", "", status);
	displayChange_field("impuestos_venta", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("rete_dev_compra", "", status);
	displayChange_field("retefuente_compdev", "", status);
	displayChange_field("iva_dev_compra", "", status);
	displayChange_field("aux_iva_comprasdev", "", status);
	displayChange_field("base_grav_sinflecompdev", "", status);
	displayChange_field("imp_consumo_devcompra", "", status);
	displayChange_field("sob_tasa_devcompra", "", status);
	displayChange_field("impuestos_devcompra", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("retegrupo_dev", "", status);
	displayChange_field("retefuente_vtadev", "", status);
	displayChange_field("iva_dev", "", status);
	displayChange_field("aux_iva_devventas", "", status);
	displayChange_field("base_grav_ventasdev", "", status);
	displayChange_field("costos_grava_ventasdev", "", status);
	displayChange_field("inv_costvta_gravdev", "", status);
	displayChange_field("otros_imp_dev", "", status);
	displayChange_field("otros_imp_dev2", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("cuenta_consumo", "", status);
	displayChange_field("idgrupo_aux", "", status);
	displayChange_field("base_gastos_compra", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_linea_negocio(row, status);
	displayChange_field_grupo_tipo(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_cod_interno(row, status);
	displayChange_field_control_inv(row, status);
	displayChange_field_manejo_contol_inv(row, status);
	displayChange_field_impuesto_bolsa(row, status);
	displayChange_field_excluido(row, status);
	displayChange_field_ocultar_venta(row, status);
	displayChange_field_g_gastos(row, status);
	displayChange_field_descripcion(row, status);
	displayChange_field_retegrupo(row, status);
	displayChange_field_retefuente_compras(row, status);
	displayChange_field_iva_compra(row, status);
	displayChange_field_aux_iva_compras(row, status);
	displayChange_field_base_grav_sinflecomp(row, status);
	displayChange_field_imp_consumo_compra(row, status);
	displayChange_field_sob_tasa_compra(row, status);
	displayChange_field_impuestos_compra(row, status);
	displayChange_field_retegrupo_vta(row, status);
	displayChange_field_retefuente_vta(row, status);
	displayChange_field_iva_grupo(row, status);
	displayChange_field_aux_iva_ventas(row, status);
	displayChange_field_base_grav_ventas(row, status);
	displayChange_field_costos_grava_ventas(row, status);
	displayChange_field_inv_costvta_grav(row, status);
	displayChange_field_otros_imp_ventas(row, status);
	displayChange_field_otros_imp_ventas2(row, status);
	displayChange_field_impuestos_venta(row, status);
	displayChange_field_rete_dev_compra(row, status);
	displayChange_field_retefuente_compdev(row, status);
	displayChange_field_iva_dev_compra(row, status);
	displayChange_field_aux_iva_comprasdev(row, status);
	displayChange_field_base_grav_sinflecompdev(row, status);
	displayChange_field_imp_consumo_devcompra(row, status);
	displayChange_field_sob_tasa_devcompra(row, status);
	displayChange_field_impuestos_devcompra(row, status);
	displayChange_field_retegrupo_dev(row, status);
	displayChange_field_retefuente_vtadev(row, status);
	displayChange_field_iva_dev(row, status);
	displayChange_field_aux_iva_devventas(row, status);
	displayChange_field_base_grav_ventasdev(row, status);
	displayChange_field_costos_grava_ventasdev(row, status);
	displayChange_field_inv_costvta_gravdev(row, status);
	displayChange_field_otros_imp_dev(row, status);
	displayChange_field_otros_imp_dev2(row, status);
	displayChange_field_cuenta_consumo(row, status);
	displayChange_field_idgrupo_aux(row, status);
	displayChange_field_base_gastos_compra(row, status);
}

function displayChange_field(field, row, status) {
	if ("linea_negocio" == field) {
		displayChange_field_linea_negocio(row, status);
	}
	if ("grupo_tipo" == field) {
		displayChange_field_grupo_tipo(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("cod_interno" == field) {
		displayChange_field_cod_interno(row, status);
	}
	if ("control_inv" == field) {
		displayChange_field_control_inv(row, status);
	}
	if ("manejo_contol_inv" == field) {
		displayChange_field_manejo_contol_inv(row, status);
	}
	if ("impuesto_bolsa" == field) {
		displayChange_field_impuesto_bolsa(row, status);
	}
	if ("excluido" == field) {
		displayChange_field_excluido(row, status);
	}
	if ("ocultar_venta" == field) {
		displayChange_field_ocultar_venta(row, status);
	}
	if ("g_gastos" == field) {
		displayChange_field_g_gastos(row, status);
	}
	if ("descripcion" == field) {
		displayChange_field_descripcion(row, status);
	}
	if ("retegrupo" == field) {
		displayChange_field_retegrupo(row, status);
	}
	if ("retefuente_compras" == field) {
		displayChange_field_retefuente_compras(row, status);
	}
	if ("iva_compra" == field) {
		displayChange_field_iva_compra(row, status);
	}
	if ("aux_iva_compras" == field) {
		displayChange_field_aux_iva_compras(row, status);
	}
	if ("base_grav_sinflecomp" == field) {
		displayChange_field_base_grav_sinflecomp(row, status);
	}
	if ("imp_consumo_compra" == field) {
		displayChange_field_imp_consumo_compra(row, status);
	}
	if ("sob_tasa_compra" == field) {
		displayChange_field_sob_tasa_compra(row, status);
	}
	if ("impuestos_compra" == field) {
		displayChange_field_impuestos_compra(row, status);
	}
	if ("retegrupo_vta" == field) {
		displayChange_field_retegrupo_vta(row, status);
	}
	if ("retefuente_vta" == field) {
		displayChange_field_retefuente_vta(row, status);
	}
	if ("iva_grupo" == field) {
		displayChange_field_iva_grupo(row, status);
	}
	if ("aux_iva_ventas" == field) {
		displayChange_field_aux_iva_ventas(row, status);
	}
	if ("base_grav_ventas" == field) {
		displayChange_field_base_grav_ventas(row, status);
	}
	if ("costos_grava_ventas" == field) {
		displayChange_field_costos_grava_ventas(row, status);
	}
	if ("inv_costvta_grav" == field) {
		displayChange_field_inv_costvta_grav(row, status);
	}
	if ("otros_imp_ventas" == field) {
		displayChange_field_otros_imp_ventas(row, status);
	}
	if ("otros_imp_ventas2" == field) {
		displayChange_field_otros_imp_ventas2(row, status);
	}
	if ("impuestos_venta" == field) {
		displayChange_field_impuestos_venta(row, status);
	}
	if ("rete_dev_compra" == field) {
		displayChange_field_rete_dev_compra(row, status);
	}
	if ("retefuente_compdev" == field) {
		displayChange_field_retefuente_compdev(row, status);
	}
	if ("iva_dev_compra" == field) {
		displayChange_field_iva_dev_compra(row, status);
	}
	if ("aux_iva_comprasdev" == field) {
		displayChange_field_aux_iva_comprasdev(row, status);
	}
	if ("base_grav_sinflecompdev" == field) {
		displayChange_field_base_grav_sinflecompdev(row, status);
	}
	if ("imp_consumo_devcompra" == field) {
		displayChange_field_imp_consumo_devcompra(row, status);
	}
	if ("sob_tasa_devcompra" == field) {
		displayChange_field_sob_tasa_devcompra(row, status);
	}
	if ("impuestos_devcompra" == field) {
		displayChange_field_impuestos_devcompra(row, status);
	}
	if ("retegrupo_dev" == field) {
		displayChange_field_retegrupo_dev(row, status);
	}
	if ("retefuente_vtadev" == field) {
		displayChange_field_retefuente_vtadev(row, status);
	}
	if ("iva_dev" == field) {
		displayChange_field_iva_dev(row, status);
	}
	if ("aux_iva_devventas" == field) {
		displayChange_field_aux_iva_devventas(row, status);
	}
	if ("base_grav_ventasdev" == field) {
		displayChange_field_base_grav_ventasdev(row, status);
	}
	if ("costos_grava_ventasdev" == field) {
		displayChange_field_costos_grava_ventasdev(row, status);
	}
	if ("inv_costvta_gravdev" == field) {
		displayChange_field_inv_costvta_gravdev(row, status);
	}
	if ("otros_imp_dev" == field) {
		displayChange_field_otros_imp_dev(row, status);
	}
	if ("otros_imp_dev2" == field) {
		displayChange_field_otros_imp_dev2(row, status);
	}
	if ("cuenta_consumo" == field) {
		displayChange_field_cuenta_consumo(row, status);
	}
	if ("idgrupo_aux" == field) {
		displayChange_field_idgrupo_aux(row, status);
	}
	if ("base_gastos_compra" == field) {
		displayChange_field_base_gastos_compra(row, status);
	}
}

function displayChange_field_linea_negocio(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_linea_negocio__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_linea_negocio" + row).select2("destroy");
		}
		scJQSelect2Add(row, "linea_negocio");
	}
}

function displayChange_field_grupo_tipo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_grupo_tipo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_grupo_tipo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "grupo_tipo");
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_cod_interno(row, status) {
}

function displayChange_field_control_inv(row, status) {
}

function displayChange_field_manejo_contol_inv(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_manejo_contol_inv__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_manejo_contol_inv" + row).select2("destroy");
		}
		scJQSelect2Add(row, "manejo_contol_inv");
	}
}

function displayChange_field_impuesto_bolsa(row, status) {
}

function displayChange_field_excluido(row, status) {
}

function displayChange_field_ocultar_venta(row, status) {
}

function displayChange_field_g_gastos(row, status) {
}

function displayChange_field_descripcion(row, status) {
}

function displayChange_field_retegrupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retegrupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retegrupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retegrupo");
	}
}

function displayChange_field_retefuente_compras(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retefuente_compras__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retefuente_compras" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retefuente_compras");
	}
}

function displayChange_field_iva_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_compra");
	}
}

function displayChange_field_aux_iva_compras(row, status) {
}

function displayChange_field_base_grav_sinflecomp(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_base_grav_sinflecomp__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_base_grav_sinflecomp" + row).select2("destroy");
		}
		scJQSelect2Add(row, "base_grav_sinflecomp");
	}
}

function displayChange_field_imp_consumo_compra(row, status) {
}

function displayChange_field_sob_tasa_compra(row, status) {
}

function displayChange_field_impuestos_compra(row, status) {
}

function displayChange_field_retegrupo_vta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retegrupo_vta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retegrupo_vta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retegrupo_vta");
	}
}

function displayChange_field_retefuente_vta(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retefuente_vta__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retefuente_vta" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retefuente_vta");
	}
}

function displayChange_field_iva_grupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_grupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_grupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_grupo");
	}
}

function displayChange_field_aux_iva_ventas(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_aux_iva_ventas__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_aux_iva_ventas" + row).select2("destroy");
		}
		scJQSelect2Add(row, "aux_iva_ventas");
	}
}

function displayChange_field_base_grav_ventas(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_base_grav_ventas__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_base_grav_ventas" + row).select2("destroy");
		}
		scJQSelect2Add(row, "base_grav_ventas");
	}
}

function displayChange_field_costos_grava_ventas(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_costos_grava_ventas__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_costos_grava_ventas" + row).select2("destroy");
		}
		scJQSelect2Add(row, "costos_grava_ventas");
	}
}

function displayChange_field_inv_costvta_grav(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_inv_costvta_grav__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_inv_costvta_grav" + row).select2("destroy");
		}
		scJQSelect2Add(row, "inv_costvta_grav");
	}
}

function displayChange_field_otros_imp_ventas(row, status) {
}

function displayChange_field_otros_imp_ventas2(row, status) {
}

function displayChange_field_impuestos_venta(row, status) {
}

function displayChange_field_rete_dev_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_rete_dev_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_rete_dev_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "rete_dev_compra");
	}
}

function displayChange_field_retefuente_compdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retefuente_compdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retefuente_compdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retefuente_compdev");
	}
}

function displayChange_field_iva_dev_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_dev_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_dev_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_dev_compra");
	}
}

function displayChange_field_aux_iva_comprasdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_aux_iva_comprasdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_aux_iva_comprasdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "aux_iva_comprasdev");
	}
}

function displayChange_field_base_grav_sinflecompdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_base_grav_sinflecompdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_base_grav_sinflecompdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "base_grav_sinflecompdev");
	}
}

function displayChange_field_imp_consumo_devcompra(row, status) {
}

function displayChange_field_sob_tasa_devcompra(row, status) {
}

function displayChange_field_impuestos_devcompra(row, status) {
}

function displayChange_field_retegrupo_dev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retegrupo_dev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retegrupo_dev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retegrupo_dev");
	}
}

function displayChange_field_retefuente_vtadev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_retefuente_vtadev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_retefuente_vtadev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "retefuente_vtadev");
	}
}

function displayChange_field_iva_dev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_iva_dev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_iva_dev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "iva_dev");
	}
}

function displayChange_field_aux_iva_devventas(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_aux_iva_devventas__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_aux_iva_devventas" + row).select2("destroy");
		}
		scJQSelect2Add(row, "aux_iva_devventas");
	}
}

function displayChange_field_base_grav_ventasdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_base_grav_ventasdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_base_grav_ventasdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "base_grav_ventasdev");
	}
}

function displayChange_field_costos_grava_ventasdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_costos_grava_ventasdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_costos_grava_ventasdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "costos_grava_ventasdev");
	}
}

function displayChange_field_inv_costvta_gravdev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_inv_costvta_gravdev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_inv_costvta_gravdev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "inv_costvta_gravdev");
	}
}

function displayChange_field_otros_imp_dev(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_otros_imp_dev__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_otros_imp_dev" + row).select2("destroy");
		}
		scJQSelect2Add(row, "otros_imp_dev");
	}
}

function displayChange_field_otros_imp_dev2(row, status) {
}

function displayChange_field_cuenta_consumo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cuenta_consumo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cuenta_consumo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cuenta_consumo");
	}
}

function displayChange_field_idgrupo_aux(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_idgrupo_aux__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_idgrupo_aux" + row).select2("destroy");
		}
		scJQSelect2Add(row, "idgrupo_aux");
	}
}

function displayChange_field_base_gastos_compra(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_base_gastos_compra__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_base_gastos_compra" + row).select2("destroy");
		}
		scJQSelect2Add(row, "base_gastos_compra");
	}
}

function scRecreateSelect2() {
	displayChange_field_linea_negocio("all", "on");
	displayChange_field_grupo_tipo("all", "on");
	displayChange_field_manejo_contol_inv("all", "on");
	displayChange_field_retegrupo("all", "on");
	displayChange_field_retefuente_compras("all", "on");
	displayChange_field_iva_compra("all", "on");
	displayChange_field_base_grav_sinflecomp("all", "on");
	displayChange_field_retegrupo_vta("all", "on");
	displayChange_field_retefuente_vta("all", "on");
	displayChange_field_iva_grupo("all", "on");
	displayChange_field_aux_iva_ventas("all", "on");
	displayChange_field_base_grav_ventas("all", "on");
	displayChange_field_costos_grava_ventas("all", "on");
	displayChange_field_inv_costvta_grav("all", "on");
	displayChange_field_rete_dev_compra("all", "on");
	displayChange_field_retefuente_compdev("all", "on");
	displayChange_field_iva_dev_compra("all", "on");
	displayChange_field_aux_iva_comprasdev("all", "on");
	displayChange_field_base_grav_sinflecompdev("all", "on");
	displayChange_field_retegrupo_dev("all", "on");
	displayChange_field_retefuente_vtadev("all", "on");
	displayChange_field_iva_dev("all", "on");
	displayChange_field_aux_iva_devventas("all", "on");
	displayChange_field_base_grav_ventasdev("all", "on");
	displayChange_field_costos_grava_ventasdev("all", "on");
	displayChange_field_inv_costvta_gravdev("all", "on");
	displayChange_field_otros_imp_dev("all", "on");
	displayChange_field_cuenta_consumo("all", "on");
	displayChange_field_idgrupo_aux("all", "on");
	displayChange_field_base_gastos_compra("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_categories_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(23);
		}
	}
}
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
          top: trigger.offset().top - (info.height() - trigger.height()),
          left: trigger.offset().left - ((info.width() - trigger.width()) / 2),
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_categories')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "linea_negocio" == specificField) {
    scJQSelect2Add_linea_negocio(seqRow);
  }
  if (null == specificField || "grupo_tipo" == specificField) {
    scJQSelect2Add_grupo_tipo(seqRow);
  }
  if (null == specificField || "manejo_contol_inv" == specificField) {
    scJQSelect2Add_manejo_contol_inv(seqRow);
  }
  if (null == specificField || "retegrupo" == specificField) {
    scJQSelect2Add_retegrupo(seqRow);
  }
  if (null == specificField || "retefuente_compras" == specificField) {
    scJQSelect2Add_retefuente_compras(seqRow);
  }
  if (null == specificField || "iva_compra" == specificField) {
    scJQSelect2Add_iva_compra(seqRow);
  }
  if (null == specificField || "base_grav_sinflecomp" == specificField) {
    scJQSelect2Add_base_grav_sinflecomp(seqRow);
  }
  if (null == specificField || "retegrupo_vta" == specificField) {
    scJQSelect2Add_retegrupo_vta(seqRow);
  }
  if (null == specificField || "retefuente_vta" == specificField) {
    scJQSelect2Add_retefuente_vta(seqRow);
  }
  if (null == specificField || "iva_grupo" == specificField) {
    scJQSelect2Add_iva_grupo(seqRow);
  }
  if (null == specificField || "aux_iva_ventas" == specificField) {
    scJQSelect2Add_aux_iva_ventas(seqRow);
  }
  if (null == specificField || "base_grav_ventas" == specificField) {
    scJQSelect2Add_base_grav_ventas(seqRow);
  }
  if (null == specificField || "costos_grava_ventas" == specificField) {
    scJQSelect2Add_costos_grava_ventas(seqRow);
  }
  if (null == specificField || "inv_costvta_grav" == specificField) {
    scJQSelect2Add_inv_costvta_grav(seqRow);
  }
  if (null == specificField || "rete_dev_compra" == specificField) {
    scJQSelect2Add_rete_dev_compra(seqRow);
  }
  if (null == specificField || "retefuente_compdev" == specificField) {
    scJQSelect2Add_retefuente_compdev(seqRow);
  }
  if (null == specificField || "iva_dev_compra" == specificField) {
    scJQSelect2Add_iva_dev_compra(seqRow);
  }
  if (null == specificField || "aux_iva_comprasdev" == specificField) {
    scJQSelect2Add_aux_iva_comprasdev(seqRow);
  }
  if (null == specificField || "base_grav_sinflecompdev" == specificField) {
    scJQSelect2Add_base_grav_sinflecompdev(seqRow);
  }
  if (null == specificField || "retegrupo_dev" == specificField) {
    scJQSelect2Add_retegrupo_dev(seqRow);
  }
  if (null == specificField || "retefuente_vtadev" == specificField) {
    scJQSelect2Add_retefuente_vtadev(seqRow);
  }
  if (null == specificField || "iva_dev" == specificField) {
    scJQSelect2Add_iva_dev(seqRow);
  }
  if (null == specificField || "aux_iva_devventas" == specificField) {
    scJQSelect2Add_aux_iva_devventas(seqRow);
  }
  if (null == specificField || "base_grav_ventasdev" == specificField) {
    scJQSelect2Add_base_grav_ventasdev(seqRow);
  }
  if (null == specificField || "costos_grava_ventasdev" == specificField) {
    scJQSelect2Add_costos_grava_ventasdev(seqRow);
  }
  if (null == specificField || "inv_costvta_gravdev" == specificField) {
    scJQSelect2Add_inv_costvta_gravdev(seqRow);
  }
  if (null == specificField || "otros_imp_dev" == specificField) {
    scJQSelect2Add_otros_imp_dev(seqRow);
  }
  if (null == specificField || "cuenta_consumo" == specificField) {
    scJQSelect2Add_cuenta_consumo(seqRow);
  }
  if (null == specificField || "idgrupo_aux" == specificField) {
    scJQSelect2Add_idgrupo_aux(seqRow);
  }
  if (null == specificField || "base_gastos_compra" == specificField) {
    scJQSelect2Add_base_gastos_compra(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_linea_negocio(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_linea_negocio_obj" : "#id_sc_field_linea_negocio" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_linea_negocio_obj',
      dropdownCssClass: 'css_linea_negocio_obj',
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

function scJQSelect2Add_grupo_tipo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_grupo_tipo_obj" : "#id_sc_field_grupo_tipo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_grupo_tipo_obj',
      dropdownCssClass: 'css_grupo_tipo_obj',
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

function scJQSelect2Add_manejo_contol_inv(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_manejo_contol_inv_obj" : "#id_sc_field_manejo_contol_inv" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_manejo_contol_inv_obj',
      dropdownCssClass: 'css_manejo_contol_inv_obj',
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

function scJQSelect2Add_retegrupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retegrupo_obj" : "#id_sc_field_retegrupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retegrupo_obj',
      dropdownCssClass: 'css_retegrupo_obj',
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

function scJQSelect2Add_retefuente_compras(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retefuente_compras_obj" : "#id_sc_field_retefuente_compras" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retefuente_compras_obj',
      dropdownCssClass: 'css_retefuente_compras_obj',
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

function scJQSelect2Add_iva_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_compra_obj" : "#id_sc_field_iva_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_compra_obj',
      dropdownCssClass: 'css_iva_compra_obj',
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

function scJQSelect2Add_base_grav_sinflecomp(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_base_grav_sinflecomp_obj" : "#id_sc_field_base_grav_sinflecomp" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_base_grav_sinflecomp_obj',
      dropdownCssClass: 'css_base_grav_sinflecomp_obj',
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

function scJQSelect2Add_retegrupo_vta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retegrupo_vta_obj" : "#id_sc_field_retegrupo_vta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retegrupo_vta_obj',
      dropdownCssClass: 'css_retegrupo_vta_obj',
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

function scJQSelect2Add_retefuente_vta(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retefuente_vta_obj" : "#id_sc_field_retefuente_vta" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retefuente_vta_obj',
      dropdownCssClass: 'css_retefuente_vta_obj',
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

function scJQSelect2Add_iva_grupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_grupo_obj" : "#id_sc_field_iva_grupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_grupo_obj',
      dropdownCssClass: 'css_iva_grupo_obj',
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

function scJQSelect2Add_aux_iva_ventas(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_aux_iva_ventas_obj" : "#id_sc_field_aux_iva_ventas" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_aux_iva_ventas_obj',
      dropdownCssClass: 'css_aux_iva_ventas_obj',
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

function scJQSelect2Add_base_grav_ventas(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_base_grav_ventas_obj" : "#id_sc_field_base_grav_ventas" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_base_grav_ventas_obj',
      dropdownCssClass: 'css_base_grav_ventas_obj',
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

function scJQSelect2Add_costos_grava_ventas(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_costos_grava_ventas_obj" : "#id_sc_field_costos_grava_ventas" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_costos_grava_ventas_obj',
      dropdownCssClass: 'css_costos_grava_ventas_obj',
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

function scJQSelect2Add_inv_costvta_grav(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_inv_costvta_grav_obj" : "#id_sc_field_inv_costvta_grav" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_inv_costvta_grav_obj',
      dropdownCssClass: 'css_inv_costvta_grav_obj',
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

function scJQSelect2Add_rete_dev_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_rete_dev_compra_obj" : "#id_sc_field_rete_dev_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_rete_dev_compra_obj',
      dropdownCssClass: 'css_rete_dev_compra_obj',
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

function scJQSelect2Add_retefuente_compdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retefuente_compdev_obj" : "#id_sc_field_retefuente_compdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retefuente_compdev_obj',
      dropdownCssClass: 'css_retefuente_compdev_obj',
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

function scJQSelect2Add_iva_dev_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_dev_compra_obj" : "#id_sc_field_iva_dev_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_dev_compra_obj',
      dropdownCssClass: 'css_iva_dev_compra_obj',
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

function scJQSelect2Add_aux_iva_comprasdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_aux_iva_comprasdev_obj" : "#id_sc_field_aux_iva_comprasdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_aux_iva_comprasdev_obj',
      dropdownCssClass: 'css_aux_iva_comprasdev_obj',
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

function scJQSelect2Add_base_grav_sinflecompdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_base_grav_sinflecompdev_obj" : "#id_sc_field_base_grav_sinflecompdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_base_grav_sinflecompdev_obj',
      dropdownCssClass: 'css_base_grav_sinflecompdev_obj',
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

function scJQSelect2Add_retegrupo_dev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retegrupo_dev_obj" : "#id_sc_field_retegrupo_dev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retegrupo_dev_obj',
      dropdownCssClass: 'css_retegrupo_dev_obj',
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

function scJQSelect2Add_retefuente_vtadev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_retefuente_vtadev_obj" : "#id_sc_field_retefuente_vtadev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_retefuente_vtadev_obj',
      dropdownCssClass: 'css_retefuente_vtadev_obj',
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

function scJQSelect2Add_iva_dev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_iva_dev_obj" : "#id_sc_field_iva_dev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_iva_dev_obj',
      dropdownCssClass: 'css_iva_dev_obj',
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

function scJQSelect2Add_aux_iva_devventas(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_aux_iva_devventas_obj" : "#id_sc_field_aux_iva_devventas" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_aux_iva_devventas_obj',
      dropdownCssClass: 'css_aux_iva_devventas_obj',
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

function scJQSelect2Add_base_grav_ventasdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_base_grav_ventasdev_obj" : "#id_sc_field_base_grav_ventasdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_base_grav_ventasdev_obj',
      dropdownCssClass: 'css_base_grav_ventasdev_obj',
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

function scJQSelect2Add_costos_grava_ventasdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_costos_grava_ventasdev_obj" : "#id_sc_field_costos_grava_ventasdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_costos_grava_ventasdev_obj',
      dropdownCssClass: 'css_costos_grava_ventasdev_obj',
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

function scJQSelect2Add_inv_costvta_gravdev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_inv_costvta_gravdev_obj" : "#id_sc_field_inv_costvta_gravdev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_inv_costvta_gravdev_obj',
      dropdownCssClass: 'css_inv_costvta_gravdev_obj',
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

function scJQSelect2Add_otros_imp_dev(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_otros_imp_dev_obj" : "#id_sc_field_otros_imp_dev" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_otros_imp_dev_obj',
      dropdownCssClass: 'css_otros_imp_dev_obj',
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

function scJQSelect2Add_cuenta_consumo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cuenta_consumo_obj" : "#id_sc_field_cuenta_consumo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_cuenta_consumo_obj',
      dropdownCssClass: 'css_cuenta_consumo_obj',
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

function scJQSelect2Add_idgrupo_aux(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_idgrupo_aux_obj" : "#id_sc_field_idgrupo_aux" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_idgrupo_aux_obj',
      dropdownCssClass: 'css_idgrupo_aux_obj',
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

function scJQSelect2Add_base_gastos_compra(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_base_gastos_compra_obj" : "#id_sc_field_base_gastos_compra" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_base_gastos_compra_obj',
      dropdownCssClass: 'css_base_gastos_compra_obj',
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
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_linea_negocio) { displayChange_field_linea_negocio(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_grupo_tipo) { displayChange_field_grupo_tipo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_manejo_contol_inv) { displayChange_field_manejo_contol_inv(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retegrupo) { displayChange_field_retegrupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retefuente_compras) { displayChange_field_retefuente_compras(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_compra) { displayChange_field_iva_compra(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_base_grav_sinflecomp) { displayChange_field_base_grav_sinflecomp(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retegrupo_vta) { displayChange_field_retegrupo_vta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retefuente_vta) { displayChange_field_retefuente_vta(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_grupo) { displayChange_field_iva_grupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_aux_iva_ventas) { displayChange_field_aux_iva_ventas(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_base_grav_ventas) { displayChange_field_base_grav_ventas(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_costos_grava_ventas) { displayChange_field_costos_grava_ventas(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_inv_costvta_grav) { displayChange_field_inv_costvta_grav(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_rete_dev_compra) { displayChange_field_rete_dev_compra(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retefuente_compdev) { displayChange_field_retefuente_compdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_dev_compra) { displayChange_field_iva_dev_compra(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_aux_iva_comprasdev) { displayChange_field_aux_iva_comprasdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_base_grav_sinflecompdev) { displayChange_field_base_grav_sinflecompdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retegrupo_dev) { displayChange_field_retegrupo_dev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_retefuente_vtadev) { displayChange_field_retefuente_vtadev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_iva_dev) { displayChange_field_iva_dev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_aux_iva_devventas) { displayChange_field_aux_iva_devventas(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_base_grav_ventasdev) { displayChange_field_base_grav_ventasdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_costos_grava_ventasdev) { displayChange_field_costos_grava_ventasdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_inv_costvta_gravdev) { displayChange_field_inv_costvta_gravdev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_otros_imp_dev) { displayChange_field_otros_imp_dev(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_cuenta_consumo) { displayChange_field_cuenta_consumo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_idgrupo_aux) { displayChange_field_idgrupo_aux(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_base_gastos_compra) { displayChange_field_base_gastos_compra(iLine, "on"); } }, 150);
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

