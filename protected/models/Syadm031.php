<?php

/**
 * This is the model class for table "syadm031".
 *
 * The followings are the available columns in table 'syadm031':
 * @property integer $id
 * @property string $mdel
 * @property string $tabs
 * @property string $dsca
 * @property integer $tbl_user_id
 * @property integer $ordr
 */
class Syadm031 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'syadm031';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('mdel, tabs, dsca, tbl_user_id', 'required'),
			array('tbl_user_id, ordr', 'numerical', 'integerOnly'=>true),
			array('mdel', 'length', 'max'=>50),
			array('tabs, dsca', 'length', 'max'=>30),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, mdel, tabs, dsca, tbl_user_id, ordr', 'safe', 'on'=>'search'),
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
			'tabs' => 'Tab',
			'dsca' => 'Description',
			'tbl_user_id' => 'User',
			'ordr' => 'Order',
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
		$criteria->compare('tabs',$this->tabs,true);
		$criteria->compare('dsca',$this->dsca,true);
		$criteria->compare('tbl_user_id',$this->tbl_user_id);
		$criteria->compare('ordr',$this->ordr);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Syadm031 the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
