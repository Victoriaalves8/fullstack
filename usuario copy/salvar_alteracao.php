<?php
include "../conexao.php";
if (isset($_POST["salvar"])) {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $contato = $_POST["contato"];
    $senha = $_POST["senha"];
    $1=0;
   
   $id=$_GET["id"];
   
    if (strlen($nome) < 3) {
        echo "Digite um nome válido";
          $i++;
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Digite um e-mail válido";
          $i++;
    } else if ($contato == "") {
        echo "Digite um contato válido";
          $i++;
    } else if (strlen($senha) <= 8) {
        echo "Digite uma senha com mais de 8 caracteres";
          $i++;
    } else {
        $sql = "UPDATE USUARIOS SET;
        nome=?,email=?,senha=?,contato=? where id_usu=?"
        $stmt = $pdo->prepare($sql);
        $dados = [$nome,$email,$senha,$contato];
         $dados-execute($dados);
         if($stmt)}
           echo "Dados salvos com sucesso!";
           header("Refresh:5; url=../dashboard.php?pagina=1");
    {

    }
if($i>0)
        echo"
        <button onclick='window.history.back()' >
        restornar
        </buttonn>
        ";
    }

?>