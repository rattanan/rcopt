<?php

/**
 * This is the model class for table "urprf030".
 *
 * The followings are the available columns in table 'urprf030':
 * @property integer $id
 * @property string $name
 * @property string $addr
 * @property integer $cmcom011_id
 * @property integer $cmcom010_id
 * @property string $zip
 * @property string $gpsc
 * @property string $teln
 * @property string $dsca
 * @property integer $crby_tbl_users
 * @property integer $urpms010_id
 *
 * The followings are the available model relations:
 * @property Urpms010 $urpms010
 * @property Cmcom010 $cmcom010
 * @property Cmcom011 $cmcom011
 */
class Urprf030 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'urprf030';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, crby_tbl_users, orby', 'required', 'message' => Helpers::getMessage('required')),
            array('cmcom011_id, cmcom010_id, crby_tbl_users, urpms010_id, orby', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('name, addr, url, urlm', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('zip', 'length', 'max' => 5, 'message' => Helpers::getMessage('length')),
            array('gpsc, teln', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
            array('stdt, endt', 'length', 'max' => 20, 'message' => Helpers::getMessage('length')),
            array('dsca', 'safe'),
            array('dsca', 'default', 'setOnEmpty' => true, 'value' => null),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name, addr, cmcom011_id, cmcom010_id, zip, gpsc, urlm, teln, url, dsca, crby_tbl_users, urpms010_id,stdt, endt, orby', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'urprf030',
            'order' => 'name asc',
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
            'name' => yii::t('db', 'Professional Experience'),
            'addr' => yii::t('db', 'Address'),
            'cmcom011_id' => yii::t('db', 'District'),
            'cmcom010_id' => yii::t('db', 'Province'),
            'zip' => yii::t('db', 'Zip'),
            'gpsc' => yii::t('db', 'GPS Location / Google Map Short URL'),
            'teln' => yii::t('db', 'Telephone'),
            'dsca' => yii::t('db', 'Description'),
            'url' => yii::t('db', 'URL'),
            'urlm' => yii::t('db', 'Google Map URL'),
            'crby_tbl_users' => yii::t('db', 'Username'),
            'urpms010_id' => yii::t('db', 'Permission'),
            'stdt' => yii::t('db', 'From'),
            'endt' => yii::t('db', 'Until'),
            'orby' => yii::t('db','เรียงลำดับ'),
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
        $criteria->compare('addr', $this->addr, true);
        $criteria->compare('cmcom011_id', $this->cmcom011_id);
        $criteria->compare('cmcom010_id', $this->cmcom010_id);
        $criteria->compare('zip', $this->zip, true);
        $criteria->compare('gpsc', $this->gpsc, true);
        $criteria->compare('teln', $this->teln, true);
        $criteria->compare('dsca', $this->dsca, true);
        $criteria->compare('url', $this->url, true);
        $criteria->compare('urlm', $this->urlm, true);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);
        $criteria->compare('urpms010_id', $this->urpms010_id);
        $criteria->compare('stdt', $this->stdt, true);
        $criteria->compare('endt', $this->endt, true);
        $criteria->compare('orby',$this->orby);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Urprf030 the static model class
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
