<?php

class Helpers {
    
    
    public static function registerHelperScript(){
        Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/helper.js',CClientScript::POS_END);
    }
    /*
     * Description:get the set of data of subentities such as icon and url.
     * Return : @return array[][] $subEntities the set of data of subEntities. You can refer item in the
     * array by $subEntities['cmcom001_id']['url'] where 'cmcom001_id' is the column's name
     * 
     * @params String/array $column the set of column's name that are classified as subEntity. You can pass
     * this @params as array('cmcom001_id','cmcom002_id') OR
     *              as String 'cmcom001_id,cmcom002_id'
     * @params CModel $model the data model
     * 
     * @author Turbo
     */
    public static function getSubEntities($columns,$model){
        is_array($columns)?$columns:$columns=explode(',',$columns);
        
        foreach($columns as $column){
            $arr = explode('_',$column);
//        $table = substr($arr[0],'2');
            $table = $arr[0];
            if(isset($model->$column)){
                 $subEntities[$column]['url']=
                    Yii::app()->controller->createUrl($table.'/view',array('id'=>$model->$column));
                 $subEntities[$column]['icon']='icon-white icon-check';
            }
            else{
                 $subEntities[$column]['url']=
                         Yii::app()->controller->createUrl($table.'/create',array(
                                 'busp'=>$model->busp,
                                 'cmcom090_id'=>$model->cmcom090_id));
            }
        }
        return $subEntities;
    }
    
    
    
    /*
     * Description:get authorization of user from the "Rights Extension"
     * 
     * Return : @return array[] $auth set of operations and tasks that the user has authorization. You can refer
     * to the item in array like this $auth['Cmcom001.View'] where 'Cmcom001.View' is the operation in
     * "Rights Extension" You can see more detail at http://iassistcorp.com:81/e2/index.php?r=rights
     * the value of item in the array is boolean, if $auth['Cmcom001.View']=true then user has authorization. 
     * 
     * 
     * @params String $user userID of logged in user.
     * @author Turbo
     */
    public static function getAuth($user_id){
         $rights = new Rights();
                $role = $rights->getAssignedRoles();
                $authItem = array_pop($role);
                $children = $authItem->getChildren();
                $auth = array();
                    if(strpos($key,$prefix)!==false){
                       $auth[$key]=true;
                    }
                return $auth;
    }
    public static function getSpecificMenu($model_name) {

        $menus = Syadm020::model()->findallbyattributes(array('mdel' => $model_name));

        
        foreach ($menus as $m) {
            $arr[] = array(
                'id' => $m->id,
                'label' => $m->nama,
                'linkOptions' => array(
                    'onclick' =>  new CJavaScriptExpression('window.location.href =  "'.$m->fnam.'";'),
                ),
            );
        }
       return $arr;
    }

    public static function getMessage($rule) {
        if ($rule == 'unique') {
            return '{attribute} มีซ้ำอยู่ในระบบแล้ว';
        } elseif ($rule == 'required') {
            return '{attribute} ห้ามเป็นช่องว่าง';
        } elseif ($rule == 'numericalintegerOnly') {
            return '{attribute} ต้องเป็นตัวเลขจำนวนเต็ม';
        } elseif ($rule == 'numerical') {
            return '{attribute} ต้องเป็นตัวเลข';
        } elseif ($rule == 'length') {
            return '{attribute} ยาวเกินไป';
        }
    }

    public static function getAdminUsers() {

        $users = Yii::app()->db->createCommand()
                        ->select('username')
                        ->from('tbl_users')
                        ->where('superuser=:superuser', array(':superuser' => 1))
                        ->queryAll();
        $arr = array();
        foreach ($users as $user)
            $arr[] = $user['username'];


        return $arr;
    }

    public static function getTableName($name) {

        $curdb = explode('=', Yii::app()->db->connectionString);
        $tablename = Yii::app()->db->createCommand()
                        ->select('table_comment')
                        ->from('INFORMATION_SCHEMA.TABLES')
                        ->where('table_schema=:table_schema', array(':table_schema' => $curdb[2]))
                        ->andwhere('table_name=:table_name', array(':table_name' => strtolower($name)))
                        ->queryRow();

        if ($tablename['table_comment'] == "") {
            $result = $name;
        } else {
           $result =  $tablename['table_comment'];
        }

        return $tablename['table_comment'];
    }

