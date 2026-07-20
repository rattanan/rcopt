<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
    <head>

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="language" content="en" />
        <meta name="description" content="The Royal College of Ophthalmologists of Thailand">
            <meta name="keywords" content="ophthalmologist, doctor, Thailand, eyes, activities, consultation, knowledge">
                <meta name="robots" content="index,follow">    
                    <link rel="shortcut icon" href="images/favicon.ico"/>
                    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->theme->baseUrl; ?>/css/styles.css" />
                    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
                    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->baseUrl; ?>/css/global.css" />
                    <script type="text/javascript" src="http://js.nicedit.com/nicEdit-latest.js"></script>

                    <script>
                        function enableBeforeUnload() {
                            window.onbeforeunload = function (e) {
                                return "ท่านยังไม่ได้บันทึกข้อมูล";
                            };
                        }
                        function disableBeforeUnload() {
                            window.onbeforeunload = null;
                        }
                    </script>


                    <?php Yii::app()->bootstrap->register(); ?>
                    <?php Helpers::registerHelperScript(); ?>
                    </head>

                    <body  id="top" data-spy="scroll" data-target=".navbar">


                        <?php echo $content; ?>



                    </body>
                    </html>

                    <script>
                        (function (i, s, o, g, r, a, m) {
                            i['GoogleAnalyticsObject'] = r;
                            i[r] = i[r] || function () {
                                (i[r].q = i[r].q || []).push(arguments)
                            }, i[r].l = 1 * new Date();
                            a = s.createElement(o),
                                    m = s.getElementsByTagName(o)[0];
                            a.async = 1;
                            a.src = g;
                            m.parentNode.insertBefore(a, m)
                        })(window, document, 'script', '//www.google-analytics.com/analytics.js', 'ga');

                        ga('create', 'UA-52041664-1', 'rcopt.org');
                        ga('send', 'pageview');

                    </script>