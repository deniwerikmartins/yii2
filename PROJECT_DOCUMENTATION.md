# Documentação do Projeto Yii2 (Estudos)

Este projeto foi desenvolvido com base no **Yii2 Basic Project Template** como parte de um curso de estudos práticos do framework Yii2. O objetivo do projeto é consolidar o aprendizado sobre a arquitetura do Yii2, recursos nativos, manipulação de banco de dados, helpers, criação de componentes customizados e organização modular.

---

## 📂 Estrutura de Diretórios do Yii2 Basic

Abaixo está a explicação dos diretórios presentes no projeto e suas respectivas responsabilidades:

*   **`assets/`**: Contém arquivos estáticos do frontend (CSS, JS) que são publicados temporariamente pelo Yii Asset Manager para garantir que fiquem acessíveis publicamente.
*   **`commands/`**: Contém comandos de console (CLI). O arquivo `HelloController.php` é um exemplo nativo que pode ser executado via terminal.
*   **`components/`**: Destinado a componentes globais e widgets customizados.
    *   Exemplo: `SmallBody.php` (um Widget para truncar textos longos).
*   **`config/`**: Contém os arquivos de configuração do aplicativo.
    *   `web.php`: Configuração da aplicação Web (rotas, componentes como request, cache, user, db, mailer).
    *   `db.php`: Configuração da conexão com o banco de dados.
    *   `console.php`: Configurações específicas da CLI (console).
*   **`controllers/`**: Controladores que gerenciam o fluxo de requisição e resposta do aplicativo (MVC).
*   **`mail/`**: Modelos de e-mail (views) usados pelo componente Mailer para disparar mensagens.
*   **`migrations/`**: Arquivos de migração para versionamento e criação do esquema de banco de dados.
*   **`models/`**: Classes de Modelo, incluindo Active Record (que mapeiam tabelas do banco) e Form Models (usados para validação de formulários).
*   **`modules/`**: Módulos que representam sub-aplicações completas e independentes (com seus próprios Controllers, Models e Views).
    *   Módulo `super`: Módulo administrativo contendo gerenciamento de tabelas/painel `admin`.
*   **`runtime/`**: Arquivos gerados durante a execução (logs, cache, sessões, etc.). *Deve possuir permissão de escrita pelo servidor web.*
*   **`tests/`**: Testes automatizados (Codeception).
*   **`vendor/`**: Dependências de terceiros gerenciadas pelo Composer.
*   **`views/`**: Arquivos de visualização (HTML/PHP) que renderizam a interface do usuário.
*   **`web/`**: O diretório raiz público da aplicação. Contém o `index.php` (script de entrada) e os assets finais públicos.
*   **`widgets/`**: Pasta para widgets auxiliares locais.

---

## 🛠️ Funcionalidades Desenvolvidas & Controladores de Estudo

### 1. Posts e Paginação
*   **Controller**: `PostsController.php`
*   **Model**: `Posts.php`
*   **Conceitos**:
    *   Construção de queries avançadas com ActiveRecord (`find()`, `where()`, `andWhere()`).
    *   Paginação dinâmica utilizando `yii\data\Pagination` integrada com paginação do ActiveRecord.
    *   Visualização de posts individuais por `slug` e posts associados a usuários.

### 2. Autenticação e Autorização (Controle de Acesso)
*   **Controller**: `ProductController.php` e `SiteController.php`
*   **Model**: `SignupForm.php` e `User.php`
*   **Conceitos**:
    *   Filtros de comportamento (`behaviors`) no controlador usando `yii\filters\AccessControl`.
    *   Diferenciação de regras de acesso para visitantes/convidados (`?`) e usuários autenticados (`@`).
    *   Verificação manual de autenticação através do componente global `Yii::$app->user->isGuest`.
    *   Registro de novos usuários, geração de tokens de reset de senha e criptografia nativa do Yii Security.

### 3. Helpers Úteis do Yii2
*   **Controllers**:
    *   `ArrayHelperController.php`: Estudo detalhado dos métodos do `yii\helpers\ArrayHelper` para manipulação de arrays multidimensionais (`getValue`, `map`, `index`, `getColumn`, `merge`, `isIn`, `multisort`).
    *   `UrlHelperController.php`: Uso de `yii\helpers\Url` para geração dinâmica de links, tratamento de rotas amigáveis e URLs absolutas.

