<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * This class is used to retrieve the value in the parameter tables.
 *
 * @author ppetp_000
 */
class Parameter {
    //put your code here
    public static function getNumberGroup($parameterTable){
        $criteria = new CDbCriteria();
                $criteria->select='*';
                $criteria->order='efdt desc';
                $criteria->limit='1';
         $row = $parameterTable::model()->find($criteria);
        $numberGroup = $row['cmcom007_id'];
        return $numberGroup;
        
    }
    public static function getRunFormat($serie){
        $row = Cmcom008::model()->find('seri=:seri',array(':seri'=>$serie));
        $format = $row['fmat'];
        $lastNumber = $row['lusd'];
        $result = self::translateRunFormat($format,$lastNumber);
        return $result;
    }
    
    public static function translateRunFormat($format,$lastNumber=null){
         $vocab = array('%{'=>'','}'=>'','%YYYY'=>date('Y'),'%yy'=>date('y'),'%MM'=>date('m'),'%dd'=>date('d'),
             '%HH'=>date('H'),'%ii'=>date('i'),'%ee'=>date('s'));
         if(!empty($lastNumber)){
         $firstPos = strpos($format,'%s');
         $lastPos = strpos($format,'%',$firstPos+1);
         if($lastPos!==false){
             $length = ($lastPos-$firstPos)-1;
             $sequence = substr($format,$firstPos+1,$length);
         }
         else
             $sequence = substr($format,$firstPos+1);
         $temp = strtr($sequence,array('s'=>'0'));
         $length = strlen($temp)-strlen($lastNumber);
         $temp = substr($temp,0,$length);
         $vocab['%'.$sequence]=$temp.$lastNumber;
         }
         $result = strtr($format,$vocab);
         return $result;
    }
    public static function updateLastUsedNumber($serie){
        $model = Cmcom008::model()->find('seri=:seri',array(':seri'=>$serie));
        $model->lusd +=  1;
        if($model->save())
            return true;
        else
            return false;
    }
    
    /*
     * Description:get set of parameters data.
     * Return : @return array[] $parameters parameters data such as 'fixed-length' of each input field.
     * index of this array that you can refer are 'fixed-digit','fixed-length'
     * 
     * @author Turbo
     */
    public static function getParameters($parameterTable){
         $criteria = new CDbCriteria();
                $criteria->select='*';
                $criteria->order='efdt desc';
                $criteria->limit='1';
         $parameterModel = $parameterTable::model()->find($criteria);
                $attrLabels = $parameterModel->attributeLabels();
                $columns=array();
                foreach($attrLabels as $column=>$label){
                    $parameters[$column] = $parameterModel->$column;
                }
                return $parameters;
    }
    
}
