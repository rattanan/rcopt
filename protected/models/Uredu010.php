<?php

/**
 * This is the model class for table "uredu010".
 *
 * The followings are the available columns in table 'uredu010':
 * @property integer $id
 * @property string $insi
 * @property string $subs
 * @property integer $gdyr
 * @property string $honr
 * @property integer $uredu020_id
 * @property integer $crby_tbl_users
 * @property integer $urpms010_id
 *
 * The followings are the available model relations:
 * @property Uredu020 $uredu020
 * @property Urpms010 $urpms010
 */
class Uredu010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'uredu010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('crby_tbl_users, orby', 'required', 'message' => Helpers::getMessage('required')),
            array('gdyr, uredu020_id, crby_tbl_users, urpms010_id, orby', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('insi, subs, dsca', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('honr', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, insi, subs, gdyr, honr, dsca, uredu020_id, crby_tbl_users, urpms010_id, orby', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'uredu010',
            'order' => 'orby asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'uredu020' => array(self::BELONGS_TO, 'Uredu020', 'uredu020_id'),
            'urpms010' => array(self::BELONGS_TO, 'Urpms010', 'urpms010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'insi' => yii::t('db', 'สถาบัน'),
            'subs' => yii::t('db', 'หลักสูตร/วุฒิการศึกษาอื่น ๆ'),
            'gdyr' => yii::t('db', 'ปี'),
            'dsca' => yii::t('db', 'รายละเอียด'),
            'honr' => yii::t('db', 'Honorship'),
            'uredu020_id' => yii::t('db', 'คุณวุฒิ'),
            'crby_tbl_users' => yii::t('db', 'Username'),
            'urpms010_id' => yii::t('db', 'Permission'),
            'orby' => yii::t('db', 'เรียงลำดับ'),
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
        $criteria->compare('insi', $this->insi, true);
        $criteria->compare('subs', $this->subs, true);
        $criteria->compare('gdyr', $this->gdyr);
        $criteria->compare('honr', $this->honr, true);
        $criteria->compare('uredu020_id', $this->uredu020_id);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);
        $criteria->compare('urpms010_id', $this->urpms010_id);
        $criteria->compare('orby', $this->orby);
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Uredu010 the static model class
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
