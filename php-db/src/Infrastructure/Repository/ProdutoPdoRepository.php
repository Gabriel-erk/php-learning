<?php

namespace Src\Infrastructure\Repository;

use Src\Domain\Model\Produto;
use Src\Domain\Repository\ProdutoRepository;
use PDOStatement;
use PDO;

class ProdutoPdoRepository implements ProdutoRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM produtos ORDER BY preco ASC');
        return $this->hydrateProducts($stmt);
    }

    private function hydrateProducts(PDOStatement $stmt): array
    {
        $stmt->execute();
        $dadosProdutos = $stmt->fetchAll();
        $produtos = [];

        foreach ($dadosProdutos as $dadosProduto) {
            $produtos[] = new Produto(
                $dadosProduto['id'],
                $dadosProduto['tipo'],
                $dadosProduto['nome'],
                $dadosProduto['descricao'],
                $dadosProduto['imagem'],
                $dadosProduto['preco']
            );
        }
        return $produtos;
    }

    public function produtosCafe(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM produtos WHERE tipo = 'Café' ORDER BY preco ASC");
        return $this->hydrateProducts($stmt);
    }

    public function produtosAlmoco(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM produtos WHERE tipo = 'Almoço'");
        return $this->hydrateProducts($stmt);
    }

    public function findById(int $id): ?Produto
    {
        $stmt = $this->pdo->prepare('SELECT * FROM produtos WHERE id = ?');
        $stmt->execute([
            $id
        ]);
        $dadosProduto = $stmt->fetch();

        if (is_null($dadosProduto)) {
            return null;
        }

        return new Produto(
            $dadosProduto['id'],
            $dadosProduto['tipo'],
            $dadosProduto['nome'],
            $dadosProduto['descricao'],
            $dadosProduto['imagem'],
            $dadosProduto['preco']
        );
    }

    public function save(Produto $produto): bool
    {
        if ($this->insert($produto)) {
            $produto->setId($this->pdo->lastInsertId());
            return true;
        }
        return false;
    }

    private function insert(Produto $produto): bool
    {
        if (is_null($produto->getId())) {
            $sql = 'INSERT INTO produtos (tipo, nome, descricao, imagem, preco)
                VALUES(:tipo, :nome, :descricao, :imagem, :preco)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':tipo' => $produto->getTipo(),
                ':nome' => $produto->getNome(),
                ':descricao' => $produto->getDescricao(),
                ':imagem' => $produto->getImagem(),
                ':preco' => $produto->getPreco()
            ]);
        }
        return $this->update($produto);
    }

    public function update(Produto $produto): bool
    {
        if (!is_null($produto->getId())) {
            $stmt = $this->pdo->prepare('UPDATE produtos SET tipo = :tipo, nome = :nome, descricao = :descricao, imagem = :imagem, preco = :preco WHERE id = :id');

            return $stmt->execute([
                ':tipo' => $produto->getTipo(),
                ':nome' => $produto->getNome(),
                ':descricao' => $produto->getDescricao(),
                ':imagem' => $produto->getImagem(),
                ':preco' => $produto->getPreco(),
                ':id' => $produto->getId()
            ]);
        }
        return $this->save($produto);
    }

    public function delete(Produto $produto): bool
    {
        $sql = 'DELETE FROM produtos WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $produto->getId()
        ]);
    }
}