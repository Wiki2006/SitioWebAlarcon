<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada | Escuela Cambiar</title>
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .error-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 1rem;
        }
        .error-icon {
            font-size: 4rem;
            color: var(--secondary);
            margin-bottom: 2rem;
        }
        .btn-back {
            margin-top: 2rem;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="fas fa-search-minus"></i>
        </div>
        <h1 class="error-code">404</h1>
        <h2>¡Uy! Parece que te has perdido</h2>
        <p>La página que buscas no existe o ha sido movida.</p>
        
        <a href="index" class="btn-primary btn-back">
            <i class="fas fa-home"></i> Volver al Inicio
        </a>
    </div>
</body>
</html>