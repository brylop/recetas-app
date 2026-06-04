<?php
// --- CORRECCIÓN DE RUTA 1: Usamos ruta absoluta para encontrar el modelo ---
require_once dirname(__DIR__) . '/models/Receta.php';

class RecetaController {

    // Formatear ingredientes (API a Texto Limpio)
    private function formatearIngredientes($item) {
        $lista = [];
        for ($i = 1; $i <= 20; $i++) {
            $nombre = $item['strIngredient' . $i] ?? null;
            $medida = $item['strMeasure' . $i] ?? null;
            
            if (!empty($nombre)) {
                $texto = trim($nombre);
                if (!empty($medida)) {
                    $texto .= " - " . trim($medida);
                }
                $lista[] = $texto;
            }
        }
        return implode(", ", $lista);
    }

    // Buscar en API
    public function buscar($termino, $tipo) {
        if ($tipo == 'comida') {
            $url = "https://www.themealdb.com/api/json/v1/1/search.php?s=" . urlencode($termino);
        } else {
            $url = "https://www.thecocktaildb.com/api/json/v1/1/search.php?s=" . urlencode($termino);
        }

        $json = @file_get_contents($url);
        
        if ($json === FALSE) return [];

        $data = json_decode($json, true);
        $resultados = [];
        $items = ($tipo == 'comida') ? ($data['meals'] ?? []) : ($data['drinks'] ?? []);

        if ($items) {
            foreach($items as $item) {
                $resultados[] = [
                    'id' => ($tipo == 'comida') ? $item['idMeal'] : $item['idDrink'],
                    'titulo' => ($tipo == 'comida') ? $item['strMeal'] : $item['strDrink'],
                    'img' => ($tipo == 'comida') ? $item['strMealThumb'] : $item['strDrinkThumb'],
                    'instrucciones' => $item['strInstructions'],
                    'tipo' => $tipo,
                    'ingredientes' => $this->formatearIngredientes($item)
                ];
            }
        }
        return $resultados;
    }

    // Guardar en Local
    public function guardarEnLocal($datos) {
        // Descargar imagen
        $urlImagen = $datos['img'];
        $contenidoImagen = @file_get_contents($urlImagen);
        
        if ($contenidoImagen) {
            $nombreImagen = uniqid() . '.jpg';
            // --- CORRECCIÓN DE RUTA 2: Usamos ruta absoluta para guardar la imagen ---
            $rutaDestino = dirname(__DIR__) . '/public/imagenes/' . $nombreImagen;
            file_put_contents($rutaDestino, $contenidoImagen);
        } else {
            $nombreImagen = 'default.jpg';
        }

        $modelo = new Receta();
        return $modelo->insertar($datos, $nombreImagen);
    }

    // Borrar Receta
    public function borrarReceta($id, $nombreImagen) {
        // --- CORRECCIÓN DE RUTA 3: Usamos ruta absoluta para borrar la imagen ---
        $rutaArchivo = dirname(__DIR__) . '/public/imagenes/' . $nombreImagen;

        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }

        $modelo = new Receta();
        return $modelo->eliminar($id);
    }
}
?>