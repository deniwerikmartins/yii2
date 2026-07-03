<?php

namespace app\components;

use yii\base\Widget; // Classe base do Yii2 para criação de Widgets (componentes reutilizáveis na View).
use yii\helpers\Html; // Helper de HTML nativo do Yii2.

/**
 * SmallBody é um widget customizado.
 * No Yii2, widgets são declarados estendendo a classe yii\base\Widget.
 * Eles são chamados nas views utilizando a sintaxe:
 * `<?= app\components\SmallBody::widget(['body' => $texto, 'count' => 10]) ?>`
 */
class SmallBody extends Widget {
    // Propriedades públicas do widget servem como os parâmetros de entrada configuráveis.
    public $body;
    public $count = 20;

    /**
     * O método init() é executado no início do ciclo de vida do Widget.
     * Serve para inicializar propriedades e normalizar os dados antes da renderização.
     */
    public function init(): void
    {
        parent::init(); // É uma boa prática sempre chamar o parent::init() no Yii2.

        $mini = explode(' ', $this->body);
        if (count($mini) > $this->count) {
            array_splice($mini, $this->count);
            $this->body = implode(' ', $mini) . '...';
        }
    }

    /**
     * O método run() é executado após o init() e deve retornar a saída em string (HTML/texto) do widget.
     * Tudo o que for retornado ou ecoado aqui será impresso na View onde o widget foi invocado.
     */
    public function run()
    {
        // Html::decode decodifica entidades HTML nativas de forma segura.
        return Html::decode($this->body);
    }
}
