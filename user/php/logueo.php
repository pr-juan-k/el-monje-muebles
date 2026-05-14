<?php 
    $ruta = '../css';
    require("encabezado.php");
    require("listado.php");
    
    if (!empty($_POST["email"]) && !empty($_POST["contrase"])){
        
        $email_ingresado = trim($_POST["email"]);
        $pass_ingresada = trim($_POST["contrase"]);
        $usuario_encontrado = false;

        $archivo = fopen('../txt/usuarios.txt', 'r');

        // Recorremos el archivo línea por línea
        while (($linea = fgets($archivo)) !== false) {
            $datos = explode(';', trim($linea));
            
            // Verificamos que la línea tenga el formato correcto (usuario;password)
            if (count($datos) >= 2) {
                $user_archivo = trim($datos[0]);
                $pass_archivo = trim($datos[1]);

                // Comparamos AMBOS: email y contraseña
                if ($email_ingresado === $user_archivo && $pass_ingresada === $pass_archivo) {
                    $usuario_encontrado = true;
                    break; // Salimos del bucle porque ya lo encontramos
                }
            }
        }
        fclose($archivo);

        if($usuario_encontrado) {
            header('refresh:1;url=../cargarP/cargar.php');
            echo '<main>';
            muestro($email_ingresado, $pass_ingresada);
            
            date_default_timezone_set('America/Argentina/Tucuman');
            $fecHora = date('d-m-Y H:i:s');
            
            $archivo_log = fopen('../txt/log.txt', 'a');
            fputs($archivo_log, $email_ingresado . ' ' . $fecHora . PHP_EOL);
            fclose($archivo_log);

            echo '<p>Iniciaste sesión con éxito. Redirigiendo...</p>';
            
            echo '</main>';
        } else {
            echo "<main><p>Usuario o contraseña incorrectos.</p></main>";
            header('refresh:2;url=../index.php');
        }
    } else {
        echo "<main><p>UNO DE LOS CAMPOS ESTÁ VACÍO</p></main>";
        header('refresh:3;url=../index.php');
    }
    require("pie.php");
?>