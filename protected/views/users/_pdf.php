<style type="text/css">
    h1{
        font-size:20px; 
    }

    img.thumbnail {
        width: 120px;
        /*height: 75px;*/
    }

</style>

<?php
$countline = 0;
$maxline = 42;
?>
<page style="font-family:freeserif;width:100%;">
    <page_header style="text-align: left">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;">
                <td style="width: 80%;font-size: 25px;color: #FBC2C4">
                    <img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT
                </td>
                <td style="width: 20%;text-align: right">
                    Page : [[page_cu]]/[[page_nb]]
                </td>
            </tr>
        </table>
    </page_header>

    <table style="width: 100%">
        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr style="width: 100%">
            <td style="width: 100%">
                <!--<hr style="border: 0.7px">-->
            </td>
        </tr>

        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                    <tr>
                        <td>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table  style="width: 100%" >
        <tr style="width: 100%">
            <td rowspan=2 style="text-align: center;width: 30%; text-align: top;" valign="top">
                <img class="thumbnail" src="images/member/<?php echo $pic[0]['pict'] ?>"  align ="left" alt=""/>
            </td>
            <td style="text-align: left;width: 50%;">
                <table style="width: 100%;">
                    <tr style="width: 100%;">
                        <td style="text-align: left;width: 25%;height: 20px">
                            <b>ชื่อ-นามสกุล&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 75%;height: 20px">
                            <?php
                            $countline++;
                            echo $data[0]['title']
                            ?>&nbsp;<?php echo $data[0]['firstname'] ?>&nbsp;<?php echo $data[0]['lastname'];
                            if($data2[0]['sbnm'] != null){echo ',&nbsp;'.$data2[0]['sbnm'];}?>
                           
                        </td>
                    </tr>
