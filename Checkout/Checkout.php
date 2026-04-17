<?php

namespace Controllers\Checkout;

use Controllers\PublicController;

class Checkout extends PublicController
{
    public function run(): void
    {
        $viewData = array();

        if (!isset($_SESSION["anoncod"])) {
            echo "No hay carrito activo";
            die();
        }

        if ($this->isPostBack()) {
            $productos = \Dao\Cart\Cart::getAnonCart($_SESSION["anoncod"]);

            if (empty($productos)) {
                echo "Carrito vacío";
                die();
            }

            $PayPalOrder = new \Utilities\PayPal\PayPalOrder(
                "ORD-" . time(),
                "http://localhost:8080/Nwdev/mvc20261/index.php?page=Checkout_Error",
                "http://localhost:8080/Nwdev/mvc20261/index.php?page=Checkout_Accept"
            );

            foreach ($productos as $prod) {
                $PayPalOrder->addItem(
                    $prod["productName"],
                    $prod["productName"],
                    strval($prod["productId"]),
                    floatval($prod["productPrice"]),
                    0,
                    intval($prod["cantidad"]),
                    "DIGITAL_GOODS"
                );
            }

            $PayPalRestApi = new \Utilities\PayPal\PayPalRestApi(
                \Utilities\Context::getContextByKey("PAYPAL_CLIENT_ID"),
                \Utilities\Context::getContextByKey("PAYPAL_CLIENT_SECRET")
            );

            $PayPalRestApi->getAccessToken();
            $response = $PayPalRestApi->createOrder($PayPalOrder);

            $_SESSION["orderid"] = $response->id;

            foreach ($response->links as $link) {
                if ($link->rel == "approve") {
                    \Utilities\Site::redirectTo($link->href);
                }
            }

            die();
        }

        \Views\Renderer::render("paypal/checkout", $viewData);
    }
}