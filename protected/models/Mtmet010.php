<?php

/**
 * This is the model class for table "mtmet010".
 *
 * The followings are the available columns in table 'mtmet010':
 * @property integer $id
 * @property string $name
 * @property string $intro
 * @property string $body
 * @property string $type
 * @property string $stdt
 * @property string $endt
 * @property string $venu
 *
 * The followings are the available model relations:
 * @property Mtprg010[] $mtprg010s
 */
class Mtmet010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'mtmet010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, intro, body, type, stdt, endt, venu', 'required', 'message' => Helpers::getMessage('required')),
            array('name', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('pimg', 'file', 'types' => 'jpeg, jpg, gif, png', 'allowEmpty' => true, 'maxSize' => 1024 * 1024 * 1, 'tooLarge' => 'File has to be smaller than 1MB'),
            array('type', 'length', 'max' => 33, 'message' => Helpers::getMessage('length')),
            array('venu', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name, intro, body, type, stdt, endt, venu, pimg', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'mtmet010',
            'order' => 'id desc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'mtprg010s' => array(self::HAS_MANY, 'Mtprg010', 'mtmet010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'name' => yii::t('db', 'หัวข้อการประชุม'),
            'intro' => yii::t('db', 'บทนำ'),
            'body' => yii::t('db', 'รายละเอียด'),
            'type' => yii::t('db', 'ชนิด'),
            'stdt' => yii::t('db', 'วันเริ่มต้น'),
            'endt' => yii::t('db', 'วันสิ้นสุด'),
            'venu' => yii::t('db', 'สถานที่จัด'),
            'pimg' => yii::t('db', 'โลโก้'),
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
        $criteria->compare('intro', $this->intro, true);
        $criteria->compare('body', $this->body, true);
        $criteria->compare('type', $this->type, true);
        $criteria->compare('stdt', $this->stdt, true);
        $criteria->compare('endt', $this->endt, true);
        $criteria->compare('venu', $this->venu, true);
        $criteria->compare('pimg', $this->pimg, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Mtmet010 the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public $oldRecord;

    public function afterFind() {
        $this->oldRecord = clone $this;
        return parent::afterFind();
    }

    public function afterSave($className = __CLASS__) {
        if (Syadm040::model()->findbyattributes(array('mdel' => strtolower($className)))->logs == 'Yes') {
            $log = new Syadm041;
            $log->crdt = new CDbExpression('NOW()');
            $log->crby_tbl_users = Yii::app()->user->id;
            $log->ipad = CHttpRequest::getUserHostAddress();
            $log->mdel = $className;
            $log->reid = $this->id;
            if ($this->isNewRecord) {
                $log->logd = 'Insert ' . $className . ' value id =' . $this->id;
                $log->atyp = 'Insert';
            } else {
                //compare field difference
                $log->logd = "Change from " . implode(",", $this->oldRecord->attributes) . " to " . implode(",", $this->attributes);
                $log->atyp = 'Update';
            }
            $log->save();
        }
        return parent::afterSave();
    }

    public function afterDelete($className = __CLASS__) {
        if (Syadm040::model()->findbyattributes(array('mdel' => strtolower($className)))->logs == 'Yes') {
            $log = new Syadm041;
            $log->crdt = new CDbExpression('NOW()');
            $log->crby_tbl_users = Yii::app()->user->id;
            $log->ipad = CHttpRequest::getUserHostAddress();
            $log->mdel = $className;
            $log->reid = $this->id;
            $log->logd = 'Delete from ' . $className . ' where id =' . $this->id;
            $log->atyp = 'Delete';
            $log->save();
        }
        return parent::afterDelete();
    }

}
