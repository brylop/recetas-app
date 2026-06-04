<?php
require_once 'controllers/RecetaController.php';
$controller = new RecetaController();
$resultados = [];
$mensaje = "";

// Lógica de Búsqueda
if (isset($_GET['buscar'])) {
    $resultados = $controller->buscar($_GET['q'], $_GET['tipo']);
}

// Lógica de Guardado
if (isset($_POST['guardar_receta'])) {
    $datosReceta = [
        'id' => $_POST['id'],
        'titulo' => $_POST['titulo'],
        'img' => $_POST['img'],
        'instrucciones' => $_POST['instrucciones'],
        'tipo' => $_POST['tipo_receta']
    ];
    if($controller->guardarEnLocal($datosReceta)){
        $mensaje = "¡Receta e imagen descargadas correctamente!";
    } else {
        $mensaje = "La receta ya existe en tu base de datos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF8">
    <title>Buscador Híbrido de Recetas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">🍳 Buscador API</a>
            <a class="btn btn-warning" href="views/mis_recetas.php">📂 Ver Mis Recetas Locales</a>
        </div>
    </nav>

    <div class="container">
        <?php if($mensaje): ?>
            <div class="alert alert-success"><?= $mensaje ?></div>
        <?php endif; ?>

        <div class="card p-4 mb-4 shadow-sm">
            <form action="index.php" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" placeholder="Ej: Burger, Margarita..." required>
                </div>
                <div class="col-md-4">
                    <select name="tipo" class="form-select">
                        <option value="comida">Comida (MealDB)</option>
                        <option value="bebida">Bebidas (CocktailDB)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="buscar" class="btn btn-primary w-100">Buscar</button>
                </div>
            </form>
        </div>

        <div class="row">
            <?php foreach($resultados as $receta): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= $receta['img'] ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?= $receta['titulo'] ?></h5>
                            <span class="badge bg-info"><?= strtoupper($receta['tipo']) ?></span>
                            
                            <form method="POST" class="mt-2">
                                <input type="hidden" name="id" value="<?= $receta['id'] ?>">
                                <input type="hidden" name="titulo" value="<?= $receta['titulo'] ?>">
                                <input type="hidden" name="img" value="<?= $receta['img'] ?>">
                                <input type="hidden" name="instrucciones" value="<?= htmlspecialchars($receta['instrucciones']) ?>">
                                <input type="hidden" name="tipo_receta" value="<?= $receta['tipo'] ?>">
                                
                                <button type="submit" name="guardar_receta" class="btn btn-success btn-sm w-100 mt-2">
                                    💾 Descargar a Local
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>