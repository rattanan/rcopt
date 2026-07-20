<?php

/**
 * This is the model class for table "cmnot001".
 *
 * The followings are the available columns in table 'cmnot001':
 * @property integer $id
 * @property string $mdel
 * @property integer $rdid
 * @property string $ntyp
 * @property string $note
 */
class Cmnot001 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'cmnot001';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('mdel, rdid', 'required'),
			array('rdid', 'numerical', 'integerOnly'=>true),
			array('mdel', 'length', 'max'=>50),
			array('ntyp', 'length', 'max'=>6),
			array('note', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, mdel, rdid, ntyp, note', 'safe', 'on'=>'search'),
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
			'mdel' => 'Model',
			'rdid' => 'Record ID',
			'ntyp' => 'Note Type',
			'note' => 'Note',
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
		$criteria->compare('mdel',$this->mdel,true);
		$criteria->compare('rdid',$this->rdid);
		$criteria->compare('ntyp',$this->ntyp,true);
		$criteria->compare('note',$this->note,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Cmnot001 the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
