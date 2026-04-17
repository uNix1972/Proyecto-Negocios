<style>
    .success-container {
        max-width: 600px;
        margin: 40px auto;
        font-family: Arial, sans-serif;
        text-align: center;
    }

    .success-card {
        background-color: #fff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }

    .success-icon {
        font-size: 4em;
        margin-bottom: 10px;
    }

    .success-container h1 {
        color: #2e7d32;
        border-bottom: 3px solid #4CAF50;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .success-message {
        color: #555;
        font-size: 1.05em;
        margin-bottom: 24px;
    }

    .order-details {
        background-color: #f1f8f1;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
        text-align: left;
    }

    .order-details p {
        margin: 10px 0;
        color: #444;
        font-size: 0.95em;
    }

    .order-details strong {
        color: #2e7d32;
    }

    .badge-id {
        display: inline-block;
        background-color: #e8f5e9;
        color: #1b5e20;
        padding: 4px 14px;
        border-radius: 12px;
        font-weight: bold;
        font-family: monospace;
        font-size: 1em;
    }

    .btn-volver {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 12px 28px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        font-size: 1em;
    }

    .btn-volver:hover {
        background-color: #45a049;
    }
</style>

<div class="success-container">
    <div class="success-card">

        <div class="success-icon">✅</div>
        <h1>¡Orden Aceptada!</h1>

        <p class="success-message">{{message}}</p>

        <div class="order-details">
            <p>💳 <strong>ID de Orden PayPal:</strong> <span class="badge-id">{{paypalOrderId}}</span></p>
            <p>🧾 <strong>ID de Orden Local:</strong> <span class="badge-id">{{localOrderId}}</span></p>
        </div>

        <a href="index.php?page=ProductosDigitales_ProductosDigitales" class="btn-volver">← Volver a productos</a>

    </div>
</div>