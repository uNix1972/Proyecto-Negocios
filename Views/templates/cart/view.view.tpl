<style>
    .carrito-container {
        max-width: 900px;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    .carrito-container h1 {
        color: #333;
        border-bottom: 3px solid #2196F3;
        padding-bottom: 10px;
    }

    .carrito-table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        border-radius: 8px;
        overflow: hidden;
    }

    .carrito-table th {
        background-color: #2196F3;
        color: white;
        padding: 12px 15px;
        text-align: left;
    }

    .carrito-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
        vertical-align: middle;
    }

    .carrito-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .carrito-table tr:hover {
        background-color: #f1f1f1;
    }

    .badge-cantidad {
        background-color: #e3f2fd;
        color: #1565C0;
        padding: 4px 12px;
        border-radius: 12px;
        font-weight: bold;
    }

    .btn-eliminar {
        background-color: #f44336;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        font-size: 0.85em;
    }

    .btn-eliminar:hover {
        background-color: #c62828;
    }

    .total-box {
        margin-top: 20px;
        text-align: right;
        background-color: #e8f5e9;
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 1.2em;
        color: #2e7d32;
        font-weight: bold;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .acciones-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    .btn-volver {
        display: inline-block;
        background-color: #9e9e9e;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-volver:hover {
        background-color: #757575;
    }

    .btn-pagar {
        background-color: #FFC107;
        color: #333;
        padding: 12px 28px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        font-size: 1em;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .btn-pagar:hover {
        background-color: #e6ac00;
    }
</style>

<div class="carrito-container">
    <h1>🛒 Carrito de Compras</h1>

    <table class="carrito-table">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>

        {{foreach carrito}}
        <tr>
            <td>{{productName}}</td>
            <td>L. {{productPrice}}</td>
            <td><span class="badge-cantidad">{{cantidad}}</span></td>
            <td>L. {{subtotal}}</td>
            <td>
                <a href="index.php?page=Cart_Remove&productId={{productId}}" class="btn-eliminar">🗑 Eliminar</a>
            </td>
        </tr>
        {{endfor carrito}}
    </table>

    <div class="total-box">
        Total: L. {{total}}
    </div>

    <div class="acciones-footer">
        <a href="index.php?page=ProductosDigitales_ProductosDigitales" class="btn-volver">← Volver a productos</a>

        <form action="index.php?page=Checkout_Checkout" method="post">
            <button type="submit" class="btn-pagar">💳 Pagar con PayPal</button>
        </form>
    </div>
</div>