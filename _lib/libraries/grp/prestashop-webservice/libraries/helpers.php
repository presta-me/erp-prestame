<?php

/**
 * Get all orders filter by order status
 * 
 * @param  WebserviceResources $api
 * @param  int $order_status
 * @return json
 */
function getOrders($api, $order_status)
{
    $orders = $api->orders($order_status);

    return json_encode($orders);
}

/**
 * [getOrderDetails description]
 * 
 * @param  WebserviceResources $api
 * @param  int $order_id
 * @return json
 */
function getOrderDetails($api, $order_id, $address_id)
{
    $items = $api->orderDetails($order_id);
    $address = $api->getAddress($address_id);

    return json_encode([
        'address' => $address, 
        'items' => $items
    ]);

}

function updateOrderState($api, $order_id, $order_status)
{
    $data = $api->updateOrderStatus($order_id, $order_status);

    return json_encode($data);
}
