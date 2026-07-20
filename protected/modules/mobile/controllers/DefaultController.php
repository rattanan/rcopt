<?php

class DefaultController extends Controller {

 public function actionLang($lang = 'th') {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT sorc, targ FROM syadm010
                            left join syadm011 on syadm010.syadm011_id=syadm011.id
                            where syadm011.sysl='$lang'")
                ->queryall();
        $result = array();
        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        echo json_encode($result);
    }
    
    public function actionNewsact($offset=0, $limit=10) {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM  `arart010` WHERE  `arcat010_id` = 1 and pubd='Yes' ORDER BY  `arart010`.`awtp` ASC,`arart010`.`lmdt` DESC"
                . " limit $offset, $limit")
                ->queryall();
        
        $total = Yii::app()->db->createCommand("SELECT count(*) as total "
                        . "FROM  `arart010` WHERE  `arcat010_id` = 1 and pubd='Yes' ORDER BY  `arart010`.`awtp` ASC,`arart010`.`lmdt` DESC"
                         )
                ->queryrow();

        $result = array();
        $result['total'] = $total['total'];
        foreach ($profile as $key => $value) {
//            $result[$key] = $value;
            if ($profile[$key]['pimg'] == "") { 
                $result['list'][$key]['img'] = 'images/rcoptapplogo.jpg'; 
            } else {
                $result['list'][$key]['img'] = 'images/uploads/' . $profile[$key]['pimg']; 
            }  
            $result['list'][$key]['name'] = $profile[$key]['name'];
            $result['list'][$key]['intro'] = $profile[$key]['intro'];
            $result['list'][$key]['body'] = $profile[$key]['body'];
            $result['list'][$key]['id'] = $profile[$key]['id'];
        }
        
