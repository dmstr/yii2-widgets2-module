<?php
/**
 * @var \yii\web\View&object{
 *   context: \hrzg\widget\controllers\crud\WidgetController
 * } $this
 * @var \hrzg\widget\models\crud\WidgetContent $model
 * @var \yii\widgets\ActiveForm $form
 * @var array $userAuthItems
 * @var array $schema
 */

use hrzg\widget\Module;
use kartik\select2\Select2;
use yii\bootstrap\Collapse;
use zhuravljov\yii\widgets\DateTimePicker;

$userAuthItems = $model::getUsersAuthItems();
$disabled =  (!$model->isNewRecord && !$model->hasPermission('access_update'));

/** @var Module $widgetsModule */
$widgetsModule = \Yii::$app->controller->module;

// enable bootstrap tooltips
$this->registerJs(<<<JS
$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
JS
);

?>

<div class="widget-form">
    <?php
    $language = Yii::$app->language;
    $module = $this->context->module->id;
    $js = <<<JS
var lastTemplateId = '{$model->widget_template_id}';
var widgets = {
	'updateTemplate': function(elem){
        $.pjax.defaults.timeout = 5000;
        console.log('template: update',$(elem).val());
		if (!lastTemplateId || confirm('Reset values and update template?')) {
            
            var queryParams = new URLSearchParams(window.location.search);
            var url = window.location;
            queryParams.set("WidgetContent[widget_template_id]", $('#widgetcontent-widget_template_id').val());
		    lastTemplateId = $(elem).val(); 
			url = window.location.pathname + '?' + queryParams.toString();
            console.log('template: reload');
            
			$.pjax.reload({
			    url: url, 
			    container: '#pjax-widget-form'
			});
			
		} else {
		    $(elem).val(lastTemplateId);
		    console.log('template: last');
            editor.trigger('ready');
		}
		return false;
	}
}
JS;
    ?>
    <?php $this->registerJs($js, \yii\web\View::POS_HEAD) ?>


    <?php $this->beginBlock('meta-data') ?>
    <?= $form->field($model, 'widget_template_id')->widget(
        Select2::classname(),
        [
            'data' => $model::optsWidgetTemplateId(),
            'disabled' => !$model->isNewRecord && !Yii::$app->user->can('Admin'),
            'options' => ['placeholder' => Yii::t('pages', 'Select ...')],
            'pluginOptions' => ['allowClear' => true],
            'pluginEvents' => [
                'change' => 'function() {widgets.updateTemplate(this)}'
            ],
        ]
    );
    ?>
    <?= $form->field($model, 'route')->textInput(['maxlength' => true, 'disabled' => $disabled]) ?>
    <?= $form->field($model, 'request_param')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'container_id')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'rank')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'domain_id')->textInput(
        [
            'maxlength' => true
        ]
    ); ?>


    <?php $this->endBlock() ?>


    <?php $this->beginBlock('access') ?>

    <?= \dmstr\activeRecordPermissions\AccessInput::widget(
        [
            'form' => $form,
            'model' => $model
        ]) ?>

    <?php $this->endBlock() ?>






    <?php $this->beginBlock('main'); ?>
    <p>

    <div class="row">
        <div class="col-md-9">
            <?= $form->errorSummary($model) ?>


            <?php \yii\widgets\Pjax::begin(['id' => 'pjax-widget-form']) ?>
            <?= $form->field($model, 'default_properties_json')->label(false)
                ->widget(\dmstr\jsoneditor\JsonEditorWidget::className(), \yii\helpers\ArrayHelper::merge([
                    'id' => 'editor',
                    'schema' => $schema,
                    'clientOptions' => [
                        'theme' => 'bootstrap3',
                        'iconlib' => 'fontawesome4',
                        'disable_collapse' => true,
                        'disable_properties' => false,
                        "no_additional_properties" => false,
                        'keep_oneof_values' => false,
                        'expand_height' => true,
                        'ajax' => !empty(\Yii::$app->controller->module->allowAjaxInSchema) ? true : false,
                    ],
                ], Module::getInstance()->resolveJsonEditorConfig($model, $schema))); ?>
            <?php \yii\widgets\Pjax::end() ?>

        </div>


        <div class="col-md-3">

            <div class="panel panel-<?= $model->status ? 'success' : 'warning' ?>">
                <div class="panel-heading">
                    <?= $form->field($model, 'status')
                        ->dropDownList($model::optsStatus())
                        ->label($model->getAttributeLabel('status')
                                . ($model->getBehavior('translation_meta')->getIsFallbackTranslation() ?
                                    ' <span class="label label-warning" title="' . \Yii::t('widgets', 'Uses the same value as the fallback language. Saving this widget will override the default.') . '" data-toggle="tooltip" data-placement="top">fallback</span>'
                                    : '')
                        );
                    ?>
                </div>
                <?php if($widgetsModule->dateBasedAccessControl) { ?>

                    <?php
                    // sets $startday with the current date by timezone.
                    // the timezone can be configured in the widgets module.
                    // the default timezone is "UTC"
                    $timezone = Module::getInstance()->timezone;
                    $dateByTimeZone = new \DateTime('now', new \DateTimeZone($timezone));
                    // add 1 extra minutes. ex: cannot set 09:10 when 09:10.
                    $dateByTimeZone->add(new DateInterval('PT1M'));
                    $startDate = $dateByTimeZone->format('Y-m-d H:i');
                    $langCode = explode("-",$language)[0];
                    ?>

                    <div class="panel-heading">
                        <div class="row">
                            <div class="form-group col-xs-12">
                                <?= $form->field($model, 'publish_at')->widget(DateTimePicker::class, [
                                    'options' => [
                                        'class' => 'form-control col-md-6',
                                        'autocomplete' => 'off',

                                    ],
                                    'clientOptions' => [
                                        'format' => 'yyyy-mm-dd hh:ii',
                                        'autoclose' => true,
                                        'todayHighlight' => true,
                                        'minView' => ($widgetsModule->datepickerMinutes) ? 0 : 1,
                                        'startDate' => $startDate,
                                        'language' => $langCode,
                                    ],
                                    'clientEvents' => [],
                                ])->textInput() ?>
                            </div>
                            <div class="form-group col-xs-12">
                                <?= $form->field($model, 'expire_at')->widget(DateTimePicker::class, [
                                    'clientOptions' => [
                                        'format' => 'yyyy-mm-dd hh:ii',
                                        'autoclose' => true,
                                        'todayHighlight' => true,
                                        'minView' => ($widgetsModule->datepickerMinutes) ? 0 : 1,
                                        'startDate' => $startDate,
                                        'language' => $langCode,
                                    ],
                                    'clientEvents' => [],
                                ])->textInput() ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?= Collapse::widget([
                'items' => [
                    // equivalent to the above
                    [
                        'label' => \Yii::t('widgets', 'Meta Data'),
                        'content' =>  $this->blocks['meta-data'],
                        // open content by default, if it is a new record
                        'contentOptions' => ['class' => ($model->isNewRecord ? 'in':'')],
                    ],
                    // another group item
                    [
                        'label' => \Yii::t('widgets', 'Access'),
                        'content' => $this->blocks['access'],

                    ],


            ]]); ?>
        </div>
    </div>
    <?php $this->endBlock(); ?>
    <?= $this->blocks['main'] ?>
</div>
