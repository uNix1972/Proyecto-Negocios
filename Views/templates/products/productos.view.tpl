<style>
    .productos-container {
        max-width: 1000px;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    .productos-container h2 {
        color: #333;
        border-bottom: 3px solid #4CAF50;
        padding-bottom: 10px;
    }

    .btn-nuevo {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        margin-bottom: 20px;
        font-weight: bold;
    }

    .btn-nuevo:hover {
        background-color: #45a049;
    }

    .productos-table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        border-radius: 8px;
        overflow: hidden;
    }

    .productos-table th {
        background-color: #4CAF50;
        color: white;
        padding: 12px 15px;
        text-align: left;
    }

    .productos-table td {
        padding: 10px 15px;
        border-bottom: 1px solid #ddd;
        vertical-align: middle;
    }

    .productos-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .productos-table tr:hover {
        background-color: #f1f1f1;
    }

    .productos-table img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    }

    .estado-act {
        background-color: #d4edda;
        color: #155724;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.85em;
        font-weight: bold;
    }

    .btn-agregar { color: #4CAF50; font-weight: bold; text-decoration: none; }
    .btn-editar  { color: #2196F3; font-weight: bold; text-decoration: none; }
    .btn-eliminar{ color: #f44336; font-weight: bold; text-decoration: none; }

    .btn-agregar:hover  { text-decoration: underline; }
    .btn-editar:hover   { text-decoration: underline; }
    .btn-eliminar:hover { text-decoration: underline; }

    .btn-carrito {
        display: inline-block;
        margin-top: 20px;
        background-color: #2196F3;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .btn-carrito:hover {
        background-color: #1976D2;
    }
</style>

<div class="productos-container">
    <h2>Listado de Productos Digitales</h2>

    <a href="index.php?page=ProductosDigitales_ProductosDigitalesForm&mode=INS" class="btn-nuevo">+ Nuevo Producto</a>

    <table class="productos-table">
        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        {{foreach productos}}
        <tr>
            <td>{{productId}}</td>
            <td>
                <img 
                    src="{{productImgUrl}}" 
                    alt="{{productName}}"
                    onerror="this.src='https://placehold.co/80x80?text=Sin+Imagen'"
                >
            </td>
            <td>{{productName}}</td>
            <td>L. {{productPrice}}</td>
            <td>{{productStock}}</td>
            <td><span class="estado-act">{{productStatus}}</span></td>
            <td>
                <a href="index.php?page=Cart_Add&productId={{productId}}" class="btn-agregar">Agregar</a> |
                <a href="index.php?page=ProductosDigitales_ProductosDigitalesForm&mode=UPD&id={{productId}}" class="btn-editar">Editar</a> |
                <a href="index.php?page=ProductosDigitales_ProductosDigitalesForm&mode=DEL&id={{productId}}" class="btn-eliminar">Eliminar</a>
            </td>
        </tr>
        {{endfor productos}}
    </table>

    <a href="index.php?page=Cart_View" class="btn-carrito">🛒 Ver carrito</a>
</div>