<?php
use yii\helpers\Html;
$this->title = 'Product Detail';
$this->params['navH1'] = 'Product Detail';
$this->params['navSpan'] = 'Product Details';
?>

<h1>2st controller - product / detail</h1>
<h3>Id: <strong><?=$id?></strong></h3>
<h3>Name: <strong><?=$name?></strong></h3>


<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?= Html::beginForm() ?>
            <div class="form-group">
                <label for="name" class="control-label">
                    Name
                </label>
                <?= Html::input('text', 'name', '', ['class' => 'form-control']) ?>
            </div>

            <div class="form-group">
                <label for="password" class="control-label">
                    Password
                </label>
                <?= Html::passwordInput('password', '', ['class' => 'form-control']) ?>
            </div>

            <div class="form-group">
                <label for="address" class="control-label">
                    Address
                </label>
                <?= Html::textarea('address', '', ['class' => 'form-control', 'rows' => 5]) ?>
            </div>

            <div class="form-group">
                <label for="gender" class="control-label">
                    Gender
                </label>
                <?= Html::radio('gender', true, ['label' => 'male', 'class' => 'form-check-input', 'value' => 'male']) ?>
                <?= Html::radio('gender', false, ['label' => 'female', 'class' => 'form-check-input', 'value' => 'female']) ?>
            </div>

            <div class="form-group">
                <label for="agreement" class="control-label">
                    Agreement
                </label>
                <?= Html::checkbox('agreement', false, ['label' => 'Do you accept', 'class' => 'form-check-input']) ?>
            </div>

            <div class="form-group">
                <!--<label for="title" class="control-label">
                    Title
                </label>-->
                <?=Html::label('Title', 'prefix', ['class' => 'control-label'])?>
                <?= Html::dropDownList('prefix', null, ['mr'=>'Mr','mrs'=>'Mrs','master'=>'Master']) ?>
            </div>

            <div class="form-group red">
                <?=Html::label('Gender radio List', 'radioList', ['class' => 'control-label'])?>
                <?= Html::radioList('radioList', null, ['male'=>'Male','female'=>'Female']) ?>
            </div>

            <div class="form-group">
                <?=Html::label('Gender checkbox list', 'checklist', ['class' => 'control-label'])?>
                <?= Html::checkboxList('checklist', null, ['male'=>'Male','female'=>'Female']) ?>
            </div>



            <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
            <?= Html::endForm() ?>

        </div>
    </div>
</div>

<?=Html::style('
.red{color:red;}
')?>

<?=Html::script('')?>
