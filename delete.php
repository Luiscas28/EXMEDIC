<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

if (isset($_GET['id'])) {
    include('database.php');
    $db = new Database();
    
    $id = intval($_GET['id']);
    
    // Obtener el expediente antes de borrarlo para conocer la ruta del PDF
    $expediente = $db->single_expediente($id);
    
    if ($expediente && !empty($expediente->archivo_pdf)) {
        $ruta_archivo = __DIR__ . "/" . $expediente->archivo_pdf;
        if (file_exists($ruta_archivo)) {
            unlink($ruta_archivo);  // Eliminar el archivo físico
        }
    }
    
    $res = $db->delete_expediente($id);

    if ($res) {
        header('Location: index.php');
        exit();
    } else {
        echo "<div style='margin:20px; padding:15px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; border-radius:5px;'>
                <strong>Error:</strong> No se pudo eliminar el expediente.<br>
                <a href='index.php' class='btn btn-danger btn-sm mt-2'>Volver al listado</a>
              </div>";
    }
} else {
    header('Location: index.php');
    exit();
}
?>