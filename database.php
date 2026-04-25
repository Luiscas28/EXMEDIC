<?php
	
	class Database{
		private $con;
		private $dbhost="localhost";
		private $dbuser="root";
		private $dbpass="";
		private $dbname="exmedic";
		
		function __construct(){
			$this->connect_db();
		}
		
		public function connect_db(){
			$this->con = mysqli_connect($this->dbhost, $this->dbuser, $this->dbpass, $this->dbname);
			if(mysqli_connect_error()){
				die("Conexión a la base de datos falló " . mysqli_connect_error() . mysqli_connect_errno());
			}
        }

        // ======================
        // EXPEDIENTES
        // ======================
        public function read_expedientes(){
            $sql = "SELECT * FROM expedientes";
            $res = mysqli_query($this->con, $sql);
            return $res;
        }

        public function create_expediente($especialidad, $fecha_expedicion, $archivo_pdf){
            $sql = "INSERT INTO expedientes (especialidad, fecha_expedicion, archivo_pdf) 
                    VALUES ('$especialidad', '$fecha_expedicion', '$archivo_pdf')";
            $res = mysqli_query($this->con, $sql);
            return $res ? true : false;
        }

        public function single_expediente($id){
            $sql = "SELECT * FROM expedientes WHERE id='$id'";
            $res = mysqli_query($this->con, $sql);
            return mysqli_fetch_object($res);
        }

        public function update_expediente($especialidad, $fecha_expedicion, $archivo_pdf, $id){
            $sql = "UPDATE expedientes 
                    SET especialidad='$especialidad', fecha_expedicion='$fecha_expedicion', archivo_pdf='$archivo_pdf' 
                    WHERE id=$id";
            $res = mysqli_query($this->con, $sql);
            return $res ? true : false;
        }

        public function delete_expediente($id){
            $sql = "DELETE FROM expedientes WHERE id=$id";
            $res = mysqli_query($this->con, $sql);
            return $res ? true : false;
        }

        // ======================
        // USUARIOS
        // ======================
        public function create_usuario($nombre_usuario, $password){
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO usuarios (nombre_usuario, contraseña) 
                    VALUES ('$nombre_usuario', '$password_hash')";
            $res = mysqli_query($this->con, $sql);
            return $res ? true : false;
        }

        public function login_usuario($nombre_usuario, $password){
            $sql = "SELECT * FROM usuarios WHERE nombre_usuario='$nombre_usuario'";
            $res = mysqli_query($this->con, $sql);

            if($res && mysqli_num_rows($res) > 0){
                $user = mysqli_fetch_assoc($res);
                if(password_verify($password, $user['contraseña'])){
                    return $user;
                }
            }
            return false;
        }

        // ======================
        // SEGURIDAD
        // ======================
        public function sanitize($var){
            return mysqli_real_escape_string($this->con, $var);
        }
}

// CORRECCIÓN: Crear usuario admin solo si no existe
$db = new Database();
$admin_exists = $db->login_usuario("admin", "12345");
if (!$admin_exists) {
    $db->create_usuario("admin", "12345");
}

?>