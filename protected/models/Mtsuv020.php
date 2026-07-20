<?php

/**
 * This is the model class for table "mtsuv020".
 *
 * The followings are the available columns in table 'mtsuv020':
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
 * @property integer $mtmet010_id
 * @property string $rspd
 *
 * The followings are the available model relations:
 * @property Mtmet010 $mtmet010
 */
class Mtsuv020 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'mtsuv020';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('crdt, qest001, qest002, qest003, qest004, qest005, qest006, qest007, qest008, qest009, mtmet010_id', 'required', 'message' => Helpers::getMessage('required')),
            array('qest001, qest002, qest003, qest004, qest005, qest006, qest007, qest008, qest009, mtmet010_id', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('rspd', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
            array('weak, stgh, otpc, note', 'safe'),
            array('weak, stgh, otpc, note', 'default', 'setOnEmpty' => true, 'value' => null),
            array('rspd', 'idExist', ''),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, crdt, qest001, qest002, qest003, qest004, qest005, qest006, qest007, qest008, qest009, weak, stgh, otpc, note, mtmet010_id, rspd', 'safe', 'on' => 'search'),
        );
    }

    public function idExist($attribute, $params) {

        if ($this->$attribute <> '00000') {
            $users = Users::model()->findbyattributes(array(
                        'username' => $this->$attribute,
                    ));

            if (count($users) == 0)
                $this->addError($attribute, 'ท่าน<u>ไม่สามารถ</u>ทำแบบประเมินนี้ได้
                            เนื่องจากระบบพบว่าข้อมูลสมาชิกของท่านยังไม่ได้ update
                            ขอความกรุณาติดต่อโต๊ะประชาสัมพันธ์งานประชุมวิชาการฯ');
        }
    }

    public function defaultScope() {
        return array(
            'alias' => 'mtsuv020',
            'order' => 'crdt asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'mtmet010' => array(self::BELONGS_TO, 'Mtmet010', 'mtmet010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'crdt' => yii::t('db', 'วันที่สร้าง'),
            'qest001' => yii::t('db', 'ความพึงพอใจในสถานที่ประชุม'),
            'qest002' => yii::t('db', 'ความน่าสนใจของการมี international meeting ร่วมกับการประชุมปรกติ'),
            'qest003' => yii::t('db', 'ความน่าสนใจของหัวข้อเรื่องที่จัดประชุม'),
            'qest004' => yii::t('db', 'ประโยชน์จากการเพิ่มการประชุมเวลา 15.00-16.30'),
            'qest005' => yii::t('db', 'ประโยชน์ที่ได้รับจาก Lunch Symposium'),
            'qest006' => yii::t('db', 'การประชาสัมพันธ์การประชุม'),
            'qest007' => yii::t('db', 'ความพร้อมของโสตทัศนูปกรณ์'),
            'qest008' => yii::t('db', 'ความพึงพอใจกับการจัดให้มีของว่างและกาแฟทานในตอนเช้า'),
            'qest009' => yii::t('db', 'จำนวนห้องประชุมที่เหมาะสมในการเปิดหลายๆห้องพร้อมกัน'),
            'weak' => yii::t('db', 'ข้อบกพร่อง / สิ่งที่ท่านเห็นว่าควรปรับปรุง'),
            'stgh' => yii::t('db', 'จุดเด่นของการประชุมนี้ที่ท่านพึงพอใจ'),
            'otpc' => yii::t('db', 'หัวข้อของ symposium / instruction course / ความรู้ด้านอื่นๆ ที่ท่านต้องการให้จัด'),
            'note' => yii::t('db', 'ความคิดเห็น / ข้อเสนอแนะ อื่นๆ'),
            'mtmet010_id' => yii::t('db', 'การประชุม'),
            'rspd' => yii::t('db', 'เลขที่ใบประกอบวิชาชีพ'),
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
        $criteria->compare('qest005', $this->qest005);
        $criteria->compare('qest006', $this->qest006);
        $criteria->compare('qest007', $this->qest007);
        $criteria->compare('qest008', $this->qest008);
        $criteria->compare('qest009', $this->qest009);
        $criteria->compare('weak', $this->weak, true);
        $criteria->compare('stgh', $this->stgh, true);
        $criteria->compare('otpc', $this->otpc, true);
        $criteria->compare('note', $this->note, true);
        $criteria->compare('mtmet010_id', $this->mtmet010_id);
        $criteria->compare('rspd', $this->rspd, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Mtsuv020 the static model class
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
