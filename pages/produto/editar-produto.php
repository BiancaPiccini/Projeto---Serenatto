<?php
  require "../../src/conexao-bd.php";
  require "../../src/Repositorio/ProdutoRepositorio.php";

  $produtoRepositorio = new ProdutoRepositorio($pdo);
  $produto = $produtoRepositorio->ObterPorId((int)$_GET['id']);  

  if (isset($_POST['editar'])) {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco']; 
            
    // Tratamento da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $imagemTmpPath = $_FILES['imagem']['tmp_name']; // Caminho temporário do arquivo enviado
        $imagemNome = basename($_FILES['imagem']['name']); // Nome original do arquivo
        $destino = 'img/' . $imagemNome; // Caminho completo do arquivo de destino

        // Move o arquivo para o diretório de uploads
        move_uploaded_file($imagemTmpPath, $destino);
    } else {
        $imagemNome = $produto['imagem']; // Manter a imagem atual se nenhuma nova for enviada
    }

    if (!empty($nome) && !empty($tipo) && !empty($descricao) && !empty($preco) && !empty($imagemNome)) {
      $produtoRepositorio->editar((int)$_GET['id'], $nome, $tipo, $descricao, $preco, $imagemNome);
      header('Location: listar-produtos.php');
    }
  }  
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
    <link rel="stylesheet" href="../../css/form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="../../img/icone-serenatto.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Serenatto - Editar Produto</title>
  </head>
  <body>
    <main>
      <section class="container-admin-banner">
        <img src="../../img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">
        <h1>Editar Produto</h1>
        <img class= "ornaments" src="../../img/ornaments-coffee.png" alt="ornaments">
      </section>
      <section class="container-form">
        <form method="POST" enctype="multipart/form-data">

          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" placeholder="Digite o nome do produto" value="<?= $produto['nome'] ?>" required>

          <div class="container-radio">
            <div>
                <label for="cafe">Café</label>
                <input type="radio" id="cafe" name="tipo" value="Café" <?= $produto['tipo'] == 'Café' ? "checked" : "" ?>>
            </div>
            <div>
                <label for="almoco">Almoço</label>
                <input type="radio" id="almoco" name="tipo" value="Almoço" <?= $produto['tipo'] == 'Almoço' ? "checked" : "" ?>>
            </div>
          </div>

          <label for="descricao">Descrição</label>
          <input type="text" id="descricao" name="descricao" placeholder="Digite uma descrição" value="<?= $produto['descricao'] ?>" required>

          <label for="preco">Preço</label>
          <input type="text" id="preco" name="preco" placeholder="Digite uma descrição" value="<?= $produto['preco'] ?>" required>

          <label for="imagem">Envie uma imagem do produto</label>
          <input type="file" name="imagem" accept="image/*" id="imagem" placeholder="Envie uma imagem" value="<?= $produto['imagem'] ?>">

          <input type="hidden" name="id" value="<?= $produto['id'] ?>">
          <input type="submit" name="editar" class="botao-cadastrar"  value="Editar produto"/>
          <input type="button" class="botao-cadastrar" value="Voltar" onclick="window.location.href='listar-produtos.php'">
        </form>

      </section>
    </main>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js" integrity="sha512-Rdk63VC+1UYzGSgd3u2iadi0joUrcwX0IWp2rTh6KXFoAmgOjRS99Vynz1lJPT8dLjvo6JZOqpAHJyfCEZ5KoA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../js/index.js"></script>
  </body>
</html>