    public static function getTableCode($name) {

        $curdb = explode('=', Yii::app()->db->connectionString);
        $tableCode = Yii::app()->db->createCommand()
                        ->select('table_name as table_code')
                        ->from('INFORMATION_SCHEMA.TABLES')
                        ->where('table_schema=:table_schema', array(':table_schema' => $curdb[2]))
                        ->andwhere('table_comment=:table_comment', array(':table_comment' => $name))
                        ->queryRow();

        return ucfirst($tableCode['table_code']);
    }

    public function getFirtFreeNumber($numberGroup, $series) {

        $ffnModel = Tczms050::model()->find('nrgr=:ngr and seri=:seri', array(':ngr' => $numberGroup, 'seri' => $series));
        $ffn = $ffnModel->ffno;
        return $ffn;
    }

    public static function getRunning($numberGroup, $series) {
        $zero = "";
        $helper = new Helpers();
        $ffn = $helper->getFirtFreeNumber($numberGroup, $series);
        $length = strlen($series) + strlen($ffn);
        //add '0'
        for ($i = 9 - $length; $i > 0; $i--) {
            $zero = $zero . "0";
        }
        return $series . $zero . $ffn;
    }

    public static function updateFirstFreeNumber($numberGroup, $series) {
        $ffnModel = Tczms050::model()->find('nrgr=:ngr and seri=:seri', array(':ngr' => $numberGroup, 'seri' => $series));
        $ffno = $ffnModel->ffno + 1;
        $ffnModel->setAttributes(array(
            'ffno' => $ffno,
        ));
        $ffnModel->save();
    }

    public static function enumItem($model, $attribute) {
        //**Used to convert enum data type for using in yii
        //**example
        //**dropDownList($model,'orig',Helpers::enumItem($model,'orig')); => function will return the array
        $attr = $attribute;
        CHtml::resolveName($model, $attr);
        preg_match('/\((.*)\)/', $model->tableSchema->columns[$attr]->dbType, $matches);
        foreach (explode(',', $matches[1]) as $value) {
            $value = str_replace("'", null, $value);
            $values[$value] = Yii::t('enumItem', $value);
        }
        return $values;
    }

    public static function codeToId($code, $table, $field) {
        /*         * Used to convert any data code to data id of particular Table */
        $arr_codes = array();
        $arr_codes = split(',', $code);
        $arr_fields = array();
        $arr_fields = split(',', $field);
        $sqlStr = '';
        for ($i = 0; $i < count($arr_fields); $i++) {
            $sqlStr = $sqlStr . $arr_fields[$i] . '="' . $arr_codes[$i] . '"';
            if ($i + 1 < count($arr_fields)) {
                $sqlStr = $sqlStr . ' and ';
            }
        }
        // $model = $table::model()->find("$field=:$field", array($field => $code));
        $model = $table::model()->find($sqlStr);
        if (empty($model))
            return 0;
        else
            return $model->id;
    }

    public static function idToCode($id, $table, $field) {
        $model = $table::model()->findByPk("$id");
        if (empty($model))
            return null;
        else
            return $model->$field;
    }

    public static function getBaanPk($table) {
        switch ($table) {
            case 'Tczcm100':
                //Business Partner
                return 'bpid';
            case 'Tczms003' :
                //Warehouse
                return 'cwar';
            case 'Tczcm130':
                //Address code
                return 'cadr';
            case 'Tczim001':
                //Item
                return 'item';
            case 'Whltc100':
                //Lot
                return 'clot';
            case 'Whzin310':
                //Receipt Header
                return 'rcno';
            case 'Whzin210':
                //inbound Line
                return 'whzin200_id,pono';
            case 'Tipcs020':
                //Project
                return 'cprj';
            case 'Tczms023':
                //Item Group
                return 'citg';
            case 'Tczms001':
                //Unit
                return 'cuni';
        }
    }

    public static function fKToTableCode($fk, $elector = null, $model = NULL) {
        if (!empty($elector) && !empty($model)) {
            /* Add your elector here */
            switch ($model->$elector) {
                case 'Business Partner':
                    return 'Tczcm100';
                case 'Warehouse':
                    return 'Tczms003';
            }
        } else {
            $isContainId = strpos($fk, "_id");
            if (!$isContainId === false) {
                list($fk) = split('_id', $fk);
            }
            /* Add your fk here */
            switch ($fk) {
                case 'sfad':
                case 'stad':
                case 'shda':
                    //Address Code
                    return 'Tczcm130';
                case 'tczim001':
                    //Item
                    return 'Tczim001';
                case 'whltc100':
                    //Lot
                    return 'Whltc100';
                case 'tipcs020':
                    //Project
                    return 'Tipcs020';
                case 'tczms023':
                    //Item Group
                    return 'Tczms023';
                case 'cuni':
                case 'cwun':
                case 'rcun':
                    //Unit
                    return 'Tczms001';
                case 'whzin312':
                    //Receipt Line
                    return 'Whzin312';
                case 'rcno':
                    //Receipt Header
                    return 'Whzin310';
                case 'inbl':
                    //Inbound Line
                    return 'Whzin210';
                case 'sfbp':
                    //Business Partner
                    return 'Tczcm100';
                case 'cwar':
                    //Warehouse
                    return 'Tczms003';
            }
        }
    }

