<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm; // Widget para gerenciamento e criação facilitada de formulários HTML.
use kartik\file\FileInput;  // Widget estendido da Kartik-v para inputs de arquivo mais interativos e robustos.
use dosamigos\tinymce\TinyMce; // Widget para integrar o editor Rich Text TinyMCE nas textareas do Yii2.


?>

<div class="container">
    <?php
        // ActiveForm::begin() inicia o formulário gerando a tag HTML <form>.
        // Passamos 'enctype' como 'multipart/form-data' nas 'options' porque o formulário irá lidar com uploads de imagens.
        // O formulário ativa a validação no lado do cliente (via javascript nativo do Yii2) de forma automática.
        $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]);
        
        // $form->field() gera um objeto ActiveField. Com base no modelo de dados ($model) e atributo ('title'):
        // 1. Ele define o id e name corretos (ex: name="Posts[title]").
        // 2. Cria o <label> com base no método attributeLabels() do modelo.
        // 3. Renderiza o input correspondente (aqui, textInput()).
        // 4. Cria o espaço para exibir mensagens de erro de validação.
        echo $form->field($model, 'title')->textInput();
        
    try {
        // Podemos passar widgets de terceiros diretamente para o método widget() do ActiveField.
        // O Yii2 injeta dinamicamente o valor do atributo 'body' do modelo para o editor.
        echo $form->field($model, 'body')->widget(TinyMce::class, [
            'options' => ['rows' => 6],
            'language' => 'pt_BR',
            'clientOptions' => [
                // URL Oficial estável da v8 do editor no CDN.
                'script_url' => 'https://cdn.tiny.cloud/1/' . Yii::$app->params['tinyMCEAPIKey'] . '/tinymce/8/tinymce.min.js',
                // Licença exigida na versão v8
                'license_key' => 'gpl',
                'plugins' => 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table',
                'toolbar' => "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
            ]
        ]);
    } catch (Exception $e) {
        echo $e->getMessage();
    }

    try {
        // Renderiza o seletor de arquivos estilizado usando o FileInput.
        // Note que o atributo é definido como 'image[]' (notação de array) permitindo selecionar múltiplos arquivos se configurado.
        echo $form->field($model, 'image[]')->widget(FileInput::class, [
            'options' => ['accept' => 'image/*'],
        ]);
    } catch (Exception $e) {
        echo('<pre>');
        print_r($e);
        echo('</pre>');
    }
    
    // dropDownList() renderiza um elemento <select> mapeando os valores do array [chave => rótulo].
    echo $form->field($model, 'status')->dropDownList([1 => 'Published', 0 => 'Draft']);

        // Html::submitButton() gera um botão de submissão do tipo <button type="submit">.
        echo Html::submitButton('Submit', ['class' => 'btn btn-primary']);
        
        // ActiveForm::end() fecha a tag </form> e registra no asset manager os scripts JavaScript necessários
        // para validação imediata em tempo de digitação (validação via AJAX/JS).
        ActiveForm::end();
    ?>
</div>
