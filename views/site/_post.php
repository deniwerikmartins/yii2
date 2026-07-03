<?php
/**
 * Created by PhpStorm.
 * User: femiibiwoye
 * Date: 25/10/2017
 * Time: 11:15 PM
 */
use yii\helpers\Url;
use yii\helpers\Html;
use app\components\SmallBody;

/*var_dump($post);
var_dump($model);
die();*/

if (empty($model->image)) {
    $img = Url::to('@web/images/home-bg.jpg');
} else {
    $img = Url::to('@web/images/upload/'.$model->image);
}
?>

<?=Html::img($img,['class'=>'img-responsive','alt'=>'Image', 'width'=>'575rem'])?>
<div class="post-preview">
    <a href="<?=Url::toRoute(['/posts/post','slug'=>$model->slug])?>">
        <h2 class="post-title">
            <?=$model->title?>
        </h2>
        <h3 class="post-subtitle">
            <?=SmallBody::widget(['body'=>$model->body,'count'=>50])?>
        </h3>
    </a>
    <p class="post-meta">Posted by
        <a href="<?=Url::to(['/posts/user', 'id'=>$model->user->id])?>"><?=$model->user->username?></a>
        on <?=$model->created_at?></p>
</div>
<hr>