    public static function convertToDisplayVal($fields, $electors, $model) {
        $fields = split(",", $fields);
        $electors = split(",", $electors);
        $filledFields = $fields;
        $filledModel = $model;
        for ($i = 0; $i < count($fields); $i++) {
            if ($i < count($electors)) {
                $tableCode = self::fKToTableCode($fields[$i], $electors[$i], $model);
                $field = self::getBaanPk($tableCode);
                $id = $model->$fields[$i];
                $filledFields[$i] = self::idToCode($id, $tableCode, $field);
                $filledModel->$fields[$i] = $filledFields[$i];
            } else {
                $tableCode = self::fKToTableCode($fields[$i]);
                $field = self::getBaanPk($tableCode);
                $id = $model->$fields[$i];
                $filledFields[$i] = self::idToCode($id, $tableCode, $field);
                $filledModel->$fields[$i] = $filledFields[$i];
            }
        }
        return $filledModel;
    }

    /*
     * Purpose of use : get all index of the specify table, except primary key
     * The field that you can using to retrieve data are 
     * NON_UNIQUE,INDEX_NAME,SEQ_IN_INDEX,COLUMN_NAME
     * Return  : array of row, each array element represents a row of data
     * @param string $tableName; The name of the table.
     * @param boolean $unique; whether the index should be unique or not, default to true (unique).
     * @param string $indexNames; The name of the index, separate by 'commas' if there are more than one index,
     * default is NULL.
     * @return $reader->readAll(); array of row
     * 
     */

    public function getTableIndex($tableName, $isUnique=true, $arr_indexNames=array()) {
        $isUnique ? $isUnique = 'true' : $isUnique = 'false';
        $curDb = explode('=', Yii::app()->db->connectionString);
        $reader = Yii::app()->db->createCommand()
                        ->select('NON_UNIQUE,INDEX_NAME,SEQ_IN_INDEX,COLUMN_NAME')
                        ->from('INFORMATION_SCHEMA.STATISTICS')
                        ->where('table_schema=:table_schema', array(':table_schema' => $curDb[2]))
                        ->andwhere('table_name=:table_name', array(':table_name' => strtolower($tableName)))
                        ->andwhere('INDEX_NAME !=  "PRIMARY"')
                        ->andwhere('NON_UNIQUE !=' . $isUnique);

        if (!empty($arr_indexNames)) {
            foreach ($arr_indexNames as $indexName) {
                $reader = $reader->andwhere('INDEX_NAME = "' . $indexName . '"');
            }
        }
        $reader = $reader->query();
        $result = $reader->readAll();
        $arr_columnIndexes = array();
        foreach ($result as $row) {
            array_push($arr_columnIndexes, $row['COLUMN_NAME']);
        }
        return $arr_columnIndexes;
    }

    public function displayValToRealVal($arr_displayVal) {
        $arr_tableName = array();

        foreach ($arr_displayVal as $key => $value) {
            $tableName = split('_id', $key);
            $tableName = ucfirst($tableName);
            $arr_columnIndexes = $this->getTableIndex($tableName);
        }
        for ($i = 0; $i < count($arr_displayVal); $i++) {
            list($arr_tableName[$i], $trash) = split('_id', $arr_displayVal[$i]);
            $arr_tableName[$i] = ucfirst($arr_tableName[$i]);
        }
        foreach ($arr_tableName as $tableName) {
            
        }
        return $arr_tableName;
    }

    public function getLastestFromField($field, $tableName, $condition) {
        if (empty($condition)) {
            $latest = $tableName::model()->findBySql('SELECT MAX(' . $field . ') as ' . $field . ' FROM ' . strtolower($tableName))
                    ->$field;
        } else {
            $latest = $tableName::model()->findBySql('SELECT MAX(' . $field . ') as ' . $field . '
                 FROM ' . strtolower($tableName) . ' WHERE ' . $condition)
                    ->$field;
        }
        return empty($latest) ? 0 : $latest;
    }

}

?>
