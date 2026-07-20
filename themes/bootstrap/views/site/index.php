<?php
/*
 *  Developed by TOT ISP Management Sector
 *  Rattanan Nantiyakul.
 */
?>

<?php
//Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
    'Welcome to RCOPT',
);
?>

<?php
$banner = Cmban010::model()->findallbyattributes(
                                        array(
                                    'enbl' => 'Yes',
                                        ), array(
                                    'order' => 'id desc',
                                    'limit' => 10,
                                        )
                                );
$items = array();
if (count($banner) > 0) {
    foreach ($banner as $b) {
        $items[] = array(
            'image' => 'images/banner/' . $b['pimg'],
            'label' =>  '<div style="text-align: center"><a href="'.$b['href'].'" style="color: white; font-size: 24px" target="_blank">' .$b['name'] . '</a></div>',
            'caption' => '<div class="muted" style="text-align: center">' . $b['dsca'] . '</div>',
			'url' => $b['href'],
            'imageOptions' => array(
                'width' => '100%',
				'id' => 'cimg'. $b['id'],
				'onclick'=>"imageClick('".$b['href']."')",
            )
        );
    }
} else {

    $items = array(
        array('image' => 'images/rcoptban2.png', 'label' => 'ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย', 'caption' => '<div class="muted">ดำเนิน การตามที่ได้รับมอบหมายจากแพทยสภา ในการฝึกอบรมและสอบเพื่อเป็นผู้มีความรู้ความชำนาญในการประกอบวิชาชีพ เวชกรรม สาขาจักษุวิทยา</div>', 'imageOptions' => array('width' => '100%')),
        array('image' => 'images/rcoptban1.png', 'label' => 'ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย', 'caption' => '<div class="muted">กำหนดและควบคุมมาตรฐานทางวิชาการในการประกอบวิชาชีพเวชกรรมของจักษุแพทย์ ในประเทศไทยรวมทั้งสอดส่องดูแลและส่งเสริมความประพฤติและจริยธรรมในการ ประกอบวิชาชีพเวชกรรมของสมาชิก</div>', 'imageOptions' => array('width' => '100%')),
    );
}


$this->widget('bootstrap.widgets.TbCarousel', array(
    'items' => $items,
    'displayPrevAndNext' => true,
    'htmlOptions' => array(
        'text-align' => 'center',
    ),
));
?>
<script>
		function imageClick(href) {
			window.location.href = href;
		}
