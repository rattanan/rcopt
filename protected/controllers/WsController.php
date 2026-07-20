<?php

/*
 *  Developed by TOT ISP Management Sector
 *  Rattanan Nantiyakul.
 */

class WsController extends CController {

    public function actions() {
        return array(
            'service' => array(
                'class' => 'CWebServiceAction',

            ),
        );
    }

    /**
     * @param string the symbol of the stock
     * @return float the stock price
     * @soap
     */
    public function sendConfigs($sono) {

        $configs = Yii::app()->db->createCommand()
                        ->select('*')
                        ->from('slcnf010 c')
                        ->join('slord010 o', 'o.id=c.slord010_id')
                        ->where('sono=:sono', array(':sono' => $sono))
                        ->queryAll();
        $arr = array();
        foreach ($configs as $c) {
            array_push($arr, $c->attributes);
        }
        return $arr;
    }

}

?>
