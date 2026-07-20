<?php

/**
 * TbActiveForm class file.
 * @author Christoffer Niska <ChristofferNiska@gmail.com>
 * @copyright Copyright &copy; Christoffer Niska 2011-
 * @license http://www.opensource.org/licenses/bsd-license.php New BSD License
 * @package bootstrap.widgets
 */
Yii::import('bootstrap.widgets.input.TbInput');

/**
 * Bootstrap active form widget.
 */
class TbActiveForm extends CActiveForm {
    // Form types.

    const TYPE_VERTICAL = 'vertical';
    const TYPE_INLINE = 'inline';
    const TYPE_HORIZONTAL = 'horizontal';
    const TYPE_SEARCH = 'search';
    // Input classes.
    const INPUT_HORIZONTAL = 'bootstrap.widgets.input.TbInputHorizontal';
    const INPUT_INLINE = 'bootstrap.widgets.input.TbInputInline';
    const INPUT_SEARCH = 'bootstrap.widgets.input.TbInputSearch';
    const INPUT_VERTICAL = 'bootstrap.widgets.input.TbInputVertical';

    /**
     * @var string the form type. See class constants.
     */
    public $type = self::TYPE_VERTICAL;
    /**
     * @var string input class.
     */
    public $input;
    /**
     * @var boolean indicates whether to display errors as blocks.
     */
    public $inlineErrors;

    /**
     * Initializes the widget.
     * This renders the form open tag.
     */
    public function init() {
        if (!isset($this->htmlOptions['class']))
            $this->htmlOptions['class'] = 'form-' . $this->type;
        else
            $this->htmlOptions['class'] .= ' form-' . $this->type;

        if (!isset($this->inlineErrors))
            $this->inlineErrors = $this->type === self::TYPE_HORIZONTAL;

        if ($this->inlineErrors)
            $this->errorMessageCssClass = 'help-inline error';
        else
            $this->errorMessageCssClass = 'help-block error';

        parent::init();
    }

    /**
     * Renders a checkbox input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function checkBoxRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_CHECKBOX, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a checkbox list input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the list data
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function checkBoxListRow($model, $attribute, $data = array(), $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_CHECKBOXLIST, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a checkbox list inline input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the list data
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function checkBoxListInlineRow($model, $attribute, $data = array(), $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_CHECKBOXLIST_INLINE, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a drop-down list input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the list data
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function dropDownListRow($model, $attribute, $data = array(), $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_DROPDOWN, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a file field input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function fileFieldRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_FILE, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a password field input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function passwordFieldRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_PASSWORD, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a radio button input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function radioButtonRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_RADIO, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a radio button list input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the list data
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function radioButtonListRow($model, $attribute, $data = array(), $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_RADIOLIST, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a radio button list inline input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the list data
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function radioButtonListInlineRow($model, $attribute, $data = array(), $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_RADIOLIST_INLINE, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a text field input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function textFieldRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_TEXT, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a rich text area input row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function textAreaRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_TEXTAREA, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a captcha row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     * @since 0.9.3
     */
    public function captchaRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_CAPTCHA, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders an uneditable text field row.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     * @since 0.9.5
     */
    public function uneditableRow($model, $attribute, $htmlOptions = array()) {
        return $this->inputRow(TbInput::TYPE_UNEDITABLE, $model, $attribute, null, $htmlOptions);
    }

