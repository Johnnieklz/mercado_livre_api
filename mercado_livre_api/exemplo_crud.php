<?php

#Conectando
$conexao = mysqli_connect("localhost", "root", "", "db_mercado_livre")
or die(mysqli_connect_error());

#Select
$sql_consulta = "SELECT * FROM produtos";
$query_consulta = mysqli_query($conexao, $sql_consulta)
or die(mysqli_erro($conexao));