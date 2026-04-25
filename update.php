<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    header("Location: index.php");
    exit();
}

include("database.php");
$db = new Database();

$expediente = $db->single_expediente($id);

$message = "";
$class = "";

if (isset($_POST) && !empty($_POST)) {

    $especialidad = $db->sanitize($_POST['especialidad']);
    $fecha        = $db->sanitize($_POST['fecha_expedicion']);

    $ruta_para_bd = $expediente->archivo_pdf; // Por defecto mantiene el actual

    // Manejo del PDF (solo si se sube uno nuevo)
    if (!empty($_FILES['archivo_pdf']['name'])) {
        $upload_dir = __DIR__ . "/uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $archivo_nombre = basename($_FILES['archivo_pdf']['name']);
        $extension      = strtolower(pathinfo($archivo_nombre, PATHINFO_EXTENSION));

        if ($extension !== "pdf") {
            $message = "Solo se permiten archivos PDF";
            $class   = "alert alert-warning";
        } else {
            $nombre_final = uniqid("exp_", true) . "." . $extension;
            $ruta_destino = $upload_dir . $nombre_final;

            if (move_uploaded_file($_FILES['archivo_pdf']['tmp_name'], $ruta_destino)) {
                // CORRECCIÓN: Eliminar el PDF antiguo si existe
                $ruta_vieja = __DIR__ . "/" . $expediente->archivo_pdf;
                if (file_exists($ruta_vieja)) {
                    unlink($ruta_vieja);
                }
                $ruta_para_bd = "uploads/" . $nombre_final;
            } else {
                $message = "Error al subir el nuevo archivo PDF";
                $class   = "alert alert-danger";
            }
        }
    }

    if (empty($message)) {
        $res = $db->update_expediente($especialidad, $fecha, $ruta_para_bd, $id);

        if ($res) {
            $message = "Expediente actualizado con éxito";
            $class   = "alert alert-success";
            // Actualizar datos mostrados
            $expediente = $db->single_expediente($id);
        } else {
            $message = "No se pudieron actualizar los datos";
            $class   = "alert alert-danger";
        }
    }
}
?>

<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EXMEDIC - Editar Expediente</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round|Open+Sans">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #008080, #20B2AA);
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding-top: 85px;
        }
        
        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background-color: rgba(0, 128, 128, 0.95);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        
        .brand-center {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 28px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .back-box {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(255,255,255,0.15);
            padding: 8px 18px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .back-box:hover {
            background-color: rgba(255,255,255,0.25);
        }
        
        .back-btn {
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-btn:hover {
            color: #b2f0e8;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            padding: 40px;
            max-width: 800px;
        }
        
        .form-title {
            color: #008080;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .btn-teal {
            background-color: #20B2AA;
            border: none;
            color: white;
            padding: 12px 25px;
        }
        
        .btn-teal:hover {
            background-color: #008080;
        }
        
        .form-control:focus {
            border-color: #20B2AA;
            box-shadow: 0 0 0 3px rgba(32, 178, 170, 0.2);
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="brand-center">
            <i class="fa fa-folder-open"></i> EXMEDIC
        </div>
        <div class="back-box">
            <a href="index.php" class="back-btn">
                <i class="fa fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="container">
        <h2 class="form-title"><i class="fa fa-edit"></i> Editar Expediente</h2>

        <?php if (!empty($message)) { ?>
            <div class="<?php echo $class; ?> alert-dismissible" style="margin-bottom:25px;">
                <?php echo $message; ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php } ?>

        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Especialidad:</label>
                        <input type="text" name="especialidad" class="form-control" required 
                               value="<?php echo htmlspecialchars($expediente->especialidad ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Fecha de expedición:</label>
                        <input type="date" name="fecha_expedicion" class="form-control" required 
                               value="<?php echo $expediente->fecha_expedicion ?? ''; ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Archivo PDF actual:</label><br>
                <a href="<?php echo htmlspecialchars($expediente->archivo_pdf ?? '#'); ?>" 
                   target="_blank" class="btn btn-default">
                    <i class="fa fa-file-pdf-o"></i> Ver PDF actual
                </a>
            </div>

            <div class="form-group">
                <label>Nuevo PDF (opcional - reemplazará al actual):</label>
                <input type="file" name="archivo_pdf" class="form-control" accept="application/pdf">
            </div>

            <div class="text-right">
                <button type="submit" class="btn btn-teal btn-lg">
                    <i class="fa fa-save"></i> Actualizar expediente
                </button>
            </div>
        </form>
    </div>

</body>
</html>