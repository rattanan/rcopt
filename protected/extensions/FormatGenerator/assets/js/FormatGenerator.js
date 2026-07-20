/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function getFormat() {
    var format="";
    var delimeter="-";
    $("li.format-list-child").each(function(index) {
        var txt = $("#format-text").find("input[type=text]").val();
        var id = $(this).attr("id");
        switch (id) {
            case "format-text":
                format += "{" + txt + "}" + delimeter;
                break;
            case "format-year":
                format += "YYYY" + delimeter;
                break;
            case "format-month":
                format += "MM" + delimeter;
                break;
            case "format-day":
                format += "dd" + delimeter;
                break;
            case "format-sequence":
                format +="ss" + delimeter;
                break;
                
        }//end switch()
        
    });//end .each()
    return format;
}
;


