<?php

/**
 * This is the model class for table "ursoc010".
 *
 * The followings are the available columns in table 'ursoc010':
 * @property integer $id
 * @property integer $ursoc011_id
 * @property string $name
 * @property string $dsca
 * @property integer $urpms010_id
 * @property integer $crby_tbl_users
 *
 * The followings are the available model relations:
 * @property Ursoc011 $ursoc011
 * @property Urpms010 $urpms010
 */
class Ursoc010 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'ursoc010';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('ursoc011_id, name, crby_tbl_users', 'required', 'message'=> Helpers::getMessage('required')),
			array('ursoc011_id, urpms010_id, crby_tbl_users', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('dsca', 'safe'),
                    array('osoc', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
			array('dsca',  'default', 'setOnEmpty' => true, 'value' => null),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, ursoc011_id, name, dsca, urpms010_id, crby_tbl_users, osoc', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'ursoc010',
                'order' => 'ursoc011_id asc',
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
			'ursoc011' => array(self::BELONGS_TO, 'Ursoc011', 'ursoc011_id'),
			'urpms010' => array(self::BELONGS_TO, 'Urpms010', 'urpms010_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'ursoc011_id' => yii::t('db','Social Type'),
			'name' => yii::t('db','Name'),
			'dsca' => yii::t('db','Link'),
			'urpms010_id' => yii::t('db','Permission'),
			'crby_tbl_users' => yii::t('db','Username'),
                    'osoc' => yii::t('db','โปรดระบุ'),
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
		$criteria->compare('ursoc011_id',$this->ursoc011_id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('dsca',$this->dsca,true);
                $criteria->compare('osoc',$this->osoc,true);
		$criteria->compare('urpms010_id',$this->urpms010_id);
		$criteria->compare('crby_tbl_users',$this->crby_tbl_users);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Ursoc010 the static model class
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
