<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class MenuGen {

    public static function getMenu() {
        $arr = array();
        $items = array();
        $menu = Syadm001::model()->findallbyattributes(array('parent_id' => 0), array('order' => 'position'));
        foreach ($menu as $m) {
            $items[] = array(
                'label' => $m->title,
                'url' => array($m->url),
                'icon' => 'icon-white icon-' . $m->icon,
                'visible' => $m->visible,
                'items' => self::getChild($m->id));
        }

//        die('<pre>' . print_r($items, true) . '/<pre>' );
        return $items;
    }

    function getChild($parent_id) {
        $arr = array();
        $menu = Syadm001::model()->findallbyattributes(array('parent_id' => $parent_id), array('order' => 'position'));
        foreach ($menu as $m) {
            if ($m->title == '---') {
                $arr[] = $m->title;
            } else {
                if ($m->url == null) {
                    $arr[] = array(
                        'label' => $m->title,
                        'visible' => $m->visible,
                    );
                } else {
                    $arr[] = array(
                        'label' => $m->title,
                        'url' => array($m->url),
                        'icon' => 'icon icon-' . $m->icon,
                        'visible' => $m->visible,
                        'items' => self::getChild($m->id));
                }
            }
        }
        return $arr;
    }

    public static function getProfileMenu($id) {
        $model_profile = Profiles::model()->findbyattributes(array('user_id' => Yii::app()->user->id));
        $model_psn = Urpsn010::model()->findbyattributes(array('crby_tbl_users' => Yii::app()->user->id));
        $full_name = '';
        if ($model_psn->urpsn011_id == 6) {
            $full_name .= $model_psn->opos . ' ';
        } else {
            if ($model_psn->urpsn011_id > 0) {
                $full_name .= Urpsn011::model()->findbypk($model_psn->urpsn011_id)->name . ' ';
            }
        }

        $full_name .= $model_psn->rank . ' ' . $model_profile->title . ' ' . $model_profile->firstname . ' ' . $model_psn->mdnm . ' ' . $model_profile->lastname;
        if ($model_psn->sbnm <> '') {
            $full_name .= ', ' . $model_psn->sbnm . ' ';
        }

        $arr = array(
            array('label' => $full_name),
            array('label' => 'Personal', 'icon' => 'user', 'url' => '?r=/urpsn010/add', 'active' => $id == 1 ? true : false),
            array('label' => 'Practice', 'icon' => 'flag', 'url' => '?r=/urprf010/add', 'active' => $id == 4 ? true : false),
            array('label' => 'Education', 'icon' => 'book', 'url' => '#', 'items' => array(
                    array('label' => 'แพทยศาสตร์บัณฑิต', 'url' => '?r=/uredu005/add', 'active' => $id == 2 ? true : false),
                    array('label' => 'หลักสูตรต่อยอดอนุสาขา', 'url' => '?r=/uredu030/add', 'active' => $id == 13 ? true : false),
                    array('label' => 'หลักสูตร/วุฒิการศึกษาอื่น ๆ', 'url' => '?r=/uredu010/add', 'active' => $id == 3 ? true : false),
                array('label' => 'ช้อมูลเพิ่มเติม', 'url' => '?r=/urprf060/add&type=Education', 'active' => $id == 19 ? true : false),
            )),
            array('label' => 'Profession', 'icon' => 'briefcase', 'url' => '#', 'items' => array(
                    array('label' => 'สมาชิกสมาคม/ชมรม', 'url' => '?r=/urprf020/add', 'active' => $id == 5 ? true : false),
                    array('label' => 'ประวัติการทำงาน', 'url' => '?r=/urprf030/add', 'active' => $id == 6 ? true : false),
                    array('label' => 'Awards and Honors', 'url' => '?r=/urprf050/add', 'active' => $id == 7 ? true : false),
                    array('label' => 'ช้อมูลเพิ่มเติม', 'url' => '?r=/urprf060/add&type=profession', 'active' => $id == 14 ? true : false),
            )),
            array('label' => 'Academic', 'icon' => 'pencil', 'url' => '#', 'items' => array(
                    array('label' => 'Publication', 'url' => '?r=/urprf040/add', 'active' => $id == 8 ? true : false),
                    array('label' => 'Research', 'url' => '?r=/urprf045/add', 'active' => $id == 9 ? true : false),
                    array('label' => 'ข้อมูลเพิ่มเติม', 'url' => '?r=/urprf060/add&type=academic', 'active' => $id == 15 ? true : false),
            )),
            array('label' => 'Present Contact', 'icon' => 'envelope', 'url' => '#', 'items' => array(
                    array('label' => 'Present Workplace', 'url' => '?r=/urcon010/add&type=work', 'active' => $id == 16 ? true : false),
                    array('label' => 'Official Contact ', 'url' => '?r=/urcon010/add&type=office', 'active' => $id == 17 ? true : false),
                    array('label' => 'RCOPT Contact Info ', 'url' => '?r=/urcon010/add&type=rcopt', 'active' => $id == 18 ? true : false),
            )),
            array('label' => 'Social', 'icon' => 'thumbs-up', 'url' => '?r=/ursoc010/add', 'active' => $id == 11 ? true : false),
            array('label' => 'Gallery', 'icon' => 'picture', 'url' => '?r=/ursoc020/add', 'active' => $id == 12 ? true : false),
        );
        return $arr;
    }

}

?>
