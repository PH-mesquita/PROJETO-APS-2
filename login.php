<?php


$id = $_POST['id'];
$senha = $_POST['senha'];

if($id == 'felipe' && $senha == 'senha'){
    header("Location: http://localhost/APS_Tela/SolEmprestimo/sol_empre.html");
    exit;
}else{
    if($id == 'adm' && $senha == 'senha'){
    header("Location:http://localhost/APS_Tela/Cadastro/cadastro.html");
    exit;
}else{
    echo "login invalido";}

}


?>