<?php
    $nom=strval($_POST['nom']);
    $g=strval($_POST['gmail']);
    echo "<h3><b>El cliente ". $nom. ", con correo electronico ". $g. " ha ordenado el siguiente paquete: </b></h3><br<br>";
    echo "<br><b>Destino:</b><br>";
    $des=$_POST['des']??[];
    foreach($des as $d){
        echo $d. "<br>";
    }
    echo "<br><b>Actividades turísticas:</b><br>";
    $at=$_POST['act_turis']??[];
    foreach($at as $a){
        echo $a. "<br>";
    }
    echo "<br><b>Servicios adicionales:</b><br>";
    $sa=$_POST['ser_adi']??[];
    foreach($sa as $s){
        echo $s. "<br>";
    }
    
?>