<?php

namespace Controllers\Checkout;

use Controllers\PublicController;
use Dao\Cart\Cart;

class Accept extends PublicController
{
    public function run(): void
    {
        if (!isset($_GET["token"])) {
            echo "Token no recibido.";
            exit();
        }

        if (!isset($_SESSION["anoncod"])) {
            echo "No existe carrito activo.";
            exit();
        }

        $token = $_GET["token"];

        $PayPalRestApi = new \Utilities\PayPal\PayPalRestApi(
            \Utilities\Context::getContextByKey("PAYPAL_CLIENT_ID"),
            \Utilities\Context::getContextByKey("PAYPAL_CLIENT_SECRET")
        );

        $PayPalRestApi->getAccessToken();
        $response = $PayPalRestApi->captureOrder($token);

        if (!isset($response->status) || $response->status !== "COMPLETED") {
            echo "Error al capturar el pago.";
            exit();
        }

        $anoncod = $_SESSION["anoncod"];
        $productos = Cart::getCart($anoncod);

        if (empty($productos)) {
            echo "Carrito vacío.";
            exit();
        }

        // Si hay usuario logueado lo usa; si no, usa el primero disponible.
        if (isset($_SESSION["usercod"]) && intval($_SESSION["usercod"]) > 0) {
            $usercod = intval($_SESSION["usercod"]);
        } else {
            $usercod = Cart::getCheckoutUserId();
        }

        if ($usercod <= 0) {
            echo "No existe un usuario válido para registrar la orden.";
            exit();
        }

        $total = 0;
        foreach ($productos as $prod) {
            $total += $prod["subtotal"];
        }

        $orderId = Cart::createOrder($usercod, $total);

        foreach ($productos as $prod) {
            Cart::createOrderDetail(
                $orderId,
                $prod["productId"],
                $prod["productPrice"],
                $prod["cantidad"],
                $prod["subtotal"]
            );
        }

        Cart::createTransaction(
            $orderId,
            $usercod,
            $response->id,
            $total
        );

        Cart::clearCart($anoncod);

        echo "<h1>Orden Aceptada</h1>";
        echo "<p>Pago completado y orden registrada correctamente.</p>";
        echo "<p><strong>ID de Orden PayPal:</strong> " . $response->id . "</p>";
        echo "<p><strong>ID de Orden Local:</strong> " . $orderId . "</p>";
        echo '<br><a href="index.php?page=ProductosDigitales_ProductosDigitales">Volver a productos</a>';
    }
}