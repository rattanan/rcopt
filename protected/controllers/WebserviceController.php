<?php

/*
 *  Developed by TOT ISP Management Sector
 *  Rattanan Nantiyakul.
 */

class WebserviceController extends CController {

    public function actions() {
        return array(
            'ip' => array(
                'class' => 'CWebServiceAction',
            ),
        );
    }

    /**
     * @param string the region of the IP list
     * @return array of the IP list
     * @soap
     */
    public function getIP($region) {
        $ip = Yii::app()->db->createCommand()
                        ->select('*')
                        ->from('ipmge010 i')
                        ->join('ipregn010 r', 'r.id=i.ipregn010_id')
                        ->where('r.name=:name', array(':name' => $region))
                        ->queryAll();
        $arr = array();
        foreach ($ip as $key => $i)
            $arr[$key] =  $i;
        return $arr;
    }



}

?>
