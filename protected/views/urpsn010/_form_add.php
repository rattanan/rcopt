<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Urpsn010_dsca');
  });
  //]]>
  </script>
<script>
    function getAge(bday, bmonth, byear) {
        var now = new Date();
        var today = new Date(now.getYear(),now.getMonth(),now.getDate());

        var yearNow = now.getYear();
        var monthNow = now.getMonth();
        var dateNow = now.getDate();

        var dob = new Date(byear,bmonth,bday);

        var yearDob = dob.getYear();
        var monthDob = dob.getMonth();
        var dateDob = dob.getDate();
        var age = {};
        var ageString = "";
        var yearString = "";
        var monthString = "";
        var dayString = "";


        yearAge = yearNow - yearDob;

        if (monthNow >= monthDob)
            var monthAge = monthNow - monthDob;
        else {
            yearAge--;
            var monthAge = 12 + monthNow -monthDob;
        }

        if (dateNow >= dateDob)
            var dateAge = dateNow - dateDob;
        else {
            monthAge--;
            var dateAge = 31 + dateNow - dateDob;

            if (monthAge < 0) {
                monthAge = 11;
                yearAge--;
            }
        }

        age = {
            years: yearAge,
            months: monthAge,
            days: dateAge
        };

        if ( age.years > 1 ) yearString = " years";
        else yearString = " year";
        if ( age.months> 1 ) monthString = " months";
        else monthString = " month";
        if ( age.days > 1 ) dayString = " days";
        else dayString = " day";


        if ( (age.years > 0) && (age.months > 0) && (age.days > 0) )
            ageString = age.years + yearString + ", " + age.months + monthString + ", and " + age.days + dayString + " old.";
        else if ( (age.years == 0) && (age.months == 0) && (age.days > 0) )
            ageString = "Only " + age.days + dayString + " old!";
        else if ( (age.years > 0) && (age.months == 0) && (age.days == 0) )
            ageString = age.years + yearString + " old. Happy Birthday!!";
        else if ( (age.years > 0) && (age.months > 0) && (age.days == 0) )
            ageString = age.years + yearString + " and " + age.months + monthString + " old.";
        else if ( (age.years == 0) && (age.months > 0) && (age.days > 0) )
            ageString = age.months + monthString + " and " + age.days + dayString + " old.";
        else if ( (age.years > 0) && (age.months == 0) && (age.days > 0) )
            ageString = age.years + yearString + " and " + age.days + dayString + " old.";
        else if ( (age.years == 0) && (age.months > 0) && (age.days == 0) )
            ageString = age.months + monthString + " old.";
        else ageString = "Oops! Could not calculate age!";

        return  age.years;
//        return ageString;
    }
    function brdt_change() {
        var bday = $('#brdt_day').val();
        var bmonth = $('#brdt_month').val();
        var byear = $('#brdt_year').val();
//        var brdt = bday.concat('-',bmonth, '-', byear);
        var bage = getAge(bday,bmonth,byear);
        $('#age').val(bage);
        enableBeforeUnload(); 
    }


</script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'urpsn010-form',
            'enableAjaxValidation' => true,
            'type' => 'horizontal',
            'htmlOptions' => array(
                'onsubmit' => 'javascript:disableBeforeUnload();',
            ),
        ));
?>


