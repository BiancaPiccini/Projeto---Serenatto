<?php 
    require "../../src/conexao-bd.php";
    require "../../src/Repositorio/ProdutoRepositorio.php";

    $produtoRepositorio = new ProdutoRepositorio($pdo);
    $produtos = $produtoRepositorio->buscarTodos();
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../../../../css/reset.css">
    <link rel="stylesheet" href="../../css/index.css">
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="../../img/icone-serenatto.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Serenatto - Lista de Produtos</title>
  </head>
  <body>
    <main>
      <section class="container-admin-banner">
        <img src="../../img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">
        <h1>Admistração Serenatto</h1>
        <img class= "ornaments" src="../../img/ornaments-coffee.png" alt="ornaments">
      </section>
      <h2>Lista de Produtos</h2>

      <section class="container-table">
        <table>
          <thead>
            <tr>
              <th>Produto</th>
              <th>Tipo</th>
              <th>Descricão</th>
              <th>Valor</th>
              <th colspan="2">Ação</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($produtos as $produto): ?>
            <tr>
              <td><?php echo $produto['nome'] ?></td>
              <td><?php echo $produto['tipo'] ?></td>
              <td><?php echo $produto['descricao'] ?></td>
              <td>R$ <?php echo $produto['preco'] ?></td>
              <td><a class="botao-editar" href="editar-produto.php?id=<?php echo $produto['id'] ?>">Editar</a></td>
              <td>
                <form action="excluir-produto.php" method="GET">
                  <input type="hidden" name="id" value="<?php echo $produto['id'] ?>">
                  <input type="button" class="botao-excluir" value="Excluir" 
                    onclick="if(confirm('Tem certeza que deseja excluir este produto?')) { this.form.submit(); }">
                </form>
              </td>          
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <div class="botoes-acao">
          <a class="botao-cadastrar" href="cadastrar-produto.php">Cadastrar Novo Produto</a>
          <a class="botao-cadastrar" href="../index.php">Voltar</a> 
        </div>
      </section>
    </main>
  </body>
</html>