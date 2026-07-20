<?php

/**
 * This is the model class for table "uredu030".
 *
 * The followings are the available columns in table 'uredu030':
 * @property integer $id
 * @property integer $uredu012_id
 * @property integer $urprf011_id
 * @property integer $gdyr
 * @property string $dsca
 * @property integer $crby_tbl_users
 * @property integer $urpms010_id
 * @property string $oaop
 * @property string $osub
 * @property integer $orby
 *
 * The followings are the available model relations:
 * @property Uredu012 $uredu012
 * @property Urpms010 $urpms010
 * @property Uredu031 $uredu031_id
 */
class Uredu030 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'uredu030';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('uredu012_id, uredu031_id, gdyr, crby_tbl_users, orby', 'required', 'message'=> Helpers::getMessage('required')),
			array('uredu012_id, uredu031_id, gdyr, crby_tbl_users, urpms010_id, orby', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('dsca', 'length', 'max'=>45, 'message'=> Helpers::getMessage('length')),
			array('oaop, osub', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, uredu012_id, uredu031_id, gdyr, dsca, crby_tbl_users, urpms010_id, oaop, osub, orby', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'uredu030',
                'order' => 'orby asc',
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
			'uredu012' => array(self::BELONGS_TO, 'Uredu012', 'uredu012_id'),
			'urpms010' => array(self::BELONGS_TO, 'Urpms010', 'urpms010_id'),
			'uredu031' => array(self::BELONGS_TO, 'Uredu031', 'uredu031_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'uredu012_id' => yii::t('db','สถาบัน'),
			'uredu031_id' => yii::t('db','หลักสูตรต่อยอดอนุสาขา'),
			'gdyr' => yii::t('db','ปี'),
			'dsca' => yii::t('db','รายละเอียด'),
			'crby_tbl_users' => yii::t('db','Username'),
			'urpms010_id' => yii::t('db','Permission'),
			'oaop' => yii::t('db','โปรดระบุ'),
			'osub' => yii::t('db','โปรดระบุ'),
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
	public function search()
	{
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('uredu012_id',$this->uredu012_id);
		$criteria->compare('uredu031_id',$this->uredu031_id);
		$criteria->compare('gdyr',$this->gdyr);
		$criteria->compare('dsca',$this->dsca,true);
		$criteria->compare('crby_tbl_users',$this->crby_tbl_users);
		$criteria->compare('urpms010_id',$this->urpms010_id);
		$criteria->compare('oaop',$this->oaop,true);
		$criteria->compare('osub',$this->osub,true);
		$criteria->compare('orby',$this->orby);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Uredu030 the static model class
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