        echo json_encode($result);
    }
    public function actionNewsactdetail($id='') {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM  `arart010` WHERE  `arcat010_id` =1 and id = '".$id."' ORDER BY  `arart010`.`crdt` DESC ")
                ->queryall();
        $result = array();
        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        echo json_encode($result);
    }
    
    public function actionAbout($offset=0, $limit=10) {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM  `arart010` WHERE  `arcat010_id` =11 ORDER BY  `arart010`.`lmdt` DESC "
                . " limit $offset, $limit")
                ->queryall();
        $total = Yii::app()->db->createCommand(
                        "SELECT count(*) as total FROM  `arart010` WHERE  `arcat010_id` =11 ORDER BY  `arart010`.`lmdt` DESC ")
                ->queryrow();
        $result = array();
        $result['total'] = $total['total'];
        foreach ($profile as $key => $value) {
            $result['list'][$key] = $value;
        }
        echo json_encode($result);
    }
    
    public function actionAboutdetail($id='') {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM  `arart010` WHERE  `arcat010_id` =11 and id = '".$id."' ORDER BY  `arart010`.`lmdt` DESC ")
                ->queryall();
        $result = array();
        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        echo json_encode($result);
    }

    public function actionDatabasefind($offset=0, $limit=10,$bran='',$provin='',$text='') {
        header("Access-Control-Allow-Origin: *");
        
        $model = new Profiles('search');
        $model->unsetAttributes();  // clear any default values
        $model->memtype = 2;
        $model->isCombinedSearch = 1;
        $model->practice = $id;
        

        if(($bran == 'all')and($provin == 'all')){ //ทุกสาขา ทุกจังหวัด
            $find02 = " where  memtype = 2 ";
            $orderby= " order by pr.user_id";
        }
        else if(($bran != 'all')and($provin == 'all')){ //เลือกสาขา ทุกจังหวัด
            $find02 = " where o.urprf011_id = '$bran' and memtype = 2 ";
            $orderby= " order by o.id";
        }
        else if(($bran == 'all')and($provin != 'all')){ //ทุกสาขา เลือกจังหวัด
            $find02 = " where cm.id = '$provin' and memtype = 2 ";
            $orderby= " order by o.id";
        }
        else if(($bran != 'all')and($provin != 'all')){ //เลือกสาขา เลือกจังหวัด
            $find02 = " where o.urprf011_id = '$bran' and cm.id = '$provin' and memtype = 2 ";
            $orderby= " order by o.id";
        }
        
//        else{
//            $find02 = " where o.urprf011_id = 23 and memtype = 2 ";
//        }
//        
        
        //and ur.addr like '%%' 
        //and cm.id = ''
        //and o.urprf011_id = '23'
        
        $profile = Yii::app()->db->createCommand(
                        "SELECT 
                         pr.user_id,
                         pr.title,pr.firstname,pr.lastname,o.crby_tbl_users
                         ,ur.addr,cm.id as prov_id,cm.name 
                        FROM rcoptwww.tbl_profiles pr 
                        left join rcoptwww.urprf010 o on  pr.user_id = o.crby_tbl_users 
                        left join rcoptwww.urcon010 ur on o.crby_tbl_users = ur.crby_tbl_users
                        left join rcoptwww.cmcom010 cm on ur.cmcom010_id = cm.id 
                        $find02
                        group by pr.user_id
                        $orderby
                        limit $offset, $limit")
                ->queryall();
        $total = Yii::app()->db->createCommand(
                       "SELECT count(*) as total 
                        FROM rcoptwww.tbl_profiles pr 
                        left join rcoptwww.urprf010 o on  pr.user_id = o.crby_tbl_users 
                        left join rcoptwww.urcon010 ur on o.crby_tbl_users = ur.crby_tbl_users
                        left join rcoptwww.cmcom010 cm on ur.cmcom010_id = cm.id 
                        $find02 
                        group by pr.user_id
                        ")
                ->queryall();
        $result = array();
        $result['total'] = count($total);//$total['total'];
        
        foreach ($profile as $key => $value) {
            //$result[$key]['te1'] = $value;
            $result[$key]['KEY'] = $profile[$key]['crby_tbl_users'];            /************** FIND ****************/
            $user_id_crby = $profile[$key]['crby_tbl_users'];
            
            $model_psn = Urpsn010::model()->findbyattributes(array('crby_tbl_users' => $user_id_crby));
            $full_name = '';

            if ($model_psn->urpsn011_id == 6) {
                $full_name .= $model_psn->opos . ' ';
            } else {
                if ($model_psn->urpsn011_id > 0) {
                    $full_name .= Urpsn011::model()->findbypk($model_psn->urpsn011_id)->name . ' ';
                }
            }
            $full_name .= $model_psn->rank . ' ';
            $full_name .= $profile[$key]['title'] . ' ' . $profile[$key]['firstname'] . ' ' . $model_psn->mdnm . ' ' . $profile[$key]['lastname'];
            if ($model_psn->sbnm <> '') {
                $full_name .= ', ' . $model_psn->sbnm . ' ';
            }
            $model_prf = Urprf010::model()->findallbyattributes(array('crby_tbl_users' => $user_id_crby));
            //$model_work = Urprf030::model()->findallbyattributes(array('crby_tbl_users' => $user_id_crby));
            $model_con = Urcon010::model()->findallbyattributes(array('crby_tbl_users' => $user_id_crby, 'urcon011_id' => 2));
            $soc = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $user_id_crby,
                        'pfpt' => 'Yes',
                        'urpms010_id' => 1));
            
            $img = $soc->pict;
            if ($img == "")
                $img = "doctor.png";
            $result['list'][$key]['img01'] = 'images/member/' .$img;                    /************** FIND ****************/
            $result['list'][$key]['fullnm'] = $full_name;                               /************** FIND ****************/
            $result['list'][$key]['dsca'] = $model_psn->dsca;
            $i=0;
            foreach ($model_prf as  $m) {
                            if ($m->urprf011_id == 9) {
                                $result['list'][$key]['type'][$i] = $m->opat;           /************** FIND ****************/
                            } else {
                                $result['list'][$key]['type'][$i] = $m->getRelated('urprf011')->name ; /************** FIND ****************/
                            }
                            $i++;
            }
            foreach ($model_con as $c) {
                if(count($model_con)>0){
                    $result['list'][$key]['addr'] = $c->addr . ' ' . $c->cmcom010->name;/************** FIND ****************/
                            //if (!Yii::app()->user->isguest)
                                    $result['list'][$key]['emailtel'] = '<br>Email: ' . $c->emal . '<br>Tel: ' . $c->teln . '<br>'; /************** FIND ****************/
                }else{
                    $result['list'][$key]['addr'][$a] = '--';                           /************** FIND ****************/
                }
                            $a++;
                            
            }
            //$result[$key]['$model_prf'] = $model_prf;

        }
        
        echo json_encode($result);
        //print("<pre>".print_r($result,true)."</pre>");
    }
    
    public function actionAnnualmeeting($offset=0, $limit=10) {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT *, DATE_FORMAT(stdt,'%d/%m/%Y') as startd,DATE_FORMAT(endt,'%d/%m/%Y') as endd"
                . ",Case DATE_FORMAT(endt,'%d/%m/%Y') 
		When DATE_FORMAT(stdt,'%d/%m/%Y') 
			then DATE_FORMAT(stdt,'%d %b,%Y')
		else concat(DATE_FORMAT(stdt,'%d'),' - ',DATE_FORMAT(endt,'%d'),' ',DATE_FORMAT(endt,'%b'),DATE_FORMAT(endt,',%Y'))  end as d03 
        FROM rcoptwww.mtmet010 order by id desc limit $offset, $limit")
                ->queryall();
        $total = Yii::app()->db->createCommand(
                        "SELECT count(*) as total FROM rcoptwww.mtmet010 order by id desc")
                ->queryrow();
        $result = array();
        $result['total'] = $total['total'];

        foreach ($profile as $key => $value) {
            $result['list'][$key] = $value;
        }
        
        echo json_encode($result);
        //print("<pre>".print_r($result,true)."</pre>");
    }
    
    public function actionAnnualmeetingDetail($id='') {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT *,DATE_FORMAT(stdt,'%b %e,%Y') as startd,DATE_FORMAT(endt,'%b %e,%Y') as endd,"
                . "
        Case DATE_FORMAT(endt,'%b %e,%Y') 
		When DATE_FORMAT(stdt,'%b %e,%Y') 
			then DATE_FORMAT(stdt,'%b %e,%Y')
		else concat(DATE_FORMAT(stdt,'%b'),' ',DATE_FORMAT(stdt,'%e'),' - ',DATE_FORMAT(endt,'%e'),DATE_FORMAT(endt,',%Y'))  end as d03 
        FROM rcoptwww.mtmet010 WHERE id = '".$id."' ")
                ->queryall();

        $result = array();

        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        
        echo json_encode($result);
        //print("<pre>".print_r($result,true)."</pre>");
    }
     public function actionAnnualmeetingDetail02($id='') {
        header("Access-Control-Allow-Origin: *");

//        $room01 = Yii::app()->db->createCommand(
//                        "SELECT room 
//                        FROM rcoptwww.mtprg010
//                        where mtmet010_id = '".$id."'
//                        group by room
//                        order by room asc,stdt
//                        ")
//                ->queryall();
        
        $mtprg = Yii::app()->db->createCommand(
                        "SELECT *,concat('ห้อง ',room) as room01,concat('เวลา ',TIME_FORMAT(stdt,'%h:%i') ,'-', TIME_FORMAT(endt,'%h:%i')) as timetable FROM rcoptwww.mtprg010 where mtmet010_id = '".$id."' order by room asc,stdt")
                ->queryall();

        $result = array();

        foreach ($mtprg as $key => $value) {
            $result['list'][$key] = $value;
        }
//        foreach ($room01 as $key => $value) {
//            $result01['list'][$key] = $value;
//            
//            $mtprg01 = Yii::app()->db->createCommand(
//                        "SELECT *,TIME(stdt) as sttime,TIME(endt) as edtime FROM rcoptwww.mtprg010 where mtmet010_id = '".$id."'"
//                        . " and  room = '".$room01[$key]['room']."' order by room asc,stdt")
//                ->queryall();
//            $result01['room'][$key] = $mtprg01;
//                
//            $result01['item'][$key] = "SELECT *,TIME(stdt) as sttime,TIME(endt) as edtime FROM rcoptwww.mtprg010 where mtmet010_id = '".$id."'"
//                        . " and  room = '".$room01[$key]['room']."' order by room asc,stdt";
//            
//        }
        
        echo json_encode($result);
        //print("<pre>".print_r($result01,true)."</pre>");
    }
    
    public function actionAnnualmeetingDetail03($id='') {
        header("Access-Control-Allow-Origin: *");

        if($id == 6){ //Precongress 2016
            $idx = 1461;
        }else if($id == 5){ //38
            $idx = 1460;
        }else if($id == 4){ //37
            $idx = 1428;
        }else if($id == 1){ //34
            $idx = 1161;
        }
        
        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM rcoptwww.arart010 where id = '".$idx."' ")
                ->queryall();

        $result = array();

        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        
        echo json_encode($result);
        //print("<pre>".print_r($result,true)."</pre>");
    }
    
    public function actionProvince() {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM rcoptwww.cmcom010 order by CONVERT (name USING tis620) asc")
                ->queryall();
        $result = array();
        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        echo json_encode($result);
    }
    
    public function actionBranch() {
        header("Access-Control-Allow-Origin: *");

        $profile = Yii::app()->db->createCommand(
                        "SELECT * FROM rcoptwww.urprf011 order by orby")
                ->queryall();
        $result = array();
        foreach ($profile as $key => $value) {
            $result[$key] = $value;
        }
        echo json_encode($result);
    }
}
