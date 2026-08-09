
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
      case 'tipo_art_restaurante':
      case 'unidad':
      case 'nombre':
      case 'referencia_anter':
      case 'menu_res':
      case 'subgrupo':
      case 'centrocost':
      case 'grupo':
      case 'inc_valor':
      case 'inc_porcentaje':
      case 'sobretasa':
      case 'detalle_compuesto':
      case 'detalle_combo':
        sc_exib_ocult_pag('form_res_insumos_NEW_form0');
        break;
      case 'lista_venta':
      case 'lista_venta_2':
      case 'lista_venta_3':
      case 'lista_venta_4':
      case 'lista_venta_5':
        sc_exib_ocult_pag('form_res_insumos_NEW_form1');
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
  scEventControl_data["tipo_art_restaurante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["unidad" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["nombre" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["referencia_anter" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["menu_res" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["subgrupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["centrocost" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inc_valor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["inc_porcentaje" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["sobretasa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_compuesto" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["detalle_combo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta_2" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta_3" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta_4" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["lista_venta_5" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["tipo_art_restaurante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["tipo_art_restaurante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["unidad" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["unidad" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["nombre" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["referencia_anter" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["menu_res" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["menu_res" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["subgrupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["subgrupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["centrocost" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["centrocost" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inc_valor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inc_valor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["inc_porcentaje" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["inc_porcentaje" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["sobretasa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_compuesto" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_compuesto" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["detalle_combo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["detalle_combo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_2" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_2" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_3" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_3" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_4" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_4" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_5" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["lista_venta_5" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("tipo_art_restaurante" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("unidad" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("menu_res" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("subgrupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("grupo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("marca" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("modelo" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_grup" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("tipo_art_restaurante" + iSeq == fieldName) {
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
  $('#id_sc_field_idarticulo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_idarticulo_onchange(this, iSeqRow) });
  $('#id_sc_field_referencia_anter' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_referencia_anter_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_form_res_insumos_NEW_referencia_anter_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_form_res_insumos_NEW_referencia_anter_onfocus(this, iSeqRow) });
  $('#id_sc_field_codigo_bar' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_codigo_bar_onchange(this, iSeqRow) });
  $('#id_sc_field_kit_inventario' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_kit_inventario_onchange(this, iSeqRow) });
  $('#id_sc_field_estado' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_estado_onchange(this, iSeqRow) });
  $('#id_sc_field_grupo' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_grupo_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_res_insumos_NEW_grupo_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_res_insumos_NEW_grupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_subgrupo' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_subgrupo_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_res_insumos_NEW_subgrupo_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_insumos_NEW_subgrupo_onfocus(this, iSeqRow) });
  $('#id_sc_field_nombre' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_nombre_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_res_insumos_NEW_nombre_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_res_insumos_NEW_nombre_onfocus(this, iSeqRow) });
  $('#id_sc_field_nomautoman' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_nomautoman_onchange(this, iSeqRow) });
  $('#id_sc_field_unidad' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_unidad_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_res_insumos_NEW_unidad_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_res_insumos_NEW_unidad_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_marca_onchange(this, iSeqRow) });
  $('#id_sc_field_modelo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_modelo_onchange(this, iSeqRow) });
  $('#id_sc_field_garantia' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_garantia_onchange(this, iSeqRow) });
  $('#id_sc_field_peso' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_peso_onchange(this, iSeqRow) });
  $('#id_sc_field_cantidad' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_cantidad_onchange(this, iSeqRow) });
  $('#id_sc_field_cacteristicas' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_cacteristicas_onchange(this, iSeqRow) });
  $('#id_sc_field_centrocost' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_centrocost_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_form_res_insumos_NEW_centrocost_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_form_res_insumos_NEW_centrocost_onfocus(this, iSeqRow) });
  $('#id_sc_field_ultimo_costo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_ultimo_costo_onchange(this, iSeqRow) });
  $('#id_sc_field_pagina' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_pagina_onchange(this, iSeqRow) });
  $('#id_sc_field_parte_numero' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_parte_numero_onchange(this, iSeqRow) });
  $('#id_sc_field_mejorprecio' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_mejorprecio_onchange(this, iSeqRow) });
  $('#id_sc_field_prov_mejor' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_prov_mejor_onchange(this, iSeqRow) });
  $('#id_sc_field_fecha' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_fecha_onchange(this, iSeqRow) });
  $('#id_sc_field_prioritario' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_prioritario_onchange(this, iSeqRow) });
  $('#id_sc_field_video' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_video_onchange(this, iSeqRow) });
  $('#id_sc_field_catalogo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_catalogo_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_articulo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_tipo_articulo_onchange(this, iSeqRow) });
  $('#id_sc_field_tipo_art_restaurante' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_tipo_art_restaurante_onblur(this, iSeqRow) })
                                                  .bind('change', function() { sc_form_res_insumos_NEW_tipo_art_restaurante_onchange(this, iSeqRow) })
                                                  .bind('focus', function() { sc_form_res_insumos_NEW_tipo_art_restaurante_onfocus(this, iSeqRow) });
  $('#id_sc_field_tipo_grup' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_tipo_grup_onchange(this, iSeqRow) });
  $('#id_sc_field_es_equivalente' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_es_equivalente_onchange(this, iSeqRow) });
  $('#id_sc_field_impuesto_consumo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_impuesto_consumo_onchange(this, iSeqRow) });
  $('#id_sc_field_talla' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_talla_onchange(this, iSeqRow) });
  $('#id_sc_field_color' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_color_onchange(this, iSeqRow) });
  $('#id_sc_field_aplica_conv' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_aplica_conv_onchange(this, iSeqRow) });
  $('#id_sc_field_conversion_id' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_conversion_id_onchange(this, iSeqRow) });
  $('#id_sc_field_ancho' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_ancho_onchange(this, iSeqRow) });
  $('#id_sc_field_alto' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_alto_onchange(this, iSeqRow) });
  $('#id_sc_field_diametro_interno' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_diametro_interno_onchange(this, iSeqRow) });
  $('#id_sc_field_diametro_externo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_diametro_externo_onchange(this, iSeqRow) });
  $('#id_sc_field_espesor' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_espesor_onchange(this, iSeqRow) });
  $('#id_sc_field_largo' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_largo_onchange(this, iSeqRow) });
  $('#id_sc_field_opc_res' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_opc_res_onchange(this, iSeqRow) });
  $('#id_sc_field_menu_res' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_menu_res_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_form_res_insumos_NEW_menu_res_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_form_res_insumos_NEW_menu_res_onfocus(this, iSeqRow) });
  $('#id_sc_field_fecha_compra' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_fecha_compra_onchange(this, iSeqRow) });
  $('#id_sc_field_art_module' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_art_module_onchange(this, iSeqRow) });
  $('#id_sc_field_art_descontinuado' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_art_descontinuado_onchange(this, iSeqRow) });
  $('#id_sc_field_categoria' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_categoria_onchange(this, iSeqRow) });
  $('#id_sc_field_inc_valor' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_inc_valor_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_res_insumos_NEW_inc_valor_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_insumos_NEW_inc_valor_onfocus(this, iSeqRow) });
  $('#id_sc_field_inc_porcentaje' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_inc_porcentaje_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_form_res_insumos_NEW_inc_porcentaje_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_form_res_insumos_NEW_inc_porcentaje_onfocus(this, iSeqRow) });
  $('#id_sc_field_sobretasa' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_sobretasa_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_form_res_insumos_NEW_sobretasa_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_form_res_insumos_NEW_sobretasa_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_combo' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_detalle_combo_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_res_insumos_NEW_detalle_combo_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_insumos_NEW_detalle_combo_onfocus(this, iSeqRow) });
  $('#id_sc_field_detalle_compuesto' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_detalle_compuesto_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_form_res_insumos_NEW_detalle_compuesto_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_form_res_insumos_NEW_detalle_compuesto_onfocus(this, iSeqRow) });
  $('#id_sc_field_ficha' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_ficha_onchange(this, iSeqRow) });
  $('#id_sc_field_foto1' + iSeqRow).bind('change', function() { sc_form_res_insumos_NEW_foto1_onchange(this, iSeqRow) });
  $('#id_sc_field_lista_venta' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_lista_venta_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_form_res_insumos_NEW_lista_venta_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_form_res_insumos_NEW_lista_venta_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta_2' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_lista_venta_2_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_res_insumos_NEW_lista_venta_2_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_insumos_NEW_lista_venta_2_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta_3' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_lista_venta_3_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_res_insumos_NEW_lista_venta_3_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_insumos_NEW_lista_venta_3_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta_4' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_lista_venta_4_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_res_insumos_NEW_lista_venta_4_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_insumos_NEW_lista_venta_4_onfocus(this, iSeqRow) });
  $('#id_sc_field_lista_venta_5' + iSeqRow).bind('blur', function() { sc_form_res_insumos_NEW_lista_venta_5_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_form_res_insumos_NEW_lista_venta_5_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_form_res_insumos_NEW_lista_venta_5_onfocus(this, iSeqRow) });
  $('.sc-ui-checkbox-kit_inventario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-estado' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-nomautoman' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-prioritario' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-radio-catalogo' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
  $('.sc-ui-checkbox-opc_res' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_form_res_insumos_NEW_idarticulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_referencia_anter_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_referencia_anter();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_referencia_anter_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_referencia_anter_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_codigo_bar_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_kit_inventario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_estado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_grupo_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_grupo();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_grupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_res_insumos_NEW_refresh_grupo();
}

function sc_form_res_insumos_NEW_grupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_subgrupo_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_subgrupo();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_subgrupo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_subgrupo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_nombre_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_nombre();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_nombre_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_nombre_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_nomautoman_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_unidad_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_unidad();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_unidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_unidad_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_marca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_garantia_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_peso_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_cantidad_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_cacteristicas_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_centrocost_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_centrocost();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_centrocost_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_centrocost_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_ultimo_costo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_pagina_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_parte_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_mejorprecio_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_prov_mejor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_fecha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_prioritario_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_video_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_catalogo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_tipo_articulo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_tipo_art_restaurante_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_tipo_art_restaurante();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_tipo_art_restaurante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
  do_ajax_form_res_insumos_NEW_event_tipo_art_restaurante_onchange();
}

function sc_form_res_insumos_NEW_tipo_art_restaurante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_tipo_grup_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_es_equivalente_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_impuesto_consumo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_talla_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_color_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_aplica_conv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_conversion_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_ancho_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_alto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_diametro_interno_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_diametro_externo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_espesor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_largo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_opc_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_menu_res_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_menu_res();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_menu_res_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_menu_res_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_fecha_compra_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_art_module_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_art_descontinuado_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_categoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_inc_valor_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_inc_valor();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_inc_valor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_inc_valor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_inc_porcentaje_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_inc_porcentaje();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_inc_porcentaje_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_inc_porcentaje_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_sobretasa_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_sobretasa();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_sobretasa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_sobretasa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_detalle_combo_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_detalle_combo();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_detalle_combo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_detalle_combo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_detalle_compuesto_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_detalle_compuesto();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_detalle_compuesto_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_detalle_compuesto_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_ficha_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_foto1_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_lista_venta();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_2_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_lista_venta_2();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_2_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_2_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_3_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_lista_venta_3();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_3_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_3_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_4_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_lista_venta_4();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_4_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_4_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_5_onblur(oThis, iSeqRow) {
  do_ajax_form_res_insumos_NEW_validate_lista_venta_5();
  scCssBlur(oThis);
}

function sc_form_res_insumos_NEW_lista_venta_5_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_res_insumos_NEW_lista_venta_5_onfocus(oThis, iSeqRow) {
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
}

function displayChange_page_1(status) {
	displayChange_block("4", status);
	displayChange_block("5", status);
	displayChange_block("6", status);
	displayChange_block("7", status);
	displayChange_block("8", status);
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
}

function displayChange_block_0(status) {
	displayChange_field("tipo_art_restaurante", "", status);
	displayChange_field("unidad", "", status);
	displayChange_field("nombre", "", status);
	displayChange_field("referencia_anter", "", status);
	displayChange_field("menu_res", "", status);
	displayChange_field("subgrupo", "", status);
	displayChange_field("centrocost", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("grupo", "", status);
	displayChange_field("inc_valor", "", status);
	displayChange_field("inc_porcentaje", "", status);
	displayChange_field("sobretasa", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("detalle_compuesto", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("detalle_combo", "", status);
}

function displayChange_block_4(status) {
	displayChange_field("lista_venta", "", status);
}

function displayChange_block_5(status) {
	displayChange_field("lista_venta_2", "", status);
}

function displayChange_block_6(status) {
	displayChange_field("lista_venta_3", "", status);
}

function displayChange_block_7(status) {
	displayChange_field("lista_venta_4", "", status);
}

function displayChange_block_8(status) {
	displayChange_field("lista_venta_5", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_tipo_art_restaurante(row, status);
	displayChange_field_unidad(row, status);
	displayChange_field_nombre(row, status);
	displayChange_field_referencia_anter(row, status);
	displayChange_field_menu_res(row, status);
	displayChange_field_subgrupo(row, status);
	displayChange_field_centrocost(row, status);
	displayChange_field_grupo(row, status);
	displayChange_field_inc_valor(row, status);
	displayChange_field_inc_porcentaje(row, status);
	displayChange_field_sobretasa(row, status);
	displayChange_field_detalle_compuesto(row, status);
	displayChange_field_detalle_combo(row, status);
	displayChange_field_lista_venta(row, status);
	displayChange_field_lista_venta_2(row, status);
	displayChange_field_lista_venta_3(row, status);
	displayChange_field_lista_venta_4(row, status);
	displayChange_field_lista_venta_5(row, status);
}

function displayChange_field(field, row, status) {
	if ("tipo_art_restaurante" == field) {
		displayChange_field_tipo_art_restaurante(row, status);
	}
	if ("unidad" == field) {
		displayChange_field_unidad(row, status);
	}
	if ("nombre" == field) {
		displayChange_field_nombre(row, status);
	}
	if ("referencia_anter" == field) {
		displayChange_field_referencia_anter(row, status);
	}
	if ("menu_res" == field) {
		displayChange_field_menu_res(row, status);
	}
	if ("subgrupo" == field) {
		displayChange_field_subgrupo(row, status);
	}
	if ("centrocost" == field) {
		displayChange_field_centrocost(row, status);
	}
	if ("grupo" == field) {
		displayChange_field_grupo(row, status);
	}
	if ("inc_valor" == field) {
		displayChange_field_inc_valor(row, status);
	}
	if ("inc_porcentaje" == field) {
		displayChange_field_inc_porcentaje(row, status);
	}
	if ("sobretasa" == field) {
		displayChange_field_sobretasa(row, status);
	}
	if ("detalle_compuesto" == field) {
		displayChange_field_detalle_compuesto(row, status);
	}
	if ("detalle_combo" == field) {
		displayChange_field_detalle_combo(row, status);
	}
	if ("lista_venta" == field) {
		displayChange_field_lista_venta(row, status);
	}
	if ("lista_venta_2" == field) {
		displayChange_field_lista_venta_2(row, status);
	}
	if ("lista_venta_3" == field) {
		displayChange_field_lista_venta_3(row, status);
	}
	if ("lista_venta_4" == field) {
		displayChange_field_lista_venta_4(row, status);
	}
	if ("lista_venta_5" == field) {
		displayChange_field_lista_venta_5(row, status);
	}
}

function displayChange_field_tipo_art_restaurante(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_tipo_art_restaurante__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_tipo_art_restaurante" + row).select2("destroy");
		}
		scJQSelect2Add(row, "tipo_art_restaurante");
	}
}

function displayChange_field_unidad(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_unidad__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_unidad" + row).select2("destroy");
		}
		scJQSelect2Add(row, "unidad");
	}
}

function displayChange_field_nombre(row, status) {
}

function displayChange_field_referencia_anter(row, status) {
}

function displayChange_field_menu_res(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_menu_res__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_menu_res" + row).select2("destroy");
		}
		scJQSelect2Add(row, "menu_res");
	}
}

