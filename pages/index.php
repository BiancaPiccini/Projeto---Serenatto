<?php 
    require "../src/conexao-bd.php";
    require "../src/Repositorio/ProdutoRepositorio.php";

    $produtoRepositorio = new ProdutoRepositorio($pdo);
    $cafe = $produtoRepositorio->buscarOpcoesParaCafe();
    $almoco = $produtoRepositorio->buscarOpcoesParaAlmoco();
?>

<!doctype html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="stylesheet" href="../css/reset.css">
        <link rel="stylesheet" href="../css/index.css">
        <link rel="stylesheet" href="../css/header.css">
        <link rel="stylesheet" href="../css/footer.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="icon" href="../img/icone-serenatto.png" type="image/x-icon">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
        <title>Serenatto - Cardápio</title>
    </head>
    <body>
        <main>
            <?php include 'header.php'; ?>

            <section class="container-banner">
                <div class="container-texto-banner">
                    <img src="../img/logo-serenatto.png" class="logo" alt="logo-serenatto">
                </div>
            </section>
            <h2 id="cardapio">Cardápio Digital</h2>
            <section class="container-cafe-manha">
                <div class="container-cafe-manha-titulo">
                    <h3>Opções para o Café</h3>
                    <img class= "ornaments" src="../img/ornaments-coffee.png" alt="ornaments">
                </div>
                <div class="container-cafe-manha-produtos">
                    <?php foreach ($cafe as $produto): ?>
                        <div class="container-produto">
                            <div class="container-foto">
                                <img src="../img/<?php echo $produto['imagem'] ?>">
                            </div>
                            <p><?php echo $produto['nome'] ?></p>
                            <p><?php echo $produto['descricao'] ?></p>
                            <p>R$ <?php echo $produto['preco'] ?></p>
                            
                            <section class="btn-comprar">
                                <a href="#"><button>Comprar</button></a>
                            </section>
                        </div>  
                    <?php endforeach; ?>              
                </div>
            </section>
            <section class="container-almoco">
                <div class="container-almoco-titulo">
                    <h3>Opções para o Almoço</h3>
                    <img class= "ornaments" src="../img/ornaments-coffee.png" alt="ornaments">
                </div>
                <div class="container-almoco-produtos">
                    <?php foreach ($almoco as $produto): ?>
                        <div class="container-produto">
                            <div class="container-foto">
                                <img src="../img/<?php echo $produto['imagem'] ?>">
                            </div>
                            <p><?php echo $produto['nome'] ?></p>
                            <p><?php echo $produto['descricao'] ?></p>
                            <p>R$ <?php echo $produto['preco'] ?></p>

                            <section class="btn-comprar">
                                <a href="#"><button>Comprar</button></a>
                            </section>
                        </div>
                    <?php endforeach; ?>              
                </div>
            </section>

            <?php include 'footer.php'; ?>
        </main>   
    </body>
</html>