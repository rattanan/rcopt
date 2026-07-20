<style type="text/css">
    h1{
        font-size:20px; 
    }

    img.thumbnail {
        width: 200px;
        /*height: 75px;*/
    }

</style>
<page style="font-family:freeserif;width:100%;">
    <page_header style="text-align: left">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;"><td style="width: 100%;font-size: 25px;color: #FBC2C4"><img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT</td></tr>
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
            <th rowspan=2 style="text-align: center;width: 50%;">
                <img class="thumbnail" src="images/member/<?php echo $data[0]['pict'] ?>"  align ="left" alt=""/>
            </th>
            <td style="text-align: center;width: 50%;">
                <table style="width: 100%;">
                    <tr style="width: 100%;">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Username&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['username'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Email&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['email'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Create At&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['create_at'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Last Visit At&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['lastvisit_at'] ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="text-align: center;width: 50%;">
                <table style="width: 100%;">
                    <tr style="width: 100%;">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Title&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['title'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>First Name&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['firstname'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Last Name&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php echo $data[0]['lastname'] ?>
                        </td>
                    </tr>
                    <tr style="width: 100%">
                        <td style="text-align: right;width: 40%;border: 1px;height: 20px">
                            <b>Sex&nbsp;</b>
                        </td>
                        <td style="text-align: left;width: 60%;border: 1px;height: 20px">
                            &nbsp;<?php
                            if ($data[0]['sex'] == 1) {
                                echo Male;
                            } elseif ($data[0]['sex'] == 2) {
                                echo Female;
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td>
                <table style="width: 100%">
                    <tr>
                        <td>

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

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <?php
    $count = 0;
    if ($checkEdu != Null) {
        $count = $count + 1;
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: center;width: 100%;font-size: 20px;">';
        echo '<b>Education Data</b>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //Line
        echo '<table>';
        echo '<hr style="border: 0.7px">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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

        //Detail Line Header
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Institution
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Institution</b>';
        echo '</td>';
        //Subspeciality
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Subspeciality</b>';
        echo '</td>';
        //Year of Graduation
        echo '<td style="text-align: right;width: 18%;">';
        echo '<b>Year of Graduation</b>';
        echo '</td>';
        //Space
        echo '<td style="text-align: right;width: 2%;">';
        echo '</td>';
        //Honorship
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Honorship</b>';
        echo '</td>';
        //Graduation Type
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Graduation Type</b>';
        echo '</td>';
        echo '</tr>';
        //Line
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<hr style="border: 0.7px">';
        echo '</tr>';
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
    }
    foreach ($educ as $educs) {

        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Institution
        echo '<td style="text-align: left;width: 20%;">';
        echo $educs->insi;
        echo '</td>';
        //Subspeciality
        echo '<td style="text-align: left;width: 20%;">';
        echo $educs->subs;
        echo '</td>';
        //Year of Graduation
        echo '<td style="text-align: right;width: 18%;">';
        echo $educs->gdyr;
        echo '</td>';
        //Space
        echo '<td style="text-align: right;width: 2%;">';
        echo '</td>';
        //Honorship
        echo '<td style="text-align: left;width: 20%;">';
        echo $educs->honr;
        echo '</td>';
        //Graduation Type
        $type = Uredu020::model()->findByPk($educs->uredu020_id);
        echo '<td style="text-align: left;width: 20%;">';
        echo $type->name;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
    }
    if ($educ == Null) {
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Institution
        echo '<td style="text-align: left;width: 20%;">';
        echo 'No results found';
        echo '</td>';
        //Subspeciality
        echo '<td style="text-align: left;width: 20%;">';
        echo '</td>';
        //Year of Graduation
        echo '<td style="text-align: right;width: 18%;">';
        echo '</td>';
        //Space
        echo '<td style="text-align: right;width: 2%;">';
        echo '</td>';
        //Honorship
        echo '<td style="text-align: left;width: 20%;">';
        echo '</td>';
        //Graduation Type
        echo '<td style="text-align: left;width: 20%;">';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
    }
    //Line
    echo '<table>';
    echo '<hr noshade size="1" width="100%">';
    echo '<tr>';
    echo '<td>';
    echo '<table style="width: 100%">';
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
    ?>

    <?php
    $countRecords = 1;
    if ($checkProf != NULL) {
        $count = $count + 1;
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: center;width: 100%;">';
        echo '<h1>Profession Data</h1>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        //******** First Box **********
        echo '<td style="text-align: center;width: 50%;">';
        echo '<table style="width: 100%;border: 1px;">';
        //------- Header -------
        echo '<tr style="width: 100%;">';
        //Practice of Interest
        echo '<td style="text-align: left;width: 50%;border: 1px;height: 20px">';
        echo '<b>&nbsp;Practice of Interest</b>';
        echo '</td>'; //(End)Practice of Interest
        //Description
        echo '<td style="text-align: left;width: 50%;border: 1px;height: 20px">';
        echo '<b>&nbsp;Description</b>';
        echo '</td>'; //(End)Description
        echo '</tr>'; //(End)Header
        foreach ($prof as $profs) {
            //------- Detail 1 -------
            echo '<tr style="width: 100%;">';
            //Practice of Interest
            $practice = Urprf011::model()->findByPk($profs->urprf011_id);
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo $practice->name;
            echo '</td>'; //(End)Practice of Interest
            //Description
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo $profs->dsca;
            echo '</td>'; //(End)Description
            echo '</tr>'; //(End)Detail 1
        }
        if ($prof == NULL) {
            //------- Detail 1 -------
            echo '<tr style="width: 100%;">';
            //Practice of Interest
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo 'No result found';
            echo '</td>'; //(End)Practice of Interest
            //Description
            echo '<td style="text-align: left;width: 50%;height: 20px">';
//            echo $profs->dsca;
            echo '</td>'; //(End)Description
            echo '</tr>'; //(End)Detail 1
        }
        echo '</table>';
        echo '</td>'; //(End) First Box 
        //******** Second Box **********
        echo '<td style="text-align: center;width: 50%;">';
        echo '<table style="width: 100%;border: 1px;">';
        //------- Header -------
        echo '<tr style="width: 100%;">';
        //Professional Membership
        echo '<td style="text-align: left;width: 50%;border: 1px;height: 20px">';
        echo '<b>&nbsp;Professional Membership</b>';
        echo '</td>'; //(End)Professional Membership
        //Description
        echo '<td style="text-align: left;width: 50%;border: 1px;height: 20px">';
        echo '<b>&nbsp;Description</b>';
        echo '</td>'; //(End)Description
        echo '</tr>'; //(End)Header
        foreach ($prof1 as $prof1s) {
            //------- Detail 2 -------
            echo '<tr style="width: 100%;">';
            //Professional Membership
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo $prof1s->name;
            echo '</td>'; //(End)Professional Membership
            //Description
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo $prof1s->dsca;
            echo '</td>'; //(End)Description
            echo '</tr>'; //(End)Detail 2
        }
        if ($prof1 == NULL) {
            //------- Detail 2 -------
            echo '<tr style="width: 100%;">';
            //Professional Membership
            echo '<td style="text-align: left;width: 50%;height: 20px">';
            echo 'No result found';
            echo '</td>'; //(End)Professional Membership
            //Description
            echo '<td style="text-align: left;width: 50%;height: 20px">';
//            echo $prof1s->dsca;
            echo '</td>'; //(End)Description
            echo '</tr>'; //(End)Detail 2
        }
        echo '</table>';
        echo '</td>'; //(End) Second Box 
        echo '</tr>';
        echo '</table>';

        //Line
        echo '<table>';
        echo '<hr style="border: 0.7px">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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

        //Detail Line Header
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Work Place
        echo '<td style="text-align: left;width: 25%;">';
        echo '<b>Work Place</b>';
        echo '</td>';
        //Address
        echo '<td style="text-align: left;width: 25%;">';
        echo '<b>Address</b>';
        echo '</td>';
        //Telephone
        echo '<td style="text-align: right;width: 25%;">';
        echo '<b>Telephone</b>';
        echo '</td>';
        //Space
        echo '<td style="text-align: right;width: 2%;">';
        echo '</td>';
        //Description
        echo '<td style="text-align: left;width: 23%;">';
        echo '<b>Description</b>';
        echo '</td>';
        echo '</tr>';

        //Line
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<hr style="border: 0.7px">';
        echo '</tr>';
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
        foreach ($prof2 as $prof2s) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Work Place
            echo '<td style="text-align: left;width: 25%;">';
            echo $prof2s->name;
            echo '</td>';
            //Address
            echo '<td style="text-align: left;width: 25%;">';
            echo $prof2s->addr;
            echo '</td>';
            //Telephone
            echo '<td style="text-align: right;width: 25%;">';
            echo $prof2s->teln;
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Description
            echo '<td style="text-align: left;width: 23%;">';
            echo $prof2s->dsca;
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
        if ($prof2 == Null) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Work Place
            echo '<td style="text-align: left;width: 25%;">';
            echo 'No result found';
            echo '</td>';
            //Address
            echo '<td style="text-align: left;width: 25%;">';
            echo '</td>';
            //Telephone
            echo '<td style="text-align: right;width: 25%;">';
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Description
            echo '<td style="text-align: left;width: 23%;">';
            echo '</td>';
            echo '</tr>';
            echo '</table>';
        }
        //Line
        echo '<table>';
        echo '<hr noshade size="1" width="100%">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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
    }
    ?>

    <?php
    if ($checkEdu != null && $checkProf != NULL) {
        $isNewPage = 'Yes';
    } else {
        $isNewPage = 'No';
    }
    if ($checkPubl != Null) {
        $count = $count + 1;
        if ($isNewPage == 'Yes' || $count > 2) {
            $isNewPage = 'No';
            echo '<page_footer style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 12px;color:#4d4d4d">Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b></td></tr>';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 9px;color:#4d4d4d">10th Floor, Royal Golden Jubilee Building, 2 Soi Soomvijai, Petchaburi Road Bangkapi, Huaykwang, Bangkok 10310 Tel : (662) 718-0715-6 Fax : (662) 718-0717</td></tr>';
            echo '</table>';
            echo '</page_footer>';
            echo '</Page>';
            echo '<page style="font-family:freeserif;width:100%;">';
            echo '<page_header style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 25px;color: #FBC2C4"><img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT</td></tr>';
            echo '</table>';
            echo '</page_header>';
            echo '<table>';
            echo '<tr>';
            echo '<td>';
            echo '<table style="width: 100%">';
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
        }
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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


        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: center;width: 100%;font-size: 20px;">';
        echo '<b>Publication Data</b>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //Line
        echo '<table>';
        echo '<hr style="border: 0.7px">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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

        //Detail Line Header
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Title
        echo '<td style="text-align: left;width: 30%;">';
        echo '<b>Title</b>';
        echo '</td>';
        //Year Publisher
        echo '<td style="text-align: right;width: 35%;">';
        echo '<b>Year Publisher</b>';
        echo '</td>';
        //Space
        echo '<td style="text-align: right;width: 2%;">';
        echo '</td>';
        //Publisher
        echo '<td style="text-align: left;width: 33%;">';
        echo '<b>Publisher</b>';
        echo '</td>';

        echo '</tr>';
        //Line
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<hr style="border: 0.7px">';
        echo '</tr>';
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

        foreach ($publ as $publs) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Title
            echo '<td style="text-align: left;width: 30%;">';
            echo $publs->title;
            echo '</td>';
            //Year Publisher
            echo '<td style="text-align: right;width: 35%;">';
            echo $publs->year;
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Publisher
            echo '<td style="text-align: left;width: 33%;">';
            echo $publs->pubc;
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        if ($publ == NULL) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Title
            echo '<td style="text-align: left;width: 30%;">';
            echo 'No result found';
            echo '</td>';
            //Year Publisher
            echo '<td style="text-align: right;width: 35%;">';
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Publisher
            echo '<td style="text-align: right;width: 33%;">';
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        //Line
        echo '<table>';
        echo '<hr noshade size="1" width="100%">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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
    }
    ?>

    <?php
    if ($checkCont != Null) {
        $count = $count + 1;
        if ($isNewPage == 'Yes' || $count > 2) {
            $isNewPage = 'No';
            echo '<page_footer style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 12px;color:#4d4d4d">Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b></td></tr>';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 9px;color:#4d4d4d">10th Floor, Royal Golden Jubilee Building, 2 Soi Soomvijai, Petchaburi Road Bangkapi, Huaykwang, Bangkok 10310 Tel : (662) 718-0715-6 Fax : (662) 718-0717</td></tr>';
            echo '</table>';
            echo '</page_footer>';
            echo '</Page>';
            echo '<page style="font-family:freeserif;width:100%;">';
            echo '<page_header style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 25px;color: #FBC2C4"><img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT</td></tr>';
            echo '</table>';
            echo '</page_header>';
            echo '<table>';
            echo '<tr>';
            echo '<td>';
            echo '<table style="width: 100%">';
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
        }
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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


        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: center;width: 100%;font-size: 20px;">';
        echo '<b>Contact Data</b>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //Line
        echo '<table>';
        echo '<hr style="border: 0.7px">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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

        //Detail Line Header
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Contact Type
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Contact Type</b>';
        echo '</td>';
        //Telephon
        echo '<td style="text-align: right;width: 20%;">';
        echo '<b>Telephon</b>';
        echo '</td>';
        //Moblie
        echo '<td style="text-align: right;width: 20%;">';
        echo '<b>Mobile</b>';
        echo '</td>';
        //Space
        echo '<td style="text-align: left;width: 2%;">';
        echo '</td>';
        //Email
        echo '<td style="text-align: left;width: 18%;">';
        echo '<b>Email</b>';
        echo '</td>';
        //Description
        echo '<td style="text-align: left;width: 20%;">';
        echo '<b>Description</b>';
        echo '</td>';

        echo '</tr>';
        //Line
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<hr style="border: 0.7px">';
        echo '</tr>';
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

        foreach ($cont as $conts) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Contact Type
            echo '<td style="text-align: left;width: 20%;">';
            $contact = Urcon011::model()->findByPk($conts->urcon011_id);
            echo $contact->name;
            echo '</td>';
            //Telephon
            echo '<td style="text-align: right;width: 20%;">';
            echo $conts->teln;
            echo '</td>';
            //Moblie
            echo '<td style="text-align: right;width: 20%;">';
            echo $conts->mobl;
            echo '</td>';
            //Space
            echo '<td style="text-align: left;width: 2%;">';
            echo '</td>';
            //Email
            echo '<td style="text-align: left;width: 18%;">';
            echo $conts->emal;
            echo '</td>';
            //Description
            echo '<td style="text-align: left;width: 20%;">';
            echo $conts->dsca;
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        if ($cont == NULL) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Title
            echo '<td style="text-align: left;width: 30%;">';
            echo 'No result found';
            echo '</td>';
            //Year Publisher
            echo '<td style="text-align: right;width: 35%;">';
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Publisher
            echo '<td style="text-align: right;width: 33%;">';
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        //Line
        echo '<table>';
        echo '<hr noshade size="1" width="100%">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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
    }
    ?>
    <?php
    if ($checkSoci != Null) {
        if ($isNewPage == 'Yes') {
            $isNewPage = 'No';
            echo '<page_footer style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 12px;color:#4d4d4d">Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b></td></tr>';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 9px;color:#4d4d4d">10th Floor, Royal Golden Jubilee Building, 2 Soi Soomvijai, Petchaburi Road Bangkapi, Huaykwang, Bangkok 10310 Tel : (662) 718-0715-6 Fax : (662) 718-0717</td></tr>';
            echo '</table>';
            echo '</page_footer>';
            echo '</Page>';
            echo '<page style="font-family:freeserif;width:100%;">';
            echo '<page_header style="text-align: left">';
            echo '<table style="width: 100%;text-align: left">';
            echo '<tr style="width: 100%;"><td style="width: 100%;font-size: 25px;color: #FBC2C4"><img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT</td></tr>';
            echo '</table>';
            echo '</page_header>';
            echo '<table>';
            echo '<tr>';
            echo '<td>';
            echo '<table style="width: 100%">';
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
        } else {
            $isNewPage = 'Yes';
        }
        echo '<table>';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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


        echo '<table style="width: 100%;">';
        echo '<tr style="width: 100%;">';
        echo '<td style="text-align: center;width: 100%;font-size: 20px;">';
        echo '<b>Social</b>';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        //Line
        echo '<table>';
        echo '<hr style="border: 0.7px">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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

        //Detail Line Header
        echo '<table style="width: 100%">';
        echo '<tr style="width: 100%">';
        //Social Type
        echo '<td style="text-align: left;width: 30%;">';
        echo '<b>Social Type</b>';
        echo '</td>';
        //Name
        echo '<td style="text-align: left;width: 35%;">';
        echo '<b>Name</b>';
        echo '</td>';
        //Comment
        echo '<td style="text-align: left;width: 35%;">';
        echo '<b>Comment</b>';
        echo '</td>';

        echo '</tr>';
        //Line
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
        echo '</table>';
        echo '</td>';
        echo '</tr>';
        echo '<tr>';
        echo '<hr style="border: 0.7px">';
        echo '</tr>';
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

        foreach ($soci as $socis) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Social Type
            echo '<td style="text-align: left;width: 30%;">';
            $socialType = Ursoc011::model()->findByPk($socis->ursoc011_id)->name;
            echo $socialType;
            echo '</td>';
            //Name
            echo '<td style="text-align: left;width: 35%;">';
            echo $socis->name;
            echo '</td>';
            //Comment
            echo '<td style="text-align: left;width: 35%;">';
            echo $socis->dsca;
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        if ($soci == NULL) {
            //Detail Line Header
            echo '<table style="width: 100%">';
            echo '<tr style="width: 100%">';
            //Title
            echo '<td style="text-align: left;width: 30%;">';
            echo 'No result found';
            echo '</td>';
            //Year Publisher
            echo '<td style="text-align: right;width: 35%;">';
            echo '</td>';
            //Space
            echo '<td style="text-align: right;width: 2%;">';
            echo '</td>';
            //Publisher
            echo '<td style="text-align: right;width: 33%;">';
            echo '</td>';

            echo '</tr>';
            echo '</table>';
        }
        //Line
        echo '<table>';
        echo '<hr noshade size="1" width="100%">';
        echo '<tr>';
        echo '<td>';
        echo '<table style="width: 100%">';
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
    }
    ?>
    <page_footer style="text-align: left">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;"><td style="width: 100%;font-size: 12px;color:#4d4d4d">Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b></td></tr>
            <tr style="width: 100%;"><td style="width: 100%;font-size: 9px;color:#4d4d4d">10th Floor, Royal Golden Jubilee Building, 2 Soi Soomvijai, Petchaburi Road Bangkapi, Huaykwang, Bangkok 10310 Tel : (662) 718-0715-6 Fax : (662) 718-0717</td></tr>
        </table>
    </page_footer>
</page>
