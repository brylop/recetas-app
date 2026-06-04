<?php
require_once 'controllers/RecetaController.php';

$controller = new RecetaController();
$resultados = [];
$mensaje = "";
$tipoAlerta = "";

// --- LOGICA 1: BUSCAR EN API (GET) ---
if (isset($_GET['buscar']) && !empty($_GET['q'])) {
    $resultados = $controller->buscar($_GET['q'], $_GET['tipo']);
}

// --- LOGICA 2: GUARDAR EN LOCAL (POST) ---
if (isset($_POST['guardar_receta'])) {
    $datosReceta = [
        'id' => $_POST['id'],
        'titulo' => $_POST['titulo'],
        'img' => $_POST['img'],
        'instrucciones' => $_POST['instrucciones'],
        'ingredientes' => $_POST['ingredientes'],
        'tipo' => $_POST['tipo_receta']
    ];

    if($controller->guardarEnLocal($datosReceta)){
        $mensaje = "¡Éxito! La receta y la imagen se han descargado en tu PC.";
        $tipoAlerta = "success";
    } else {
        $mensaje = "Esta receta ya existe en tu colección local.";
        $tipoAlerta = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Recetas Online</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="public/css/estilos.css" rel="stylesheet">
</head>
<body>
    
    <div id="loader" class="d-none position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" 
         style="background: rgba(255,255,255,0.9); z-index: 9999; backdrop-filter: blur(5px);">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;" role="status"></div>
            <h4 class="mt-3 text-dark fw-bold">Procesando... 👨‍🍳</h4>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php" style="font-size: 1.2rem; white-space: normal;">
                🍳 Buscador de recetas de comidas y bebidas en línea
            </a>
            
            <div class="d-flex">
                <a class="btn btn-outline-dark btn-sm ms-3" href="views/mis_recetas.php">
                    📂 Ir a Mis Recetas Locales
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        
        <?php if($mensaje): ?>
            <div class="alert alert-<?= $tipoAlerta ?> alert-dismissible fade show shadow-sm" role="alert">
                <strong><?= ($tipoAlerta == 'success') ? '¡Genial!' : 'Atención:' ?></strong> <?= $mensaje ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card p-5 mb-5 search-card text-center">
            <h2 class="mb-4 search-title">Encuentra tu próxima inspiración culinaria</h2>
            
            <form action="index.php" method="GET" class="row g-3 justify-content-center">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control form-control-lg rounded-pill px-4" 
                           placeholder="Ej: Pasta, Chicken, Margarita..." 
                           value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <select name="tipo" class="form-select form-select-lg rounded-pill px-4">
                        <option value="comida" <?= (isset($_GET['tipo']) && $_GET['tipo'] == 'comida') ? 'selected' : '' ?>>🍛 Comidas</option>
                        <option value="bebida" <?= (isset($_GET['tipo']) && $_GET['tipo'] == 'bebida') ? 'selected' : '' ?>>🍹 Bebidas</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="buscar" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                        🔍 Buscar
                    </button>
                </div>
            </form>
            <div class="mt-3 text-muted small">
                Recomendación: Busca términos en inglés para más resultados (Ej: <i>Beef, Pie, Vodka</i>).
            </div>
        </div>

        <div class="row">
            <?php if(empty($resultados) && isset($_GET['buscar'])): ?>
                <div class="col-12 text-center py-5">
                    <h3 class="text-muted">😕 No encontramos recetas con ese nombre.</h3>
                </div>
            <?php endif; ?>

            <?php foreach($resultados as $receta): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="<?= $receta['img'] ?>" class="card-img-top" alt="Foto Receta">
                            <span class="position-absolute top-0 end-0 badge bg-white text-dark m-2 shadow-sm" style="opacity: 0.9;">
                                <?= ($receta['tipo'] == 'comida') ? '🍽️ Comida' : '🍸 Bebida' ?>
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate"><?= $receta['titulo'] ?></h5>
                            
                            <div class="mt-auto">
                                <button type="button" class="btn btn-outline-dark btn-sm w-100 mb-2 btn-detalle" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalReceta"
                                    data-titulo="<?= htmlspecialchars($receta['titulo']) ?>"
                                    data-img="<?= $receta['img'] ?>"
                                    data-instrucciones="<?= htmlspecialchars($receta['instrucciones']) ?>"
                                    data-ingredientes="<?= htmlspecialchars($receta['ingredientes']) ?>">
                                    👁️ Ver Detalles
                                </button>

                                <form method="POST">
                                    <input type="hidden" name="id" value="<?= $receta['id'] ?>">
                                    <input type="hidden" name="titulo" value="<?= $receta['titulo'] ?>">
                                    <input type="hidden" name="img" value="<?= $receta['img'] ?>">
                                    <input type="hidden" name="tipo_receta" value="<?= $receta['tipo'] ?>">
                                    <input type="hidden" name="ingredientes" value="<?= htmlspecialchars($receta['ingredientes']) ?>">
                                    <input type="hidden" name="instrucciones" value="<?= htmlspecialchars($receta['instrucciones']) ?>">
                                    
                                    <button type="submit" name="guardar_receta" class="btn btn-primary btn-sm w-100">
                                        💾 Guardar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal fade" id="modalReceta" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title fw-bold" id="modalTitulo">Receta</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
                <div class="col-md-5">
                    <img id="modalImg" src="" class="img-fluid rounded shadow w-100 mb-3" alt="Plato">
                    <h6 class="fw-bold text-primary">📝 Ingredientes:</h6>
                    <ul id="modalIngredientes" class="list-group list-group-flush small"></ul>
                </div>
                <div class="col-md-7">
                    <h6 class="fw-bold text-primary">🍳 Instrucciones:</h6>
                    <p id="modalInstrucciones" class="text-muted" style="white-space: pre-line; line-height: 1.6;"></p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loader
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                document.getElementById('loader').classList.remove('d-none');
            });
        });

        // Modal Lógica
        const modalReceta = document.getElementById('modalReceta');
        if (modalReceta) {
            modalReceta.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget;
                const titulo = button.getAttribute('data-titulo');
                const img = button.getAttribute('data-img');
                const instrucciones = button.getAttribute('data-instrucciones');
                const ingredientesRaw = button.getAttribute('data-ingredientes');

                document.getElementById('modalTitulo').textContent = titulo;
                document.getElementById('modalImg').src = img;
                document.getElementById('modalInstrucciones').textContent = instructions = instrucciones || 'Sin instrucciones.';

                const lista = document.getElementById('modalIngredientes');
                lista.innerHTML = ''; 
                if(ingredientesRaw) {
                    ingredientesRaw.split(', ').forEach(item => {
                        let li = document.createElement('li');
                        li.className = 'list-group-item px-0 py-1 border-0';
                        li.innerHTML = '• ' + item;
                        lista.appendChild(li);
                    });
                }
            });
        }
    </script>
</body>
</html>