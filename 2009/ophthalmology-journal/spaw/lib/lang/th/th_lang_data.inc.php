<?php 
// ================================================
// SPAW PHP WYSIWYG editor control
// ================================================
// English language file
// ================================================
// Developed: Alan Mendelevich, alan@solmetra.lt
// Copyright: Solmetra (c)2003 All rights reserved.
// ------------------------------------------------
//                                www.solmetra.com
// ================================================
// v.1.0, 2003-03-20
// ================================================

// charset to be used in dialogs
$spaw_lang_charset = 'tis-620';

// language text data array
// first dimension - block, second - exact phrase
// alternative text for toolbar buttons and title for dropdowns - 'title'

$spaw_lang_data = array(
  'cut' => array(
    'title' => 'ตัด'
  ),
  'copy' => array(
    'title' => 'ก็อปปี้'
  ),
  'paste' => array(
    'title' => 'วาง'
  ),
  'undo' => array(
    'title' => 'ยกเลิกทำซ้ำ'
  ),
  'redo' => array(
    'title' => 'ทำซ้ำ'
  ),
  'hyperlink' => array(
    'title' => 'สร้างไฮเปอร์ลิงก์'
  ),
  'image_prop' => array(
    'title' => 'คุณสมบัติของรูป',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
    'source' => 'ที่มาของรูป',
    'alt' => 'คำอธิบายรูป',
    'align' => 'ตำแหน่งรูป',
    'left' => 'จัดชิดซ้าย',
    'right' => 'จัดชิดขวา',
    'top' => 'จัดชิดบน',
    'bottom' => 'จัดชิดล่าง',
    'absmiddle' => 'จัดกึ่งกลาง',
    'texttop' => 'ข้อความอยู่ด้านบน',
    'baseline' => 'ชิดเส้นล่าง',
    'border' => 'ความหนากรอบ',
  ),
  'hr' => array(
    'title' => 'เส้นแนวนอน'
  ),
  'table_create' => array(
    'title' => 'สร้างตาราง'
  ),
  'table_prop' => array(
    'title' => 'คุณสมบัติของตาราง',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
    'rows' => 'จำนวนแถว',
    'columns' => 'จำนวนสดมภ์',
    'width' => 'ความกว้าง',
    'height' => 'ความสูง',
    'border' => 'ความหนากรอบ',
    'pixels' => 'พิกเซล',
    'cellpadding' => 'ระยะห่างในเซลล์',
    'cellspacing' => 'ระยะห่างระหว่างเซลล์',
    'bg_color' => 'สีพื้นหลัง',
    'error' => 'ผิดพลาด',
    'error_rows_nan' => 'จำนวนแถวไม่ใช่ตัวเลข',
    'error_columns_nan' => 'จำนวนสดมภ์ไม่ใช่ตัวเลข',
    'error_width_nan' => 'ความกว้างไม่ใช่ตัวเลข',
    'error_height_nan' => 'ความสูงไม่ใช่ตัวเลข',
    'error_border_nan' => 'ความหนาของกรอบไม่ใช่ตัวเลข',
    'error_cellpadding_nan' => 'ระยะห่างในเซลล์ไม่ใช่ตัวเลข',
    'error_cellspacing_nan' => 'ระยะห่างระหว่างเซลล์ไม่ใช่ตัวเลข',
  ),
  'table_cell_prop' => array(
    'title' => 'คุณสมบัติของเซลล์',
    'horizontal_align' => 'ตำแหน่งแนวนอน',
    'vertical_align' => 'ตำแหน่งแนวตั้ง',
    'width' => 'ความกว้าง',
    'height' => 'ความสูง',
    'css_class' => 'CSS class',
    'no_wrap' => 'ไม่ตัดข้อความ',
    'bg_color' => 'สีพื้นหลัง',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
    'left' => 'จัดชิดซ้าย',
    'center' => 'จัดตรงกลาง',
    'right' => 'จัดชิดขวา',
    'top' => 'จัดชิดบน',
    'middle' => 'จัดกึ่งกลาง',
    'bottom' => 'จัดชิดล่าง',
    'baseline' => 'จัดชิดเส้นพื้น',
    'error' => 'ผิดพลาด',
    'error_width_nan' => 'ความกว้างไม่ใช่ตัวเลข',
    'error_height_nan' => 'ความสูงไม่ใช่ตัวเลข',
  ),
  'table_row_insert' => array(
    'title' => 'แทรกแถว'
  ),
  'table_column_insert' => array(
    'title' => 'แทรกสดมภ์'
  ),
  'table_row_delete' => array(
    'title' => 'ลบแถว'
  ),
  'table_column_delete' => array(
    'title' => 'ลบสดมภ์'
  ),
  'table_cell_merge_right' => array(
    'title' => 'รวมเซลล์นี้กับเซลล์ด้านขวา'
  ),
  'table_cell_merge_down' => array(
    'title' => 'รวมเซลล์นี้กับเซลล์ด้านล่าง'
  ),
  'table_cell_split_horizontal' => array(
    'title' => 'แตกแถว'
  ),
  'table_cell_split_vertical' => array(
    'title' => 'แตกสดมภ์'
  ),
  'style' => array(
    'title' => 'สไตล์'
  ),
  'font' => array(
    'title' => 'ตัวอักษร'
  ),
  'fontsize' => array(
    'title' => 'ขนาดอักษร'
  ),
  'paragraph' => array(
    'title' => 'ย่อหน้า'
  ),
  'bold' => array(
    'title' => 'ตัวหนา'
  ),
  'italic' => array(
    'title' => 'ตัวเอียง'
  ),
  'underline' => array(
    'title' => 'ขีดเส้นใต้'
  ),
  'ordered_list' => array(
    'title' => 'หัวข้อแบบตัวเลข'
  ),
  'bulleted_list' => array(
    'title' => 'หัวข้อแบบบุลเล็ต'
  ),
  'indent' => array(
    'title' => 'เยื้องเข้า'
  ),
  'unindent' => array(
    'title' => 'เยื้องออก'
  ),
  'left' => array(
    'title' => 'จัดชิดซ้าย'
  ),
  'center' => array(
    'title' => 'จัดตรงกลาง'
  ),
  'right' => array(
    'title' => 'จัดชิดขวา'
  ),
  'fore_color' => array(
    'title' => 'สีตัวอักษร'
  ),
  'bg_color' => array(
    'title' => 'สีพื้นหลัง'
  ),
  'design_tab' => array(
    'title' => 'มุมมองไดอารี่จริง'
  ),
  'html_tab' => array(
    'title' => 'มุมมอง HTML'
  ),
  'colorpicker' => array(
    'title' => 'เลือกสี',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
  ),
  'cleanup' => array(
    'title' => 'ลบโค้ด HTML',
    'confirm' => 'การทำเช่นนี้จะลบสไตล์, ตัวอักษร และแท็ก HTML ที่ไม่ได้ใช้ประโยชน์ ออกจากหน้าเว็บนี้ ทำให้การจัดหน้าของท่านอาจเสียรูปได้',
    'ok' => '   ยืนยัน   ',
    'cancel' => 'ยกเลิก',
  ),
  'toggle_borders' => array(
    'title' => 'Toggle borders',
  ),
  'hyperlink' => array(
    'title' => 'ไฮเปอร์ลิงก์',
    'url' => 'URL',
    'name' => 'ชื่อ',
    'target' => 'เป้าหมาย',
    'title_attr' => 'ไตเติ้ล',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
  ),
  'table_row_prop' => array(
    'title' => 'คุณสมบัติของแถว',
    'horizontal_align' => 'ตำแหน่งแนวนอน',
    'vertical_align' => 'ตำแหน่งแนวตั้ง',
    'css_class' => 'CSS class',
    'no_wrap' => 'ไม่ตัดข้อความ',
    'bg_color' => 'สีพื้นหลัง',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
    'left' => 'จัดชิดซ้าย',
    'center' => 'จัดตรงกลาง',
    'right' => 'จัดชิดขวา',
    'top' => 'จัดชิดบน',
    'middle' => 'จัดกึ่งกลาง',
    'bottom' => 'จัดชิดล่าง',
    'baseline' => 'จัดชิดเส้นพื้น',
  ),
  'symbols' => array(
    'title' => 'อักขระพิเศษ',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
  ),
  'templates' => array(
    'title' => 'เท็มเพลต',
  ),
  'page_prop' => array(
    'title' => 'คุณสมบัติของหน้าเว็บ',
    'title_tag' => 'ไตเติ้ล',
    'charset' => 'ตัวอักษร',
    'background' => 'รูปภาพพื้นหลัง',
    'bgcolor' => 'สีพื้นหลัง',
    'text' => 'สีตัวอักษร',
    'link' => 'สีของลิงก์',
    'vlink' => 'สีของลิงก์ที่เยี่ยมชมแล้ว',
    'alink' => 'สีของลิงก์ที่ถูกคลิก',
    'leftmargin' => 'ระยะด้านซ้าย',
    'topmargin' => 'ระยะด้านบน',
    'css_class' => 'CSS class',
    'ok' => '   ตกลง   ',
    'cancel' => 'ยกเลิก',
  ),
  'preview' => array(
    'title' => 'แสดงตัวอย่าง',
  ),
  'image_popup' => array(
    'title' => 'รูปป็อปอัพ',
  ),
  'zoom' => array(
    'title' => 'ซูม',
  ),
);
?>

