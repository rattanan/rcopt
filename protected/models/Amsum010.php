<?php

/**
 * This is the model class for table "amsum010".
 *
 * The followings are the available columns in table 'amsum010':
 * @property integer $id
 * @property integer $year
 * @property integer $uredu012_id
 * @property integer $amnt
 * @property string $dsca
 *
 * The followings are the available model relations:
 * @property Uredu012 $uredu012
 */
class Amsum010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'amsum010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('year, uredu012_id', 'required', 'message' => Helpers::getMessage('required')),
            array('year, uredu012_id, amnt, regs, orgn, norg', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('dsca', 'safe'),
            array('dsca', 'default', 'setOnEmpty' => true, 'value' => null),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, year, uredu012_id, amnt, dsca, regs, orgn, norg', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'amsum010',
            'order' => 'year, uredu012_id asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'uredu012' => array(self::BELONGS_TO, 'Uredu012', 'uredu012_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'year' => yii::t('db', 'ปีการศึกษา'),
            'uredu012_id' => yii::t('db', 'สถาบัน'),
            'amnt' => yii::t('db', 'ศักยภาพ (จำนวนที่รับ)'),
            'dsca' => yii::t('db', 'รายละเอียด'),
            'regs' => yii::t('db', 'จำนวนผู้สมัครทั้งหมด (คน)'),
            'orgn' => yii::t('db', 'มีต้นสังกัด (คน)'),
            'norg' => yii::t('db', 'ไม่มีต้นสังกัด (คน)'),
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
        $criteria->compare('year', $this->year);
        $criteria->compare('uredu012_id', $this->uredu012_id);
        $criteria->compare('amnt', $this->amnt);
        $criteria->compare('dsca', $this->dsca, true);
        $criteria->compare('regs', $this->regs);
        $criteria->compare('orgn', $this->orgn);
        $criteria->compare('norg', $this->norg);


        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => 20,
            ),
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Amsum010 the static model class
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

    public static function getTotals($provider) {
        $total = 0;
        foreach ($provider->data as $item)
            $total+=$item->amnt;
        return $total;
    }
    public static function getTotalRegistants($provider) {
        $total = 0;
        foreach ($provider->data as $item)
            $total+=$item->regs;
        return $total;
    }
    public static function getTotalOrigins($provider) {
        $total = 0;
        foreach ($provider->data as $item)
            $total+=$item->orgn;
        return $total;
    }
    public static function getTotalNoOrigins($provider) {
        $total = 0;
        foreach ($provider->data as $item)
            $total+=$item->norg;
        return $total;
    }

}
