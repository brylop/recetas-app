<?php
// Importamos archivos subiendo un nivel (../)
require_once '../controllers/RecetaController.php';
require_once '../models/Receta.php';

$controller = new RecetaController();
$modelo = new Receta();
$mensaje = "";

// --- LOGICA: ELIMINAR ---
if (isset($_POST['eliminar_receta'])) {
    $id = $_POST['id_eliminar'];
    $img = $_POST['img_eliminar'];
    
    // Llamamos a la función de borrado
    if ($controller->borrarReceta($id, $img)) {
        $mensaje = "Receta eliminada correctamente.";
    } else {
        $mensaje = "Error al eliminar la receta.";
    }
}

// Obtener lista actualizada
$misRecetas = $modelo->obtenerTodas();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Recetas Locales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="../public/css/estilos.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="../index.php" style="font-size: 1.2rem; white-space: normal;">
                🍳 Buscador de recetas de comidas y bebidas en línea
            </a>
            
            <div class="d-flex">
                 <span class="navbar-text fw-bold text-primary">📂 Colección Local</span>
                 <a class="btn btn-sm btn-outline-secondary ms-3" href="../index.php">Volver al Buscador</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        
        <?php if($mensaje): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $mensaje ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(empty($misRecetas)): ?>
            <div class="text-center py-5">
                <h3 class="text-muted">Aún no has descargado ninguna receta.</h3>
                <a href="../index.php" class="btn btn-primary mt-3 rounded-pill">Ir a buscar recetas nuevas</a>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php foreach($misRecetas as $r): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="../public/imagenes/<?= $r['imagen_local'] ?>" class="card-img-top" alt="Plato">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate"><?= $r['titulo'] ?></h5>
                            <p class="small text-muted mb-2">
                                Guardado el: <?= date('d/m/Y', strtotime($r['fecha_guardado'])) ?>
                            </p>

                            <div class="mt-auto">
                                <button type="button" class="btn btn-info text-white btn-sm w-100 mb-2" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalLocal"
                                    data-titulo="<?= htmlspecialchars($r['titulo']) ?>"
                                    data-img="../public/imagenes/<?= $r['imagen_local'] ?>"
                                    data-instrucciones="<?= htmlspecialchars($r['instrucciones']) ?>"
                                    data-ingredientes="<?= htmlspecialchars($r['ingredientes']) ?>">
                                    👁️ Ver Receta
                                </button>

                                <form method="POST" onsubmit="return confirm('¿Estás seguro de borrar esta receta de tu PC?');">
                                    <input type="hidden" name="id_eliminar" value="<?= $r['id'] ?>">
                                    <input type="hidden" name="img_eliminar" value="<?= $r['imagen_local'] ?>">
                                    <button type="submit" name="eliminar_receta" class="btn btn-danger btn-sm w-100">
                                        🗑️ Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal fade" id="modalLocal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header bg-info text-white">
            <h5 class="modal-title" id="modalTitulo">Receta Guardada</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
                <div class="col-md-5">
                    <img id="modalImg" src="" class="img-fluid rounded mb-3 w-100">
                    <h6 class="fw-bold">Ingredientes:</h6>
                    <ul id="modalIngredientes" class="list-group list-group-flush small"></ul>
                </div>
                <div class="col-md-7">
                    <h6 class="fw-bold">Instrucciones:</h6>
                    <p id="modalInstrucciones" class="text-muted" style="white-space: pre-line;"></p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalLocal = document.getElementById('modalLocal');
        if (modalLocal) {
            modalLocal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget;
                
                document.getElementById('modalTitulo').textContent = button.getAttribute('data-titulo');
                document.getElementById('modalImg').src = button.getAttribute('data-img');
                document.getElementById('modalInstrucciones').textContent = button.getAttribute('data-instrucciones');
                
                const lista = document.getElementById('modalIngredientes');
                lista.innerHTML = '';
                const ingRaw = button.getAttribute('data-ingredientes');
                
                if(ingRaw) {
                    ingRaw.split(', ').forEach(item => {
                        let li = document.createElement('li');
                        li.className = 'list-group-item py-1 border-0';
                        li.textContent = '• ' + item;
                        lista.appendChild(li);
                    });
                }
            });
        }
    </script>
</body>
</html>