### 4. Módulo Administrativo Independente
*   **Módulo**: `super` (`modules/super/Module.php`)
*   **Conceitos**:
    *   Estrutura modular do Yii2 para separar escopos de desenvolvimento (ex: Área administrativa vs Área pública).
    *   Possui seus próprios controladores (`AdminController.php`) e modelos (`Admin.php`).

### 5. Componente Customizado (Widget)
*   **Widget**: `SmallBody.php`
*   **Conceitos**:
    *   Criação de widgets extendendo `yii\base\Widget`.
    *   Ciclo de vida do widget (`init()` para normalização de dados e `run()` para saída HTML).
    *   Ideal para reutilização de elementos de interface na view (`<?= SmallBody::widget(['body' => $texto]) ?>`).

---

## 🗄️ Banco de Dados e Migrações

O banco de dados foi estruturado através do sistema de migrações (`yii db/migration`) garantindo a integridade em diferentes ambientes:

1.  **Tabela `user`**: Mapeada pela migração `m260701_215358_create_user_table.php`. Guarda os dados dos usuários clientes/comuns.
2.  **Tabela `admin`**: Mapeada pela migração `m260702_194435_create_admin_table.php`. Guarda dados dos administradores do sistema e utiliza chaves únicas indexadas.

### Como Rodar as Migrações
No terminal (dentro do diretório do projeto):
```bash
php yii migrate
```

---

## ⚙️ Como Executar o Projeto Localmente

1.  **Configurar o Banco de Dados**:
    Abra o arquivo `config/db.php` e preencha as configurações de conexão (host, database name, username e password):
    ```php
    return [
        'class' => 'yii\db\Connection',
        'dsn' => 'mysql:host=localhost;dbname=NOME_DO_BANCO',
        'username' => 'USUARIO',
        'password' => 'SENHA',
        'charset' => 'utf8mb4',
    ];
    ```

2.  **Executar o Servidor Interno do Yii2**:
    O Yii2 possui um comando interno para levantar o servidor local PHP:
    ```bash
    php yii serve
    ```
    O servidor estará disponível por padrão no endereço: `http://localhost:8080/`.

3.  **Ferramenta Gii (Gerador de Código)**:
    Se a aplicação estiver rodando em modo de desenvolvimento (`YII_ENV_DEV`), você pode acessar o gerador automático de código (Gii) para criar novos Modelos, Controllers, Módulos ou CRUDs completos:
    *   URL: `http://localhost:8080/gii`

---

## 🔗 Links Úteis da Documentação Oficial do Yii2

Para aprofundar os estudos e consultar detalhes oficiais sobre o desenvolvimento de CRUDs e manipulação de dados no Yii2, utilize as referências abaixo:

*   **[Geração de Código CRUD com Gii](https://www.yiiframework.com/doc/guide/2.0/pt-br/start-gii)**: Guia oficial de introdução sobre como gerar modelos e estruturas CRUD automáticas de forma rápida e segura.
*   **[Active Record (Mapeamento de Banco de Dados)](https://www.yiiframework.com/doc/guide/2.0/pt-br/db-active-record)**: Como o Yii2 trabalha com o padrão Active Record para realizar consultas, inserções, atualizações e exclusões.
*   **[Entrada de Dados (Formulários e Validação)](https://www.yiiframework.com/doc/guide/2.0/pt-br/input-forms)**: Detalhes sobre a criação de formulários interativos usando `ActiveForm`, tratamento de arquivos e validações no lado do cliente e servidor.
*   **[Data Providers (Provedores de Dados)](https://www.yiiframework.com/doc/guide/2.0/pt-br/output-data-providers)**: Compreensão de como o `ActiveDataProvider` gerencia paginação e ordenação de dados vindos do Active Record.
*   **[GridView e DetailView (Visualização de Dados)](https://www.yiiframework.com/doc/guide/2.0/pt-br/output-data-widgets)**: Como utilizar e customizar os widgets de visualização para listar (GridView) ou exibir detalhes (DetailView) de registros CRUD.

