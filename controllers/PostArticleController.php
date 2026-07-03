<?php

namespace app\controllers;

use app\models\Posts;
use Faker\Factory;
use frontend\models\Posts2; // Exemplo de uso de modelo de outro escopo (frontend) se configurado no composer.
use Random\RandomException;
use Yii;
use yii\data\ActiveDataProvider; // Componente nativo do Yii2 que abstrai paginação, ordenação e consultas para componentes de grade (como GridView).
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\filters\AccessControl; // Controle de acesso por filtros.
use yii\web\Controller;
use yii\web\UploadedFile; // Componente para manipulação de upload de arquivos.

/**
 * PostArticleController gerencia o ciclo completo de um CRUD (Create, Read, Update, Delete) de Posts,
 * demonstrando o uso de ActiveDataProvider, upload de múltiplos arquivos, mensagens Flash e PJAX.
 */
class PostArticleController extends Controller
{
    /**
     * behaviors() define os filtros de acesso.
     * Aqui limitamos o acesso a todas as ações deste controller apenas a usuários autenticados ('@').
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow'=> true,
                        'roles'=> ['@'], // '@' significa usuário logado.
                    ]
                ]
            ]
        ];
    }

    /**
     * READ (Listar) - Renderiza a listagem de posts utilizando ActiveDataProvider.
     */
    public function actionIndex()
    {
        // Obtemos o ID do usuário logado através do componente global Yii::$app->user.
        $user_id = Yii::$app->user->identity->id;

        // ActiveDataProvider encapsula uma consulta ActiveQuery. Ele gerencia
        // automaticamente os offsets, limites de página e a paginação do banco de dados.
        $model = new ActiveDataProvider([
            'query' => Posts::find()->where(['posted_by' => $user_id]),
            'pagination' => [
                'pageSize' => 20 // Limita o GridView a mostrar 20 posts por página.
            ],
        ]);

        // Passamos o DataProvider para a view 'index'.
        return $this->render('index',['model'=>$model]);
    }

    /**
     * CREATE - Cadastra um novo Post.
     */
    public function actionCreate()
    {
        $model = new Posts();

        // load() realiza a Atribuição em Massa (Mass Assignment). Ele busca a chave 'Posts'
        // no POST e preenche automaticamente as propriedades do modelo (se forem consideradas seguras 'safe' em rules()).
        if ($model->load(Yii::$app->request->post())) {
            // Atribui o ID do autor logado antes de salvar.
            $model->posted_by = Yii::$app->user->identity->id;

            // Obtém as instâncias de arquivos enviados para o atributo 'image'.
            $images = UploadedFile::getInstances($model, 'image');

            foreach ($images as $image) {
                // Salva cada arquivo fisicamente na pasta pública web/images/upload.
                $image->saveAs('images/upload/' . $image->baseName . '.' . $image->extension);
            }
            // Guarda o nome da imagem salva no atributo do banco de dados.
            $model->image = $image->baseName . '.' . $image->extension;

            // save() valida automaticamente o modelo com base nas regras (rules) de model/Posts
            // e realiza a inserção (INSERT) no banco de dados.
            if ($model->save()) {
                // Redireciona para a ação de visualização ('view') passando o ID recém criado.
                // Isso previne que o usuário reenvie o formulário caso atualize a página (padrão POST-Redirect-GET).
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * READ (Ver Detalhado) - Exibe um registro individual com base no ID e autor.
     */
    public function actionView($id)
    {
        $user_id = Yii::$app->user->identity->id;

        // Buscamos um registro que pertença ao ID fornecido E ao usuário logado.
        $model = Posts::findOne(['id' => $id, 'posted_by' => $user_id]);
        return $this->render('view',['model'=>$model]);
    }

    /**
     * UPDATE (Editar) - Edita um Post existente.
     */
    public function actionUpdate($id)
    {
        $user_id = Yii::$app->user->identity->id;
        // Carrega o registro existente correspondente do banco de dados.
        $model = Posts::findOne(['id' => $id, 'posted_by' => $user_id]);

        // Novamente, load() faz a atribuição em massa dos novos valores enviados pelo formulário.
        if ($model->load(Yii::$app->request->post())) {
            // save() identifica que o modelo já possui ID e executa uma query de UPDATE em vez de INSERT.
            if($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update',['model'=>$model]);
    }

    /**
     * DELETE - Remove um post.
     */
    public function actionDelete($id)
    {
        $user_id = Yii::$app->user->identity->id;
        // exists() executa uma consulta do tipo 'SELECT EXISTS' otimizada no banco para verificar se o registro existe.
        if (Posts::find()->where(['id' => $id, 'posted_by' => $user_id])->exists()) {
            $model = Posts::find()->where(['id' => $id])->one();
            // delete() exclui o registro do banco de dados e limpa a instância.
            if ($model->delete()) {
                return $this->redirect(['index']);
            }
        }
    }

    /**
     * Gera posts falsos para testes (faker).
     */
    public function actionFake()
    {
        $faker = Factory::create();

        $posts = new Posts();
        for ($i = 1; $i <= 100; $i++) {
            // setIsNewRecord(true) informa ao Yii2 que este é um registro novo (força o INSERT).
            $posts->setIsNewRecord(true);
            $posts->id = null;
            $posts->posted_by = rand(2,3);
            $posts->title = $faker->words(random_int(5, 10), true);
            $posts->body = $faker->paragraph(random_int(10, 20));
            $posts->save();
        }
    }

    /**
     * Gera posts falsos utilizando outro modelo mapeado.
     */
    public function actionFake2()
    {
        $faker = \Faker\Factory::create();

        $posts = new Posts2();
        for($i = 1; $i <= 100; $i++){
            $posts->setIsNewRecord(true);
            $posts->id = null;
            $posts->posted_by  = rand(1,2);
            $posts->title = $faker->words(random_int(5,10), true);
            $posts->body = $faker->paragraph(random_int(10,20));
            $posts->save();
        }
    }

    /**
     * PJAX (PushState + AJAX) - Demonstração de requisições AJAX assíncronas
     * que atualizam apenas um bloco específico da página sem recarregá-la inteira.
     */
    public function actionPjax()
    {
        // Verifica se há uma mensagem enviada via POST.
        $message = Yii::$app->request->post('message');
        $response = null;
        if (!is_null($message)) {
            $response = 'Your message has been sent and is ' . $message;
        }
        return $this->render('pjax', ['response' => $response]);
    }

}
