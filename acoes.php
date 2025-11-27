<?php
require_once "dh.php";
function selecionarTabela ($nomeDaTabela){
    global $conexao;
    $sql = "SELECT * FROM $nomeDaTabela"; //pegando a tabela 
    $resultado = $conexao -> query($sql);

    if ($resultado -> num_rows > 0 ){
        return $resultado;
    }
    else{
        echo "Tabela $nomeDaTabela não encontrada ";
    }
}
selecionarTabela("usuarios")

?>