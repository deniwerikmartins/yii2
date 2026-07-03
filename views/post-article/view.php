<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView; // Widget nativo usado para exibir detalhes de um único modelo de forma estruturada (geralmente como tabela de duas colunas chave-valor).

?>

<div class="container">
    <?php
        // DetailView::widget exibe o modelo fornecido.
        // Ele mapeia os atributos definidos na lista 'attributes' e busca os rótulos correspondentes no attributeLabels() do Modelo.
        echo DetailView::widget([
            'model' => $model,
            'attributes' => [
                'title', // Exibe o valor do título cru.
                'body',  // Exibe o conteúdo do corpo.
                [
                    // Customiza a exibição de um atributo específico.
                    'attribute' => 'created_at',
                    'format' => ['date', 'd-M-Y'], // Aplica formatação de data ao valor (ex: 03-Jul-2026).
                ],
            ]
        ]);
    ?>
</div>
