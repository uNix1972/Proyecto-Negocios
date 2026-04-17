<?php

namespace Dao\Cart;

class Cart extends \Dao\Table
{
    public static function getProductosDisponibles()
    {
        $sqlAllProductosActivos = "SELECT * from products where productStatus in ('ACT');";
        $productosDisponibles = self::obtenerRegistros($sqlAllProductosActivos, array());

        $deltaAutorizada = \Utilities\Cart\CartFns::getAuthTimeDelta();
        $sqlCarretillaAutorizada = "select productId, sum(crrctd) as reserved
            from carretilla where TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaAutorizada = self::obtenerRegistros(
            $sqlCarretillaAutorizada,
            array("delta" => $deltaAutorizada)
        );

        $deltaNAutorizada = \Utilities\Cart\CartFns::getUnAuthTimeDelta();
        $sqlCarretillaNAutorizada = "select productId, sum(crrctd) as reserved
            from carretillaanon where TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaNAutorizada = self::obtenerRegistros(
            $sqlCarretillaNAutorizada,
            array("delta" => $deltaNAutorizada)
        );

        $productosCurados = array();

        foreach ($productosDisponibles as $producto) {
            if (!isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]] = $producto;
            }
        }

        foreach ($prodsCarretillaAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }

        foreach ($prodsCarretillaNAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }

        return $productosCurados;
    }

    public static function getProductoDisponible($productId)
    {
        $sqlAllProductosActivos = "SELECT * from products where productStatus in ('ACT') and productId=:productId;";
        $productosDisponibles = self::obtenerRegistros($sqlAllProductosActivos, array("productId" => $productId));

        $deltaAutorizada = \Utilities\Cart\CartFns::getAuthTimeDelta();
        $sqlCarretillaAutorizada = "select productId, sum(crrctd) as reserved
            from carretilla where productId=:productId and TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaAutorizada = self::obtenerRegistros(
            $sqlCarretillaAutorizada,
            array("productId" => $productId, "delta" => $deltaAutorizada)
        );

        $deltaNAutorizada = \Utilities\Cart\CartFns::getUnAuthTimeDelta();
        $sqlCarretillaNAutorizada = "select productId, sum(crrctd) as reserved
            from carretillaanon where productId = :productId and TIME_TO_SEC(TIMEDIFF(now(), crrfching)) <= :delta
            group by productId;";
        $prodsCarretillaNAutorizada = self::obtenerRegistros(
            $sqlCarretillaNAutorizada,
            array("productId" => $productId, "delta" => $deltaNAutorizada)
        );

        $productosCurados = array();

        foreach ($productosDisponibles as $producto) {
            if (!isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]] = $producto;
            }
        }

        foreach ($prodsCarretillaAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }

        foreach ($prodsCarretillaNAutorizada as $producto) {
            if (isset($productosCurados[$producto["productId"]])) {
                $productosCurados[$producto["productId"]]["productStock"] -= $producto["reserved"];
            }
        }

        return $productosCurados;
    }

    public static function getProducto($productId)
    {
        $sql = "SELECT * from products where productId=:productId;";
        return self::obtenerRegistros($sql, array("productId" => $productId));
    }

    public static function addToAnonCart($anoncod, $productId)
    {
        $sqlCheck = "SELECT * FROM carretillaanon
                     WHERE anoncod = :anoncod AND productId = :productId;";

        $existe = self::obtenerRegistros($sqlCheck, array(
            "anoncod" => $anoncod,
            "productId" => $productId
        ));

        if (!empty($existe)) {
            $sqlUpdate = "UPDATE carretillaanon
                          SET crrctd = crrctd + 1
                          WHERE anoncod = :anoncod AND productId = :productId;";

            return self::executeNonQuery($sqlUpdate, array(
                "anoncod" => $anoncod,
                "productId" => $productId
            ));
        } else {
            $sqlProducto = "SELECT productPrice FROM products WHERE productId = :productId;";
            $producto = self::obtenerRegistros($sqlProducto, array(
                "productId" => $productId
            ));

            $price = $producto[0]["productPrice"] ?? 0;

            $sqlInsert = "INSERT INTO carretillaanon
                (anoncod, productId, crrctd, crrprc, crrfching)
                VALUES
                (:anoncod, :productId, 1, :price, NOW());";

            return self::executeNonQuery($sqlInsert, array(
                "anoncod" => $anoncod,
                "productId" => $productId,
                "price" => $price
            ));
        }
    }

    public static function removeFromAnonCart($anoncod, $productId)
    {
        $sql = "DELETE FROM carretillaanon
                WHERE anoncod = :anoncod AND productId = :productId;";

        return self::executeNonQuery($sql, array(
            "anoncod" => $anoncod,
            "productId" => $productId
        ));
    }

    public static function getAnonCart($anoncod)
    {
        return self::getCart($anoncod);
    }

    public static function getCart($anoncod)
    {
        $sql = "SELECT
                    p.productId,
                    p.productName,
                    p.productPrice,
                    SUM(c.crrctd) as cantidad,
                    (SUM(c.crrctd) * p.productPrice) as subtotal
                FROM carretillaanon c
                INNER JOIN products p
                    ON p.productId = c.productId
                WHERE c.anoncod = :anoncod
                GROUP BY p.productId, p.productName, p.productPrice;";

        return self::obtenerRegistros($sql, array(
            "anoncod" => $anoncod
        ));
    }

    public static function clearCart($anoncod)
    {
        $sql = "DELETE FROM carretillaanon WHERE anoncod = :anoncod;";

        return self::executeNonQuery($sql, array(
            "anoncod" => $anoncod
        ));
    }

    public static function getCheckoutUserId()
    {
        $sql = "SELECT usercod FROM usuario ORDER BY usercod ASC LIMIT 1;";
        $result = self::obtenerRegistros($sql, array());
        return $result[0]["usercod"] ?? 0;
    }

    public static function createOrder($usercod, $orderTotal)
    {
        $sql = "INSERT INTO ordenes (usercod, orderTotal, orderStatus, orderDate)
                VALUES (:usercod, :orderTotal, 'PAG', NOW());";

        self::executeNonQuery($sql, array(
            "usercod" => $usercod,
            "orderTotal" => $orderTotal
        ));

        return self::getLastInsertId();
    }

    public static function createOrderDetail($orderId, $productId, $price, $qty, $subtotal)
    {
        $sql = "INSERT INTO ordenes_detalle
            (orderId, productId, itemPrice, itemQuantity, itemSubtotal)
            VALUES
            (:orderId, :productId, :itemPrice, :itemQuantity, :itemSubtotal);";

        return self::executeNonQuery($sql, array(
            "orderId" => $orderId,
            "productId" => $productId,
            "itemPrice" => $price,
            "itemQuantity" => $qty,
            "itemSubtotal" => $subtotal
        ));
    }

    public static function createTransaction($orderId, $usercod, $referenciaPago, $monto)
    {
        $sql = "INSERT INTO transacciones
            (orderId, usercod, metodoPago, referenciaPago, monto, estado, fechaTransaccion)
            VALUES
            (:orderId, :usercod, 'PAYPAL', :referenciaPago, :monto, 'PAG', NOW());";

        return self::executeNonQuery($sql, array(
            "orderId" => $orderId,
            "usercod" => $usercod,
            "referenciaPago" => $referenciaPago,
            "monto" => $monto
        ));
    }

    public static function getLastInsertId()
    {
        $sql = "SELECT LAST_INSERT_ID() as id;";
        $result = self::obtenerRegistros($sql, array());
        return $result[0]["id"] ?? 0;
    }
    public static function addOrderDetail($orderId, $productId, $price, $qty, $subtotal)
{
    $sql = "INSERT INTO ordenes_detalle
            (orderId, productId, itemPrice, itemQuantity, itemSubtotal)
            VALUES
            (:orderId, :productId, :price, :qty, :subtotal);";

    return self::executeNonQuery($sql, [
        "orderId" => $orderId,
        "productId" => $productId,
        "price" => $price,
        "qty" => $qty,
        "subtotal" => $subtotal
    ]);
}

public static function addTransaction($orderId, $usercod, $metodoPago, $referenciaPago, $monto)
{
    $sql = "INSERT INTO transacciones
            (orderId, usercod, metodoPago, referenciaPago, monto, estado, fechaTransaccion)
            VALUES
            (:orderId, :usercod, :metodoPago, :referenciaPago, :monto, 'COM', NOW());";

    return self::executeNonQuery($sql, [
        "orderId" => $orderId,
        "usercod" => $usercod,
        "metodoPago" => $metodoPago,
        "referenciaPago" => $referenciaPago,
        "monto" => $monto
    ]);
}
}