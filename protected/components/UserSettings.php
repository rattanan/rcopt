<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class UserSettings {

    public static function getColumn($model, $view, $limit = 1000) {
        $filter = array(
            'mdel' => get_class($model),
        );
        if ($view == 'form') {
            $filter['hfom'] = 'Yes';
        } elseif ($view == 'grid') {
            $filter['hgrd'] = 'Yes';
        } elseif ($view == 'view') {
            $filter['hviw'] = 'Yes';
        }
        $column = Syadm030::model()->findallbyattributes($filter);
        $arr = array();
        $i=0;
        if (count($column) == 0) {
            //foreach ($model->attributes as $key => $value) {
              foreach ($model->safeAttributeNames as $key){  
                if ($key <> 'id') {
                    if ($i < $limit) {
                        $arr[] = $key;
                        $i++;
                    }
                    
                }
                    
            }
           
        } else {
            foreach ($column as $c)
                $arr[] = $c['coln'];
        }

        return $arr;
    }

    public static function getNameColumn($table_name) {

        $curdb = explode('=', Yii::app()->db->connectionString);

        $tablename = Yii::app()->db->createCommand()
                ->select('COLUMN_NAME')
                ->from('INFORMATION_SCHEMA.COLUMNS')
                ->where('TABLE_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                ->andwhere('table_name=:table_name', array(':table_name' => strtolower($table_name)))
                ->andwhere('COLUMN_NAME=:name', array(':name' => 'dsca'))
                ->limit(1)
                ->queryRow();

        if ($tablename['COLUMN_NAME'] == '') {
            $tablename = Yii::app()->db->createCommand()
                ->select('COLUMN_NAME')
                ->from('INFORMATION_SCHEMA.COLUMNS')
                ->where('TABLE_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                ->andwhere('table_name=:table_name', array(':table_name' => strtolower($table_name)))
                ->andwhere('COLUMN_NAME<>:name', array(':name' => 'id'))
                ->limit(1)
                ->queryRow();
        }


        if ( $tablename['COLUMN_NAME'] == '') {
            $result = 'id';
        } else {
            $result = $tablename['COLUMN_NAME'];
        }

        return $result;
    }

    public static function getFirstColumn($model) {
        $result = 'id';
        $attributes = array();
        foreach ($model->attributes as $key => $value) {
            $attributes[] = $key;
        }
        if (in_array('ord0cmcom008', $attributes)) {
            $result = 'ord0cmcom008';
        } else {
            foreach ($attributes as $a) {
                if ($a <> 'id') {
                    if (strpos($a, '_') == false) {
                        $result = $a;
                        break;
                    }
                }
            }
        }
        return $result;
    }

}

?>
