<?php
    require "../../src/conexao-bd.php";
    require "../../src/Repositorio/UsuarioRepositorio.php";

    $usuarioRepositorio = new UsuarioRepositorio($pdo);
    $usuarioRepositorio->excluir((int)$_GET['id']);

    header('Location: listar-usuarios.php');
?>