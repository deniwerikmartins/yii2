<?php

use yii\helpers\Url; // Helper para manipulação e geração de URLs de forma segura.
use yii\helpers\Html; // Helper para codificação de caracteres HTML e renderização de elementos de forma segura.
use yii\widgets\ActiveForm;
use yii\grid\GridView; // Widget avançado nativo para renderização de tabelas (grids) com paginação, ordenação e filtros.

?>

<div class="container">
    <h2>Lists of articles</h2>
    <!-- Url::to() gera o link relativo ou absoluto correto para a rota fornecida no array.
         Neste caso, aponta para a actionCreate ('create') deste mesmo controlador. -->
    <a href="<?=Url::to(['create'])?>" class="btn btn-success pull-right">Create Post</a>

    <?php
        // O GridView lê o ActiveDataProvider ($model) enviado pelo controlador.
        // Ele descobre automaticamente quantas páginas existem e renderiza a paginação e os cabeçalhos das colunas de forma dinâmica.
        echo GridView::widget([
            'dataProvider' => $model,
            'columns' => [
                // Coluna especial que gera números sequenciais (SN / Serial Number) automaticamente com base na página atual.
                ['class' => 'yii\grid\SerialColumn'],
                
                // Acesso a chaves relacionadas. O Yii2 resolve a relação $model->user e exibe a propriedade 'name' (user.name).
                'user.name',
                'title',
                
                // Exemplo de coluna customizada com formatação avançada do Yii2 Formatter.
                [
                    'attribute' => 'created_at',
                    'format' => ['date', 'Y-MM-dd HH:mm'], // Formata a data nativamente utilizando a localização da aplicação.
                ],
                
                // ActionColumn gera automaticamente os botões padrão de ação: Visualizar (ícone olho), Editar (lápis) e Excluir (lixeira).
                // Ele mapeia essas ações para os métodos actionView, actionUpdate e actionDelete respectivamente, passando o ID do registro.
                [
                    'class' => 'yii\grid\ActionColumn',
                ]
            ]
        ])
    ?>
</div>
