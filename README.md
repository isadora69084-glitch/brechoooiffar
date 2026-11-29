# Brechó Online — Trabalho Final Programação III 2026

Marketplace de roupas, calçados e acessórios seminovos, desenvolvido com CodeIgniter 4, arquitetura MVC, MySQL/MariaDB e Bootstrap 5.

## Tecnologias utilizadas

- PHP 8.2 ou superior
- CodeIgniter 4
- MySQL/MariaDB
- Bootstrap 5
- HTML, CSS e JavaScript
- Visual Studio Code

## Como instalar e executar (XAMPP)

### 1. Requisitos

- XAMPP instalado.
- PHP 8.2 ou superior.
- MySQL ou MariaDB.
- Navegador de internet.

### 2. Preparação do projeto

1. Baixe ou clone este repositório.
2. Coloque a pasta `brechoooiffar` dentro de `C:\xampp\htdocs`.
3. Abra o XAMPP Control Panel.
4. Inicie os serviços Apache e MySQL.

### 3. Configuração do banco de dados

1. Acesse `http://localhost/phpmyadmin`.
2. Clique na opção **Importar**.
3. Selecione o arquivo `database/trabalho_final.sql`.
4. Execute a importação.

O script cria o banco de dados `brecho`, suas tabelas e os dados iniciais necessários para o funcionamento do sistema.

### 4. Configuração do ambiente

1. Na pasta principal do projeto, localize o arquivo `.env.example`.
2. Faça uma cópia desse arquivo.
3. Renomeie a cópia para `.env`.
4. Confira as configurações de conexão com o banco de dados:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = brecho
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

5. Confira também a configuração `baseURL` em `app/Config/App.php`.

**Importante:** o arquivo `.env` contém configurações locais e não deve ser enviado ao repositório público. Utilize o `.env.example` como modelo.

### 5. Acessar o sistema

Com Apache e MySQL iniciados, acesse:

`http://localhost/brechoooiffar`

## Acesso administrativo

**Conta de demonstração:**

- E-mail: `admin@brecho.com`
- Senha inicial: `admin123`

Recomenda-se alterar a senha após o primeiro acesso.

Novos cadastros públicos são registrados com o perfil de vendedor.

## Funcionalidades implementadas

- Cadastro e autenticação de usuários.
- Gerenciamento de perfil.
- Recuperação e redefinição de senha por e-mail.
- Cadastro, edição e exclusão de produtos.
- Upload e gerenciamento de fotos.
- Definição de foto de capa.
- Vitrine pública de produtos.
- Busca e filtros por características dos produtos.
- Gerenciamento de categorias e marcas.
- Administração de usuários.
- Contato com vendedores pelo WhatsApp.

## Rotas do sistema

| Área | Rotas |
|---|---|
| Pública | `GET /`, `GET /produto/(:num)`, `/login`, `/cadastro`, `GET /logout`, `/recuperar-senha`, `/redefinir-senha/(:segment)` |
| Logada (`auth`) | `/painel/produtos` (+ `novo`, `salvar`, `editar/(:num)`, `atualizar/(:num)`, `excluir/(:num)`, `status/(:num)`, `(:num)/fotos`), `/painel/fotos/capa/(:num)`, `/painel/fotos/excluir/(:num)`, `/painel/perfil` |
| Admin (`admin`) | `/admin/categorias`, `/admin/marcas`, `/admin/usuarios` (CRUD completo) |

## Onde cada requisito está implementado

- **RF01–RF05:** `UsuarioController`, `UsuarioModel` (hash no callback) e índice único de e-mail no SQL.
- **RF06:** `PerfilController`.
- **RF07:** recuperação de senha por e-mail, utilizando a tabela `recuperacoes_senha`.
- **RF08/RF12/RF13:** `AuthFilter` e `AdminFilter`.
- **RF09/RF27/RF28:** `CategoriaController`, `MarcaController` e `AdminUsuarioController`.
- **RF10/RF11/RF16/RN06:** `ProdutoController`, incluindo verificação de propriedade do produto.
- **RF14/RF15/RF19/RN05:** cadastro de produtos com associação ao usuário autenticado e validações.
- **RF17/RF18/RF20:** edição, exclusão e alteração de status dos produtos.
- **RF21–RF26/RN03/RN04:** upload múltiplo de imagens, definição de capa, exclusão de fotos e imagem placeholder.
- **RF29–RF35/RN01/RN02:** `Home`, `publico/vitrine.php` e `publico/produto.php`, com filtros, busca, paginação, ordenação e contato via WhatsApp.
- **RN07/RN08:** `AdminUsuarioController::excluir()` e chaves estrangeiras `RESTRICT`.
- **RNF04:** Models, Query Builder e `esc()` nas views.
- **RNF05:** filtro global CSRF.
- **RNF06/RNF07/RNF08:** Bootstrap, `layout/painel.php`, `layout/publico.php` e `partials/flash.php`.

## Banco de dados

O script de criação do banco está disponível em:

`database/trabalho_final.sql`

O banco utiliza MySQL/MariaDB e contém as tabelas necessárias para usuários, categorias, marcas, produtos, fotos e recuperação de senhas.

## Armazenamento de imagens

As fotos enviadas pelos usuários são armazenadas em:

`public/uploads/produtos/`

## Avaliação do projeto

O projeto recebeu avaliação de **47/48 itens atendidos**.

Após a avaliação, o recurso de recuperação de senha (RF07) foi implementado, complementando as funcionalidades do sistema.

## Autoria

Trabalho Final da disciplina de Programação III — 2026.

## Vídeo de demonstração

O vídeo apresenta o funcionamento do Brechó Online e demonstra suas principais funcionalidades, incluindo cadastro e autenticação de usuários, vitrine de produtos, gerenciamento de anúncios e área administrativa.

**Assistir à demonstração:** ## Vídeo de demonstração

O vídeo apresenta o funcionamento do Brechó Online e demonstra suas principais funcionalidades, incluindo cadastro e autenticação de usuários, vitrine de produtos, gerenciamento de anúncios, área administrativa e recuperação de senha.

**Assistir à demonstração:** [https://drive.google.com/file/d/1h_-5qkRpykt59ALVdk9ABwfe0Sl9nBPD/view?usp=sharing]

## Avaliação recebida

[Visualizar ficha de avaliação (PDF)](https://drive.google.com/file/d/1mZD22Rj2MZ8QJdKwxwgJaAcukBVKDXtI/view?usp=sharing)