function displayChange_field_subgrupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_subgrupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_subgrupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "subgrupo");
	}
}

function displayChange_field_centrocost(row, status) {
}

function displayChange_field_grupo(row, status) {
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_grupo__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_grupo" + row).select2("destroy");
		}
		scJQSelect2Add(row, "grupo");
	}
}

function displayChange_field_inc_valor(row, status) {
}

function displayChange_field_inc_porcentaje(row, status) {
}

function displayChange_field_sobretasa(row, status) {
}

function displayChange_field_detalle_compuesto(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_res_detalle_comerciales_NEW")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_res_detalle_comerciales_NEW")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_detalle_combo(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_res_detalle_combo_NEW")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_res_detalle_combo_NEW")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta_2(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta_3(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta_4(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.scRecreateSelect2();
	}
}

function displayChange_field_lista_venta_5(row, status) {
	if ("on" == status && typeof $("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.scRecreateSelect2 === "function") {
		$("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.scRecreateSelect2();
	}
}

function scRecreateSelect2() {
	displayChange_field_tipo_art_restaurante("all", "on");
	displayChange_field_unidad("all", "on");
	displayChange_field_menu_res("all", "on");
	displayChange_field_subgrupo("all", "on");
	displayChange_field_grupo("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_res_insumos_NEW_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(28);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_fecha_compra" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_fecha_compra" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_form_res_insumos_NEW_validate_fecha_compra(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['fecha_compra']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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

function scJQSpinAdd(iSeqRow) {
  $("#id_sc_field_garantia" + iSeqRow).spinner({
    max: 100,
    min: 0,
    step: 1,
    page: 5,
    change: function(event, ui) {
      $(this).trigger("change");
    },
    stop: function(event, ui) {
      $(this).trigger("change");
    }
  });
} // scJQSpinAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_res_insumos_NEW')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_ficha) && '' != $this->ul_info_ficha)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_ficha);
?>
var scUploadCount_ficha = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_ficha = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_ficha = 0;
var scUploadQueue_ficha = new Array();
<?php
}

?>
var scUploadFiles_ficha = 0;
<?php

if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_foto1) && '' != $this->ul_info_foto1)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_foto1);
?>
var scUploadCount_foto1 = <?php echo sizeof($aTmpUploads); ?>;
var scUploadQueue_foto1 = new Array("<?php echo implode('", "', $aTmpUploads); ?>");
<?php
}
else
{
?>
var scUploadCount_foto1 = 0;
var scUploadQueue_foto1 = new Array();
<?php
}

