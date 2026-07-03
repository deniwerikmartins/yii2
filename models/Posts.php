<?php

namespace app\models;

use Yii;
use yii\behaviors\SluggableBehavior; // Behavior nativo para gerar URLs amigáveis (slugs) automaticamente.

/**
 * Esta é a classe de modelo para a tabela "posts".
 * No Yii2, os modelos ActiveRecord mapeiam colunas do banco de dados para propriedades de objetos.
 *
 * @property int $id
 * @property int|null $posted_by
 * @property string|null $title
 * @property string|null $body
 * @property string|null $image
 * @property string|null $created_at
 * @property string|null $slug
 */
class Posts extends \yii\db\ActiveRecord
{
    /**
     * tableName() define qual tabela do banco de dados este modelo ActiveRecord representa.
     */
    public static function tableName(): string
    {
        return 'posts';
    }

    /**
     * Behaviors (comportamentos) são recursos que estendem a funcionalidade de um componente sem alterar sua herança.
     * Aqui, o SluggableBehavior monitora o atributo 'title' e gera automaticamente um valor amigável (slug)
     * para o campo 'slug' sempre que o registro for inserido ou atualizado no banco.
     */
    public function behaviors()
    {
        return [
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'title',
                'ensureUnique' => true, // Garante que se houver dois títulos iguais, a slug será única (ex: titulo-1, titulo-2).
            ]
        ];
    }

    /**
     * rules() define as regras de validação aplicadas quando o método $model->validate() ou $model->save() é chamado.
     * O Yii2 usa essas regras tanto para validar os dados no backend quanto para gerar JavaScript de validação 
     * automática no formulário (ActiveForm) no frontend.
     */
    public function rules(): array
    {
        return [
            // Garante valores nulos por padrão se os campos vierem vazios
            [['title', 'body'], 'default', 'value' => null],
            
            // Define quais campos são obrigatórios para a persistência
            [['slug', 'image'], 'required'],
            
            // Validações de tipo
            [['body'], 'string'],
            [['created_at', 'posted_by', 'image'], 'safe'], // 'safe' significa que o campo pode ser atribuído em massa sem validações rígidas.
            [['title'], 'string', 'max' => 255],
            ['posted_by', 'integer'],
            
            // Validador de arquivos (Yii2 FileValidator). Define extensões aceitas e limite de arquivos.
            [['image'], 'file', 'extensions' => 'png, jpg, jpeg ,gif', 'maxFiles' => 3],
        ];
    }

    /**
     * attributeLabels() associa chaves/colunas do banco a nomes amigáveis em português/inglês.
     * Esses rótulos são usados automaticamente pelo GridView, DetailView e nos formulários do ActiveForm.
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'posted_by' => 'Autor',
            'title' => 'Título',
            'body' => 'Conteúdo',
            'image' => 'Imagem',
            'created_at' => 'Data de Criação',
        ];
    }

    /**
     * Define uma relação do tipo "Tem Um" (1 para 1) com o modelo de Usuário.
     * No Yii2, as relações usam consultas preguiçosas (lazy loading) por padrão.
     * Você pode acessar o objeto do usuário na view simplesmente chamando $post->user.
     */
    public function getUser()
    {
        // hasOne recebe a classe de destino e um array de mapeamento da chave estrangeira ['chave_estrangeira' => 'chave_primaria_destino'].
        return $this->hasOne(User::class, ['id' => 'posted_by']);
    }

}
