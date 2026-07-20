<?php

/**
 * BootstrapCode class file.
 * @author Christoffer Niska <ChristofferNiska@gmail.com>
 * @copyright Copyright &copy; Christoffer Niska 2011-
 * @license http://www.opensource.org/licenses/bsd-license.php New BSD License
 */
Yii::import('gii.generators.crud.CrudCode');

class BootstrapCode extends CrudCode {

    public function getRelations($table_name, $column_name) {

        $curdb = explode('=', Yii::app()->db->connectionString);
        $tablename = Yii::app()->db->createCommand()
                        ->select('REFERENCED_TABLE_NAME')
                        ->from('INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS r')
                        ->join('INFORMATION_SCHEMA.INNODB_SYS_FOREIGN_COLS f', 'concat(r.CONSTRAINT_SCHEMA, "/", r.CONSTRAINT_NAME) = f.id')
                        ->where('CONSTRAINT_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                        ->andwhere('table_name=:table_name', array(':table_name' => strtolower($table_name)))
                        ->andwhere('for_col_name=:column_name', array(':column_name' => strtolower($column_name)))
                        ->queryRow();


        return ucfirst($tablename['REFERENCED_TABLE_NAME']);
    }

    public function getNameColumn($table_name) {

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
                            ->andwhere('COLUMN_NAME<>:crdtname', array(':crdtname' => 'crdt'))
                            ->limit(1)
                            ->queryRow();
        }

        return $tablename['COLUMN_NAME'];
    }

    public function getFirstColumn($table_name) {


        $curdb = explode('=', Yii::app()->db->connectionString);

        $tablename = Yii::app()->db->createCommand()
                        ->select('COLUMN_NAME')
                        ->from('INFORMATION_SCHEMA.COLUMNS')
                        ->where('TABLE_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                        ->andwhere('table_name=:table_name', array(':table_name' => strtolower($table_name)))
                        ->andwhere('COLUMN_NAME<>:name', array(':name' => 'id'))
                        ->andwhere('COLUMN_NAME<>:descname', array(':descname' => 'dsca'))
                        ->andwhere('COLUMN_NAME<>:descname', array(':descname' => 'crdt'))
                        ->limit(1)
                        ->queryRow();

        $columnname = $tablename['COLUMN_NAME'];
        if ($tablename['COLUMN_NAME'] == '') {
            $columnname = $this->getNameColumn($table_name);
        }

        return $columnname;
    }

    public function generateActiveRow($modelClass, $column) {
        if ($column->isForeignKey) {
//            $first_column = $this->getFirstColumn($this->getRelations($modelClass, $column->name));
//            $name_column = $this->getNameColumn($this->getRelations($modelClass, $column->name));
//
//            if ($first_column == $name_column) {
//                $columns = $first_column;
//            } else {
//                $columns = "'" . $first_column . "," . $name_column . "'";
//            }
//            return "echo \$form->zoomRow(\$model, '{$column->name}', '{$column->name}-{$first_column}', array(
//                'columns' => " . $columns . ",
//                'returnFields' => 'id,{$this->getFirstColumn($this->getRelations($modelClass, $column->name))}',
//                'receivers' => '{$column->name},{$column->name}-{$this->getFirstColumn($this->getRelations($modelClass, $column->name))}',
//                'width' => '400px',
//            ))";
            return "\$listData = CHtml::listData({$this->getRelations($modelClass, $column->name)}::model()->findAll(), 'id', '{$this->getNameColumn($this->getRelations($modelClass, $column->name))}');
                            echo \$form->dropDownListRow(\$model, '{$column->name}', \$listData, array('prompt' => '--Select--'))";
        } else {

            if (stripos($column->dbType, 'tinyint') !== false)
                return "echo \$form->checkBoxRow(\$model,'{$column->name}')";
            elseif (stripos($column->dbType, 'ENUM') !== false)
                if (stripos($column->dbType, 'Yes') == false)
                    return "\$listData = Helpers::enumItem(\$model,'{$column->name}');
                    echo \$form->dropDownListRow(\$model,'{$column->name}', \$listData, array('prompt' => '--Select--'))";
                else
                    return "\$listData = Helpers::enumItem(\$model,'{$column->name}');
                    echo \$form->radioButtonListInlineRow(\$model,'{$column->name}', \$listData)";
            else if (stripos($column->name, 'gpsc') !== false)
                return "echo \$form->mapRow(\$model,'{$column->name}')";
            else if (stripos($column->dbType, 'text') !== false)
                return "echo \$form->textAreaRow(\$model,'{$column->name}',array('rows'=>6, 'cols'=>50))";
            elseif (stripos($column->dbType, 'date') !== false)
                return "echo \$form->dateRow(\$model,'{$column->name}')";
            else {
                if (preg_match('/^(password|pass|passwd|passcode)$/i', $column->name))
                    $inputField = 'passwordFieldRow';
                else
                    $inputField='textFieldRow';

                if ($column->type !== 'string' || $column->size === null) {
                    return "echo \$form->{$inputField}(\$model,'{$column->name}')";
                } else {
                    //if first column then uppercase
                    $css = '';
                    if ($this->getFirstColumn($modelClass) == $column->name) {
                        $css = ", 'class' =>'uppercase'";
                    }
                    return "echo \$form->{$inputField}(\$model,'{$column->name}',array('maxlength'=>$column->size $css))";
                }
            }
        }
    }

}
