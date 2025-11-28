<?php
    require "../../src/conexao-bd.php";
    require "../../src/Repositorio/ProdutoRepositorio.php";

    $produtoRepositorio = new ProdutoRepositorio($pdo);
    $produtoRepositorio->excluir((int)$_GET['id']);

    header('Location: listar-produtos.php');
?>