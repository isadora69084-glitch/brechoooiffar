<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\FotoProdutoModel;
use App\Models\MarcaModel;
use App\Models\ProdutoModel;

class ProdutoController extends BaseController
{
    protected ProdutoModel $produtos;
    protected FotoProdutoModel $fotos;

    private const EXT_PERMITIDAS  = ['jpg', 'jpeg', 'png', 'webp'];
    private const MIME_PERMITIDOS = ['image/jpeg', 'image/png', 'image/webp'];
    private const TAMANHO_MAX_KB  = 2048; // RF22 - 2 MB
    private const PASTA           = 'uploads/produtos';

    public function __construct()
    {
        $this->produtos = new ProdutoModel();
        $this->fotos    = new FotoProdutoModel();
    }

    // RF16 - admin vê todos; vendedor só os próprios
    public function index()
    {
        $this->produtos->comDetalhes();

        if (! eh_admin()) {
            $this->produtos->where('produtos.usuario_id', session()->get('id'));
        }

        $busca  = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        if ($busca !== '') {
            $this->produtos->like('produtos.titulo', $busca);
        }
        if (in_array($status, ProdutoModel::STATUS, true)) {
            $this->produtos->where('produtos.status', $status);
        }

        $lista = $this->produtos->orderBy('produtos.id', 'DESC')->paginate(10);

        return view('produtos/index', [
            'produtos' => $lista,
            'pager'    => $this->produtos->pager,
            'busca'    => $busca,
            'status'   => $status,
        ]);
    }

    // RF14
    public function novo()
    {
        return view('produtos/form', $this->dadosFormulario());
    }

    public function salvar()
    {
        $dados = $this->coletarDados();

        if (! $this->validateData($dados, $this->produtos->regras(), $this->produtos->mensagens())) {
            return redirect()->back()->withInput()->with('erros', $this->validator->getErrors());
        }

        $dados['usuario_id'] = (int) session()->get('id'); // RF15 - nunca vem do formulário
        $dados['status']     = 'disponivel';

        $id = $this->produtos->insert($dados);

        [$enviadas, $erros] = $this->processarUploads((int) $id);

        $redirect = redirect()->to('/painel/produtos/editar/' . $id)
            ->with('sucesso', 'Produto cadastrado com sucesso!' . ($enviadas ? " {$enviadas} foto(s) enviada(s)." : ''));
        if ($erros) {
            $redirect->with('erros', $erros);
        }
        return $redirect;
    }

    public function editar(int $id)
    {
        $produto = $this->obter($id);
        if (! $produto) {
            return redirect()->to('/painel/produtos');
        }

        return view('produtos/form', $this->dadosFormulario() + [
            'produto' => $produto,
            'fotos'   => $this->fotos->doProduto($id),
        ]);
    }

    // RF17
    public function atualizar(int $id)
    {
        $produto = $this->obter($id);
        if (! $produto) {
            return redirect()->to('/painel/produtos');
        }

        $dados = $this->coletarDados();
        if (! $this->validateData($dados, $this->produtos->regras(), $this->produtos->mensagens())) {
            return redirect()->back()->withInput()->with('erros', $this->validator->getErrors());
        }

        // usuario_id e status não são alterados por aqui
        $this->produtos->update($id, $dados);

        [$enviadas, $erros] = $this->processarUploads($id);

        $redirect = redirect()->to('/painel/produtos/editar/' . $id)
            ->with('sucesso', 'Produto atualizado com sucesso!' . ($enviadas ? " {$enviadas} foto(s) enviada(s)." : ''));
        if ($erros) {
            $redirect->with('erros', $erros);
        }
        return $redirect;
    }

    // RF17 + RF20 - exclui produto e suas fotos (arquivos + banco)
    public function excluir(int $id)
    {
        $produto = $this->obter($id);
        if (! $produto) {
            return redirect()->to('/painel/produtos');
        }

        $this->fotos->apagarArquivosDoProduto($id);
        $this->fotos->where('produto_id', $id)->delete();
        $this->produtos->delete($id);

        return redirect()->to('/painel/produtos')->with('sucesso', 'Produto excluído com sucesso.');
    }

    // RF18
    public function status(int $id)
    {
        $produto = $this->obter($id);
        if (! $produto) {
            return redirect()->to('/painel/produtos');
        }

        $novo = (string) $this->request->getPost('status');
        if (! in_array($novo, ProdutoModel::STATUS, true)) {
            return redirect()->back()->with('erro', 'Status inválido.');
        }

        $this->produtos->update($id, ['status' => $novo]);
        return redirect()->back()->with('sucesso', 'Status alterado para "' . $novo . '".');
    }

    // ------------------------------------------------------------------
    // FOTOS (RF21 a RF25)
    // ------------------------------------------------------------------
    public function enviarFotos(int $id)
    {
        $produto = $this->obter($id);
        if (! $produto) {
            return redirect()->to('/painel/produtos');
        }

        [$enviadas, $erros] = $this->processarUploads($id);

        $redirect = redirect()->to('/painel/produtos/editar/' . $id);
        if ($enviadas) {
            $redirect->with('sucesso', "{$enviadas} foto(s) enviada(s) com sucesso!");
        } elseif (! $erros) {
            $redirect->with('erro', 'Selecione ao menos uma imagem.');
        }
        if ($erros) {
            $redirect->with('erros', $erros);
        }
        return $redirect;
    }

