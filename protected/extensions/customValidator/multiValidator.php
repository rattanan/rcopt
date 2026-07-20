<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
class multiValidator extends    CValidator{
   public $ctrl;
        protected function validateAttribute($object,$attribute)
    {
        $ctrl = $this->ctrl;
        $ctrlVal = $object->$ctrl[0];
        $message="";
        switch($ctrlVal){
            case 'Business Partner':
                $id = Helpers::codeToId($object->$attribute,'Tczcm100',"bpid");
                
                $model  = Tczcm100::model()->findByPk("$id");
                if(empty($model)){
                $message = "Invalid Business Partner";
                $this->addError($object,$attribute,$message);
                }
                break;
            case 'Warehouse':
                $id = Helpers::codeToId($object->$attribute,'Tczms003',"cwar");
                $model  = Tczms003::model()->findByPk($id);
                if(empty($model)){
                  $message='Invalid Warehouse';
                  $this->addError($object,$attribute,$message);
                }
                break;
//            case 'Work Center':
//                break;
        }
         
    }
   
}
?>