<?php

/**
 * This is the model class for table "wbmsg010".
 *
 * The followings are the available columns in table 'wbmsg010':
 * @property integer $id
 * @property string $name
 * @property integer $wbtpc010_id
 * @property string $crdt
 * @property string $lmdt
 * @property integer $crby_tbl_users
 * @property integer $lmby_tbl_users
 * @property string $ipad
 *
 * The followings are the available model relations:
 * @property Wbtpc010 $wbtpc010
 */
class Wbmsg010 extends CActiveRecord {

    public $verifyCode;
    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'wbmsg010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
// NOTE: you should only define rules for those attributes that
// will receive user inputs.
        if (Yii::app()->user->isGuest) {
            return array(
                array('name, wbtpc010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad', 'required', 'message' => Helpers::getMessage('required')),
                array('gsnm, gsem', 'required', 'message' => Helpers::getMessage('required')),
                array('wbtpc010_id, crby_tbl_users, lmby_tbl_users', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
                array('ipad', 'length', 'max' => 16, 'message' => Helpers::getMessage('length')),
                array('gsnm, gsem', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
                array('gsem', 'email'),
                array('verifyCode', 'CaptchaExtendedValidator', 'allowEmpty'=>!CCaptcha::checkRequirements()),
                array('id, name, wbtpc010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad,gsnm, gsem', 'safe', 'on' => 'search'),
            );
        } else {
            return array(
                array('name, wbtpc010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad', 'required', 'message' => Helpers::getMessage('required')),
                array('wbtpc010_id, crby_tbl_users, lmby_tbl_users', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
                array('ipad', 'length', 'max' => 16, 'message' => Helpers::getMessage('length')),
                array('id, name, wbtpc010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad,gsnm, gsem', 'safe', 'on' => 'search'),
            );
        }
    }

    public function defaultScope() {
        return array(
            'alias' => 'wbmsg010',
            'order' => 'id asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
// NOTE: you may need to adjust the relation name and the related
// class name for the relations automatically generated below.
        return array(
            'wbtpc010' => array(self::BELONGS_TO, 'Wbtpc010', 'wbtpc010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'name' => yii::t('db', 'Reply'),
            'wbtpc010_id' => yii::t('db', 'Topic'),
            'crdt' => yii::t('db', 'Created Date'),
            'lmdt' => yii::t('db', 'Last Modified'),
            'crby_tbl_users' => yii::t('db', 'Created By'),
            'lmby_tbl_users' => yii::t('db', 'Last Modified By'),
            'ipad' => yii::t('db', 'IP Address'),
            'gsnm' => yii::t('db', 'Your name'),
            'gsem' => yii::t('db', 'Email'),
            'verifyCode'=>'Verification Code',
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
        $criteria->compare('wbtpc010_id', $this->wbtpc010_id);
        $criteria->compare('crdt', $this->crdt, true);
        $criteria->compare('lmdt', $this->lmdt, true);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);
        $criteria->compare('lmby_tbl_users', $this->lmby_tbl_users);
        $criteria->compare('ipad', $this->ipad, true);
        $criteria->compare('gsnm', $this->gsnm, true);
        $criteria->compare('gsem', $this->gsem, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Wbmsg010 the static model class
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