<?php
if ($data2[0]['dsca'] != null) {
    for ($i = 0; $i < count($data2); $i++) {
        $countline++;
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 25%;height: 20px">';
        if ($i == 0) {
            echo '<b>ข้อมูลเพิ่มเติม</b>';
        }
        echo '</td>';
        echo '<td style="text-align: left;width: 75%;height: 20px">';
        echo strip_tags($data2[$i]['dsca']);
        echo '</td>';
        echo '</tr>';
    }
}
?>
                    <?php
                    if ($data[0]['name'] != null) {
                        for ($i = 0; $i < count($data); $i++) {
                            $countline++;
                            echo '<tr style="width: 100%;">';
                            echo '<td style="text-align: left;width: 25%;height: 20px">';
                            if ($i == 0) {
                                echo '<b>สาขาที่สนใจ</b>';
                            }
                            echo '</td>';
                            echo '<td style="text-align: left;width: 75%;height: 20px">';
                            echo strip_tags($data[$i]['name']);
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                    <?php
                    if ($data2[0]['lana'] != null) {
                        for ($i = 0; $i < count($data2); $i++) {
                            $countline++;
                            echo '<tr style="width: 100%;">';
                            echo '<td style="text-align: left;width: 25%;height: 20px">';
                            if ($i == 0) {
                                echo '<b>ภาษา</b>';
                            }
                            echo '</td>';
                            echo '<td style="text-align: left;width: 50%;height: 20px">';
                            echo strip_tags($data2[$i]['lana']);
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </table>
            </td>
            <td rowspan=2 style="width: 20%; text-align: top;" valign="top">
                <img src="http://www.rcopt.org/index.php?r=barcode/qr&text=<?php
                            $url = 'http://www.rcopt.org/index.php?r=users/profile&id=' . $data[0]['user_id'];
                            echo urlencode($url);
                            ?>" width="80px" align ="left" alt=""/> 
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>
                    <?php $countline++; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>
<?php $countline++; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>
<?php $countline++; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

<?php
$countRecords = 0;
if ($checkEdu != Null) {
    echo '<table style="width: 100%;">';
    echo '<tr style="width: 100%;">';
    echo '<td style="text-align: left;width: 100%;font-size: 20px;">';
    $countline++;
    echo '<u>Education</u>';
    echo '</td>';
    echo '</tr>';
    echo '</table>';
    //++++++++++++++ Ophthalmologist Education Data ++++++++++++++ 
    echo '<table style="width: 100%">';
    echo '<tr style="width: 100%;">';
    echo '<td style="text-align: left;width: 30%;height: 20px">';
    $countline++;
    echo '<b>แพทยศาสตร์บัณฑิต</b>';
    echo '</td>';
    echo '<td style="text-align: left;width: 70%;height: 20px">';
    echo strip_tags($educ2[0]['name']) . '&nbsp;ปี&nbsp;' . strip_tags($educ2[0]['yrgd']) . '&nbsp;' . strip_tags($educ2[0]['honr']);
    echo '</td>';
    echo '</tr>';
    //Ophthalmologist Institutions
    echo '<tr style="width: 100%;">';
    echo '<td style="text-align: left;width: 30%;height: 20px">';
    $countline++;
    echo '<b>ผู้เชี่ยวชาญสาขาจักษุแพทย์</b>';
    echo '</td>';
    echo '<td style="text-align: left;width: 70%;height: 20px">';
    echo strip_tags($educ2[0]['name2']) . '&nbsp;ปี&nbsp;' . strip_tags($educ2[0]['yrop']);
    echo '</td>';
    echo '</tr>';
    echo '</table>';
    //++++++++++++++ End Ophthalmologist Education Data ++++++++++++++ 
    echo '<table>';
    echo '<tr>';
    echo '<td>';
    echo '<table style="width: 100%">';
    echo '<tr>';
    echo '<td>';
    $countline++;
    echo '</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td>';

    echo '</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td>';
    $countline++;
    echo '</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<td>';

    echo '</td>';
    echo '</tr>';
    echo '</table>';
    echo '</td>';
    echo '</tr>';
    echo '</table>';
    //++++++++++++++ Subspecialty Data ++++++++++++++
//    foreach ($educ3 as $educs) {
//        echo '<table style="width: 100%">';
//        echo '<tr style="width: 100%;">';
//        echo '<td style="text-align: left;width: 15%;">';
//        if ($countRecords == 0) {
//            echo '<b>สถาบันการศึกษา</b>';
//        }
//        echo '</td>';
//        echo '<td style="text-align: center;width: 5%;">';
//        echo '-';
//        echo '</td>';
//        echo '<td style="text-align: left;width: 30%;">';
//        echo $educs->uredu012_id == 11 ? strip_tags($educs->oaop) : strip_tags($educs->uredu012->name);
//        echo '</td>';
//        echo '<td style="text-align: left;width: 10%;">';
//        echo 'ปี';
//        echo '</td>';
//        echo '<td style="text-align: left;width: 30%;">';
//        echo strip_tags($educs->gdyr);
//        echo '</td>';
//        echo '</tr>';
//        echo '</table>';
//
//        echo '<table style="width: 100%">';
//        echo '<tr style="width: 100%;">';
//        echo '<td style="text-align: left;width: 15%;">';
//        $countline = $countline + 3;
//        echo '</td>';
//        echo '<td style="text-align: center;width: 15%;">';
//        echo 'หลักสูตรต่อยอด';
//        echo '</td>';
//        echo '<td style="text-align: left;width: 20%;">';
//        echo $educs->urprf011_id == 9 ? strip_tags($educs->osub) : strip_tags($educs->urprf011->name);
//        echo '</td>';
//        echo '<td style="text-align: left;width: 10%;">';
//        echo 'รายละเอียด';
//        echo '</td>';
//        echo '<td style="text-align: left;width: 25%;">';
//        echo strip_tags($educs->dsca);
//        echo '</td>';
//        echo '</tr>';
//        echo '</table>';
//
//        echo '<table>';
//        echo '<tr>';
//        echo '<td>';
//        echo '<table style="width: 100%">';
//        echo '<tr>';
//        echo '<td>';
//        echo '</td>';
//        echo '</tr>';
//        echo '</table>';
//        echo '</td>';
//        echo '</tr>';
//        echo '</table>';
//        $countRecords++;
//    }

    //++++++++++++++ General Education Data ++++++++++++++ 
    foreach ($educ as $educs) {
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 15%;">';
        if ($countRecords == 0) {
            echo '<b>สถาบันการศึกษา</b>';
        }
        echo '</td>';
        echo '<td style="text-align: center;width: 5%;">';
        echo '-';
        echo '</td>';
        echo '<td style="text-align: left;width: 30%;">';
        echo strip_tags($educs->insi);
        echo '</td>';
        echo '<td style="text-align: left;width: 10%;">';
        echo 'ปี';
        echo '</td>';
        echo '<td style="text-align: left;width: 30%;">';
        echo strip_tags($educs->gdyr);
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 15%;">';
        $countline = $countline + 3;
        echo '</td>';
        echo '<td style="text-align: center;width: 15%;">';
        echo 'คุณวุฒิ';
        echo '</td>';
        $type = Uredu020::model()->findByPk($educs->uredu020_id);
        echo '<td style="text-align: left;width: 20%;">';
        echo strip_tags($type->name);
        echo '</td>';
        echo '<td style="text-align: left;width: 10%;">';
        echo 'หลักสูตร';
        echo '</td>';
        echo '<td style="text-align: left;width: 25%;">';
        echo strip_tags($educs->subs);
        echo '</td>';
        echo '<td style="text-align: left;width: 15%;">';
        echo strip_tags($educs->honr);
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        $countRecords++;
    }
    if ($educ == null) {
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 15%;">';
        $countline = $countline + 3;
        echo '<b>สถาบันการศึกษา</b>';
        echo '</td>';
        echo '<td style="text-align: center;width: 5%;">';
        echo '-';
        echo '</td>';
        echo '<td style="text-align: left;width: 30%;">';
        echo '</td>';
        echo '<td style="text-align: left;width: 10%;">';
        echo 'ปี';
        echo '</td>';
        echo '<td style="text-align: left;width: 30%;">';
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 15%;">';
        echo '</td>';
        echo '<td style="text-align: center;width: 15%;">';
        echo 'คุณวุฒิ';
        echo '</td>';
        echo '<td style="text-align: left;width: 20%;">';
        echo '</td>';
        echo '<td style="text-align: left;width: 10%;">';
        echo 'หลักสูตร';
        echo '</td>';
        echo '<td style="text-align: left;width: 25%;">';
        echo '</td>';
        echo '<td style="text-align: left;width: 15%;">';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
    }
    //++++++++++++++ End General Education Data ++++++++++++++ 
}
?>

    <?php
    if ($checkProf != NULL) {
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        if ($countline > $maxline - 3) {
            $this->newPage();
            $countline = 0;
        }
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 100%;font-size: 20px;">';
        $countline++;
        echo '<u>Profession</u>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //****************** Professional Membership *********************
        foreach ($prof1 as $prof1s) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%;">';
            echo '<td style="text-align: left;width: 25%;">';
            $countline++;
            if ($countRecords == 0) {
                echo '<b>Professional Membership</b>';
            }
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 30%;">';
            echo strip_tags($prof1s->name);
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
            echo strip_tags($prof1s->dsca);
            echo '</td>';
            echo '</tr>';
            echo '</table>';
            $countRecords++;
        }
        if ($prof1 == null) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%;">';
            echo '<td style="text-align: left;width: 25%;">';
            $countline++;
            echo '<b>Professional Membership</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 30%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
//            echo $prof1s->dsca;
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }

        //****************** Awards and Honors *********************
        $countRecords = 0;
        foreach ($prof as $profs) {
            if ($countline > $maxline - 3) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%;">';
            echo '<td style="text-align: left;width: 25%;">';
            $countline++;
            if ($countRecords == 0) {
                echo '<b>Awards and Honors</b>';
            }
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 30%;">';
            echo strip_tags($profs->name);
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
            echo strip_tags($profs->dsca);
            echo '</td>';
            echo '</tr>';
            echo '</table>';
            $countRecords++;
        }
        if ($prof == null) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%;">';
            echo '<td style="text-align: left;width: 25%;">';
            $countline++;
            echo '<b>Awards and Honors</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 30%;">';
            echo '-';
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //******************** Work Place ****************************
        $countRecords = 0;
        foreach ($prof2 as $prof2s) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 15%;">';
            $countline++;
            if ($countRecords == 0) {
                echo '<b>Work Place</b>';
            }
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Work Place
            echo '<td style="text-align: left;width: 20%;">';
            echo strip_tags($prof2s->name);
            echo '</td>';
            //Address
            echo '<td style="text-align: left;width: 35%;">';
            echo strip_tags($prof2s->addr);
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo 'Tel.';
            echo '</td>';
            //Telephone
            echo '<td style="text-align: left;width: 15%;">';
            echo strip_tags($prof2s->teln);
            echo '</td>';
            echo '</tr>';

            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 15%;">';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '</td>';
            //Description
            echo '<td style="text-align: left;width: 20%;">';
            echo strip_tags($prof2s->dsca);
            echo '</td>';
            echo '<td style="text-align: left;width: 35%;">';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '</td>';
            echo '<td style="text-align: left;width: 15%;">';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
            $countRecords++;
        }
        if ($prof2 == Null) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 15%;">';
            $countline++;
            echo '<b>Work Place</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Work Place
            echo '<td style="text-align: left;width: 20%;">';
            echo '</td>';
            //Address
            echo '<td style="text-align: left;width: 35%;">';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo 'Tel.';
            echo '</td>';
            //Telephone
            echo '<td style="text-align: left;width: 15%;">';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
    }
    ?>

    <?php
    if ($checkPubl != Null) {
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        if ($countline > $maxline - 3) {
            $this->newPage();
            $countline = 0;
        }
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 100%;font-size: 20px;">';
        $countline++;
        echo '<u>Academic</u>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //******************* Publications ********************
        foreach ($publ as $publs) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Year Publisher
            echo '<td style="text-align: left;width: 15%;">';
            $countline++;
            echo '<b>' . strip_tags($publs->year) . '</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Title
            echo '<td style="text-align: left;width: 80%;">';
            echo strip_tags($publs->title);
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
        //*************** Research ******************
        $countRecords = 0;
        foreach ($publ1 as $publ1s) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 15%;">';
            $countline++;
            if ($countRecords == 0) {
                echo '<b>Research</b>';
            }
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Title
            echo '<td style="text-align: left;width: 80%;">';
            $countline++;
            echo strip_tags($publ1s->title);
            echo '</td>';
            echo '</tr>';
            echo '</table>';
            $countRecords++;
        }
        if ($publ1 == null) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 15%;">';
            $countline++;
            echo '<b>Research</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Title
            echo '<td style="text-align: left;width: 80%;">';
            echo '-';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
    }
    ?>

    <?php
    if ($checkCont != Null) {
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        if ($countline > $maxline - 3) {
            $this->newPage();
            $countline = 0;
        }
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 100%;font-size: 20px;">';
        $countline++;
        echo '<u>Contact Data</u>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        foreach ($cont as $conts) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Contact Type
            echo '<td style="text-align: left;width: 10%;">';

            $contact = Urcon011::model()->findByPk($conts->urcon011_id);
            echo '<b>' . strip_tags($contact->name) . '</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Telephon
            echo '<td style="text-align: left;width: 10%;">';
            echo 'Tel.';
            echo '</td>';
            echo '<td style="text-align: left;width: 20%;">';
            echo strip_tags($conts->teln);
            echo '</td>';
            //Moblie
            echo '<td style="text-align: left;width: 15%;">';
            echo 'Moblie';
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
            echo strip_tags($conts->mobl);
            echo '</td>';
            echo '</tr>';

            echo '<tr style="width: 100%">';
            echo '<td style="text-align: left;width: 10%;">';
            $countline = $countline + 2;
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '</td>';
            //Email
            echo '<td style="text-align: left;width: 10%;">';
            echo 'Email';
            echo '</td>';
            echo '<td style="text-align: left;width: 20%;">';
            echo $conts->emal;
            echo '</td>';
            //Description
            echo '<td style="text-align: left;width: 15%;">';
            echo '</td>';
            echo '<td style="text-align: left;width: 40%;">';
            echo strip_tags($conts->dsca);
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
        if ($cont == NULL) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Social Type
            echo '<td style="text-align: left;width: 100%;">';
            $countline++;
            echo '-';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
    }
    ?>
    <?php
    if ($checkSoci != Null) {
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';

        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<td>';
        $countline++;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        if ($countline > $maxline - 3) {
            $this->newPage();
            $countline = 0;
        }
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: left;width: 100%;font-size: 20px;">';
        $countline = $countline + 2;
        echo '<u>Social</u>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';

        foreach ($soci as $socis) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Social Type
            echo '<td style="text-align: left;width: 10%;">';
            $socialType = Ursoc011::model()->findByPk($socis->ursoc011_id)->name;
            echo '<b>' . $socialType . '</b>';
            echo '</td>';
            echo '<td style="text-align: center;width: 5%;">';
            echo '-';
            echo '</td>';
            //Name
            echo '<td style="text-align: left;width: 35%;">';
            echo strip_tags($socis->name);
            echo '</td>';
            //Comment
            echo '<td style="text-align: left;width: 50%;">';
            echo strip_tags($socis->dsca);
            $countline++;
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        if ($soci == NULL) {
            if ($countline > $maxline) {
                $this->newPage();
                $countline = 0;
            }
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Social Type
            echo '<td style="text-align: left;width: 100%;">';
            $countline++;
            echo '-';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
    }
    ?>
    <page_footer style="text-align: left">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;">
                <td style="width: 80%;font-size: 12px;color:#4d4d4d">
                    Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b>
                </td>
                <td style="width: 20%;text-align: right">
                    Date :&nbsp;<?php echo $dateTime; ?>
                </td>
            </tr>
        </table>
    </page_footer>
</page>
