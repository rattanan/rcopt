<?php

/**
 * This is the model class for table "syadm001".
 *
 * The followings are the available columns in table 'syadm001':
 * @property integer $id
 * @property integer $parent_id
 * @property string $title
 * @property integer $position
 * @property string $tooltip
 * @property string $url
 * @property string $icon
 * @property integer $visible
 * @property string $task
 * @property string $options
 */
class Syadm001 extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'syadm001';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title', 'required', 'message'=> Helpers::getMessage('required')),
			array('parent_id, position, visible', 'numerical', 'integerOnly'=>true, 'message'=> Helpers::getMessage('numericalintegerOnly')),
			array('title', 'length', 'max'=>35, 'message'=> Helpers::getMessage('length')),
			array('tooltip, options', 'length', 'max'=>100, 'message'=> Helpers::getMessage('length')),
			array('url', 'length', 'max'=>255, 'message'=> Helpers::getMessage('length')),
			array('icon', 'length', 'max'=>50, 'message'=> Helpers::getMessage('length')),
			array('task', 'length', 'max'=>64, 'message'=> Helpers::getMessage('length')),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, parent_id, title, position, tooltip, url, icon, visible, task, options', 'safe', 'on'=>'search'),
		);
	}
        public function defaultScope() {
            return array(

                            'alias' => 'syadm001',
                'order' => 'parent_id asc',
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
			'id' => yii::t('db','ID'),
			'parent_id' => yii::t('db','Parent'),
			'title' => yii::t('db','Title'),
			'position' => yii::t('db','Position'),
			'tooltip' => yii::t('db','Tooltip'),
			'url' => yii::t('db','Url'),
			'icon' => yii::t('db','Icon'),
			'visible' => yii::t('db','Visible'),
			'task' => yii::t('db','Task'),
			'options' => yii::t('db','Options'),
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
		$criteria->compare('parent_id',$this->parent_id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('position',$this->position);
		$criteria->compare('tooltip',$this->tooltip,true);
		$criteria->compare('url',$this->url,true);
		$criteria->compare('icon',$this->icon,true);
		$criteria->compare('visible',$this->visible);
		$criteria->compare('task',$this->task,true);
		$criteria->compare('options',$this->options,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Syadm001 the static model class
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
