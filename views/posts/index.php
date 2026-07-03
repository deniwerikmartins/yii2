<?php
/**
 * Created by PhpStorm.
 * User: femiibiwoye
 * Date: 24/10/2017
 * Time: 12:43 AM
 */
use yii\helpers\Html;
use yii\helpers\Url;
use app\components\SmallBody;
use yii\widgets\LinkPager;

?>

<article>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-10 mx-auto">
                <?php foreach($models as $model){?>
                    <?=Html::img(Url::to('@web/images/home-bg.jpg'),['class'=>'img-responsive','alt'=>'Image','width'=>'575rem'])?>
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
                            <a href="#"><?=$model->user->name?></a>
                            on <?=$model->created_at?></p>
                    </div>
                    <hr>
                <?php } ?>

                <div class="pagination">
                    <?php echo LinkPager::widget(['pagination'=>$pages]) ?>
                </div>

            </div>
        </div>
    </div>
</article>
