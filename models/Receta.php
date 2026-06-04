<?php
// --- CORRECCIÓN DE RUTA: Buscar db.php de forma absoluta ---
require_once dirname(__DIR__) . '/config/db.php';

class Receta {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function insertar($datos, $imgLocal) {
        $check = $this->db->prepare("SELECT id FROM recetas WHERE id_externo = ?");
        $check->execute([$datos['id']]);
        
        if($check->rowCount() > 0) return false;

        $sql = "INSERT INTO recetas (id_externo, titulo, tipo, instrucciones, imagen_local, ingredientes) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $datos['id'], 
            $datos['titulo'], 
            $datos['tipo'], 
            $datos['instrucciones'], 
            $imgLocal, 
            $datos['ingredientes']
        ]);
    }
    
    public function obtenerTodas() {
        $stmt = $this->db->query("SELECT * FROM recetas ORDER BY fecha_guardado DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM recetas WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>