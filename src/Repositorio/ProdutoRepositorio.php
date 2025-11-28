<?php

class ProdutoRepositorio {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function buscarOpcoesParaCafe(): array {
        $stmt = $this->pdo->query('SELECT * FROM produtos WHERE tipo = "Café" ORDER BY preco');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarOpcoesParaAlmoco(): array {
        $stmt = $this->pdo->query('SELECT * FROM produtos WHERE tipo = "Almoço" ORDER BY preco');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarTodos(): array {
        $stmt = $this->pdo->query('SELECT * FROM produtos ORDER BY nome');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ObterPorId(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM produtos WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);
        return $produto ?: null;
    }

    public function excluir(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM produtos WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }    

    public function editar(int $id, string $nome, string $tipo, string $descricao, float $preco, string $imagem): void {
        $stmt = $this->pdo->prepare('UPDATE produtos SET nome = :nome, tipo = :tipo, descricao = :descricao, preco = :preco, imagem = :imagem WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':preco', $preco);
        $stmt->bindValue(':imagem', $imagem, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function cadastrar(string $nome, string $tipo, string $descricao, float $preco, string $imagem): void {
        $stmt = $this->pdo->prepare('INSERT INTO produtos (nome, tipo, descricao, preco, imagem) VALUES (:nome, :tipo, :descricao, :preco, :imagem)');
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':preco', $preco);
        $stmt->bindValue(':imagem', $imagem, PDO::PARAM_STR);
        $stmt->execute();
    }
}