<?php

namespace app\controllers;
use app\models\Posts; // Importa o modelo ActiveRecord 'Posts' (mapeia a tabela 'posts' no DB).
use app\models\User;  // Importa o modelo ActiveRecord 'User' (mapeia a tabela 'user' no DB).
use yii\data\Pagination; // Classe nativa para lidar com paginação no Yii2 de forma simplificada.

/**
 * PostsController demonstra como realizar consultas complexas com ActiveRecord,
 * utilizar paginação (Pagination) e carregar registros individuais.
 */
class PostsController extends \yii\web\Controller
{
    /**
     * Lista todos os posts ativos com suporte a paginação.
     */
    public function actionIndex()
    {
        // Posts::find() inicia um objeto ActiveQuery (construtor de queries do Yii2).
        // where() define a primeira condição da cláusula WHERE.
        // andWhere() anexa condições adicionais usando a lógica AND.
        $posts = Posts::find()->where(['status' => 1])
            ->andWhere(['is not', 'posted_by', null]);
        
        // Clonamos a query original para poder contar o total de registros
        // sem modificar a consulta principal que trará os dados paginados depois.
        $countQuery = clone $posts;

        // Criamos o objeto de Paginação informando o total de registros.
        // Opcionalmente podemos definir o tamanho da página com 'pageSize'.
        $pages = new Pagination([
            'totalCount' => $countQuery->count(),
            //'pageSize' => 10
        ]);

        // Aplicamos os limites da paginação (offset e limit) gerados dinamicamente
        // com base no parâmetro 'page' recebido na requisição GET.
        // O método all() executa a query final no banco de dados e retorna um array de objetos ActiveRecord.
        $models = $posts->offset($pages->offset)
            ->limit($pages->limit)
            ->all();

        // Passamos tanto a lista de modelos quanto o objeto pages para a view.
        // A view index.php usará o yii\widgets\LinkPager para renderizar os botões da paginação.
        return $this->render('index', [
            'models' => $models,
            'pages' => $pages,
        ]);
    }


    /**
     * Exibe um único post buscando pela coluna slug.
     */
    public function actionPost($slug)
    {
        // findOne() é um atalho do ActiveRecord para retornar uma única instância
        // do modelo que coincida com a chave primária ou com as condições passadas por array.
        $post = Posts::findOne(['slug' => $slug]);
        return $this->render('post', ['post' => $post]);
    }

    /**
     * Exibe os detalhes de um autor/usuário por ID.
     */
    public function actionUser($id)
    {
        // Encontra o usuário correspondente à chave primária 'id'.
        $user = User::findOne(['id' => $id]);
        return $this->render('user', ['user' => $user]);
    }

}
