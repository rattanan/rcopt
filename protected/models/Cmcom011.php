<?php

/**
 * This is the model class for table "cmcom011".
 *
 * The followings are the available columns in table 'cmcom011':
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property integer $cmcom010_id
 *
 * The followings are the available model relations:
 * @property Urcon010[] $urcon010s
 * @property Urprf030[] $urprf030s
 */
class Cmcom011 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'cmcom011';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('code, name, cmcom010_id', 'required', 'message'=> Helpers::getMessage('required')),
			array('cmcom010_id', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('code', 'length', 'max'=>50, 'message'=> Helpers::getMessage('length')),
			array('name', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, code, name, cmcom010_id', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'cmcom011',
                'order' => 'name asc',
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
			'urcon010s' => array(self::HAS_MANY, 'Urcon010', 'cmcom011_id'),
			'urprf030s' => array(self::HAS_MANY, 'Urprf030', 'cmcom011_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'code' => yii::t('db','รหัส'),
			'name' => yii::t('db','แขวง/ตำบล'),
			'cmcom010_id' => yii::t('db','จังหวัด'),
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
		$criteria->compare('code',$this->code,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('cmcom010_id',$this->cmcom010_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Cmcom011 the static model class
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
