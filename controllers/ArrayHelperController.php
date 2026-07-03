<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper; // Importa o helper de array nativo do Yii2. Ele oferece vários métodos estáticos utilitários.

/**
 * ArrayHelperController demonstra o uso de vários métodos do ArrayHelper do Yii2.
 * O ArrayHelper estende as funções nativas de array do PHP para lidar com estruturas complexas.
 */
class ArrayHelperController extends Controller
{
    public function actionIndex()
    {
        /*
        $array = [
            'one' => ['one1', 'one2', 'one3' => ['one-3-one', 'one-3-two']],
            'two' => ['two1', 'two2', 'two3'],
            'three',
            'four',
            'five' => ['five1', 'five2', 'five3']
        ];

        // ArrayHelper::getValue() permite recuperar um valor de um array/objeto usando uma "notação de pontos"
        // para navegar recursivamente em sub-arrays de forma segura, evitando erros de "undefined index".
        // Exemplo: ArrayHelper::getValue($array, 'one.one3.0') retornaria 'one-3-one'.
        $data = ArrayHelper::getValue($array, 'one');

        // ArrayHelper::keyExists() verifica se a chave existe no array de forma case-insensitive opcionalmente.
        if(ArrayHelper::keyExists('six',$array)){
            echo 'Key exist';
        }else{
            echo 'key does not exist';
        }
        */

        $array1 = ['id'=>1,'name'=>'john','phone'=>12363];
        $array2 = ['id1'=>2,'name1'=>'daniel','phone1'=>834835];

        // ArrayHelper::index() indexa um array multidimensional ou lista de objetos com base em uma chave específica.
        // Exemplo: indexar usuários pelo campo 'id' ou por uma callback de formatação.
        //$data = ArrayHelper::index($array,'name');

        // ArrayHelper::getColumn() retorna os valores de uma coluna específica a partir de um array multidimensional ou objetos.
        //$data = ArrayHelper::getColumn($array,'phone');

        // ArrayHelper::map() é extremamente usado em formulários (dropdowns/selects) no Yii2.
        // Ele mapeia um array multidimensional em um par chave => valor associativo.
        // Exemplo: criar a lista de itens para um select: [1 => 'john', 2 => 'daniel'].
        //$data = ArrayHelper::map($array,'name','name');

        // ArrayHelper::multisort() ordena recursivamente arrays de objetos/arrays associativos com base em uma ou mais colunas.
        //$data = ArrayHelper::multisort($array, ['id','name'],SORT_DESC);

        // ArrayHelper::merge() mescla de forma inteligente dois ou mais arrays.
        // Diferente do array_merge do PHP, ele mescla recursivamente elementos que possuem chaves do mesmo tipo.
        $merge = ArrayHelper::merge($array1,$array2);

        // ArrayHelper::isIn() verifica se um valor está contido em um array ou se é idêntico a um valor (tipo in_array com superpoderes).
        if(ArrayHelper::isIn('3',$merge)){
            echo 'Value exist';
        }else{
            echo 'Value does not exist';
        }
    }
}
