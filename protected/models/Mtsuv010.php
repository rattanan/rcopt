<?php

/**
 * This is the model class for table "mtsuv010".
 *
 * The followings are the available columns in table 'mtsuv010':
 * @property integer $id
 * @property string $crdt
 * @property integer $qest001
 * @property integer $qest002
 * @property integer $qest003
 * @property integer $qest004
 * @property integer $qest005
 * @property integer $qest006
 * @property integer $qest007
 * @property integer $qest008
 * @property integer $qest009
 * @property string $weak
 * @property string $stgh
 * @property string $otpc
 * @property string $note
 * @property integer $mtprg010_id
 *
 * The followings are the available model relations:
 * @property Mtprg010 $mtprg010
 */
class Mtsuv010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'mtsuv010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('crdt, qest001, qest002, qest003, qest004, mtprg010_id', 'required', 'message' => Helpers::getMessage('required')),
            array('qest001, qest002, qest003, qest004, mtprg010_id, rspd', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('note', 'safe'),
            array('note', 'default', 'setOnEmpty' => true, 'value' => null),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, crdt,  mtprg010_id, qest001, qest002, qest003, qest004, note, rspd', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'mtsuv010',
            'order' => 'mtsuv010.id desc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'mtprg010' => array(self::BELONGS_TO, 'Mtprg010', 'mtprg010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'crdt' => yii::t('db', 'วันที่สร้าง'),
            'qest001' => yii::t('db', '1. ความน่าสนใจของหัวข้อ / เนื้อหา'),
            'qest002' => yii::t('db', '2. สามารถนำไปประยุกใช้กับเวชปฏิบัติของท่าน'),
            'qest003' => yii::t('db', '3. ความเหมาะสมของเวลา'),
            'qest004' => yii::t('db', '4. ความพร้อมของโสตทัศนูปกรณ์'),
            'note' => yii::t('db', 'ความคิดเห็น / ข้อเสนอแนะ อื่นๆ'),
            'mtprg010_id' => yii::t('db', 'หัวข้อการประชุม'),
            'rspd' => yii::t('db', 'เลขที่ใบประกอบวิชาชีพ (Optional)'),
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
        $criteria->compare('crdt', $this->crdt, true);
        $criteria->compare('qest001', $this->qest001);
        $criteria->compare('qest002', $this->qest002);
        $criteria->compare('qest003', $this->qest003);
        $criteria->compare('qest004', $this->qest004);
        $criteria->compare('note', $this->note, true);
        $criteria->compare('mtprg010_id', $this->mtprg010_id);
        $criteria->compare('rspd', $this->rspd);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Mtsuv010 the static model class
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
