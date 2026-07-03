<?php
$this->params['navBackgroundImage'] = Yii::getAlias('@web/images/post-bg.jpg');
$this->params['navH1'] = 'Man must explore, and this is exploration at its greatest';
$this->params['navSpan'] = 'Problems look mighty small from 150 miles up';
$this->title = 'Product Index';
?>

<h1>2st controller - product / index</h1>
<?= $this->render('menu', compact('menu')); ?>