    public function definirCapa(int $fotoId)
    {
        $foto = $this->fotos->find($fotoId);
        if (! $foto || ! $this->obter((int) $foto['produto_id'])) {
            return redirect()->to('/painel/produtos');
        }

        $this->fotos->definirCapa((int) $foto['produto_id'], $fotoId); // RN03
        return redirect()->to('/painel/produtos/editar/' . $foto['produto_id'])->with('sucesso', 'Foto de capa definida.');
    }

    public function excluirFoto(int $fotoId)
    {
        $foto = $this->fotos->find($fotoId);
        if (! $foto || ! $this->obter((int) $foto['produto_id'])) {
            return redirect()->to('/painel/produtos');
        }

        $arquivo = FCPATH . $foto['caminho'];
        if (is_file($arquivo)) {
            @unlink($arquivo);
        }
        $this->fotos->delete($fotoId);
        $this->fotos->garantirCapa((int) $foto['produto_id']); // RN04

        return redirect()->to('/painel/produtos/editar/' . $foto['produto_id'])->with('sucesso', 'Foto excluída.');
    }

    // ------------------------------------------------------------------
    // Auxiliares
    // ------------------------------------------------------------------

    /**
     * RN06 - vendedor só mexe nos próprios produtos, mesmo digitando a URL.
     * Retorna o produto ou null (já deixando a mensagem de erro na sessão).
     */
    private function obter(int $id): ?array
    {
        $produto = $this->produtos->find($id);

        if (! $produto) {
            session()->setFlashdata('erro', 'Produto não encontrado.');
            return null;
        }
        if (! eh_admin() && (int) $produto['usuario_id'] !== (int) session()->get('id')) {
            session()->setFlashdata('erro', 'Você não tem permissão para alterar este produto.');
            return null;
        }
        return $produto;
    }

    private function dadosFormulario(): array
    {
        return [
            'categorias' => (new CategoriaModel())->orderBy('nome')->findAll(),
            'marcas'     => (new MarcaModel())->orderBy('nome')->findAll(),
        ];
    }

    /** Lê só os campos permitidos (usuario_id e status NUNCA vêm do formulário). */
    private function coletarDados(): array
    {
        $preco = trim((string) $this->request->getPost('preco'));
        $preco = str_replace(['R$', ' '], '', $preco);
        if (str_contains($preco, ',')) {            // 1.299,90 -> 1299.90
            $preco = str_replace('.', '', $preco);
            $preco = str_replace(',', '.', $preco);
        }

        return [
            'titulo'             => trim((string) $this->request->getPost('titulo')),
            'descricao'          => trim((string) $this->request->getPost('descricao')),
            'preco'              => $preco,
            'tamanho'            => trim((string) $this->request->getPost('tamanho')),
            'estado_conservacao' => (string) $this->request->getPost('estado_conservacao'),
            'categoria_id'       => $this->request->getPost('categoria_id'),
            'marca_id'           => $this->request->getPost('marca_id'),
        ];
    }

    /**
     * RF21/RF22/RF23 - recebe uma ou várias fotos (jpg, jpeg, png, webp até 2 MB),
     * gera nome único e grava no banco. Retorna [quantidade enviada, erros].
     */
    private function processarUploads(int $produtoId): array
    {
        $arquivos = $this->request->getFileMultiple('fotos');
        $enviadas = 0;
        $erros    = [];

        if (empty($arquivos)) {
            return [0, []];
        }

        $pasta = FCPATH . self::PASTA;
        if (! is_dir($pasta)) {
            mkdir($pasta, 0755, true);
        }

        foreach ($arquivos as $arquivo) {
            if ($arquivo->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $nomeOriginal = $arquivo->getClientName();

            if (! $arquivo->isValid()) {
                $erros[] = "{$nomeOriginal}: " . $arquivo->getErrorString();
                continue;
            }
            if ($arquivo->getSizeByUnit('kb') > self::TAMANHO_MAX_KB) {
                $erros[] = "{$nomeOriginal}: tamanho máximo de 2 MB excedido.";
                continue;
            }
            $ext  = strtolower($arquivo->getClientExtension());
            $mime = $arquivo->getMimeType();
            if (! in_array($ext, self::EXT_PERMITIDAS, true) || ! in_array($mime, self::MIME_PERMITIDOS, true)) {
                $erros[] = "{$nomeOriginal}: apenas imagens jpg, jpeg, png ou webp são aceitas.";
                continue;
            }

            $novoNome = $arquivo->getRandomName(); // RF23 - nome único
            $arquivo->move($pasta, $novoNome);

            $this->fotos->insert([
                'produto_id'   => $produtoId,
                'nome_arquivo' => $novoNome,
                'caminho'      => self::PASTA . '/' . $novoNome,
                'capa'         => 0,
            ]);
            $enviadas++;
        }

        if ($enviadas > 0) {
            $this->fotos->garantirCapa($produtoId); // RN04
        }

        return [$enviadas, $erros];
    }
}
