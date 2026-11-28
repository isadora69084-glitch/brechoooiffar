<?php

// Funções auxiliares do Brechó Online

if (! function_exists('preco_br')) {
    function preco_br($valor): string
    {
        return 'R$ ' . number_format((float) $valor, 2, ',', '.');
    }
}

if (! function_exists('whatsapp_link')) {
    /** RF35 - link wa.me a partir do telefone cadastrado */
    function whatsapp_link(?string $telefone, string $mensagem = ''): string
    {
        $num = preg_replace('/\D+/', '', (string) $telefone);
        if ($num === '') {
            return '#';
        }
        if (strlen($num) <= 11) {      // sem DDI -> assume Brasil
            $num = '55' . $num;
        }
        $url = 'https://wa.me/' . $num;
        return $mensagem !== '' ? $url . '?text=' . rawurlencode($mensagem) : $url;
    }
}

if (! function_exists('foto_url')) {
    /** RF26 - imagem padrão quando não há foto */
    function foto_url(?string $caminho): string
    {
        if (empty($caminho)) {
            return base_url('img/placeholder.svg');
        }
        return base_url($caminho);
    }
}

if (! function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $map = [
            'disponivel' => ['success', 'Disponível'],
            'reservado'  => ['warning text-dark', 'Reservado'],
            'vendido'    => ['secondary', 'Vendido'],
        ];
        [$cor, $texto] = $map[$status] ?? ['light text-dark', $status];
        return '<span class="badge bg-' . $cor . '">' . $texto . '</span>';
    }
}

if (! function_exists('rotulo_estado')) {
    function rotulo_estado(string $estado): string
    {
        return ['novo' => 'Novo', 'seminovo' => 'Seminovo', 'usado' => 'Usado'][$estado] ?? $estado;
    }
}

if (! function_exists('eh_admin')) {
    function eh_admin(): bool
    {
        return session()->get('tipo') === 'admin';
    }
}
