<?php

/**
 * This is the model class for table "syadm041".
 *
 * The followings are the available columns in table 'syadm041':
 * @property integer $id
 * @property string $crdt
 * @property string $atyp
 * @property string $mdel
 * @property string $ipad
 * @property string $logd
 * @property integer $crby_tbl_users
 * @property integer $reid
 */
class Syadm041 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'syadm041';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('mdel', 'required'),
			array('crby_tbl_users, reid', 'numerical', 'integerOnly'=>true),
			array('atyp', 'length', 'max'=>6),
			array('mdel, ipad', 'length', 'max'=>30),
			array('crdt, logd', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, crdt, atyp, mdel, ipad, logd, crby_tbl_users, reid', 'safe', 'on'=>'search'),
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
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'crdt' => 'Created Date',
			'atyp' => 'Action',
			'mdel' => 'Model',
			'ipad' => 'IP Address',
			'logd' => 'Log Details',
			'crby_tbl_users' => 'Created By',
			'reid' => 'Record ID',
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
		$criteria->compare('crdt',$this->crdt,true);
		$criteria->compare('atyp',$this->atyp,true);
		$criteria->compare('mdel',$this->mdel,true);
		$criteria->compare('ipad',$this->ipad,true);
		$criteria->compare('logd',$this->logd,true);
		$criteria->compare('crby_tbl_users',$this->crby_tbl_users);
		$criteria->compare('reid',$this->reid);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Syadm041 the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
