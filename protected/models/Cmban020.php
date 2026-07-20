<?php

/**
 * This is the model class for table "cmban020".
 *
 * The followings are the available columns in table 'cmban020':
 * @property integer $id
 * @property string $name
 * @property string $stdt
 * @property string $endt
 * @property string $stat
 * @property string $pimg
 * @property integer $widt
 * @property integer $heig
 */
class Cmban020 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'cmban020';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, stdt, endt, widt, heig', 'required'),
            array('widt, heig', 'numerical', 'integerOnly' => true),
            array('name, stdt, endt, pimg', 'length', 'max' => 45),
            array('pimg', 'file', 'types' => 'jpeg, jpg, gif, png', 'allowEmpty' => true, 'maxSize' => 1024 * 1024 * 1, 'tooLarge' => 'File has to be smaller than 1MB'),
            array('stat', 'length', 'max' => 3),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name, stdt, endt, stat, pimg, widt, heig', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'name' => 'Name',
            'stdt' => 'Start Date',
            'endt' => 'End Date',
            'stat' => 'Status',
            'pimg' => 'Image',
            'widt' => 'Width',
            'heig' => 'Height',
        );
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search() {
        // @todo Please modify the following code to remove attributes that should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('name', $this->name, true);
        $criteria->compare('stdt', $this->stdt, true);
        $criteria->compare('endt', $this->endt, true);
        $criteria->compare('stat', $this->stat, true);
        $criteria->compare('pimg', $this->pimg, true);
        $criteria->compare('widt', $this->widt);
        $criteria->compare('heig', $this->heig);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Cmban020 the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
