<?php

/**
 * This is the model class for table "amcvs010". test
 *
 * The followings are the available columns in table 'amcvs010':
 * @property integer $id
 * @property string $tite
 * @property string $frnm
 * @property string $lsnm
 * @property string $brdt
 * @property string $onti
 * @property string $nati
 * @property string $ctzn
 * @property integer $uredu012_id
 * @property string $hosp
 * @property string $affi
 * @property string $addr
 * @property string $amoo
 * @property string $asoi
 * @property string $road
 * @property string $tumb
 * @property string $ampr
 * @property integer $cmcom010_id
 * @property string $zip
 * @property string $phon
 * @property string $mobl
 * @property string $emal
 * @property integer $uredu011_id
 * @property string $gdyr
 * @property double $grad
 * @property integer $year
 * @property string $crdt
 * @property string $urjt
 * @property string $durj
 * @property string $uatn
 * @property string $duat
 * @property string $ehos
 * @property string $esdt
 * @property string $eedt
 * @property string $spay
 * @property string $spyr
 * @property string $lnyr
 * @property string $wkpl
 * @property string $cfnm1
 * @property string $clnm1
 * @property string $cpos1
 * @property string $cadr1
 * @property string $cphn1
 * @property string $cfnm2
 * @property string $clnm2
 * @property string $cpos2
 * @property string $cadr2
 * @property string $cphn2
 * @property string $pict
 * @property string $trns
 * @property string $lncs
 * @property string $cert
 * @property string $ackl
 *
 * The followings are the available model relations:
 * @property Uredu012 $uredu012
 * @property Uredu011 $uredu011
 */
class Amcvs010 extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'amcvs010';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('tite, frnm, lsnm, fren,lsen, brdt, ctzn,onti, nati,  uredu012_id, affi, addr, tumb, ampr, cmcom010_id, zip, '
                . 'phon, mobl, emal, uredu011_id, gdyr, grad, year, crdt, urjt, uatn, spay, lnyr, wkpl,  '
                . 'cfnm1, clnm1, cpos1, cadr1, cphn1, cfnm2, clnm2, cpos2, cadr2, cphn2, pict, trns, lncs, tslp', 'required', 'message' => Helpers::getMessage('required')),
            array('ctzn,uredu012_id,uredu0121_id,uredu0122_id,  cmcom010_id, uredu011_id, year', 'numerical', 'integerOnly' => true, 'message' => Helpers::getMessage('numericalintegerOnly')),
            array('spyr,lnyr,gdyr', 'numerical', 'message' => Helpers::getMessage('numerical')),
            array('tite, urjt, uatn', 'length', 'max' => 18, 'message' => Helpers::getMessage('length')),
            array('frnm, lsnm, hosp, cfnm1, clnm1, cpos1, cfnm2, clnm2, cpos2, oins, apos', 'length', 'max' => 100, 'message' => Helpers::getMessage('length')),
            array('ampr, onti, nati, addr, amoo, asoi, road, tumb,  phon, mobl, emal, cphn1, cphn2, pict, trns, lncs, cert, ackl, idcp, chnm, tslp', 'length', 'max' => 45, 'message' => Helpers::getMessage('length')),
