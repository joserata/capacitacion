<?php include 'auth_check.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conexion = new mysqli("localhost", "root", "", "encuesta_app");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/* =====================================================
   USUARIO DEMO
   ===================================================== */

$usuario_id = 1;

/* =====================================================
   ENCUESTA ACTIVA
   ===================================================== */

$encuesta_id = 2;

/* =====================================================
   VARIABLES RESULTADO
   ===================================================== */

$mensaje = "";
$calificacion = 0;
$respuestasCorrectas = 0;
$totalPreguntas = 0;

/* =====================================================
   PROCESAR ENVÍO
   ===================================================== */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $encuesta_id = intval($_POST['encuesta_id']);

    /* =====================================================
       CREAR CABECERA RESPUESTA
       ===================================================== */

    $sqlRespuesta = "INSERT INTO respuestas
    (encuesta_id, usuario_id)
    VALUES
    ($encuesta_id, $usuario_id)";

    if(!$conexion->query($sqlRespuesta)){
        die("Error respuestas: " . $conexion->error);
    }

    $respuesta_id = $conexion->insert_id;

    /* =====================================================
       RECORRER RESPUESTAS
       ===================================================== */

    foreach ($_POST as $key => $value) {

        if(strpos($key, 'pregunta_') === 0){

            $pregunta_id = intval(str_replace('pregunta_', '', $key));

            /* =====================================================
               CONSULTAR TIPO PREGUNTA
               ===================================================== */

            $sqlTipo = "SELECT tipo
                        FROM preguntas
                        WHERE id = $pregunta_id";

            $resultadoTipo = $conexion->query($sqlTipo);

            if(!$resultadoTipo){
                die($conexion->error);
            }

            $tipoPregunta = $resultadoTipo->fetch_assoc();

            $tipo = $tipoPregunta['tipo'];

            /* =====================================================
               PREGUNTA TEXTO
               ===================================================== */

            if($tipo == 'texto'){

                $texto = $conexion->real_escape_string($value);

                $sqlDetalle = "INSERT INTO detalle_respuestas
                (respuesta_id, pregunta_id, respuesta_texto)
                VALUES
                ($respuesta_id, $pregunta_id, '$texto')";

                $conexion->query($sqlDetalle);

                continue;
            }

            $totalPreguntas++;

            /* =====================================================
               OPCIÓN MÚLTIPLE
               ===================================================== */

            if(is_array($value)){

                $usuarioOpciones = [];

                foreach($value as $opcion_id){

                    $opcion_id = intval($opcion_id);

                    $usuarioOpciones[] = $opcion_id;

                    $sqlDetalle = "INSERT INTO detalle_respuestas
                    (respuesta_id, pregunta_id, opcion_id)
                    VALUES
                    ($respuesta_id, $pregunta_id, $opcion_id)";

                    $conexion->query($sqlDetalle);
                }

                sort($usuarioOpciones);

                $sqlCorrectas = "SELECT id
                                 FROM opciones_respuesta
                                 WHERE pregunta_id = $pregunta_id
                                 AND es_correcta = 1";

                $resultadoCorrectas = $conexion->query($sqlCorrectas);

                $correctas = [];

                while($row = $resultadoCorrectas->fetch_assoc()){
                    $correctas[] = intval($row['id']);
                }

                sort($correctas);

                if($usuarioOpciones == $correctas){
                    $respuestasCorrectas++;
                }
            }

            /* =====================================================
               OPCIÓN ÚNICA
               ===================================================== */

            else{

                $opcion_id = intval($value);

                $sqlDetalle = "INSERT INTO detalle_respuestas
                (respuesta_id, pregunta_id, opcion_id)
                VALUES
                ($respuesta_id, $pregunta_id, $opcion_id)";

                if(!$conexion->query($sqlDetalle)){
                    die($conexion->error);
                }

                $sqlCorrecta = "SELECT es_correcta
                                FROM opciones_respuesta
                                WHERE id = $opcion_id";

                $resultadoCorrecta = $conexion->query($sqlCorrecta);

                $correcta = $resultadoCorrecta->fetch_assoc();

                if($correcta['es_correcta'] == 1){
                    $respuestasCorrectas++;
                }
            }
        }
    }

    /* =====================================================
       CALIFICACIÓN FINAL
       ===================================================== */

    if($totalPreguntas > 0){

        $calificacion =
        ($respuestasCorrectas / $totalPreguntas) * 5;
    }

    $calificacion = number_format($calificacion, 2);

    /* =====================================================
       GUARDAR CALIFICACIÓN
       ===================================================== */

    $sqlUpdate = "UPDATE respuestas
                  SET calificacion = '$calificacion'
                  WHERE id = $respuesta_id";

    $conexion->query($sqlUpdate);

    $mensaje = "
    <div class='resultado-ok'>

        <h2>Encuesta respondida correctamente</h2>

        <p>
            <strong>Calificación:</strong>
            $calificacion / 5.0
        </p>

        <p>
            <strong>Respuestas correctas:</strong>
            $respuestasCorrectas de $totalPreguntas
        </p>

    </div>
    ";
}

/* =====================================================
   CONSULTAR PREGUNTAS
   ===================================================== */

