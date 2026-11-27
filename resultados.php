<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php
    $nom=strval($_POST['nom']);
    $g=strval($_POST['gmail']);

    echo "<h3><b>El cliente ". $nom. ", con correo electronico ". $g. " ha ordenado el siguiente paquete: </b></h3>";

    echo "<br><b>Destino:</b><br>";
    $des=$_POST['des']??[];
    foreach($des as $d){
        echo $d. "<br>";
    }
    $t_des=count($des);
    if($t_des==0){
        echo "No seleccionaste ningún elemento<br>";
    }

    echo "<br><b>Actividades turísticas:</b><br>";
    $at=$_POST['act_turis']??[];
    foreach($at as $a){
        echo $a. "<br>";
    }
    $t_at=count($at);
    if($t_at==0){
        echo "No seleccionaste ningún elemento<br>";
    }

    echo "<br><b>Servicios adicionales:</b><br>";
    $sa=$_POST['ser_adi']??[];
    foreach($sa as $s){
        echo $s. "<br>";
    }
    $t_sa=count($sa);
    if($t_sa==0){
        echo "No seleccionaste ningún elemento<br>";
    }
    echo "<br>";

    echo "Total de destinos seleccionados: " . $t_des. "<br>";
    echo "Total de actividades seleccionadas: " . $t_at. "<br>";
    echo "Total de servicios seleccionados: " . $t_sa. "<br>";

    $t=$t_des+$t_at+$t_sa;
    echo "<br><b>Total general de elementos seleccionados: " . $t . "</b>";  
    ?>
</body>
</html>
