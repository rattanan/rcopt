<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<?php
$memtype = 0;
if (!Yii::app()->user->isGuest) {
    $memtype = Yii::app()->getModule('user')->user()->profile->getAttribute('memtype');
}
$this->widget('bootstrap.widgets.TbNavbar', array(
    'type' => 'inverse', // null or 'inverse'
    'brand' => '<img src="images/logo_rcopt_ori.png" width="30px" ><font color="pink"> RCOPT</font>',
    'brandUrl' => 'index.php',
    'collapse' => true, // requires bootstrap-responsive.css
    'items' => array(
        array(
            'class' => 'bootstrap.widgets.TbMenu',
            'items' => MenuGen::getMenu(),
        ),
        //'<form class="navbar-search pull-left" action="?r=/arart010/find" method="post"><input type="text" class="search-query span2" placeholder="Search" name="Search[textField]" ></form>',
        array(
            'class' => 'bootstrap.widgets.TbMenu',
            'htmlOptions' => array('class' => 'pull-right'),
            'items' => array(
                array('url' => Yii::app()->getModule('user')->loginUrl, 'label' => Yii::app()->getModule('user')->t("Login"), 'visible' => Yii::app()->user->isGuest),
                array('label' => '' . Yii::app()->user->name . '', 'url' => '#',
                    'visible' => !Yii::app()->user->isGuest,
                    'items' => array(
                        array('label' => 'My Profile', 'url' => $memtype == 0 ? array('/user/profile') : array('/users/profile&id=' . Yii::app()->user->id)),
                        array('label' => 'Change Password', 'url' => array('/user/profile/changepassword')),
                        '---',
                        array('url' => Yii::app()->getModule('user')->logoutUrl, 'label' => Yii::app()->getModule('user')->t("Logout"), 'visible' => !Yii::app()->user->isGuest),
                        array('label' => 'Settings ', 'url' => '#',
                            'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
                                array('label' => 'Users', 'url' => array('/user/admin'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                array('label' => 'Menu', 'url' => array('/Syadm001/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                array('label' => 'Banner', 'url' => array('/Cmban010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                array('label' => 'Modal', 'url' => array('/Cmban020/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                array('label' => 'Data Dictionary', 'url' => array('/Tables/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                array('label' => 'Webboard', 'url' => '#', 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
                                        array('label' => 'Categories', 'url' => array('/wbcat010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'Topics', 'url' => array('/wbtpc010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'Messages', 'url' => array('/wbmsg010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'Attachments', 'url' => array('/wbtpc011/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                    )),
                                array('label' => 'Articles', 'url' => '#', 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
                                        array('label' => 'Categories', 'url' => array('/arcat010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'Articles', 'url' => array('/arart010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'Attachments', 'url' => array('/arart011/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                    )),
                                '---',
//                                array('label' => 'การคัดเลือกแพทย์ประจำบ้าน', 'url' => '#', 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
//                                        array('label' => 'จัดการข้อมูลการรับสมัคร', 'url' => array('/amsum010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                        array('label' => 'จัดการข้อมูลสถาบัน', 'url' => array('/uredu012/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
////                                                array('label' => 'ปีการศึกษา 2557', 'url' => array('#'), 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
////                                                        array('label' => 'สรุปข้อมูล', 'url' => array('/amsum010/sum', 'year' => '2557'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
////                                                        array('label' => 'รายการใบสมัคร', 'url' => array('/amcvs010/index', 'year' => '2557'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
////                                                )),
//                                        array('label' => 'ปีการศึกษา 2558', 'url' => array('#'), 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
//                                                array('label' => 'สรุปข้อมูล', 'url' => array('/amsum010/sum', 'year' => '2558'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                                array('label' => 'รายการใบสมัคร', 'url' => array('/amcvs010/index', 'year' => '2558'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                            )),
//                                    array('label' => 'ปีการศึกษา 2559', 'url' => array('#'), 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
//                                                array('label' => 'สรุปข้อมูล', 'url' => array('/amsum010/sum', 'year' => '2559'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                                array('label' => 'รายการใบสมัคร', 'url' => array('/amcvs010/index', 'year' => '2559'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                            )),
//                                    array('label' => 'ปีการศึกษา 2560', 'url' => array('#'), 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
//                                                array('label' => 'สรุปข้อมูล', 'url' => array('/amsum010/sum', 'year' => '2560'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                                array('label' => 'รายการใบสมัคร', 'url' => array('/amcvs010/index', 'year' => '2560'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
//                                            )),
//                                    )),
                                array('label' => 'การประชุมวิชาการ', 'url' => '#', 'visible' => Yii::app()->getModule('user')->isAdmin(), 'items' => array(
                                        array('label' => 'จัดการการประชุม', 'url' => array('/mtmet010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'จัดการหัวข้อ', 'url' => array('/mtprg010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'แบบสอบภาพรวมการประชุม', 'url' => array('/mtsuv020/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                        array('label' => 'แบบสอบถามรายหัวข้อ', 'url' => array('/mtsuv010/index'), 'visible' => Yii::app()->getModule('user')->isAdmin()),
                                    )),
                            ))
                    ),
                ),
            ),
        ),
    ),
));
?>



<div class="container" id="page">

    <?php if (isset($this->breadcrumbs)): ?>
        <?php
        $this->widget('bootstrap.widgets.TbBreadcrumbs', array(
            'links' => $this->breadcrumbs,
        ));
        ?><!-- breadcrumbs -->
    <?php endif ?>


    <?php if (Yii::app()->user->hasFlash('success')): ?>
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>Success! </strong>
            <?php echo Yii::app()->user->getFlash('success'); ?>
        </div>
    <?php endif; ?>
    <?php if (Yii::app()->user->hasFlash('error')): ?>
        <div class="alert alert-error">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>Sorry! </strong>
            <?php echo Yii::app()->user->getFlash('error'); ?>
        </div>
    <?php endif; ?>
    <?php if (Yii::app()->user->hasFlash('info')): ?>
        <div class="alert alert-info">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>Notice! </strong>
            <?php echo Yii::app()->user->getFlash('info'); ?>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="span12">
            <div id="content">

                <?php echo $content; ?>
            </div><!-- content -->
        </div>
    </div>

    <div class="clear"></div>


    <div id="footer">
        <hr/>
        <div class="row-fluid">


            <div class="span10">
                Copyright &copy; <?php echo date('Y'); ?> <strong>The Royal College of Ophthalmologists of Thailand</strong><br/>
                <small>10th Floor, Royal Golden Jubilee Building, 2 Soi Soomvijai, Petchaburi Road Bangkapi, Huaykwang, Bangkok 10310<br> Tel : (662) 718-0715-6 Fax : (662) 718-0717 
                    E-mail: <a href="mailto:admin@rcopt.org">admin@rcopt.org</a><br>
                    <a href="?r=Arart010/detail&id=1293">Terms and Conditions</a> <a href="?r=Arart010/detail&id=1293">TH</a> | <a href="?r=Arart010/detail&id=1294">EN</a>
                </small>

            </div>
            <div class="span2" align="right"><a class="top" href="#top">Back to top ↑</a></div>
        </div>
    </div><!-- footer -->

</div><!-- page -->
<?php $this->endContent(); ?>
