<?php 
    require "../../src/conexao-bd.php";
    require "../../src/Repositorio/UsuarioRepositorio.php";

    $usuarioRepositorio = new UsuarioRepositorio($pdo);
    $usuarios = $usuarioRepositorio->buscarTodos();
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../../css/reset.css">
    <link rel="stylesheet" href="../../css/index.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="../../img/icone-serenatto.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Serenatto - Lista de Usuários</title>
  </head>
  <body>
    <main>
      <section class="container-admin-banner">
        <img src="../../img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">
        <h1>Admistração Serenatto</h1>
        <img class= "ornaments" src="../../img/ornaments-coffee.png" alt="ornaments">
      </section>
      <h2>Lista de Usuários</h2>

      <section class="container-table">
        <table>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Telefone</th>
              <th>Email</th>
              <th colspan="2">Ação</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($usuarios as $usuario): ?>
            <tr>
              <td><?= $usuario['nome'] ?></td>
              <td><?= $usuario['telefone'] ?></td>
              <td><?= $usuario['email'] ?></td>
              <td><a class="botao-editar" href="editar-usuario.php?id=<?= $usuario['id'] ?>">Editar</a></td>
              <td>
                <form action="excluir-usuario.php" method="GET">
                  <input type="hidden" name="id" value="<?php echo $usuario['id'] ?>">
                  <input type="button" class="botao-excluir" value="Excluir" 
                    onclick="if(confirm('Tem certeza que deseja excluir este usuário?')) { this.form.submit(); }">
                </form>
              </td>          
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>

        <div class="botoes-acao">
          <a class="botao-cadastrar" href="cadastrar-usuario.php">Cadastrar Novo Usuário</a> 
          <a class="botao-cadastrar" href="../index.php">Voltar</a> 
        </div>
      </section>
    </main>
  </body>
</html>