?>
var scUploadFiles_foto1 = 0;
var scFileQ_ficha = [];
var scFileQ_foto1 = [];
function scJQMultiUploadAdd(iSeqRow) {
  $("#id_sc_field_ficha" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_res_insumos_NEW_ul_save.php",
    dropZone: $("#id_sc_dragdrop_ficha" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'ficha'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_ficha" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_ficha" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_ficha_' + scUploadFiles_ficha;
        scFileQ_ficha.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_ficha' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_ficha(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_pending'] ?></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_ficha++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("ficha");
    },
    send: function (e, data) {
      if (scFileQ_ficha.includes(data.files[0].name)) {
        scFileQ_ficha.splice(scFileQ_ficha.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_ficha" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_ficha" + iSeqRow);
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
        $loader = $("#id_img_loader_ficha" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_ficha" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_ficha" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_ficha" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_ficha" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_ficha++;
        scUploadQueue_ficha.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_ficha);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_ficha_" + scUploadCount_ficha + "' style='border-collapse: collapse; border-width: 0'><tr><td class='sc_ui_mu_status_ficha' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_ficha(" + scUploadCount_ficha + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("ficha");
    }
  });

  $("#id_sc_field_foto1" + iSeqRow).fileupload({
    datatype: "json",
    url: "form_res_insumos_NEW_ul_save.php",
    dropZone: $("#id_sc_dragdrop_foto1" + iSeqRow),
    formData: function() {
      return [
        {name: 'param_field', value: 'foto1'},
        {name: 'param_seq', value: '<?php echo $this->Ini->sc_page; ?>'},
        {name: 'upload_file_row', value: iSeqRow}
      ];
    },
    add: function (e, data) {
      var $elemSubmit, $divUpload, htmlUpload;
      $elemSubmit = $("#id_sc_submit_foto1" + iSeqRow);
      if (!$elemSubmit.hasClass("sc_upload_submit")) {
        $elemSubmit.click(function () {
          data.submit();
        }).add("sc_upload_submit");
      }
      $divUpload = $("#id_sc_upload_todo_foto1" + iSeqRow);
      $.each(data.files, function (index, file) {
        var tableUploadId = 'id_sc_file_foto1_' + scUploadFiles_foto1;
        scFileQ_foto1.push(file.name);
        htmlUpload = $("<table id='" + tableUploadId + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_pending + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_pending'] ?>' /></td><td class='sc_ui_mu_status_foto1' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + file.name + " <a href='javascript:scJQMultiUploadRemove_foto1(\"" + tableUploadId + "\", \"" + file.name + "\")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></table>");
        $divUpload.append(htmlUpload);
        scUploadFiles_foto1++;
      });
      sc_mupload_ok = false;
      scJQMultiFixStatus("foto1");
    },
    send: function (e, data) {
      if (scFileQ_foto1.includes(data.files[0].name)) {
        scFileQ_foto1.splice(scFileQ_foto1.indexOf(data.files[0].name), 1);
      } else {
        e.preventDefault();
      }
    },
    progressall: function (e, data) {
      var loader, progress;
      if (data.lengthComputable && window.FormData !== undefined) {
        loader = $("#id_img_loader_foto1" + iSeqRow);
        progress = parseInt(data.loaded / data.total * 100, 10);
        loader.show().find("div").css("width", progress + "%");
      }
      else {
        loader = $("#id_ajax_loader_foto1" + iSeqRow);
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
        $loader = $("#id_img_loader_foto1" + iSeqRow);
        $loader.hide();
      }
      else
      {
        $loader = $("#id_ajax_loader_foto1" + iSeqRow);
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
      $elemSubmit = $("#id_sc_submit_foto1" + iSeqRow);
      $elemSubmit.unbind("click").removeClass("sc_upload_submit");
      $divUploadTodo = $("#id_sc_upload_todo_foto1" + iSeqRow);
      $divUploadTodo.html("");
      $divUploadDone = $("#id_sc_upload_done_foto1" + iSeqRow);
      for (i = 0; i < fileData.length; i++) {
        scUploadCount_foto1++;
        scUploadQueue_foto1.push("add@sci@" + fileData[i].name_prot + "@sci@" + fileData[i].sc_random_prot + "@sci@" + scUploadCount_foto1);
        $divUploadDone.html($divUploadDone.html() + "<table id='id_sc_fileok_foto1_" + scUploadCount_foto1 + "' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='" + sc_img_mupload_finished + "' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_foto1' style='padding: 1px 5px 1px 2px; white-space: nowrap'>" + fileData[i].name + "&nbsp;<a href='javascript:scJQMultiUploadCancel_foto1(" + scUploadCount_foto1 + ")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td></tr></table>");
      }
      sc_mupload_ok = true;
      scJQMultiFixStatus("foto1");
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

function scJQMultiUploadPrepare_ficha() {
  var i, $delItems = $(".id_mu_chkbx_ficha:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_ficha++;
    scUploadQueue_ficha.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_ficha);
  }
  return scUploadQueue_ficha.join("@scl@");
} // scJQMultiUploadPrepare_ficha

function scJQMultiUploadCancel_ficha(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_ficha.length; i++) {
    ulInfo = scUploadQueue_ficha[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_ficha.splice(i, 1);
      $("#id_sc_fileok_ficha_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_ficha

function scJQMultiUploadRemove_ficha(tableRow, fileName) {
  if (scFileQ_ficha.includes(fileName)) {
    scFileQ_ficha.splice(scFileQ_ficha.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_ficha

function scJQMultiUploadPrepare_foto1() {
  var i, $delItems = $(".id_mu_chkbx_foto1:checked");
  for (i = 0; i < $delItems.length; i++) {
    scUploadCount_foto1++;
    scUploadQueue_foto1.push("del@sci@" + $($delItems[i]).val() + "@sci@@sci@" + scUploadCount_foto1);
  }
  return scUploadQueue_foto1.join("@scl@");
} // scJQMultiUploadPrepare_foto1

function scJQMultiUploadCancel_foto1(itemIndex) {
  var i, ulInfo;
  for (i = 0; i < scUploadQueue_foto1.length; i++) {
    ulInfo = scUploadQueue_foto1[i].split("@sci@");
    if (ulInfo[3] == itemIndex) {
      scUploadQueue_foto1.splice(i, 1);
      $("#id_sc_fileok_foto1_" + itemIndex).hide();
    }
  }
} // scJQMultiUploadCancel_foto1

function scJQMultiUploadRemove_foto1(tableRow, fileName) {
  if (scFileQ_foto1.includes(fileName)) {
    scFileQ_foto1.splice(scFileQ_foto1.indexOf(fileName), 1);
  }
  $("#" + tableRow).remove();
} // scJQMultiUploadRemove_foto1

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "tipo_art_restaurante" == specificField) {
    scJQSelect2Add_tipo_art_restaurante(seqRow);
  }
  if (null == specificField || "unidad" == specificField) {
    scJQSelect2Add_unidad(seqRow);
  }
  if (null == specificField || "menu_res" == specificField) {
    scJQSelect2Add_menu_res(seqRow);
  }
  if (null == specificField || "subgrupo" == specificField) {
    scJQSelect2Add_subgrupo(seqRow);
  }
  if (null == specificField || "grupo" == specificField) {
    scJQSelect2Add_grupo(seqRow);
  }
  if (null == specificField || "tipo_grup" == specificField) {
    scJQSelect2Add_tipo_grup(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_tipo_art_restaurante(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_art_restaurante_obj" : "#id_sc_field_tipo_art_restaurante" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_art_restaurante_obj',
      dropdownCssClass: 'css_tipo_art_restaurante_obj',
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

function scJQSelect2Add_unidad(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_unidad_obj" : "#id_sc_field_unidad" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_unidad_obj',
      dropdownCssClass: 'css_unidad_obj',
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

function scJQSelect2Add_menu_res(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_menu_res_obj" : "#id_sc_field_menu_res" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_menu_res_obj',
      dropdownCssClass: 'css_menu_res_obj',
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

function scJQSelect2Add_subgrupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_subgrupo_obj" : "#id_sc_field_subgrupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_subgrupo_obj',
      dropdownCssClass: 'css_subgrupo_obj',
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

function scJQSelect2Add_grupo(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_grupo_obj" : "#id_sc_field_grupo" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_grupo_obj',
      dropdownCssClass: 'css_grupo_obj',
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

function scJQSelect2Add_tipo_grup(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_tipo_grup_obj" : "#id_sc_field_tipo_grup" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_tipo_grup_obj',
      dropdownCssClass: 'css_tipo_grup_obj',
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
  scJQSpinAdd(iLine);
  scJQPopupAdd(iLine);
  scJQUploadAdd(iLine);
  scJQMultiUploadAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_art_restaurante) { displayChange_field_tipo_art_restaurante(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_unidad) { displayChange_field_unidad(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_menu_res) { displayChange_field_menu_res(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_subgrupo) { displayChange_field_subgrupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_grupo) { displayChange_field_grupo(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_tipo_grup) { displayChange_field_tipo_grup(iLine, "on"); } }, 150);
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

