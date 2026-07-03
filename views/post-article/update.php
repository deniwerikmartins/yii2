<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="container">
    <h3>Update Post</h3>
    
    <?php 
        // ActiveForm::begin() inicia o formulário.
        // Como o controlador passou um modelo carregado do banco ($model em actionUpdate),
        // o ActiveForm automaticamente pré-preenche todos os campos com os valores atuais correspondentes do registro.
        $form = ActiveForm::begin();
    ?>

    <?= $form->field($model, 'title')->textInput() ?>
    
    <?= $form->field($model, 'body')->textarea(['rows' => 5]) ?>
    
    <?= Html::submitButton('Update Post', ['class' => 'btn btn-primary']) ?>
    
    <?php ActiveForm::end() ?>
</div>
