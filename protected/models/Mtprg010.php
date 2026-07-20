<?php

/**
 * This is the model class for table "mtprg010".
 *
 * The followings are the available columns in table 'mtprg010':
 * @property integer $id
 * @property string $stdt
 * @property string $endt
 * @property string $room
 * @property string $topc
 * @property string $dsca
 * @property string $chrm
 * @property string $type
 * @property integer $mtmet010_id
 *
 * The followings are the available model relations:
 * @property Mtmet010 $mtmet010
 */
class Mtprg010 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'mtprg010';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('stdt, endt, room, topc, type, mtmet010_id', 'required', 'message'=> Helpers::getMessage('required')),
			array('mtmet010_id', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('room', 'length', 'max'=>45, 'message'=> Helpers::getMessage('length')),
			array('topc, chrm', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
			array('type', 'length', 'max'=>7, 'message'=> Helpers::getMessage('length')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, stdt, endt, room, topc, dsca, chrm, type, mtmet010_id', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'mtprg010',
                'order' => 'mtmet010_id desc, room, stdt asc',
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
			'mtmet010' => array(self::BELONGS_TO, 'Mtmet010', 'mtmet010_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'stdt' => yii::t('db','วันเวลาเริ่ม'),
			'endt' => yii::t('db','วันเวลาสิ้นสุด'),
			'room' => yii::t('db','ห้อง'),
			'topc' => yii::t('db','หัวข้อ'),
			'dsca' => yii::t('db','รายละเอียด'),
			'chrm' => yii::t('db','Chair'),
			'type' => yii::t('db','รูปแบบ'),
			'mtmet010_id' => yii::t('db','การประชุม'),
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
		$criteria->compare('stdt',$this->stdt,true);
		$criteria->compare('endt',$this->endt,true);
		$criteria->compare('room',$this->room,true);
		$criteria->compare('topc',$this->topc,true);
		$criteria->compare('dsca',$this->dsca,true);
		$criteria->compare('chrm',$this->chrm,true);
		$criteria->compare('type',$this->type,true);
		$criteria->compare('mtmet010_id',$this->mtmet010_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Mtprg010 the static model class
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
