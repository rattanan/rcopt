<?php

/**
 * This is the model class for table "syadm050".
 *
 * The followings are the available columns in table 'syadm050':
 * @property integer $id
 * @property integer $syadm011_id
 * @property string $mdel
 * @property string $help
 *
 * The followings are the available model relations:
 * @property Syadm011 $syadm011
 */
class Syadm050 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'syadm050';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('syadm011_id, mdel', 'required'),
			array('syadm011_id', 'numerical', 'integerOnly'=>true),
			array('mdel', 'length', 'max'=>30),
			array('help', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, syadm011_id, mdel, help', 'safe', 'on'=>'search'),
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
			'syadm011' => array(self::BELONGS_TO, 'Syadm011', 'syadm011_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'syadm011_id' => 'System Language',
			'mdel' => 'Model',
			'help' => 'Help',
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
		$criteria->compare('syadm011_id',$this->syadm011_id);
		$criteria->compare('mdel',$this->mdel,true);
		$criteria->compare('help',$this->help,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Syadm050 the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