$sqlPreguntas = "SELECT *
                  FROM preguntas
                  WHERE encuesta_id = $encuesta_id
                  ORDER BY orden ASC";

$preguntas = $conexion->query($sqlPreguntas);

if(!$preguntas){
    die("Error preguntas: " . $conexion->error);
}
?>
<?php
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Sistema de Encuestas</title>

<style>

body{
    margin:0;
    padding:0;
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

.encuesta-box{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.card{
    width:90%;
    max-width:1000px;
    margin:0 auto;
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}

h1{
    margin:0;
    color:#333;
}

.pregunta{
    font-size:18px;
    font-weight:bold;
    margin-bottom:15px;
    color:#222;
}

.opcion{
    margin-bottom:12px;
}

textarea{
    width:100%;
    height:120px;
    border:1px solid #ccc;
    border-radius:10px;
    padding:10px;
    font-size:15px;
    resize:none;
}

button{
    background:#404040;
    color:white;
    border:none;
    padding:15px 30px;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#222;
}

#temporizador{
    position:fixed;
    top:20px;
    right:20px;
    background:#404040;
    color:white;
    padding:15px 25px;
    border-radius:12px;
    font-size:22px;
    font-weight:bold;
    z-index:999;
}

.resultado-ok{
    background:#d4edda;
    color:#155724;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}

input[type=radio],
input[type=checkbox]{
    transform:scale(1.2);
    margin-right:10px;
}

</style>

</head>

<body>

<div id="temporizador">
    10:00
</div>

<div class="container">

    <?php echo $mensaje; ?>

    <div class="encuesta-box">

        <h1>Encuestas Activas</h1>

        <br>

        <p>
            <strong>Encuesta ID:</strong>
            2
        </p>

        <p>
            <strong>Nombre:</strong>
            Infraestructura Tecnológica
        </p>

    </div>

    <form method="POST" id="formEncuesta">

        <input
            type="hidden"
            name="encuesta_id"
            value="2"
        >

        <?php while($pregunta = $preguntas->fetch_assoc()) { ?>

            <div class="card">

                <div class="pregunta">

                    <?php echo $pregunta['orden']; ?>.

                    <?php echo $pregunta['pregunta']; ?>

                </div>

                <?php

                $pregunta_id = $pregunta['id'];
                $tipo = $pregunta['tipo'];

                ?>

                <!-- =========================================
                     OPCIÓN ÚNICA
                     ========================================= -->

                <?php if($tipo == 'opcion_unica') { ?>

                    <?php

                    $sqlOpciones = "SELECT *
                                     FROM opciones_respuesta
                                     WHERE pregunta_id = $pregunta_id";

                    $opciones = $conexion->query($sqlOpciones);

                    ?>

                    <?php while($opcion = $opciones->fetch_assoc()) { ?>

                        <div class="opcion">

                            <label>

                                <input
                                    type="radio"
                                    name="pregunta_<?php echo $pregunta_id; ?>"
                                    value="<?php echo $opcion['id']; ?>"
                                    required
                                >

                                <?php echo $opcion['opcion']; ?>

                            </label>

                        </div>

                    <?php } ?>

                <?php } ?>

                <!-- =========================================
                     OPCIÓN MÚLTIPLE
                     ========================================= -->

                <?php if($tipo == 'opcion_multiple') { ?>

                    <?php

                    $sqlOpciones = "SELECT *
                                     FROM opciones_respuesta
                                     WHERE pregunta_id = $pregunta_id";

                    $opciones = $conexion->query($sqlOpciones);

                    ?>

                    <?php while($opcion = $opciones->fetch_assoc()) { ?>

                        <div class="opcion">

                            <label>

                                <input
                                    type="checkbox"
                                    name="pregunta_<?php echo $pregunta_id; ?>[]"
                                    value="<?php echo $opcion['id']; ?>"
                                >

                                <?php echo $opcion['opcion']; ?>

                            </label>

                        </div>

                    <?php } ?>

                <?php } ?>

                <!-- =========================================
                     TEXTO
                     ========================================= -->

                <?php if($tipo == 'texto') { ?>

                    <textarea
                        name="pregunta_<?php echo $pregunta_id; ?>"
                        required
                    ></textarea>

                <?php } ?>

            </div>

        <?php } ?>

        <button type="submit">

            Enviar Encuesta

        </button>

    </form>

</div>

<script>

let tiempo = 600;

let temporizador =
setInterval(actualizarTemporizador,1000);

function actualizarTemporizador(){

    let minutos = Math.floor(tiempo / 60);

    let segundos = tiempo % 60;

    segundos =
    segundos < 10 ? '0' + segundos : segundos;

    document.getElementById('temporizador')
    .innerHTML = minutos + ':' + segundos;

    if(tiempo <= 0){

        clearInterval(temporizador);

        alert('El tiempo ha finalizado.');

        document.getElementById('formEncuesta').submit();
    }

    tiempo--;
}

</script>

</body>
</html>
<style>
    .card-stat {
        min-height: 12vh;
    }

    .card-chart {
        min-height: 40vh;
    }
</style>

<?php
include 'includes/footer.php';
?>
