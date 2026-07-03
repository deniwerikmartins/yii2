<?php

// O namespace 'app\controllers' define que este controlador pertence à aplicação principal (app).
// O Yii2 utiliza a autodeclaração baseada em PSR-4. Por padrão, a rota 'product/index'
// irá mapear diretamente para a classe ProductController e o método actionIndex.
namespace app\controllers;

use Yii;
use yii\web\Controller; // Classe base do Yii2 para todos os controladores Web.
use yii\filters\AccessControl; // Filtro de controle de acesso (ACF) nativo do Yii2.

/**
 * ProductController demonstra conceitos de controle de acesso (Behaviors),
 * parâmetros de rotas, renderização de views e verificação de autenticação de usuários.
 */
class ProductController extends Controller
{
    /**
     * O método behaviors() define os filtros (filters) que serão aplicados a este controlador.
     * Filtros são componentes executados antes e/ou depois das ações do controlador.
     * 
     * Aqui, o AccessControl gerencia quem pode ou não acessar determinadas ações.
     */
    /*public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['detail'], // Aplica o filtro apenas para a actionDetail
                'except' => ['index'], // Não aplica o filtro para a actionIndex
                'rules' => [
                    [
                        'allow'=> true,
                        'roles'=> ['@'], // '@' representa usuários autenticados. '?' representaria visitantes.
                    ]
                ]
            ]
        ];
    }*/


    /**
     * No Yii2, qualquer ação pública que deve ser acessada via URL precisa começar com o prefixo 'action'.
     * Esta ação responde pela rota: /index.php?r=product/index (ou /product se URLs amigáveis estiverem ativadas).
     */
    public function actionIndex()
    {
        $menu = 'category';
        // O método render() busca um arquivo em views/product/index.php.
        // O compact('menu') envia a variável $menu para ser acessada na view.
        return $this->render('index', compact('menu'));
    }

    /**
     * O Yii2 faz o bind automático dos parâmetros da URL para os argumentos do método.
     * Se a rota for /product/detail?id=1&name=test, o Yii2 passará $id = 1 e $name = 'test'.
     */
    public function actionDetail($id, $name)
    {
        // Yii::$app é o singleton (Service Locator) da aplicação global.
        // Yii::$app->user gerencia a sessão do usuário.
        // isGuest retorna true se o usuário atual for um visitante (não logado).
        if (Yii::$app->user->isGuest) {
            // O redirect envia um cabeçalho HTTP 302 redirecionando para outra rota.
            // Rotas são passadas como arrays: ['nome-do-controlador/nome-da-acao'].
            return $this->redirect(['site/login']);
        }
        return $this->render('detail', compact('id', 'name'));
    }
}
