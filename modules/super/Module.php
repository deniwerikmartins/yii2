<?php

namespace app\modules\super; // Módulos têm seu próprio namespace (app\modules\<nome-do-modulo>).

/**
 * Classe de definição do módulo 'super'.
 * 
 * No Yii2, Módulos são sub-aplicações independentes que encapsulam Modelos, Views,
 * Controladores e até mesmo outros sub-módulos. Eles são muito úteis para separar,
 * por exemplo, uma área administrativa ('super' / 'admin') do resto do site público.
 * 
 * Para que este módulo funcione, ele deve ser registrado no arquivo de configuração `config/web.php`
 * na seção 'modules':
 * ```php
 * 'modules' => [
 *     'super' => [
 *         'class' => 'app\modules\super\Module',
 *     ],
 * ],
 * ```
 * A partir daí, as rotas serão prefixadas pelo ID do módulo: `/index.php?r=super/default/index`
 */
class Module extends \yii\base\Module
{
    /**
     * Define o namespace onde o Yii2 irá procurar os controladores específicos deste módulo.
     */
    public $controllerNamespace = 'app\modules\super\controllers';

    /**
     * O método init() é executado quando o módulo está sendo instanciado.
     * Pode ser usado para carregar configurações locais do módulo, definir layouts específicos,
     * ou injetar componentes específicos.
     */
    public function init()
    {
        parent::init();

        // Código de inicialização customizado do módulo pode ser adicionado aqui.
    }
}
