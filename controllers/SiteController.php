<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Posts;
use app\models\SignupForm;
use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use yii\captcha\CaptchaAction;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        //session_id() ?? session_destroy();
        //$var1 = 'testing';
        //Yii::$app->params['var1'] = 'testing pass params';
        //!session_id() ?? session_start();
        //$_SESSION['var2'] = 'testing pass params 2 session';

        /*$posts = Posts::find()
            ->select('title,body,posted_by,created_at,slug')
            ->where(['=', 'status', 1])
            ->andWhere(['is not', 'posted_by', null])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(20)
            ->all();*/

        $posts = new ActiveDataProvider([
            'query' => Posts::find()->where(['status' => 1])
                ->andWhere(['is not', 'posted_by', null]),
            'pagination' => [
                'pageSize' => 20,
            ]
        ]);

        //$postsCount = Posts::find()->count();

        return $this->render('index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm($this->security);

        // 💡 TUDO que for teste de submissão precisa ficar DENTRO deste IF principal
        if ($model->load($this->request->post())) {
            // 2. Se a validação passou, tentamos o login de fato
            if ($model->login()) {
                return $this->goBack();
            }
        }

        // Se a página foi acessada via GET (primeiro carregamento), apenas limpa a senha e renderiza a view
        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return string|Response
     */
    public function actionSignup(): string|Response
    {
        $model = new SignupForm();

        /*$signed = $model->load(Yii::$app->request->post()) && $model->signup(
                $this->mailer,
                Yii::$app->params['supportEmail'],
                Yii::$app->name,
            );*/

        $signed = $model->load(Yii::$app->request->post()) && $model->signup();

        if ($signed) {
            Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }
}
