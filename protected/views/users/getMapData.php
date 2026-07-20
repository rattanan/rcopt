<map animation="1" showbevel="0" usehovercolor="1" canvasbordercolor="FFFFFF" bordercolor="FFFFFF" showlegend="1" 
     showshadow="0" legendposition="BOTTOM" legendborderalpha="0" legendbordercolor="ffffff" legendallowdrag="0" legendshadow="0" 
     caption="จำนวนจักษุแพทย์ทั่วประเทศ" connectorcolor="000000" fillalpha="80" hovercolor="CCCCCC" showborder="0">
    <colorrange minvalue="0" startlabel="Low" endlabel="High" code="e44a00" gradient="1">
        <color maxvalue="10" displayvalue="Average" code="f8bd19" />
        <color maxvalue="500" code="6baa01" />
    </colorrange>
    <data>

        <?php
        $province = Yii::app()->db->createCommand()
                ->select('p.id, p.code, count(w.id) as counts ')
                ->from('cmcom010 p')
                ->leftjoin('urprf030 w', 'p.id=w.cmcom010_id')
                ->group('code')
                ->queryAll();
        foreach ($province as $p) {
            echo  '<entity id="'.$p['code'].'" value="'.$p['counts'].'" link="?r=Users/findbyProvince&id='.$p['id'].'" />';
        }
        ?>
        
    </data>
</map>