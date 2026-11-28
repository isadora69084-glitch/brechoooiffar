<?php

namespace App\Models;

use CodeIgniter\Model;

class FotoProdutoModel extends Model
{
    protected $table            = 'fotos_produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['produto_id', 'nome_arquivo', 'caminho', 'capa'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function doProduto(int $produtoId): array
    {
        return $this->where('produto_id', $produtoId)->orderBy('capa', 'DESC')->orderBy('id', 'ASC')->findAll();
    }

    /** RN03 - só uma capa por produto: desmarca as outras e marca a escolhida. */
    public function definirCapa(int $produtoId, int $fotoId): void
    {
        $this->where('produto_id', $produtoId)->set(['capa' => 0])->update();
        $this->update($fotoId, ['capa' => 1]);
    }

    /** RN04 - se há fotos e nenhuma é capa, a primeira enviada vira capa. */
    public function garantirCapa(int $produtoId): void
    {
        $temCapa = $this->where('produto_id', $produtoId)->where('capa', 1)->countAllResults();
        if ($temCapa === 0) {
            $primeira = $this->where('produto_id', $produtoId)->orderBy('id', 'ASC')->first();
            if ($primeira) {
                $this->update($primeira['id'], ['capa' => 1]);
            }
        }
    }

    /** Apaga os arquivos físicos de todas as fotos do produto (RF20). */
    public function apagarArquivosDoProduto(int $produtoId): void
    {
        foreach ($this->where('produto_id', $produtoId)->findAll() as $foto) {
            $arquivo = FCPATH . $foto['caminho'];
            if (is_file($arquivo)) {
                @unlink($arquivo);
            }
        }
    }
}