<?php echo $form->errorSummary($model); ?>
<div class="btn-toolbar" align="right">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'buttonType' => 'submit',
                'type' => 'success',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Save & Close',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'icon' => 'icon-off',
                'url' => '?r=Urpsn010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $list = CHtml::listData(Urpsn011::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'urpsn011_id', $list, array(
                'empty' => '--Select--',
                'onChange' => 'javascript:enableBeforeUnload()',
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Urpsn010/OtherPosition'),
                    'update' => '#opos',
                )
            ));
            ?>
            <div id="opos">
                <?php
                if ($model->opos <> '') {
                    echo $form->textFieldRow($model, 'opos', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();'));
                }
                ?>
            </div>


            <?php echo $form->textFieldRow($model, 'rank', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

                <div class="control-group ">
                    <label class="control-label" for="profile_firstname">ชื่อ</label>
                    <div class="controls">
                        <input type="text" name="firstname" value="<?php echo $profile->firstname; ?>" disabled>
                    </div>
                </div>

            <?php echo $form->textFieldRow($model, 'mdnm', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

                <div class="control-group ">
                    <label class="control-label" for="profile_firstname">นามสกุล</label>
                    <div class="controls">
                        <input type="text" name="firstname" value="<?php echo $profile->lastname; ?>" disabled>
                    </div>
                </div>

            <?php echo $form->textFieldRow($model, 'sbnm', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

             <?php echo $form->textFieldRow($model, 'ennm', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            
                <div class="control-group ">
                    <label class="control-label" for="brdt">วันเดือนปีเกิด</label>
                    <div class="controls">
                    <?php
                    for ($i = 1; $i <= 31; $i++) {
                        $day[str_pad($i, 2, '0', STR_PAD_LEFT)] =  str_pad($i, 2, '0', STR_PAD_LEFT);  
                    }
                    for ($i = 1; $i <= 12; $i++) {
                        $month[$i] = date('F', mktime(0, 0, 0, $i, 10));
                    }

                    for ($i = 1900; $i <= date('Y'); $i++) {
                        $year[$i] = $i;
                    }
                    if ($model->brdt <> '') {
                        $sday =  date('d', strtotime($model->brdt));
                        $smonth = date('n', strtotime($model->brdt));
                        $syear = date('Y', strtotime($model->brdt));
                    }
                    
                    echo CHtml::dropDownList('brdt_day', $sday, $day, array(
                        'empty' => '- Day -',
                        'class' => 'input-small',
                        'onchange' => 'javascript:brdt_change();',
                    )) . ' ';
                    echo CHtml::dropDownList('brdt_month', $smonth, $month, array(
                        'empty' => '- Month--',
                        'class' => 'input-small',
                        'onchange' => 'javascript:brdt_change();',
                    )) . ' ';
                    echo CHtml::dropDownList('brdt_year', $syear, $year, array(
                        'empty' => '- Year -',
                        'class' => 'input-small',
                        'onchange' => 'javascript:brdt_change();',
                    )) . ' ';
                    ?>

                </div>
            </div>
            
           

            <?php
                    if ($model->brdt <> '') {
                        //date in mm/dd/yyyy format; or it can be in other formats as well
                        $birthDate = $model->brdt;
                        //explode the date to get month, day and year
                        $birthDate = explode("/", $birthDate);
                        //get age from date or birthdate
                        $age = (date("md", date("U", mktime(0, 0, 0, $birthDate[1], $birthDate[2], $birthDate[0]))) > date("md") ? ((date("Y") - $birthDate[0]) - 1) : (date("Y") - $birthDate[0])) +1;
                        echo '<div class="control-group ">
                                        <label class="control-label" for="age">อายุ (ปี)</label>
                                        <div class="controls">
                                            <input type="text" class="input-small" name="age" id="age" value="' . $age . '" disabled>
                                        </div>
                                    </div>';
                    }
            ?>


            <?php
                    $listData = Helpers::enumItem($model, 'naty');
                    echo $form->dropDownListRow($model, 'naty', $listData, array(
                        'prompt' => '--Select--',
                        'onChange' => 'javascript:enableBeforeUnload()',
                        'ajax' => array(
                            'type' => 'POST',
                            'url' => CController::createUrl('Urpsn010/OtherNationality'),
                            'update' => '#onty',
                            )));
            ?>
                    <div id="onty">
                <?php
                    if ($model->onty <> '') {
                        echo $form->textFieldRow($model, 'onty', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();'));
                    }
                ?>
                </div>

            <?php // echo $form->textFieldRow($model, 'licn', array('maxlength' => 45));    ?>

            <?php echo $form->textFieldRow($model, 'lana', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php
                    if ($model->isNewRecord) {
                        $model->crby_tbl_users = Yii::app()->user->id;
                        echo $form->hiddenField($model, 'crby_tbl_users');
                    }
            ?>
                </fieldset>
            </div>
        </div>
<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

                    <div class='modal-header'>
                        <a class='close' data-dismiss='modal'>&times;</a>
                        <h4>Confirmation</h4>
                    </div>

                    <div class='modal-body' style='height:100px'>
                        <p>Are you sure to close this form? Your unsaved data maybe lost.</p>
                    </div>

                    <div class='modal-footer'>
    <?php
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'buttonType' => 'submit',
                        'type' => 'success',
                        'label' => 'Save & Close',
                        'icon' => 'icon-white icon-check',
                    ));
    ?>
    <?php
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'label' => 'Close',
                        'url' => '?r=/users/profile&id=' . Yii::app()->user->id,
                        'icon' => 'icon-off',
                    ));
    ?>
    <?php
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'label' => 'Cancel',
                        'url' => '#',
                        'htmlOptions' => array('data-dismiss' => 'modal'),
                    ));
    ?>
                </div>
<?php $this->endWidget(); ?>
<?php $this->endWidget(); ?>
