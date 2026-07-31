<?php 
//enviar a csv
//esto valida que los datos si hayan llegado por el POST
if($_SERVER["REQUEST_METHOD"]=== "POST"){


$Valoracion = htmlspecialchars($_POST['pregunta1']);

$Motivo = htmlspecialchars($_POST['pregunta2']);

$Area = htmlspecialchars($_POST['pregunta3']);

$archivo = 'respuestas_form.csv';
$nuevo = !file_exists($archivo);

//abrir archivo para agregar
$fp = fopen($archivo,'a');
//archivo vacio = agrega encabezados
if ($nuevo) {
    fputcsv($fp,['Valoracion','Motivo','Area']);
}   
//para agregar los datos
fputcsv($fp,[$Valoracion,$Motivo,$Area]);

fclose($fp);

}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta enviada</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: 'success',
    title: '¡Encuesta enviada!',
    text: 'Tus respuestas fueron guardadas correctamente.',
    confirmButtonColor: '#dc2626'
}).then(() => {
    window.location.href = 'agr_form.php';
});
</script>

</body>
</html>