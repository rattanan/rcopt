<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AciTree
 *
 * @author ppetp_000
 */
class AciTree extends CWidget {

    public $id;
    public $options = array();
    public $enabledSearch = true;
    private $_menus;
    private $_tree;
    private $table="menu_adjacency";
    private $_fields_adjacency = array(
        'id' => 'id',
        'text' => 'text',
        'url' => 'url',
        'icon' => 'icon',
        'alt' => 'alt',
        'tooltip' => 'tooltip',
        'id_parent' => 'id_parent',
        'task' => 'task',
        'position' => 'position',
        'options' => false
    );
    private static $_createUrl_ = true;
    protected $searchFieldId = 'aciTreeSearchField';
    public function run() {
        die($this->getTreeNodeAtOnce());
        /* Initialize Id */
        if (empty($this->id)) {
            $this->id = $this->getId();
        }
        $this->setDefaultOptions();
        if ($this->enabledSearch) {
            echo CHtml::textField($this->searchFieldId,'',array('id'=>$this->searchFieldId));
        }
        echo CHtml::openTag('div', array('id' => $this->id));
        echo CHtml::closeTag('div');
        $this->registerScript();
    }

    public function setDefaultOptions() {
        $this->options['ajax']['url'] .= '&nodeId=';
        if ($this->enabledSearch) {
            $this->options['filterHook'] = 'js:function(item, search, regexp) {
            if (search.length) {
                // try to get the parent
                var parent = this.parent(item);
                if (parent.length) {
                    // get parent label
                    var label = this.getLabel(parent);
                    if (regexp.test(String(label))) {
                        // all direct childrens match
                        return true;
                    }
                }
                // match the item
                return regexp.test(String(this.getLabel(item)));
            } else {
                // empty search, all matches
                return true;
            }
        }';
        }
    }
    public function getTreeNodeAtOnce(){
        $fields = $this->getFields();
        $conditions = $this->getConditions();
        $this->_menus = Yii::app()->db->createCommand()
                        ->select($fields)
                        ->from($this->table)
                        ->where($conditions[0], $conditions[1])
                        ->order($this->_fields_adjacency['position'])
                        ->queryAll();
        $this->_tree = $this->getAdjacentTree($this->_menus);
        return CJavaScript::jsonEncode($this->_tree);
    }
    public function getFields() {
        $fields = array();
        if (!empty($this->fields)) {
             foreach ($_fields as $field => $val) {
                        if (isset($this->fields[$field])) {
                            $this->_fields_adjacency[$field] = $this->fields[$field];
                            if ($field == 'position')
                                continue;
                            if (is_bool($this->fields[$field])) {
                                if ($this->fields[$field])
                                    $fields[] = $field;
                            }
                            elseif (is_string($this->fields[$field]))
                                $fields[] = $this->fields[$field] . ' AS ' . $field;
                            elseif (is_array($this->fields[$field]) && $field == 'url')
                                $fields[$field] = $this->fields[$field];
                        }
                        elseif ($val) {
                            if ($field == 'position')
                                continue;
                            $fields[] = $field;
                        }
                    }
        }
        else {
                    $fields = $this->_fields_adjacency;   
        }
        $fields = $this->processFields($fields);
        return implode(', ', $fields);
    }
    public function processFields($fields) {
        $hierModel = $this->_fields_adjacency;
        if (isset($hierModel['url'])) {
            if (isset($fields['url'])) {
                if (is_array($fields['url'])) {
                    $this->_url[] = $fields['url'][0];
                    unset($fields['url'][0]);
                    $this->_url[] = $fields['url'];
                    foreach ($fields['url'][1] AS $key => $val) {
                        if (!isset($fields[$val]))
                            $fields[] = ($hierarchy == 'nestedSet') ? 't1.' . $val : $val;
                    }
                    unset($fields['url']);
                }
            }
        }
        return $fields;
    }
    private function processURL($fields, $data) {
        if ($fields['url']) {
            if (isset($data['url']))
                return $data['url'];
            elseif (!empty($this->_url)) {
                $arrTemp = array();
                foreach ($this->_url[1] AS $id => $var) {
                    foreach ($var as $field => $val) {
                        $arrTemp[$field] = $data[$val];
                    }
                }
                self::$_createUrl_ = false;
                $arrOptions = isset($data['options']) ? $data['options'] : array();
                return Yii::app()->createUrl($this->_url[0], $arrTemp, $arrOptions);
            }
        }
        else
            return '';
    }
    public function getConditions() {
        $conditions = array();
            $conditions[] = $this->conditions[0];
        if (isset($this->conditions[1])) {
            $conditions[] = $this->conditions[1];
        }
        else
            $conditions[] = array();
        return $conditions;
    }
    public function getAdjacentTree($menu) {
        foreach ($menu as $data) {
            if ($this->_fields_adjacency['task'])
                if (isset($data ['task']))
                    if (!Yii::app()->user->checkAccess($data ['task']))
                        continue;
            $thisref = &$refs [$data ['id']];
            $thisref ['id'] = $data ['id'];
            $thisref ['text'] = $this->formatTreeLinks($data ['text'], $this->processURL($this->_fields_adjacency, $data), $this->_fields_adjacency['icon'] ? $data ['icon'] : NULL, $this->_fields_adjacency['tooltip'] ? $data ['tooltip'] : NULL, $this->_fields_adjacency['alt'] ? $data['alt'] : '', $this->_fields_adjacency['options'] ? json_decode($data ['options'], true) : array());

            if ($data ['id_parent'] == 0) {
                $list [$data ['id']] = &$thisref;
            } else {
                $refs [$data ['id_parent']] ['children'] [$data ['id']] = &$thisref;
            }
        }
        return $list;
    }
    public function registerScript() {
        $assetFolder = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'assets';
        Yii::app()->assetManager->forceCopy = true; //Remove this line when the application is in production
        $publishedAssetsPath = Yii::app()->assetManager->publish($assetFolder);
        $cs = Yii::app()->clientScript;
        /* Register Js */
        $cs->registerScriptFile($publishedAssetsPath . '/js/jquery.aciPlugin.min.js', CClientScript::POS_END);
        $cs->registerScriptFile($publishedAssetsPath . '/js/jquery.aciTree.min.js', CClientScript::POS_END);
        $initScript = '$("#' . $this->id . '").aciTree(' . CJavaScript::encode($this->options) . ');';
        $searchScript = 'var api = $("#' . $this->id . '").aciTree("api");'
                . '$("#' . $this->searchFieldId . '").keyup(function(){'
                . 'api.filter(null, {
                            search: $(this).val(),
                            success: function(item, options) {
                                if (!options.first) {
                                    alert("No results found!");
                                }
                            }
                        });'
                . '});';
        $initScript .= $searchScript;
        $cs->registerScript(__CLASS__ . 'initScript', $initScript, CClientScript::POS_READY);
        /* Register Css */
        $cs->registerCssFile($publishedAssetsPath . '/css/aciTree.css');
    }
}
