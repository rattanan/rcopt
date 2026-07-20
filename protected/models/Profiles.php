<?php

/**
 * This is the model class for table "{{profiles}}".
 *
 * The followings are the available columns in table '{{profiles}}':
 * @property integer $user_id
 * @property string $lastname
 * @property string $firstname
 * @property string $lang
 * @property integer $sex
 * @property integer $memtype
 * @property string $title
 * @property string $midname
 * @property string $subfix
 * @property string $license
 * @property integer $prcm
 *
 * The followings are the available model relations:
 * @property Users $user
 */
class Profiles extends CActiveRecord {

    public $fullName;
    public $isCombinedSearch;
    public $practice;
    public $province;

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return '{{profiles}}';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('sex, memtype, prcm', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('lastname, firstname', 'length', 'max' => 50, 'message' => Helpers::getMessage('length')),
            array('lang', 'length', 'max' => 2, 'message' => Helpers::getMessage('length')),
            array('title', 'length', 'max' => 15, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('user_id, lastname, firstname, lang, sex, memtype, title,  prcm', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'profiles',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'user' => array(self::BELONGS_TO, 'Users', 'user_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'user_id' => yii::t('db', 'User'),
            'lastname' => yii::t('db', 'Last Name'),
            'firstname' => yii::t('db', 'First Name'),
            'lang' => yii::t('db', 'Language'),
            'sex' => yii::t('db', 'Sex'),
            'memtype' => yii::t('db', 'Member Type'),
            'title' => yii::t('db', 'Title'),
            'prcm' => yii::t('db', '% Profile Completed'),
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

        $criteria->compare('user_id', $this->user_id);
        $criteria->compare('lastname', $this->lastname, true);
        $criteria->compare('firstname', $this->firstname, true);
        $criteria->compare('lang', $this->lang, true);
        $criteria->compare('sex', $this->sex);
        $criteria->compare('memtype', $this->memtype);
        $criteria->compare('title', $this->title, true);
        $criteria->compare('prcm', $this->prcm);

        if (isset($this->fullName))
            $criteria->condition = '(firstname like \'%' . $this->fullName . '%\' or lastname like \'%' . $this->fullName . '%\') and memtype=2';

        if (isset($this->isCombinedSearch)) {
            $cond = '(firstname like \'%' . $this->firstname . '%\' and lastname like \'%' . $this->lastname . '%\') and memtype=2';
            if (isset($this->practice)) {
                $cond .= ' and user_id in (select crby_tbl_users from urprf010 where urpms010_id=1 and urprf011_id =' . $this->practice;
                $user_col = 'crby_tbl_users';
            } else {
                $user_col = 'user_id';
            }
            if (isset($this->province)) {
                $cond .= ' and ' . $user_col . ' in (select crby_tbl_users from urprf030 where  urpms010_id=1 and cmcom010_id=' . $this->province. ')';
            }
            if (isset($this->practice)) {
                $cond .= '  )';
            }
            $criteria->condition = $cond;
        }

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Profiles the static model class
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
