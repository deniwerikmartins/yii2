<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Contact us';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Get in touch with us. Send us a message using the contact form.';
$this->params['meta_keywords'] = 'yii, yii2, contact, support, feedback';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];

$this->params['navBackgroundImage'] = Yii::getAlias('@web/images/contact-bg.jpg');
$this->params['navH1'] = 'Contact Me';
$this->params['navSpan'] = 'Have questions? I have answers.';
?>
<!-- Main Content-->
<main class="mb-4">
    <!-- Form panel -->
    <div class="col-md-8">
        <div class="p-4 p-lg-5">
            <div class="text-center mb-4">
                <div class="d-md-none mb-3">
                    <?= Html::img(
                        Yii::getAlias('@web/images/yii3_full_black_for_light.svg'),
                        [
                            'alt' => 'Yii Framework',
                            'class' => 'login-mobile-logo',
                            'height' => 36,
                        ],
                    ) ?>
                </div>
                <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                <p class="text-body-secondary small">Fill out the form below and we will get back to you</p>
            </div>

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <?= $form->field($model, 'name', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($htmlIcon, '&#128100;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'Name',
                            'autofocus' => true,
                        ],
                    ])->label('Your Name', $labelOptions) ?>
                </div>

                <div class="col-sm-6 mb-3">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($htmlIcon, '&#9993;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'email@example.com',
                        ],
                    ])->label('Your Email', $labelOptions) ?>
                </div>
            </div>

            <!--<div class="mb-3">
                <?php /*= $form->field($model, 'password', [
                    'options' => ['class' => 'mb-0'],
                    'template' => sprintf($htmlIcon, '&#128172;'),
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Password',
                    ],
                ])->passwordInput()->label('Password', $labelOptions) */?>
            </div>-->

            <div class="mb-3">
                <?= $form->field($model, 'subject', [
                    'options' => ['class' => 'mb-0'],
                    'template' => sprintf($htmlIcon, '&#128172;'),
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Subject',
                    ],
                ])->label('Subject', $labelOptions) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'body', [
                    'options' => ['class' => 'mb-0'],
                    'template' => '{label}{input}{error}{hint}',
                    'inputOptions' => [
                        'class' => 'form-control',
                        'placeholder' => 'Your message...',
                    ],
                ])->textarea()->label('Message', $labelOptions) ?>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <?= $form->field($model, 'verifyCode', [
                    'enableLabel' => false,
                    'options' => ['class' => ''],
                    'inputOptions' => ['aria-label' => 'Verification code'],
                ])->widget(Captcha::class, [
                    'template' => '<div class="d-flex align-items-center gap-2">{image}{input}</div>',
                ]) ?>

                <?= Html::submitButton(
                    'Submit',
                    [
                        'class' => 'btn login-btn text-black px-4 ms-auto',
                        'name' => 'contact-button',
                    ],
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</main>
