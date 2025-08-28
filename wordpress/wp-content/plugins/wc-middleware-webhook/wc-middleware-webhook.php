<?php
/**
 * Plugin Name: Woo to Middleware Direct Sender
 * Description: Envía los pedidos nuevos directamente al middleware sin usar webhooks.
 * Version: 1.1
 * Author: Hanowar & ChatGPT
 */

// Habilitar log en archivo separado
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/debug.log');

add_action('woocommerce_new_order', function ($order_id) {
    error_log("🛎️ Pedido creado: $order_id");

    $order = wc_get_order($order_id);

    if (!$order) {
        error_log("⚠️ No se pudo cargar el pedido $order_id");
        return;
    }

    // Preparar estructura JSON para SoftRestaurant
    $payload = [
        'porcentajeDescuento' => 0,
        'storeId' => 1, // <-- Reemplazar con el valor real que te dé SoftRestaurant
        'storepassword' => '1234', // <-- Idem
        'orderId' => $order->get_id(),
        'type' => 'DELIVERY',
        'orders' => [],
        'client' => [
            'name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
            'email' => $order->get_billing_email(),
            'cellphone' => $order->get_billing_phone(),
            'address' => $order->get_billing_address_1()
        ],
        'notes' => 'Pedido generado desde WooCommerce'
    ];

    // Mapeo de productos: id de SoftRestaurant lo obtendremos luego desde DB o Excel
    foreach ($order->get_items() as $item) {
        $payload['orders'][] = [
            'id' => '000000', // <-- Por ahora estático, después lo reemplazamos desde un mapeo SKU->ID Soft
            'name' => $item->get_name(),
            'price' => floatval($item->get_total()),
            'quantity' => $item->get_quantity(),
            'notes' => '',
            'variations' => []
        ];
    }

    // Enviar al middleware
    $url = 'http://soft-middleware:5000/webhook';
    $args = [
        'headers' => ['Content-Type' => 'application/json'],
        'body' => json_encode($payload),
        'timeout' => 10,
    ];

    $response = wp_remote_post($url, $args);

    if (is_wp_error($response)) {
        error_log("❌ Error al enviar al middleware: " . $response->get_error_message());
    } else {
        error_log("✅ Pedido enviado al middleware: " . wp_remote_retrieve_body($response));
    }
}, 10, 1);