    /**
     * Renders a checkbox list for a model attribute.
     * This method is a wrapper of {@link CHtml::activeCheckBoxList}.
     * Please check {@link CHtml::activeCheckBoxList} for detailed information
     * about the parameters for this method.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data value-label pairs used to generate the check box list.
     * @param array $htmlOptions additional HTML options.
     * @return string the generated check box list
     * @since 0.9.5
     */
    public function checkBoxList($model, $attribute, $data, $htmlOptions = array()) {
        return $this->inputsList(true, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders a radio button list for a model attribute.
     * This method is a wrapper of {@link CHtml::activeRadioButtonList}.
     * Please check {@link CHtml::activeRadioButtonList} for detailed information
     * about the parameters for this method.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data value-label pairs used to generate the radio button list.
     * @param array $htmlOptions additional HTML options.
     * @return string the generated radio button list
     * @since 0.9.5
     */
    public function radioButtonList($model, $attribute, $data, $htmlOptions = array()) {
        return $this->inputsList(false, $model, $attribute, $data, $htmlOptions);
    }

    /**
     * Renders an input list.
     * @param boolean $checkbox flag that indicates if the list is a checkbox-list.
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data value-label pairs used to generate the input list.
     * @param array $htmlOptions additional HTML options.
     * @return string the generated input list.
     * @since 0.9.5
     */
    protected function inputsList($checkbox, $model, $attribute, $data, $htmlOptions = array()) {
        CHtml::resolveNameID($model, $attribute, $htmlOptions);
        $select = CHtml::resolveValue($model, $attribute);

        if ($model->hasErrors($attribute)) {
            if (isset($htmlOptions['class']))
                $htmlOptions['class'] .= ' ' . CHtml::$errorCss;
            else
                $htmlOptions['class'] = CHtml::$errorCss;
        }

        $name = $htmlOptions['name'];
        unset($htmlOptions['name']);

        if (array_key_exists('uncheckValue', $htmlOptions)) {
            $uncheck = $htmlOptions['uncheckValue'];
            unset($htmlOptions['uncheckValue']);
        } else
            $uncheck = '';

        $hiddenOptions = isset($htmlOptions['id']) ? array('id' => CHtml::ID_PREFIX . $htmlOptions['id']) : array('id' => false);
        $hidden = $uncheck !== null ? CHtml::hiddenField($name, $uncheck, $hiddenOptions) : '';

        if (isset($htmlOptions['template']))
            $template = $htmlOptions['template'];
        else
            $template = '<label class="{labelCssClass}">{input}{label}</label>';

        unset($htmlOptions['template'], $htmlOptions['separator'], $htmlOptions['hint']);

        if ($checkbox && substr($name, -2) !== '[]')
            $name .= '[]';

        unset($htmlOptions['checkAll'], $htmlOptions['checkAllLast']);

        $labelOptions = isset($htmlOptions['labelOptions']) ? $htmlOptions['labelOptions'] : array();
        unset($htmlOptions['labelOptions']);

        $items = array();
        $baseID = CHtml::getIdByName($name);
        $id = 0;
        $method = $checkbox ? 'checkBox' : 'radioButton';
        $labelCssClass = $checkbox ? 'checkbox' : 'radio';

        if (isset($htmlOptions['inline'])) {
            $labelCssClass .= ' inline';
            unset($htmlOptions['inline']);
        }

        foreach ($data as $value => $label) {
            $checked = !is_array($select) && !strcmp($value, $select) || is_array($select) && in_array($value, $select);
            $htmlOptions['value'] = $value;
            $htmlOptions['id'] = $baseID . '_' . $id++;
            $option = CHtml::$method($name, $checked, $htmlOptions);
            $label = CHtml::label($label, $htmlOptions['id'], $labelOptions);
            $items[] = strtr($template, array(
                        '{labelCssClass}' => $labelCssClass,
                        '{input}' => $option,
                        '{label}' => $label,
                    ));
        }

        return $hidden . implode('', $items);
    }

    /**
     * Displays a summary of validation errors for one or several models.
     * This method is very similar to {@link CHtml::errorSummary} except that it also works
     * when AJAX validation is performed.
     * @param mixed $models the models whose input errors are to be displayed. This can be either
     * a single model or an array of models.
     * @param string $header a piece of HTML code that appears in front of the errors
     * @param string $footer a piece of HTML code that appears at the end of the errors
     * @param array $htmlOptions additional HTML attributes to be rendered in the container div tag.
     * @return string the error summary. Empty if no errors are found.
     * @see CHtml::errorSummary
     */
    public function errorSummary($models, $header = null, $footer = null, $htmlOptions = array()) {
        if (!isset($htmlOptions['class']))
            $htmlOptions['class'] = 'alert alert-block alert-error'; // Bootstrap error class as default

            return parent::errorSummary($models, $header, $footer, $htmlOptions);
    }

    /**
     * Displays the first validation error for a model attribute.
     * @param CModel $model the data model
     * @param string $attribute the attribute name
     * @param array $htmlOptions additional HTML attributes to be rendered in the container div tag.
     * @param boolean $enableAjaxValidation whether to enable AJAX validation for the specified attribute.
     * @param boolean $enableClientValidation whether to enable client-side validation for the specified attribute.
     * @return string the validation result (error display or success message).
     */
    public function error($model, $attribute, $htmlOptions = array(), $enableAjaxValidation = true, $enableClientValidation = true) {
        if (!$this->enableAjaxValidation)
            $enableAjaxValidation = false;

        if (!$this->enableClientValidation)
            $enableClientValidation = false;

        if (!isset($htmlOptions['class']))
            $htmlOptions['class'] = $this->errorMessageCssClass;

        if (!$enableAjaxValidation && !$enableClientValidation)
            return $this->renderError($model, $attribute, $htmlOptions);

        $id = CHtml::activeId($model, $attribute);
        $inputID = isset($htmlOptions['inputID']) ? $htmlOptions['inputID'] : $id;
        unset($htmlOptions['inputID']);
        if (!isset($htmlOptions['id']))
            $htmlOptions['id'] = $inputID . '_em_';

        $option = array(
            'id' => $id,
            'inputID' => $inputID,
            'errorID' => $htmlOptions['id'],
            'model' => get_class($model),
            'name' => CHtml::resolveName($model, $attribute),
            'enableAjaxValidation' => $enableAjaxValidation,
            'inputContainer' => 'div.control-group', // Bootstrap requires this
        );

        $optionNames = array(
            'validationDelay',
            'validateOnChange',
            'validateOnType',
            'hideErrorMessage',
            'inputContainer',
            'errorCssClass',
            'successCssClass',
            'validatingCssClass',
            'beforeValidateAttribute',
            'afterValidateAttribute',
        );

        foreach ($optionNames as $name) {
            if (isset($htmlOptions[$name])) {
                $option[$name] = $htmlOptions[$name];
                unset($htmlOptions[$name]);
            }
        }

        if ($model instanceof CActiveRecord && !$model->isNewRecord)
            $option['status'] = 1;

        if ($enableClientValidation) {
            $validators = isset($htmlOptions['clientValidation']) ? array($htmlOptions['clientValidation']) : array();

            $attributeName = $attribute;
            if (($pos = strrpos($attribute, ']')) !== false && $pos !== strlen($attribute) - 1) // e.g. [a]name
                $attributeName = substr($attribute, $pos + 1);

            foreach ($model->getValidators($attributeName) as $validator) {
                if ($validator->enableClientValidation)
                    if (($js = $validator->clientValidateAttribute($model, $attributeName)) != '')
                        $validators[] = $js;
            }

            if ($validators !== array())
                $option['clientValidation'] = "js:function(value, messages, attribute) {\n" . implode("\n", $validators) . "\n}";
        }

        $html = $this->renderError($model, $attribute, $htmlOptions);

        if ($html === '') {
            if (isset($htmlOptions['style']))
                $htmlOptions['style'] = rtrim($htmlOptions['style'], ';') . '; display: none';
            else
                $htmlOptions['style'] = 'display: none';

            $html = CHtml::tag('span', $htmlOptions, '');
        }

        $this->attributes[$inputID] = $option;

        return $html;
    }

    /**
     * Displays the first validation error for a model attribute.
     * @param CModel $model the data model
     * @param string $attribute the attribute name
     * @param array $htmlOptions additional HTML attributes to be rendered in the container div tag.
     * @return string the error display. Empty if no errors are found.
     * @see CModel::getErrors
     * @see errorMessageCss
     */
    protected static function renderError($model, $attribute, $htmlOptions = array()) {
        CHtml::resolveName($model, $attribute); // turn [a][b]attr into attr
        $error = $model->getError($attribute);
        return $error != '' ? CHtml::tag('span', $htmlOptions, $error) : '';
    }

    /**
     * Creates an input row of a specific type.
     * @param string $type the input type
     * @param CModel $model the data model
     * @param string $attribute the attribute
     * @param array $data the data for list inputs
     * @param array $htmlOptions additional HTML attributes
     * @return string the generated row
     */
    public function inputRow($type, $model, $attribute, $data = null, $htmlOptions = array()) {
        ob_start();
        $this->getOwner()->widget($this->getInputClassName(), array(
            'form' => $this,
            'type' => $type,
            'model' => $model,
            'attribute' => $attribute,
            'data' => $data,
            'htmlOptions' => $htmlOptions,
        ));
        return ob_get_clean();
    }

    /**
     * Returns the input widget class name suitable for the form.
     * @return string the class name
     */
    protected function getInputClassName() {
        if (isset($this->input))
            return $this->input;
        else {
            switch ($this->type) {
                case self::TYPE_HORIZONTAL:
                    return self::INPUT_HORIZONTAL;
                    break;

                case self::TYPE_INLINE:
                    return self::INPUT_INLINE;
                    break;

                case self::TYPE_SEARCH:
                    return self::INPUT_SEARCH;
                    break;

                case self::TYPE_VERTICAL:
                default:
                    return self::INPUT_VERTICAL;
                    break;
            }
        }
    }

    /* Customize function */

    /*
     * This function is a short-hand for creating the zoom-input fields;
     * All Aggruments are mandatory!!, except for $isModule.
     * Return : 1.CJuiAutoComplete textfield;
     *          2.CJuiDialog with onSelect event;
     *          3.zoomButton with trigger Script;
     *          4.label
     *      **Note that all 3 widget above work related to each others.
     * 
     * @params CModel $model the model that will be used to full fill the attribute's value.
     * @params String $attribute the attribute in the model.
     * @params String $textFieldId the ID of the textfield(CJuiAutoComplete), this must be in the format
     * "$attribute-@field" where @field is the field name that use to query the suggest word for the $model.
     * @params array $zoomOptions the aggruments that will used to pass through the page zoomDialog.php
     * @params Boolean $isModule whether this function is called inside the module or not.
     * How to use : 
     *  echo $form->zoomRow($model,'cmcom004_id','cmcom004_id-ctry',array( 'columns' => 'ctry,dsca',
      'returnFields' => 'id,ctry',
      'recievers' => 'cmcom004_id,cmcom004_id-ctry'));
     * 
     * **Please Note that*** 
     * the second element in returnFields will be the used field that used to look up
     * with the $relation variable in this functions.
     * 
     * @author Turbo
     */

    public function zoomRow($model, $attribute, $textFieldId, $zoomOptions, $isModule = false, $parameters=null) {
        if (empty($model) || empty($attribute) || empty($textFieldId) || empty($zoomOptions)) {
            throw new CException(Yii::t('bootstrap', 'missing some aggruments.'));
        }
        if (empty($zoomOptions['columns']) || empty($zoomOptions['returnFields']) ||
                empty($zoomOptions['receivers']))
            throw new CException(Yii::t('bootstrap', 'missing some aggruments in $zoomOptions.'));
        else {
            $table = explode('_id', $attribute);
            if (strpos($table[0], '_') !== false) {
                $table = explode('_', $table[0]);
                $relPrefix = $table[0];
                $table = $table[1];
            } else
                $table = $table[0];
        }
        /* Add description of the fields after zoom */
        $modelRelation = $model->relations();
        if ($modelRelation[strtolower($table)]) {
            $descriptionField = UserSettings::getNameColumn($table);
            $zoomOptions['returnFields'] .= ',' . $descriptionField;
            $zoomOptions['receivers'] .= ',' . $textFieldId . '-description';
        }

        $columns = explode(',', $zoomOptions['columns']);
        $returnFields = explode(',', $zoomOptions['returnFields']);
        $receivers = explode(',', $zoomOptions['receivers']);
        $width = $zoomOptions['width'];
        if ($width == "")
            $width = '400px';
        $htmlOptions['class'] = 'control-label';
        $htmlOptions['for'] = $textFieldId;
        echo CHtml::openTag('div', array('class' => 'control-group'));
        echo CHtml::activeLabelEx($model, $attribute, $htmlOptions);
        if (!$model->hasErrors($attribute))
            echo CHtml::openTag('div', array('class' => 'controls error'));
        else
            echo CHtml::openTag('div', array('class' => 'controls'));
        echo CHtml::openTag('div', array('class' => 'input-append'));
        echo CHtml::activeHiddenField($model, $attribute, array('id' => $attribute));
        $field = explode('-', $textFieldId);
        $field = $field[1];
        empty($relPrefix) ? $relation = $table : $relation = $relPrefix . ucfirst($table);
        $isModule ? $upperDir = '//' : $upperDir = '';
        if (!$model->isNewRecord) {

            $value = $model->$relation->$returnFields[1];
            $valueDescription = $model->$relation->$descriptionField;
        } else {
            //Create new Record
            if ($isDim) {
                $readOnly = 'readOnly';
            }
        }
        Yii::app()->controller->widget('bootstrap.widgets.TbTypeahead', array(
            'name' => $textFieldId,
            'value' => $value,
            'options' => array(
                'source' => 'js:function(query,process){
                $.get("' . Yii::app()->controller->createUrl($upperDir . 'Helpers/autoCompleteLookup') . '", 
                    { query: query,table:"' . $table . '",field:"' . $field . '" }, function (data) {
                /*Global Variables*/
                suggestWords = [];
                suggestWordsPair = {};
                data = $.parseJSON(data);
                $.each(data, function (i, word) {
                    suggestWordsPair[word.label] = word;
                    suggestWords.push(word.label);
                });
                process(suggestWords);
                            });
            }',
                'items' => 4,
                'updater' => 'js:function(item){ 
                    //alert(suggestWordsPair[item].value);
                    $("#' . $attribute . '").val(suggestWordsPair[item].value);
                    return item;
                    }',
                'matcher' => "js:function(item) {
            return ~item.toLowerCase().indexOf(this.query.toLowerCase());
        }",
            ),
            'htmlOptions' => array('id' => $textFieldId, $readOnly => ''),
        ));
        echo CHtml::openTag('span', array('class' => 'add-on'));
        echo CHtml::openTag('i', array(
            'class' => 'icon-search zoom-button',
            'id' => $attribute . '-zoomBtn'
        ));
        echo CHtml::closeTag('i');
        echo CHtml::closeTag('span');
        echo CHtml::openTag('span', array('class' => 'add-on', 'id' => $textFieldId . '-description', 'style' =>
            'background:none;border:none;color:#999;'));
        echo $valueDescription;
        echo CHtml::closeTag('span');
        echo $this->error($model, $attribute, array('inputID' => $textFieldId, 'class' => 'add-on',
            'style' => 'background:none;border:none;color:#b94a48;'));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        $result = $result . Yii::app()->controller->renderPartial('//site/pages/zoomDialog', array(
                    'table' => $table,
                    'trigger' => $readOnly == 'readOnly' ? 'false' : $attribute . '-zoomBtn',
                    'title' => Helpers::getTableName($table),
                    'width' => $width,
                    'columns' => $columns,
                    'receiverId' => $receivers,
                    'field' => $returnFields,
                    'searchConditions' => $searchConditions,
                ));
        /* This script trigger when "Delete" is perform on a Typeahead */
        $scriptStr = '$("#' . $textFieldId . '").change(function(){'
                . 'var str = $("#' . $textFieldId . '").val().toString();'
                . 'if(str.length==0){'
                . '$("#' . $attribute . '").val($("#' . $textFieldId . '").val());'
                . '$("#' . $textFieldId . '-description").text("");'
                . '}'
                . '});';
        Yii::app()->clientScript->registerScript(
                $table . '_' . $attribute . '-typeaheadDeleteScript', $scriptStr, CClientScript::POS_READY);
    }

    /*
     * This function is a short hand to create the text field with map button
     * This function also register a google map script and css files so you don't need to add it by yourself.
     * Return : 1.textField
     *          2.Map Modal;
     *          3.mapButton with trigger Script;
     *          4.label;
     *      **Note that all 3 widget above work related to each others.
     * 
     * @params CModel $model the model that will be used to full fill the attribute's value.
     * @params String $attribute the attribute in the model.
     * @params mixed $htmlOptions the html options for textfield
     * How to use : 
     * echo $form->mapRow($model,'addr');
     * 
     * @author Turbo
     */

    public function mapRow($model, $attribute, $htmlOptions = array()) {
        if (!Yii::app()->clientScript->isScriptFileRegistered(
                        'http://maps.google.com/maps/api/js?sensor=false&libraries=drawing,geometry&language=th', CClientScript::POS_END))
            Yii::app()->clientScript->registerScriptFile(
                    'http://maps.google.com/maps/api/js?sensor=false&libraries=drawing,geometry&language=th', CClientScript::POS_END
            );
        if (!Yii::app()->clientScript->isCssFileRegistered(
                        Yii::app()->baseUrl . '/css/googleMap.css'))
            Yii::app()->clientScript->registerCssFile(
                    Yii::app()->baseUrl . '/css/googleMap.css'
            );
        /* Declare Function String variables */
        $className = get_class($model);
        empty($htmlOptions['id']) ? $textfieldID = $className . '_' . $attribute : $textfieldID = $htmlOptions['id'];
        $geocodePosition = 'function geocodePosition(pos)
    {
        geocoder = new google.maps.Geocoder();
        geocoder.geocode
        ({
            latLng: pos
        },
        function(results, status)
        {
            if (status == google.maps.GeocoderStatus.OK)
            {
                $("#' . $textfieldID . '").val(pos);
            }

        }
    );
    }';
        if ($model->isNewRecord) {
            $gpsc = "13.728175210165057, 100.52404753851317";
        } else {
            if (strlen($model->gpsc) > 2) {
                $gpsc = str_replace(")", "", str_replace("(", "", $model->gpsc));
            } else {
                $gpsc = "13.728175210165057, 100.52404753851317";
            }
        }
        $initialize = 'function initialize() {
        var myLatlng = new google.maps.LatLng(' . $gpsc . ');
            var mapOptions = {
            zoom: 16,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            scaleControl: true,
            zoomControl: true
        };
        var map = new google.maps.Map(document.getElementById("map"),
        mapOptions);

        var marker = new google.maps.Marker({
            position: myLatlng,
            map: map,
            title: "Your location",
            draggable: true

        });

        google.maps.event.addListener(marker, "dragend", function()
        {
            geocodePosition(marker.getPosition());
        });

    }';

        /* End Function String */
        echo CHtml::openTag('div', array('class' => 'control-group'));
        echo CHtml::activeLabelEx($model, $attribute, array(
            'class' => 'control-label',
            'for' => $attribute));
        if (!$model->hasErrors($attribute))
            echo CHtml::openTag('div', array('class' => 'controls error'));
        else
            echo CHtml::openTag('div', array('class' => 'controls'));
        echo CHtml::openTag('div', array('class' => 'input-append'));
        echo CHtml::activeTextField($model, $attribute, $htmlOptions);
        echo CHtml::openTag('span', array('class' => 'add-on'));
        echo CHtml::openTag('i', array('class' => 'icon-map-marker zoom-button', 'id' => $attribute . '-mapBtn'));
        echo CHtml::closeTag('i');
        echo CHtml::closeTag('span');
        echo $this->error($model, $attribute, array('class' => 'add-on',
            'style' => 'background:none;border:none;color:#b94a48'));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');

        echo CHtml::openTag('div', array(
            'id' => $attribute . '-mapModal',
            'class' => 'modal hide fade',
            'style' => 'width:800px;margin-left:-400px;'
        ));
        echo CHtml::openTag('div', array('class' => 'modal-header'));
        echo CHtml::openTag('a', array('class' => 'close', 'data-dismiss' => 'modal'));
        echo '&times;';
        echo CHtml::closeTag('a');
        echo CHtml::openTag('h4');
        echo 'กรุณาลากหมุดสีแดงไปยังพิกัดที่ต้องการ และกดปุ่ม OK เพื่อกลับสู่หน้าจอหลัก';
        echo CHtml::closeTag('h4');
        echo CHtml::closeTag('div');
        echo CHtml::openTag('div', array('class' => 'modal-body', 'style' => 'height:400px;'));
        echo CHtml::openTag('div', array('id' => 'map'));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        echo CHtml::openTag('div', array('class' => 'modal-footer'));
        $this->widget('bootstrap.widgets.TbButton', array(
            'type' => 'primary',
            'label' => 'OK',
            'url' => '#',
            'htmlOptions' => array('data-dismiss' => 'modal'),
        ));
        $this->widget('bootstrap.widgets.TbButton', array(
            'label' => 'Cancel',
            'url' => '#',
            'htmlOptions' => array('data-dismiss' => 'modal'),
        ));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        Yii::app()->clientScript->registerScript(
                'geocodePosition-function', $geocodePosition, CClientScript::POS_END);
        Yii::app()->clientScript->registerScript(
                'initialize-function', $initialize, CClientScript::POS_END);
        $scriptStr = '$("#' . $attribute . '-mapBtn").click(function(){'
                . '$("#' . $attribute . '-mapModal").modal();});'
                . '$("#' . $attribute . '-mapModal").on("hidden.bs.modal",function(e){$("#' . $textfieldID . '").focus();});'
                . '$("#' . $attribute . '-mapModal").on("shown.bs.modal",function(e){initialize();});';
        Yii::app()->clientScript->registerScript('mapModal-trigger', $scriptStr, CClientScript::POS_READY);
    }

    /*
     * This function is a short hand to create the text field with datetime-picker button
     * Return : 1.textField
     *          2.datetime-picker;
     *          3.datetimepicker-Button with trigger Script;
     *          4.label
     *      **Note that all 3 widget above work related to each others.
     * 
     * @params CModel $model the model that will be used to full fill the attribute's value.
     * @params String $attribute the attribute in the model.
     * @params mixed $htmlOptions the html options for textfield
     * How to use : 
     * echo $form->dateRow($model,'efdt');
     * 
     * @author Turbo
     */

    public function dateRow($model, $attribute, $htmlOptions = array('data-format' => "yyyy/MM/dd")) {
        echo CHtml::openTag('div', array('class' => 'control-group'));
        echo CHtml::activeLabelEx($model, $attribute, array(
            'class' => 'control-label',
            'for' => $attribute));
        if (!$model->hasErrors($attribute))
            echo CHtml::openTag('div', array('class' => 'controls'));
        else
            echo CHtml::openTag('div', array('class' => 'controls error'));
        echo CHtml::openTag('div', array('class' => 'input-append', 'id' => get_class($model) . $attribute . '-dateTimePicker'));
        Yii::app()->controller->widget('ext.bootstrap-datetimepicker.bootstrapDateTimePicker', array(
            'model' => $model,
            'datePickerID' => get_class($model) . $attribute . '-dateTimePicker',
            'attribute' => $attribute,
            'htmlOptions' => $htmlOptions
        ));
        echo CHtml::openTag('span', array('class' => 'add-on cursor-pointer'));
        echo CHtml::openTag('i', array(
            'class' => 'icon-calendar'));
        echo CHtml::closeTag('i');

        echo CHtml::closeTag('span');
        echo $this->error($model, $attribute, array('class' => 'add-on',
            'style' => 'background:none;border:none;color:#b94a48'));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
    }
    
    public function monthRow($model, $attribute, $htmlOptions = array()) {
        echo CHtml::openTag('div', array('class' => 'control-group'));
        echo CHtml::activeLabelEx($model, $attribute, array(
            'class' => 'control-label',
            'for' => $attribute));
        if (!$model->hasErrors($attribute))
            echo CHtml::openTag('div', array('class' => 'controls'));
        else
            echo CHtml::openTag('div', array('class' => 'controls error'));
        echo CHtml::openTag('div', array('class' => 'input-append', 'id' => get_class($model) . $attribute . '-dateTimePicker'));
        Yii::app()->controller->widget('ext.bootstrap-datetimepicker.bootstrapDateTimePicker', array(
            'model' => $model,
            'datePickerID' => get_class($model) . $attribute . '-dateTimePicker',
            'attribute' => $attribute,
            'htmlOptions' => array(
                'data-format' => "yyyy/MM"
            ),
        ));
        echo CHtml::openTag('span', array('class' => 'add-on cursor-pointer'));
        echo CHtml::openTag('i', array(
            'class' => 'icon-calendar'));
        echo CHtml::closeTag('i');

        echo CHtml::closeTag('span');
        echo $this->error($model, $attribute, array('class' => 'add-on',
            'style' => 'background:none;border:none;color:#b94a48'));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
    }

    /*
     * This function is a short hand to create the text field with subentity button
     * Return : 1.label
     *          2.subentity button;
     * 
     * @params CModel $model the model that will be used to full fill the attribute's value.
     * @params String $attribute the attribute in the model.
     * @params array $subEntities the set of data of subentities such as icon and url.
     * How to use : 
     * echo $form->subEntityRow($model,'cmcom201_id',$subEntities);
     * 
     * @author Turbo
     */

    public function subEntityRow($model, $attribute, $subEntities, $htmlOptions = array('target' => '_blank', 'class' => 'input-small', 'style' => 'text-align:left;')) {
        echo CHtml::openTag('div', array('class' => 'control-group'));
        echo CHtml::activeLabelEx($model, $attribute, array('class' => 'control-label'));
        echo CHtml::openTag('div', array('class' => 'controls'));
        Yii::app()->controller->widget('bootstrap.widgets.TbButton', array(
            'label' => $model->getAttributeLabel($attribute),
            'type' => 'primary', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
            'size' => 'normal', // null, 'large', 'small' or 'mini'
            'url' => $model->isNewRecord ? '' : $subEntities[$attribute]['url'],
            'icon' => $model->isNewRecord ? '' : $subEntities[$attribute]['icon'],
            'htmlOptions' => $htmlOptions,
        ));
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
    }

}
