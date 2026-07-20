<?php

/**
 * This is the model class for table "urcon010".
 *
 * The followings are the available columns in table 'urcon010':
 * @property integer $id
 * @property string $dsca
 * @property string $addr
 * @property integer $cmcom011_id
 * @property integer $cmcom010_id
 * @property string $zip
 * @property string $teln
 * @property string $mobl
 * @property string $emal
 * @property integer $urcon011_id
 * @property integer $urpms010_id
 * @property integer $crby_tbl_users
 *
 * The followings are the available model relations:
 * @property Urcon011 $urcon011
 * @property Cmcom010 $cmcom010
 * @property Cmcom011 $cmcom011
 */
class Urcon010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'urcon010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, urcon011_id, crby_tbl_users,', 'required', 'message' => Helpers::getMessage('required')),
            array('cmcom011_id, cmcom010_id, urcon011_id, urpms010_id, crby_tbl_users', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('addr', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('name', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            array('zip', 'length', 'max' => 5, 'message' => Helpers::getMessage('length')),
            array('teln, mobl, emal', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
            array('url, urlm', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('gpsc', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
            array('dsca', 'safe'),
            array('dsca', 'default', 'setOnEmpty' => true, 'value' => null),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name,dsca, addr, cmcom011_id, cmcom010_id, zip, teln, mobl, emal, urcon011_id, urpms010_id, crby_tbl_users,gpsc, url, urlm', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'urcon010',
            'order' => 'addr asc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'urpms010' => array(self::BELONGS_TO, 'Urpms010', 'urpms010_id'),
            'urcon011' => array(self::BELONGS_TO, 'Urcon011', 'urcon011_id'),
            'cmcom010' => array(self::BELONGS_TO, 'Cmcom010', 'cmcom010_id'),
            'cmcom011' => array(self::BELONGS_TO, 'Cmcom011', 'cmcom011_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'name' => yii::t('db', 'Name'),
            'dsca' => yii::t('db', 'Description'),
            'addr' => yii::t('db', 'Address'),
            'cmcom011_id' => yii::t('db', 'District'),
            'cmcom010_id' => yii::t('db', 'Province'),
            'zip' => yii::t('db', 'Postcode'),
            'teln' => yii::t('db', 'Telephone'),
            'mobl' => yii::t('db', 'Mobile'),
            'emal' => yii::t('db', 'Email'),
            'gpsc' => yii::t('db', 'GPS Location / Google Map Short URL'),
            'url' => yii::t('db', 'URL'),
            'urlm' => yii::t('db', 'Google Map URL'),
            'urcon011_id' => yii::t('db', 'Contact Type'),
            'urpms010_id' => yii::t('db', 'Permission'),
            'crby_tbl_users' => yii::t('db', 'Username'),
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
        $criteria->compare('dsca', $this->dsca, true);
        $criteria->compare('addr', $this->addr, true);
        $criteria->compare('cmcom011_id', $this->cmcom011_id);
        $criteria->compare('cmcom010_id', $this->cmcom010_id);
        $criteria->compare('zip', $this->zip, true);
        $criteria->compare('teln', $this->teln, true);
        $criteria->compare('mobl', $this->mobl, true);
        $criteria->compare('emal', $this->emal, true);
        $criteria->compare('gpsc', $this->gpsc, true);
        $criteria->compare('url', $this->url, true);
        $criteria->compare('urlm', $this->urlm, true);
        $criteria->compare('urcon011_id', $this->urcon011_id);
        $criteria->compare('urpms010_id', $this->urpms010_id);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Urcon010 the static model class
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
