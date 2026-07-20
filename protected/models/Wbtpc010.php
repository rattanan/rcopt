<?php

/**
 * This is the model class for table "wbtpc010".
 *
 * The followings are the available columns in table 'wbtpc010':
 * @property integer $id
 * @property string $name
 * @property string $dsca
 * @property integer $wbcat010_id
 * @property string $crdt
 * @property string $lmdt
 * @property integer $crby_tbl_users
 * @property integer $lmby_tbl_users
 * @property string $ipad
 * @property integer $hits
 * @property integer $nmmg
 *
 * The followings are the available model relations:
 * @property Wbmsg010[] $wbmsg010s
 * @property Wbcat010 $wbcat010
 */
class Wbtpc010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'wbtpc010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, dsca, wbcat010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad, enbl', 'required', 'message' => Helpers::getMessage('required')),
            array('wbcat010_id, crby_tbl_users, lmby_tbl_users, hits, nmmg', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('name, pict, yutb', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            array('pict', 'file', 'types' => 'jpg, gif, png, tif, mp4, mpeg, mpg, avi, mkv, qt, mov, wmv, wma, wav, swf, doc, docx, xls, xlxs, pdf, ptt, pttx, txt, htm, html', 'allowEmpty' => true),
            array('ipad', 'length', 'max' => 16, 'message' => Helpers::getMessage('length')),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name, dsca, wbcat010_id, crdt, lmdt, crby_tbl_users, lmby_tbl_users, ipad, hits, nmmg, pict, yutb, enbl', 'safe', 'on' => 'search'),
        );
    }

    public function defaultScope() {
        return array(
            'alias' => 'wbtpc010',
            'condition' => 'year(wbtpc010.crdt)  >= 2015',
            'order' => 'lmdt desc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'wbmsg010s' => array(self::HAS_MANY, 'Wbmsg010', 'wbtpc010_id'),
            'wbcat010' => array(self::BELONGS_TO, 'Wbcat010', 'wbcat010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'ID'),
            'name' => yii::t('db', 'หัวข้อ'),
            'dsca' => yii::t('db', 'รายละเอียด'),
            'wbcat010_id' => yii::t('db', 'Category'),
            'crdt' => yii::t('db', 'Created Date'),
            'lmdt' => yii::t('db', 'Last Modified'),
            'crby_tbl_users' => yii::t('db', 'Created By'),
            'lmby_tbl_users' => yii::t('db', 'Last Modified By'),
            'ipad' => yii::t('db', 'IP Address'),
            'hits' => yii::t('db', 'Hits'),
            'nmmg' => yii::t('db', 'Number of Messages'),
            'pict' => yii::t('db', 'Attachment'),
            'yutb' => yii::t('db', 'Youtube Link'),
            'enbl' => yii::t('db', 'Enabled'),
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
        $criteria->compare('wbcat010_id', $this->wbcat010_id);
        $criteria->compare('crdt', $this->crdt, true);
        $criteria->compare('lmdt', $this->lmdt, true);
        $criteria->compare('crby_tbl_users', $this->crby_tbl_users);
        $criteria->compare('lmby_tbl_users', $this->lmby_tbl_users);
        $criteria->compare('ipad', $this->ipad, true);
        $criteria->compare('hits', $this->hits);
        $criteria->compare('nmmg', $this->nmmg);
        $criteria->compare('enbl', $this->enbl);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination'=>array(
                        'pageSize'=>30,
                ),
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Wbtpc010 the static model class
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
