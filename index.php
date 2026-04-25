<?php
session_start();

// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: index.html");
    exit();
}

// Cerrar sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}
?>

<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EXMEDIC - Expedientes</title>
    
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
        
        /* Barra superior delgada y limpia */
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
        
        .logout-box {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(255,255,255,0.15);
            padding: 8px 18px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .logout-box:hover {
            background-color: rgba(255,255,255,0.25);
        }
        
        .logout-btn {
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-btn:hover {
            color: #b2f0e8;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            padding: 30px;
            margin-bottom: 40px;
        }
        
        .table-title h2 {
            color: #008080;
            font-weight: 700;
        }
        
        .table thead {
            background-color: #008080;
            color: white;
        }
        
        .table tbody tr:hover {
            background-color: #e6f7f5;
        }
        
        .btn-teal {
            background-color: #20B2AA;
            border: none;
            color: white;
        }
        
        .btn-teal:hover {
            background-color: #008080;
        }
    </style>
</head>
<body>

    <!-- Barra superior delgada -->
    <div class="top-bar">
        <!-- Nombre EXMEDIC centrado -->
        <div class="brand-center">
            <i class="fa fa-folder-open"></i> EXMEDIC
        </div>
        
        <!-- Recuadro pequeño de Cerrar sesión a la derecha -->
        <div class="logout-box">
            <a href="?logout=true" class="logout-btn">
                <i class="fa fa-sign-out"></i> Cerrar sesión
            </a>
        </div>
    </div>

    <div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div class="row">
                    <div class="col-sm-8">
                        <h2>Listado de <b>Expedientes</b></h2>
                    </div>
                    <div class="col-sm-4 text-right">
                        <a href="create.php" class="btn btn-teal btn-lg">
                            <i class="fa fa-plus"></i> Agregar expediente
                        </a>
                    </div>
                </div>
            </div>
            
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Especialidad</th>
                        <th>Fecha de Expedición</th>
                        <th>Archivo PDF</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    include('database.php');
                    $db = new Database();
                    $listado = $db->read_expedientes();
                    
                    while ($row = mysqli_fetch_object($listado)){
                        $id = $row->id;
                        $especialidad = $row->especialidad;
                        $fecha = $row->fecha_expedicion;
                        $archivo = $row->archivo_pdf;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($especialidad); ?></td>
                            <td><?php echo $fecha; ?></td>
                            <td>
                                <a href="<?php echo $archivo; ?>" target="_blank" class="btn btn-default btn-sm">
                                    <i class="fa fa-file-pdf-o"></i> Ver PDF
                                </a>
                            </td>
                            <td>
                                <a href="update.php?id=<?php echo $id;?>" title="Editar">
                                    <i class="material-icons">&#xE254;</i>
                                </a>
                                <a href="delete.php?id=<?php echo $id;?>" title="Eliminar" 
                                   onclick="return confirm('¿Seguro que deseas eliminar este expediente?');">
                                    <i class="material-icons">&#xE872;</i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>       
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>