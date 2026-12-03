<?php
   if(isset($_GET["id"])){
   $id=$_GET["id"];

   $stmt = $pdo->prepare('select * from usuarios where id_usu='.$id);
   $stmt->execute();
   $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);


   }
   ?>

<form action="salvar_cadastro.php" method="post">
    <label>Nome</label>
    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome" value="<?php echo $resultado[0]["nome"]; ?>"/>
    <label>Email</label>
    <input type="email" name="email" id="email" required placeholder="Digite seu email"value="<?php echo $resultado[0]["email"]; ?>"/>
    <label>Senha</label>
    <input type="password" name="senha" id="senha" required placeholder="Digite sua senha"value="<?php echo $resultado[0]["senha"]; ?>"/>
    <label>Contato</label>
    <input type="text" name="contato" required placeholder="Digite seu contato"value="<?php echo $resultado[0]["contato"]; ?>"/>
    <input id="id" name="id" value=<?=$id?> />
    <input id="salvar" name"salvar" type="submit" value="Salvar">

</form>
