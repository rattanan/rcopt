<?php

/**
 * This is the model class for table "syadm030".
 *
 * The followings are the available columns in table 'syadm030':
 * @property integer $id
 * @property string $mdel
 * @property integer $syadm031_id
 * @property integer $tbl_user_id
 * @property string $coln
 * @property string $hviw
 * @property string $hgrd
 * @property string $hfom
 * @property integer $ordr
 *
 * The followings are the available model relations:
 * @property Users $tblUser
 */
class Syadm030 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'syadm030';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('mdel, tbl_user_id, coln, ordr', 'required', 'message'=> Helpers::getMessage('required')),
			array('syadm031_id, tbl_user_id, ordr', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('mdel, coln', 'length', 'max'=>50, 'message'=> Helpers::getMessage('length')),
			array('hviw, hgrd, hfom', 'length', 'max'=>3, 'message'=> Helpers::getMessage('length')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, mdel, syadm031_id, tbl_user_id, coln, hviw, hgrd, hfom, ordr', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'syadm030',
                'order' => 'mdel asc',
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
			'tblUser' => array(self::BELONGS_TO, 'Users', 'tbl_user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => yii::t('db','ID'),
			'mdel' => yii::t('db','Mdel'),
			'syadm031_id' => yii::t('db','Tab'),
			'tbl_user_id' => yii::t('db','User'),
			'coln' => yii::t('db','Column'),
			'hviw' => yii::t('db','Hidden on View'),
			'hgrd' => yii::t('db','Hidden on Grid'),
			'hfom' => yii::t('db','Hidden on Form'),
			'ordr' => yii::t('db','Order'),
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
		$criteria->compare('syadm031_id',$this->syadm031_id);
		$criteria->compare('tbl_user_id',$this->tbl_user_id);
		$criteria->compare('coln',$this->coln,true);
		$criteria->compare('hviw',$this->hviw,true);
		$criteria->compare('hgrd',$this->hgrd,true);
		$criteria->compare('hfom',$this->hfom,true);
		$criteria->compare('ordr',$this->ordr);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Syadm030 the static model class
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