//            array('grad', 'grade'),
            array('grad', 'length', 'max' => 4,  'message' => Helpers::getMessage('length')),
            array('emal', 'email'),
            array('zip', 'length', 'max' => 5, 'message' => Helpers::getMessage('length')),
            array('ctzn', 'length', 'max' => 13, 'message' => Helpers::getMessage('length')),
            array('affi, resu1, resu2, resu3', 'length', 'max' => 15, 'message' => Helpers::getMessage('length')),
            array('gdyr', 'length', 'max' => 4, 'message' => Helpers::getMessage('length')),
            array('durj, duat, ehos, wkpl, cadr1, cadr2', 'length', 'max' => 255, 'message' => Helpers::getMessage('length')),
            array('spay', 'length', 'max' => 94, 'message' => Helpers::getMessage('length')),
            array('spyr', 'length', 'max' => 1, 'message' => Helpers::getMessage('length')),
            array('lnyr', 'length', 'max' => 2, 'message' => Helpers::getMessage('length')),
            array('pict', 'file', 'types' => 'JPG, jpg, jpeg, gif, png', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .jpg, jpeg, .gif or .png only.'),
            array('trns', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('lncs', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('cert', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('ackl', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('renm', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('ocer', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('idcp', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('chnm', 'file', 'types' => 'pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            array('tslp', 'file', 'types' => 'JPG, jpg, jpeg, gif, png, pdf', 'allowEmpty' => true,  'maxSize'=>1024 * 1024 * 5, 'tooLarge'=>'File has to be smaller than 5MB, and file types must be .pdf only'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, tite, frnm, lsnm, fren,lsen, brdt, onti, nati, ctzn, uredu012_id,uredu0121_id,uredu0121_id, hosp, affi, addr, amoo, asoi, road, tumb, ampr, cmcom010_id, zip, '
                . 'phon, mobl, emal, uredu011_id, gdyr, grad, year, crdt, urjt, durj, uatn, duat, ehos, esdt, eedt, spay, spyr, lnyr, wkpl, '
                . 'cfnm1, clnm1, cpos1, cadr1, cphn1, cfnm2, clnm2, cpos2, cadr2, cphn2, pict, trns, lncs, cert, ackl, oins, renm, ocer, resu1, resu2, resu3, idcp, chnm, tslp', 'safe', 'on' => 'search'),
        );
    }

    public function grade($attribute, $params) {
        if ($this->$attribute > 4 or $this->$attribute < 2)
            $this->addError($attribute, 'รูปแบบเกรดไม่ถูกต้อง');
    }

    public function defaultScope() {
        return array(
            'alias' => 'amcvs010',
            'order' => 'crdt desc',
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'uredu012' => array(self::BELONGS_TO, 'Uredu012', 'uredu012_id'),
            'uredu0121' => array(self::BELONGS_TO, 'Uredu012', 'uredu0121_id'),
            'uredu0122' => array(self::BELONGS_TO, 'Uredu012', 'uredu0122_id'),
            'uredu011' => array(self::BELONGS_TO, 'Uredu011', 'uredu011_id'),
            'cmcom010' => array(self::BELONGS_TO, 'Cmcom010', 'cmcom010_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => yii::t('db', 'เลขที่ใบสมัคร'),
            'tite' => yii::t('db', 'คำนำหน้า'),
            'frnm' => yii::t('db', 'ชื่อ'),
            'lsnm' => yii::t('db', 'นามสกุล'),
            'fren' => yii::t('db', 'ชื่อ (ภาษาอังกฤษ)'),
            'lsen' => yii::t('db', 'นามสกุล (ภาษาอังกฤษ)'),
            'brdt' => yii::t('db', 'วันเดือนปีเกิด'),
            'onti' => yii::t('db', 'เชื้อชาติ'),
            'nati' => yii::t('db', 'สัญชาติ'),
            'ctzn' => yii::t('db', 'เลขบัตรประจำตัวประชาชน'),
            'uredu012_id' => yii::t('db', 'ลำดับที่ 1'),
            'uredu0121_id' => yii::t('db', 'ลำดับที่ 2'),
            'uredu0122_id' => yii::t('db', 'ลำดับที่ 3'),
            'hosp' => yii::t('db', 'ต้นสังกัด'),
            'affi' => yii::t('db', 'มีต้นสังกัด?'),
            'apos' => yii::t('db', 'ตำแหน่งของผู้บังคับบัญชาต้นสังกัด'),
            'addr' => yii::t('db', 'บ้านเลขที่'),
            'amoo' => yii::t('db', 'หมู่ที่'),
            'asoi' => yii::t('db', 'ซอย'),
            'road' => yii::t('db', 'ถนน'),
            'tumb' => yii::t('db', 'ตำบล/แขวง'),
            'ampr' => yii::t('db', 'อำเภอ/เขต'),
            'cmcom010_id' => yii::t('db', 'จังหวัด'),
            'zip' => yii::t('db', 'รหัสไปรษณีย์'),
            'phon' => yii::t('db', 'โทรศัพท์'),
            'mobl' => yii::t('db', 'โทรศัพท์มือถือ'),
            'emal' => yii::t('db', 'อีเมล์'),
            'uredu011_id' => yii::t('db', 'สถาบันการศึกษาที่สำเร็จการศึกษาวิชาแพทยศาสตร์'),
            'oins' => yii::t('db', 'โปรดระบุสถาบัน'),
            'gdyr' => yii::t('db', 'ปี พ.ศ.ที่สำเร็จการศึกษา'),
            'grad' => yii::t('db', 'เกรดเฉลี่ย'),
            'year' => yii::t('db', 'ปีการศึกษา'),
            'crdt' => yii::t('db', 'วันที่สมัคร'),
            'urjt' => yii::t('db', 'ท่านเคยถูกตัดสิทธิ์ในการสมัครเข้ารับการฝึกอบรมแพทย์ประจำบ้านหรือไม่'),
            'durj' => yii::t('db', 'โปรดระบุเหตุผลและปี พ.ศ.ที่เคยถูกตัดสิทธิในการสมัคร'),
            'uatn' => yii::t('db', 'ท่านเคยเข้ารับการฝึกอบรมแพทย์ประจำบ้านหรือไม่'),
            'duat' => yii::t('db', 'โปรดระบุสาขาและปี พ.ศ. ที่จบ หรือจะจบ'),
            'ehos' => yii::t('db', 'โครงการเพิ่มพูนทักษะ ปฏิบัติงานที่โรงพยาบาล'),
            'esdt' => yii::t('db', 'ตั้งแต่'),
            'eedt' => yii::t('db', 'ถึง'),
            'spay' => yii::t('db', 'ภาระการชดใช้ทุน (ให้นับรวมเวลาในการปฏิบัติงานตามโครงการเพิ่มพูนทักษะ)'),
            'spyr' => yii::t('db', 'โปรดระบุจำนวนปีที่ปฏิบัติมาแล้ว'),
            'lnyr' => yii::t('db', 'ระยะเวลาปฏิบัติงานหลังได้รับใบอนุญาตเป็นผู้ประกอบวิชาชีพเวชกรรม รวม (ปี)'),
            'wkpl' => yii::t('db', 'สถานที่ทำงานปัจจุบัน'),
            'cfnm1' => yii::t('db', 'ชื่อ'),
            'clnm1' => yii::t('db', 'สกุล'),
            'cpos1' => yii::t('db', 'ตำแหน่ง'),
            'cadr1' => yii::t('db', 'ที่อยู่'),
            'cphn1' => yii::t('db', 'โทรศัพท์'),
            'cfnm2' => yii::t('db', 'ชื่อ'),
            'clnm2' => yii::t('db', 'สกุล'),
            'cpos2' => yii::t('db', 'ตำแหน่ง'),
            'cadr2' => yii::t('db', 'ที่อยู่'),
            'cphn2' => yii::t('db', 'โทรศัพท์'),
            'pict' => yii::t('db', 'ภาพติดบัตร'),
            'trns' => yii::t('db', '1. สำเนาใบแสดงผลการศึกษาตลอดหลักสูตรแพทยศาสตร์บัณฑิต'),
            'lncs' => yii::t('db', '2. สำเนาใบอนุญาตประกอบวิชาชีพเวชกรรม'),
            'cert' => yii::t('db', '3. สำเนาประกาศนียบัตร หรือ หนังสือรับรองเป็นผู้ผ่านโครงการเพิ่มพูนทักษะ'),
            'ackl' => yii::t('db', '4. สำเนาหนังสือจากต้นสังกัด (หน่วยงานรัฐบาล) อนุมัติให้เข้าฝึกอบรม และรับรองว่าจะทำสัญญาเมื่อได้รับการคัดเลือก (ถ้ามี)'),
            'renm' => yii::t('db', '5. ใบเปลี่ยนชื่อ (ถ้ามี)'),
            'ocer' => yii::t('db', '6. วุฒิบัตรอื่น ๆ (ถ้ามี)'),
            'resu1' => yii::t('db', 'ผลการคัดเลือกรอบแรก'),
            'resu2' => yii::t('db', 'ผลการคัดเลือกรอบสอง'),
            'resu3' => yii::t('db', 'ผลการคัดเลือกรอบสุดท้าย'),
            'idcp' => yii::t('db', '7. สำเนาบัตรประจำตัวประชาชน'),
            'chnm' => yii::t('db', '8. สำเนาใบเปลี่ยนชื่อ สกุล/ใบทะเบียนสมรส'),
             'tslp' => yii::t('db', 'ค่าธรรมเนียมในการยื่นใบสมัคร/แบบคำขอ'),
        );
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search() {
        // @todo Please modify the following code to remove attributes that should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('tite', $this->tite, true);
        $criteria->compare('frnm', $this->frnm, true);
        $criteria->compare('lsnm', $this->lsnm, true);
        $criteria->compare('brdt', $this->brdt, true);
        $criteria->compare('onti', $this->onti, true);
        $criteria->compare('nati', $this->nati, true);
        $criteria->compare('ctzn', $this->ctzn, true);
        $criteria->compare('uredu012_id', $this->uredu012_id);
        $criteria->compare('hosp', $this->hosp, true);
        $criteria->compare('affi', $this->affi, true);
        $criteria->compare('apos', $this->apos, true);
        $criteria->compare('addr', $this->addr, true);
        $criteria->compare('amoo', $this->amoo, true);
        $criteria->compare('asoi', $this->asoi, true);
        $criteria->compare('road', $this->road, true);
        $criteria->compare('tumb', $this->tumb, true);
        $criteria->compare('ampr', $this->ampr, true);
        $criteria->compare('cmcom010_id', $this->cmcom010_id);
        $criteria->compare('zip', $this->zip, true);
        $criteria->compare('phon', $this->phon, true);
        $criteria->compare('mobl', $this->mobl, true);
        $criteria->compare('emal', $this->emal, true);
        $criteria->compare('uredu011_id', $this->uredu011_id);
        $criteria->compare('gdyr', $this->gdyr, true);
        $criteria->compare('grad', $this->grad);
        $criteria->compare('year', $this->year);
        $criteria->compare('crdt', $this->crdt, true);
        $criteria->compare('urjt', $this->urjt, true);
        $criteria->compare('durj', $this->durj, true);
        $criteria->compare('uatn', $this->uatn, true);
        $criteria->compare('duat', $this->duat, true);
        $criteria->compare('ehos', $this->ehos, true);
        $criteria->compare('esdt', $this->esdt, true);
        $criteria->compare('eedt', $this->eedt, true);
        $criteria->compare('spay', $this->spay, true);
        $criteria->compare('spyr', $this->spyr, true);
        $criteria->compare('lnyr', $this->lnyr, true);
        $criteria->compare('wkpl', $this->wkpl, true);
        $criteria->compare('cfnm1', $this->cfnm1, true);
        $criteria->compare('clnm1', $this->clnm1, true);
        $criteria->compare('cpos1', $this->cpos1, true);
        $criteria->compare('cadr1', $this->cadr1, true);
        $criteria->compare('cphn1', $this->cphn1, true);
        $criteria->compare('cfnm2', $this->cfnm2, true);
        $criteria->compare('clnm2', $this->clnm2, true);
        $criteria->compare('cpos2', $this->cpos2, true);
        $criteria->compare('cadr2', $this->cadr2, true);
        $criteria->compare('cphn2', $this->cphn2, true);
        $criteria->compare('pict', $this->pict, true);
        $criteria->compare('trns', $this->trns, true);
        $criteria->compare('lncs', $this->lncs, true);
        $criteria->compare('cert', $this->cert, true);
        $criteria->compare('ackl', $this->ackl, true);
        $criteria->compare('renm', $this->renm, true);
        $criteria->compare('ocer', $this->ocer, true);
        $criteria->compare('resu1', $this->resu1, true);
        $criteria->compare('resu2', $this->resu2, true);
        $criteria->compare('resu3', $this->resu3, true);
        $criteria->compare('idcp', $this->idcp, true);
        $criteria->compare('chnm', $this->chnm, true);
        $criteria->compare('tslp', $this->tslp, true);
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Amcvs010 the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public $oldRecord;

    public function afterFind() {
        $this->oldRecord = clone $this;
        return parent::afterFind();
    }

    public function afterSave($className = __CLASS__) {
        if (Syadm040::model()->findbyattributes(array('mdel' => strtolower($className)))->logs == 'Yes') {
            $log = new Syadm041;
            $log->crdt = new CDbExpression('NOW()');
            $log->crby_tbl_users = Yii::app()->user->id;
            $log->ipad = CHttpRequest::getUserHostAddress();
            $log->mdel = $className;
            $log->reid = $this->id;
            if ($this->isNewRecord) {
                $log->logd = 'Insert ' . $className . ' value id =' . $this->id;
                $log->atyp = 'Insert';
            } else {
                //compare field difference
                $log->logd = "Change from " . implode(",", $this->oldRecord->attributes) . " to " . implode(",", $this->attributes);
                $log->atyp = 'Update';
            }
            $log->save();
        }
        return parent::afterSave();
    }

    public function afterDelete($className = __CLASS__) {
        if (Syadm040::model()->findbyattributes(array('mdel' => strtolower($className)))->logs == 'Yes') {
            $log = new Syadm041;
            $log->crdt = new CDbExpression('NOW()');
            $log->crby_tbl_users = Yii::app()->user->id;
            $log->ipad = CHttpRequest::getUserHostAddress();
            $log->mdel = $className;
            $log->reid = $this->id;
            $log->logd = 'Delete from ' . $className . ' where id =' . $this->id;
            $log->atyp = 'Delete';
            $log->save();
        }
        return parent::afterDelete();
    }

}
