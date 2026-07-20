<?php

/**
 * This is the model class for table "arart010".
 *
 * The followings are the available columns in table 'arart010':
 * @property integer $id
 * @property string $pimg
 * @property string $name
 * @property string $intro
 * @property string $body
 * @property integer $arcat010_id
 * @property string $pubd
 * @property string $fetd
 * @property string $crdt
 * @property string $lmdt
 * @property integer $crby_tbl_users
 * @property integer $lmby_tbl_users
 * @property integer $hits
 * @property string $ipad
 * @property integer $like
 *
 * The followings are the available model relations:
 * @property Arcat010 $arcat010
 * @property Arart011[] $arart011s
 */
class Arart010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'arart010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name,intro,  body, arcat010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad, awtp', 'required', 'message' => Helpers::getMessage('required')),
            array('arcat010_id, crby_tbl_users, lmby_tbl_users, hits, like', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('pimg', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            array('pimg', 'file', 'types' => 'jpeg, jpg, gif, png', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 1, 'tooLarge'=>'File has to be smaller than 1MB'),
            array('name', 'length', 'max' => 1000, 'message' => Helpers::getMessage('length')),
            array('pubd, fetd', 'length', 'max' => 3, 'message' => Helpers::getMessage('length')),
            array('ipad', 'length', 'max' => 16, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, pimg, name, intro, body, arcat010_id, pubd, fetd, crdt, lmdt, crby_tbl_users, lmby_tbl_users, hits, ipad, like, awtp', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'arart010',
            'order' => 'awtp asc, crdt desc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'arcat010' => array(self::BELONGS_TO, 'Arcat010', 'arcat010_id'),
            'arart011s' => array(self::HAS_MANY, 'Arart011', 'arart010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'pimg' => yii::t('db', 'Profile Image'),
            'name' => yii::t('db', 'Title'),
            'intro' => yii::t('db', 'Introduction'),
            'body' => yii::t('db', 'Body'),
            'arcat010_id' => yii::t('db', 'Category'),
            'pubd' => yii::t('db', 'Published'),
            'fetd' => yii::t('db', 'Featured'),
            'crdt' => yii::t('db', 'Created Date'),
            'lmdt' => yii::t('db', 'Last Modified'),
            'crby_tbl_users' => yii::t('db', 'Created By'),
            'lmby_tbl_users' => yii::t('db', 'Last Modified By'),
            'hits' => yii::t('db', 'Hits'),
            'ipad' => yii::t('db', 'IP Address'),
            'like' => yii::t('db', 'Like'),
            'awtp' => yii::t('db', 'Always on Top'),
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
        $criteria->compare('pimg', $this->pimg, true);
        $criteria->compare('name', $this->name, true);
        $criteria->compare('intro', $this->intro, true);
        $criteria->compare('body', $this->body, true);
        $criteria->compare('arcat010_id', $this->arcat010_id);
        $criteria->compare('pubd', $this->pubd, true);
        $criteria->compare('fetd', $this->fetd, true);
        $criteria->compare('crdt', $this->crdt, true);
        $criteria->compare('lmdt', $this->lmdt, true);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);
        $criteria->compare('lmby_tbl_users', $this->lmby_tbl_users);
        $criteria->compare('hits', $this->hits);
        $criteria->compare('ipad', $this->ipad, true);
        $criteria->compare('like', $this->like);
        $criteria->compare('awtp', $this->awtp);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Arart010 the static model class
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
