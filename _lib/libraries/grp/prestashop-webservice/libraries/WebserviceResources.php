<?php

require_once('PSWebServiceLibrary.php');

class WebserviceResources
{
    protected $url;
    protected $key;
    protected $debug;

    private $webService;

    /**
    * Initialize prestashop webservice lib
    */
    function __construct($url, $key, $debug = false)
    {
        $this->webService = new PrestaShopWebservice($url, $key, $debug);
    }

    /**
    * Get resource's data
    * 
    * @param  string $resource Webservice's resource in plural
    * @param  int $id       Resource's id
    * @return xml           Resource's data
    */
    private function get($options)
    {
        $xml = $this->webService->get($options);

        return $xml->children()->children();
    }

    /**
    * Get Orders's data
    * 
    * @return array Orders's data
    */
    public function orders($state, $str_order_ids = '', $for_deliver = false)
    {
        $options = [
            'resource' => 'orders',
            'display' => '[id,id_customer,id_address_delivery,date_add,total_paid,total_shipping,payment,id_cart,date_upd,reference,payment,total_products]',
        ];
            
        if ($for_deliver) {
            $options['filter[id]'] = '['.$str_order_ids.']';
        } else {
            $options['filter[current_state]'] = $state;
        }

        $xml = $this->webService->get($options);

        return !empty($xml->orders->children()) ? $xml->orders->children() : ["order" => []];
    }

    public function ordersByDate($state, $fecha_ini, $fecha_fin = null)
    {
        $options = [
            'resource' => 'orders',
            'display' => '[id,id_customer,id_address_delivery,date_add,total_paid,total_shipping,payment,id_cart,date_upd,reference]',
            'filter[current_state]' => $state,
            'sort' => 'id_DESC',
        ];

        $options['date'] = 1;

        if ($fecha_fin) {
            $options['filter[date_add]'] = '['.$fecha_ini.' 00:00:00,'.$fecha_fin.' 23:59:59]';
        } else {
            $options['filter[date_add]'] = '['.$fecha_ini.']%';
        }

        $xml = $this->webService->get($options);

        $data['order'] = array();

        if (!empty($xml->orders->children())) {

            foreach ($xml->orders->children() as $order) {

                $datos = $this->orderToArray($order);
                $datos['customer'] = $this->getCustomerFromAddress($order->id_address_delivery);

                array_push($data['order'], $datos);
            }

        }

        return $data;
    }

    /**
    * Get Order details's data
    * 
    * @param  int $id Order state's id
    * @return array   Order state's data
    */
    public function orderDetails($order_id)
    {
        $orderDetails = $this->get([
            'resource' => 'order_details',
            'display' => '[id,product_id,product_name,product_quantity,product_price,product_quantity_discount,reduction_percent,unit_price_tax_incl]',
            'filter[id_order]' => $order_id,
        ]);

        $data['items'] = array();

        foreach ($orderDetails as $orderDetail) {
            array_push($data['items'], $orderDetail);
        }

        return $data['items'];
    }

    /**
    * Get address's data
    * 
    * @param  int $id Address's id
    * @return array   Address's data
    */
    public function getAddress($id)
    {
        $address = $this->get(['resource' => 'addresses', 'id' => $id]);

        return [
            'id' => (int) $address->id,
            'alias' => (string) $address->alias,
            'firstname' => (string) $address->firstname,
            'lastname' => (string) $address->lastname,
            'address1' => (string) $address->address1,
            'other' => (string) $address->other,
            'city' => (string) $address->city,
            'phone' => (string) $address->phone,
        ];
    }

    /**
   * Get products's data
   * 
   * @param  int $id Product's id
   * @return array   Products's data
   */
    public function getProduct($id)
    {
        $product = $this->get(['resource' => 'products', 'id' => $id]);

        return [
          'articulo_id' => (int) $product->id_erp_product
        ];
    }

    public function updateOrderStatus($order, $order_statu_id)
    {
        $xml = $this->webService->get(['resource' => 'orders', 'id' => $order]);

        $orderFields = $xml->children()->children();
        $orderFields->current_state = $order_statu_id;

        $updatedXml = $this->webService->edit([
            'resource' => 'orders',
            'id' => (int) $orderFields->id,
            'putXml' => $xml->asXML(),
        ]);

        return [
            'message' => 'Order ' . (int) $orderFields->id . ' updated with status ' . $order_statu_id
        ];
    }

