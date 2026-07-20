<?php

/**
 * This is the model class for table "urpsn010".
 *
 * The followings are the available columns in table 'urpsn010':
 * @property integer $id
 * @property integer $urpsn011_id
 * @property string $opos
 * @property string $rank
 * @property string $mdnm
 * @property string $sbnm
 * @property string $brdt
 * @property string $naty
 * @property string $onty
 * @property string $licn
 * @property string $lana
 * @property string $dsca
 * @property integer $crby_tbl_users
 *
 * The followings are the available model relations:
 * @property Urpsn011 $urpsn011
 */
class Urpsn010 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'urpsn010';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('crby_tbl_users', 'required', 'message'=> Helpers::getMessage('required')),
			array('urpsn011_id, crby_tbl_users', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('opos, rank, mdnm, sbnm, onty, licn', 'length', 'max'=>45, 'message'=> Helpers::getMessage('length')),
			array('naty', 'length', 'max'=>15, 'message'=> Helpers::getMessage('length')),
			array('lana', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
                    array('ennm', 'length', 'max'=>255, 'message'=> Helpers::getMessage('length')),
			array('brdt, dsca', 'safe'),
			array('brdt, dsca',  'default', 'setOnEmpty' => true, 'value' => null),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, urpsn011_id, opos, rank, mdnm, sbnm, brdt, naty, onty, licn, lana, dsca, ennm, crby_tbl_users', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'urpsn010',
                'order' => 'urpsn011_id asc',
            );
        }

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'urpsn011' => array(self::BELONGS_TO, 'Urpsn011', 'urpsn011_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'urpsn011_id' => yii::t('db','ตำแหน่งทางวิชาการ '),
			'opos' => yii::t('db','ตำแหน่งทางวิชาการอื่นๆ โปรดระบุ'),
			'rank' => yii::t('db','ยศ '),
			'mdnm' => yii::t('db','ชื่อกลาง '),
			'sbnm' => yii::t('db','คำต่อท้ายชื่อ'),
                    'ennm' => yii::t('db','Full Name (Enlish)'),
			'brdt' => yii::t('db','วันเดือนปีเกิด '),
			'naty' => yii::t('db','สัญชาติ'),
			'onty' => yii::t('db','สัญชาติอื่นๆ โปรดระบุ'),
			'licn' => yii::t('db','เลขที่ใบอนุญาตประกอบวิชาชีพเวชกรรม'),
			'lana' => yii::t('db','Language Ability'),
			'dsca' => yii::t('db','ข้อมูลเพิ่มเติม'),
			'crby_tbl_users' => yii::t('db','Username'),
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
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('urpsn011_id',$this->urpsn011_id);
		$criteria->compare('opos',$this->opos,true);
		$criteria->compare('rank',$this->rank,true);
		$criteria->compare('mdnm',$this->mdnm,true);
		$criteria->compare('sbnm',$this->sbnm,true);
                $criteria->compare('ennm',$this->ennm,true);
		$criteria->compare('brdt',$this->brdt,true);
		$criteria->compare('naty',$this->naty,true);
		$criteria->compare('onty',$this->onty,true);
		$criteria->compare('licn',$this->licn,true);
		$criteria->compare('lana',$this->lana,true);
		$criteria->compare('dsca',$this->dsca,true);
		$criteria->compare('crby_tbl_users',$this->crby_tbl_users);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Urpsn010 the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
        public $oldRecord;

        public function afterFind()
        {
                    $this->oldRecord=clone $this;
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
                    $log->logd = "Change from ". implode(",", $this->oldRecord->attributes) . " to " . implode(",", $this->attributes);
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
