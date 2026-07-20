<?php

/**
 * This is the model class for table "INFORMATION_SCHEMA.tables".
 *
 * The followings are the available columns in table 'INFORMATION_SCHEMA.tables':
 * @property string $TABLE_CATALOG
 * @property string $TABLE_SCHEMA
 * @property string $TABLE_NAME
 * @property string $TABLE_TYPE
 * @property string $ENGINE
 * @property string $VERSION
 * @property string $ROW_FORMAT
 * @property string $TABLE_ROWS
 * @property string $AVG_ROW_LENGTH
 * @property string $DATA_LENGTH
 * @property string $MAX_DATA_LENGTH
 * @property string $INDEX_LENGTH
 * @property string $DATA_FREE
 * @property string $AUTO_INCREMENT
 * @property string $CREATE_TIME
 * @property string $UPDATE_TIME
 * @property string $CHECK_TIME
 * @property string $TABLE_COLLATION
 * @property string $CHECKSUM
 * @property string $CREATE_OPTIONS
 * @property string $TABLE_COMMENT
 */
class Tables extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'INFORMATION_SCHEMA.tables';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('TABLE_CATALOG', 'length', 'max'=>512),
			array('TABLE_SCHEMA, TABLE_NAME, TABLE_TYPE, ENGINE', 'length', 'max'=>64),
			array('VERSION, TABLE_ROWS, AVG_ROW_LENGTH, DATA_LENGTH, MAX_DATA_LENGTH, INDEX_LENGTH, DATA_FREE, AUTO_INCREMENT, CHECKSUM', 'length', 'max'=>21),
			array('ROW_FORMAT', 'length', 'max'=>10),
			array('TABLE_COLLATION', 'length', 'max'=>32),
			array('CREATE_OPTIONS', 'length', 'max'=>255),
			array('TABLE_COMMENT', 'length', 'max'=>2048),
			array('CREATE_TIME, UPDATE_TIME, CHECK_TIME', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('TABLE_CATALOG, TABLE_SCHEMA, TABLE_NAME, TABLE_TYPE, ENGINE, VERSION, ROW_FORMAT, TABLE_ROWS, AVG_ROW_LENGTH, DATA_LENGTH, MAX_DATA_LENGTH, INDEX_LENGTH, DATA_FREE, AUTO_INCREMENT, CREATE_TIME, UPDATE_TIME, CHECK_TIME, TABLE_COLLATION, CHECKSUM, CREATE_OPTIONS, TABLE_COMMENT', 'safe', 'on'=>'search'),
		);
	}

        public function defaultScope() {
            $curdb = explode('=', Yii::app()->db->connectionString);
            return array(
                'condition' => "table_schema='".$curdb[2]."' and TABLE_COMMENT<>''",
                'order' => 'TABLE_COMMENT',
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
			'TABLE_CATALOG' => 'Table Catalog',
			'TABLE_SCHEMA' => 'Table Schema',
			'TABLE_NAME' => 'Table Name',
			'TABLE_TYPE' => 'Table Type',
			'ENGINE' => 'Engine',
			'VERSION' => 'Version',
			'ROW_FORMAT' => 'Row Format',
			'TABLE_ROWS' => 'Table Rows',
			'AVG_ROW_LENGTH' => 'Avg Row Length',
			'DATA_LENGTH' => 'Data Length',
			'MAX_DATA_LENGTH' => 'Max Data Length',
			'INDEX_LENGTH' => 'Index Length',
			'DATA_FREE' => 'Data Free',
			'AUTO_INCREMENT' => 'Auto Increment',
			'CREATE_TIME' => 'Create Time',
			'UPDATE_TIME' => 'Update Time',
			'CHECK_TIME' => 'Check Time',
			'TABLE_COLLATION' => 'Table Collation',
			'CHECKSUM' => 'Checksum',
			'CREATE_OPTIONS' => 'Create Options',
			'TABLE_COMMENT' => 'Description',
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

		$criteria->compare('TABLE_CATALOG',$this->TABLE_CATALOG,true);
		$criteria->compare('TABLE_SCHEMA',$this->TABLE_SCHEMA,true);
		$criteria->compare('TABLE_NAME',$this->TABLE_NAME,true);
		$criteria->compare('TABLE_TYPE',$this->TABLE_TYPE,true);
		$criteria->compare('ENGINE',$this->ENGINE,true);
		$criteria->compare('VERSION',$this->VERSION,true);
		$criteria->compare('ROW_FORMAT',$this->ROW_FORMAT,true);
		$criteria->compare('TABLE_ROWS',$this->TABLE_ROWS,true);
		$criteria->compare('AVG_ROW_LENGTH',$this->AVG_ROW_LENGTH,true);
		$criteria->compare('DATA_LENGTH',$this->DATA_LENGTH,true);
		$criteria->compare('MAX_DATA_LENGTH',$this->MAX_DATA_LENGTH,true);
		$criteria->compare('INDEX_LENGTH',$this->INDEX_LENGTH,true);
		$criteria->compare('DATA_FREE',$this->DATA_FREE,true);
		$criteria->compare('AUTO_INCREMENT',$this->AUTO_INCREMENT,true);
		$criteria->compare('CREATE_TIME',$this->CREATE_TIME,true);
		$criteria->compare('UPDATE_TIME',$this->UPDATE_TIME,true);
		$criteria->compare('CHECK_TIME',$this->CHECK_TIME,true);
		$criteria->compare('TABLE_COLLATION',$this->TABLE_COLLATION,true);
		$criteria->compare('CHECKSUM',$this->CHECKSUM,true);
		$criteria->compare('CREATE_OPTIONS',$this->CREATE_OPTIONS,true);
		$criteria->compare('TABLE_COMMENT',$this->TABLE_COMMENT,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Tables the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