    public function getOrderComandaItems($order, $cart)
    {
        $orderDetails = $this->get([
            'resource' => 'order_details',
            'display' => '[id,product_id,product_name,product_quantity,product_price]',
            'filter[id_order]' => $order,
        ]);

        $data['items'] = array();

        foreach ($orderDetails as $orderDetail) {

            $customizations = $this->get([
                'resource' => 'customizations',
                'display' => 'full',
                'filter[id_cart]' => $cart,
                'filter[id_product]' => (int) $orderDetail->product_id,
            ]);

            if ($customizations) {
                $arr_tmp = [
                    'id' => (int) $orderDetail->id,
                    'product_id' => (int) $orderDetail->product_id,
                    'product_name' => (string) $orderDetail->product_name,
                    'product_quantity' => (int) $orderDetail->product_quantity,
                    'product_price' => (float) $orderDetail->product_price,                
                    'observation' => (string) $customizations->children()->associations->customized_data_text_fields->customized_data_text_field->value
                ];
            } else {
                $arr_tmp = [
                    'id' => (int) $orderDetail->id,
                    'product_id' => (int) $orderDetail->product_id,
                    'product_name' => (string) $orderDetail->product_name,
                    'product_quantity' => (int) $orderDetail->product_quantity,
                    'product_price' => (float) $orderDetail->product_price,                
                    'observation' => ''
                ];
            }

            array_push($data['items'], $arr_tmp);
        }

        return $data['items'];
    }

    public function getOrderObservation($order)
    {
        $customerThreads = $this->get([
            'resource' => 'customer_threads',
            'display' => 'full',
            'filter[id_order]' => $order,
        ]);

        $message = '';

        if ($customerThreads) {
            $customerMessageId = (int)$customerThreads->children()->associations->customer_messages->customer_message->id;

            $observation = $this->get([
                'resource' => 'customer_messages',
                'display' => '[message]',
                'filter[id]' => $customerMessageId,
            ]);

            $message = (string) $observation->customer_message->message;
        }

        return $message;
    }

    public function getOrder($id)
    {
        $order = $this->get(['resource' => 'orders', 'id' => $id]);

        return [
            'payment' => (string) $order->payment,
            'total_shipping' => (double) $order->total_shipping,
            'total_products' => (double) $order->total_products,
            'total_paid' => (double) $order->total_paid,
        ];

    }

    public function ordersWithCustomers($state)
    {
        $options = [
            'resource' => 'orders',
            'display' => '[id,id_customer,id_address_delivery,date_add,total_paid,total_shipping,payment,id_cart,date_upd,reference]',
            'filter[current_state]' => $state
        ];
        $xml = $this->webService->get($options);

        $data['orders'] = array();

        if (!empty($xml->orders->children())) {

            foreach ($xml->orders->children() as $order) {

                $datos = $this->orderToArray($order);
                //$datos['customer'] = $this->getCustomer($order->id_customer);
                $datos['customer'] = $this->getCustomerFromAddress($order->id_address_delivery);

                array_push($data['orders'], $datos);
            }

        }

        return $data;
    }

    public function orderToArray($order)
    {
        return [
          'id' => (string) $order->id,
          'id_customer' => (string) $order->id_customer,
          'id_address_delivery' => (string) $order->id_address_delivery,
          'date_add' => (string) $order->date_add,
          'total_paid' => (string) $order->total_paid,
          'total_shipping' => (string) $order->total_shipping,
          'payment' => (string) $order->payment,
          'id_cart' => (string) $order->id_cart,
          'date_upd' => (string) $order->date_upd,
          'reference' => (string) $order->reference,
        ];
    }

    public function getCustomer($id)
    {
        $customer = $this->get(['resource' => 'customers', 'id' => $id]);
        
        return [
            'fullname' => (string) $customer->firstname . ' ' . (string) $customer->lastname,
        ];
    }

    public function getCustomerFromAddress($id)
    {
        $address = $this->get(['resource' => 'addresses', 'id' => $id]);

        return [
            'fullname' => (string) $address->firstname . ' ' . (string) $address->lastname
        ];
    }
}