</script>
<div class="row-fluid">
    <div class="span8">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>
                        <div class="span9">
                            <i class="icon icon-bell"></i>  ข่าวสารและกิจกรรม
                        </div>
                        <div class="span3" align="right">
                            <a href="?r=arart010/list&id=1" class="btn btn-success btn-mini"><i class="icon-white icon-plus-sign"></i> อ่านทั้งหมด</a>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $art = Arart010::model()->findallbyattributes(
                        array(
                    'fetd' => 'Yes'
                        ), array(
                    'order' => 'awtp asc, lmdt desc',
                    'limit' => 10,
                        )
                );
                foreach ($art as $a) {
                    ?>

                    <tr>
                        <td>
                            <div class="row-fluid">
                                <div class="span12"><a href="?r=arart010/detail&id=<?php echo $a['id'] ?>"><?php echo $a['name'] ?></a></div>
                            </div>
                            <div class="row-fluid">
                                <div class="span3">
                                    <img src="images/uploads/<?php echo $a['pimg'] <> "" ? $a['pimg'] : "rcoptapplogo.jpg"; ?>" ><br>
                                </div>
                                <div class="span9">
                                    <?php echo $a['intro'] ?>
                                </div>

                            </div>
                            <div class="row-fluid">
                                <div class="span12" align="right">
                                    <a href="?r=arart010/detail&id=<?php echo $a['id'] ?>" class="btn btn-info btn-mini"><i class="icon-white icon-plus-sign"></i> อ่านต่อ</a>
                                </div>
                            </div>
                        </td>
                    </tr>


                <?php } ?>



            </tbody>
        </table>
        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span6">
                                    <i class="icon icon-book"></i> วิชาการน่ารู้
                                </div>
                                <div class="span6" align="right">
                                    <a href="?r=arart010/list&id=23" class="btn btn-success btn-mini"><i class="icon-white icon-plus-sign"></i> อ่านทั้งหมด</a>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <?php
                                $art = Arart010::model()->findallbyattributes(
                                        array(
                                    'fetd' => 'Yes',
                                    'arcat010_id' => 23,
                                        ), array(
                                    'order' => 'awtp asc, lmdt desc',
                                    'limit' => 10,
                                        )
                                );

                                foreach ($art as $t) {

                                    $user = Profile::model()->findbyattributes(array('user_id' => $t['crby_tbl_users']));

                                    $date1 = date_create($t['lmdt']);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);
                                    if ($diff->format("%a") <= 7) {
                                        $new = ' <img src="images/new3.gif">';
                                    } else {
                                        $new = '';
                                    }
                                    echo "<ul>";
                                    echo "<li>";
                                    echo '<a href="?r=arart010/detail&id=' . $t['id'] . '">' . $t['name'] . '</a> <small class="mute">by <a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a></small>' . $new;
                                    echo "</li>";
                                    echo "</ul>";
                                }
                                ?>

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span6">
                                    <i class="icon icon-question-sign"></i> ปรึกษาจักษุแพทย์
                                </div>
                                <div class="span6" align="right">
                                    <a href="?r=wbtpc010/list&id=1" class="btn btn-success btn-mini"><i class="icon-white icon-plus-sign"></i> อ่านทั้งหมด</a>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <?php
                                $tpc = Yii::app()->db->createCommand()
                                        ->select('*')
                                        ->from('wbtpc010 t')
                                        ->where('wbcat010_id=1 and year(crdt)>=2015')
                                        ->limit(10)
                                        ->order('lmdt desc')
                                        ->queryAll();

                                foreach ($tpc as $t) {

                                    $user = Profile::model()->findbyattributes(array('user_id' => $t['crby_tbl_users']));

                                    $date1 = date_create($t['lmdt']);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);
                                    if ($diff->format("%a") <= 7) {
                                        $new = '<img src="images/new3.gif">';
                                    } else {
                                        $new = '';
                                    }
                                    echo "<ul>";
                                    echo "<li>";
                                    echo '<a href="?r=wbtpc010/detail&id=' . $t['id'] . '">' . $t['name'] . '</a> <small class="mute">by <a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a> ' . $t['nmmg'] . ' Replies ' . $t['hits'] . ' Views</small>' . $new;
                                    echo "</li>";
                                    echo "</ul>";
                                }
                                ?>

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="span4">
        <div class="row-fluid">
            <div class="span12">
                <p>
					<a href="https://apacrs2026.org/" target="_blank">
                        <img src="images/banner/apacrs2026.jpg">
					</a>

                </p>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <p>
