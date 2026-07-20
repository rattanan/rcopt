<?php

/**
 * This is the model class for table "uredu005".
 *
 * The followings are the available columns in table 'uredu005':
 * @property integer $id
 * @property integer $uredu011_id
 * @property string $honr
 * @property string $yrgd
 * @property integer $uredu012_id
 * @property string $yrop
 * @property integer $crby_tbl_users
 *
 * The followings are the available model relations:
 * @property Uredu011 $uredu011
 * @property Uredu012 $uredu012
 */
class Uredu005 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'uredu005';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('uredu011_id, uredu012_id, crby_tbl_users', 'required', 'message' => Helpers::getMessage('required')),
            array('uredu011_id, uredu012_id, uredu0121_id, crby_tbl_users', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('honr', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
            array('oint, ooph, oaop', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            array('yrgd, yrop, yrao', 'length', 'max' => 4, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, uredu011_id, oint, honr, yrgd, uredu012_id, ooph, yrop, crby_tbl_users, uredu0121_id, oaop, yrao', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'uredu005',
            'order' => 'yrgd asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'uredu011' => array(self::BELONGS_TO, 'Uredu011', 'uredu011_id'),
            'uredu012' => array(self::BELONGS_TO, 'Uredu012', 'uredu012_id'),
            'uredu0121' => array(self::BELONGS_TO, 'Uredu012', 'uredu0121_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'uredu011_id' => yii::t('db', 'สถาบัน'),
            'oint' => yii::t('db', 'โปรดระบุ'),
            'honr' => yii::t('db', 'เกียรตินิยม '),
            'yrgd' => yii::t('db', 'ปีที่จบ'),
            'uredu012_id' => yii::t('db', 'สถาบัน'),
            'ooph' => yii::t('db', 'โปรดระบุ'),
            'yrop' => yii::t('db', 'ปี'),
            'uredu0121_id' => yii::t('db', 'หลักสูตรต่อยอดอนุสาขา '),
            'oaop' => yii::t('db', 'โปรดระบุ'),
            'yrao' => yii::t('db', 'ปี'),
            'crby_tbl_users' => yii::t('db', 'สร้างโดย'),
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
        $criteria->compare('uredu011_id', $this->uredu011_id);
        $criteria->compare('oint', $this->oint, true);
        $criteria->compare('honr', $this->honr, true);
        $criteria->compare('yrgd', $this->yrgd, true);
        $criteria->compare('uredu012_id', $this->uredu012_id);
        $criteria->compare('ooph', $this->ooph, true);
        $criteria->compare('yrop', $this->yrop, true);
        $criteria->compare('uredu0121_id', $this->uredu0121_id);
        $criteria->compare('oaop', $this->oaop, true);
        $criteria->compare('yrao', $this->yrao, true);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Uredu005 the static model class
     */
    public static function model($className=__CLASS__) {
        return parent::model($className);
    }

    public $oldRecord;

    public function afterFind() {
        $this->oldRecord = clone $this;
        return parent::afterFind();
    }

    public function afterSave($className=__CLASS__) {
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

    public function afterDelete($className=__CLASS__) {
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
