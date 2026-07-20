<html>
    <head>
        <meta content="text/html; charset=UTF-8" http-equiv="content-type">
    </head>


    <table cellspacing="0" cellpadding="10" style="color:#666;font:13px Arial;line-height:1.4em;width:100%;">
        <tbody>
            <tr style="width: 100%;">
                <td style="width: 100%;font-size: 25px;color: #FBC2C4">
                    <img src="http://www.rcopt.org/images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT
                    <hr>
                </td>
            </tr>
            <tr>
                <td style="color:#777;font-size:16px;padding-top:5px;">
                    <?php if (isset($data['description']))
                        echo $data['description']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <?php echo $content ?>
                </td>
            </tr>
            <tr style="width: 100%;">
                <td style="width: 100%;font-size: 12px;color:#4d4d4d">
                    <hr>
                    Copyright © 2014 <b><a href="http://www.rcopt.org">The Royal College of Ophthalmologists of Thailand</a></b>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>