<iframe width="98%" src="https://www.youtube.com/embed/CWYCnIq6-ss?si=NSDoX6SxJCJDEVc8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </p>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <a href="https://www.aao.org/annual-meeting" target="_blank">
                    <img src="images/banner2019/image734000.png" width="100%">
                </a>
            </div>
        </div>





        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover  table-striped">
                    <thead>
                        <tr>
                            <th>
                                <i class="icon icon-eye-open"></i> ค้นหาจักษุแพทย์
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <form class="form-search" id="searchForm" action="" method="get">
                                    <div class="input-prepend"><span class="add-on"><i class="icon-search"></i></span>
                                        <input type="hidden" name="r" value="users/find" />
                                        <input class="input-medium" placeholder="ชื่อ, นามสกุล" name="Search[textField]" id="Search_textField" type="text">
                                    </div>
                                    <button class="btn" type="submit" name="yt3">ค้นหา</button>
                                </form>
                                <a href="index.php?r=users/find">ค้นหาขั้นสูง</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>



        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-shopping-cart"></i> วีดิทัศน์การประชุมในรูปแบบ flash drive 32 GB
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <a href="https://goo.gl/forms/CdO8hpwIdujidvFw2" target="_blank"><img src="images/banners/vdoflashdrive1.png"></a>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>

        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-film"></i> Hybrid Mydriasis
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <iframe width="100%" height="315" src="https://www.youtube.com/embed/l8q6wUUPt60" frameborder="0" allowfullscreen></iframe>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>

        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-film"></i> IA Capsulotomy
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <iframe width="100%" height="315" src="https://www.youtube.com/embed/buxQgUsjNIY" frameborder="0" allowfullscreen></iframe>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>

        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-film"></i> การศึกษาต่อเนื่อง (CME) คืออะไร
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <iframe width="100%" height="315" src="https://www.youtube.com/embed/GD8B2_fVE9U" frameborder="0" allowfullscreen></iframe>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>


        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-film"></i> วิธีหยอดตาที่ถูกต้อง
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <iframe width="100%" height="315" src="//www.youtube.com/embed/iDkAa98YqI0" frameborder="0" allowfullscreen></iframe>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>

        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>
                                <div class="span12">
                                    <i class="icon icon-film"></i> การนวดตาอาจก่อให้เกิดอันตรายต่อดวงตา
                                </div>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <iframe width="100%" height="315" src="//www.youtube.com/embed/tYRr0CV_z_Y" frameborder="0" allowfullscreen></iframe>
                            </td>
                        </tr>
                    </tbody>
                </table>


            </div>
        </div>




        <div class="row-fluid">
            <div class="span12">
                <a href="http://www.icoph.org/" target="_blank">
                    <img src="images/banners/ico_logo.png" width="100%">
                </a>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <table class="table table-bordered table-hover  table-striped">
                    <thead>
                        <tr>
                            <th>
                                <i class="icon icon-plus-sign"></i> Subscribe to our newsletters
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <form class="form-search" id="searchForm" action="http://www.rcopt.org/lists/?p=subscribe&id=1" method="get">
                                    <div class="input-prepend"><span class="add-on"><i class="icon-envelope"></i></span>
                                        <input  type="hidden" name="p" id="p" type="text" value="subscribe">
                                        <input  type="hidden" name="id" id="id" type="text" value="1">
                                        <input class="input-medium" placeholder="email" name="email" id="email_textField" type="text">
                                    </div>
                                    <button class="btn" type="submit" name="btsubscribe">สมัคร</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
		<div class="row-fluid">
            <div class="span12">
				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th>
								<i class="icon icon-gift"></i> ผู้สนับสนุน

							</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>
								<div class="row-fluid">
									<div class="span12">
									<center>
									
										<a href="#" target="_blank"><img src="/images/banners/logo-sangthai.jpg" width="80%"></a>
										
										</center>
									</div>
								</div>
								<div class="row-fluid">
									<div class="span4"><a href="#" target="_blank"><img src="/images/banners/logo-avc.png"></a></div>
									<div class="span8">
										<center>
									
										<a href="http://www.topcon.co.th" target="_blank"><img src="/images/banner2019/topcon.png" ></a>
										
										</center>
									</div>
								</div>

							</td>
						</tr>
					</tbody>
				</table>
			</div>
        </div>
    </div>
</div>

<?php
$ban = Cmban020::model()->findBySql("select * from cmban020 where stat='Yes' and stdt <=now() and endt >=now()");

if ($ban) {
    ?>
    <script type="text/javascript">
        $(window).on('load', function () {
            $('#myModal').modal('show');
        });
    </script>

    <div id="myModal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="text-align: center; width:<?=$ban->widt?>px; height: <?=$ban->heig?>px">

        <div class="modal-body"  style="text-align: center" >
            <p><img src="images/uploads/<?=$ban->pimg?>" alt="<?=$ban->name?>" style="width: <?= (int)($ban->widt*0.9)?>px"><br><br>

            </p>
            <p>
                <button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">เข้าสู่เว็ปไซด์</button>
            </p>
        </div>

    </div>
    <?php
}
?>