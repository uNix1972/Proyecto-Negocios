<style>
    .form-container {
        max-width: 600px;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    .form-container h2 {
        color: #333;
        border-bottom: 3px solid #4CAF50;
        padding-bottom: 10px;
    }

    .form-card {
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        color: #444;
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 0.95em;
        box-sizing: border-box;
        transition: border 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #4CAF50;
        outline: none;
        box-shadow: 0 0 4px rgba(76,175,80,0.3);
    }

    .form-group textarea {
        height: 100px;
        resize: vertical;
    }

    .preview-img {
        display: block;
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    }

    .select-estado {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 0.95em;
        box-sizing: border-box;
    }

    .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
    }

    .btn-guardar {
        background-color: #4CAF50;
        color: white;
        padding: 10px 28px;
        border: none;
        border-radius: 6px;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-guardar:hover {
        background-color: #45a049;
    }

    .btn-volver {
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
</style>

<div class="form-container">
    <h2>📦 Formulario de Producto Digital</h2>

    <div class="form-card">
        <form method="post">

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="productName" value="{{productName}}" placeholder="Nombre del producto">
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="productDescription" placeholder="Descripción del producto">{{productDescription}}</textarea>
            </div>

            <div class="form-group">
                <label>Precio (L.)</label>
                <input type="number" step="0.01" name="productPrice" value="{{productPrice}}" placeholder="0.00">
            </div>

            <div class="form-group">
                <label>URL Imagen</label>
                <input type="text" name="productImgUrl" value="{{productImgUrl}}" placeholder="https://...">
                <img 
                    class="preview-img" 
                    src="{{productImgUrl}}" 
                    alt="Preview"
                    onerror="this.style.display='none'"
                >
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="productStock" value="{{productStock}}" placeholder="0">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="productStatus" class="select-estado">
                    <option value="ACT" {{productStatus}} == "ACT" ? "selected" : "">Activo</option>
                    <option value="INA" {{productStatus}} == "INA" ? "selected" : "">Inactivo</option>
                </select>
            </div>

            <div class="form-footer">
                <a href="index.php?page=ProductosDigitales_ProductosDigitales" class="btn-volver">← Volver</a>
                <button type="submit" class="btn-guardar">💾 Guardar</button>
            </div>

        </form>
    </div>
</div>