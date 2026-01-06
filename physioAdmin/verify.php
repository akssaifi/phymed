<?php
$page = basename($_SERVER['PHP_SELF']);
require_once("action.php");

?>
<?php
$where_title = array(
    "uid" => $_GET["uid"],
);
$row_title = $obj->selectData("students", $where_title);



?>

<html>

<head>
    <meta http-equiv=Content-Type content="text/html; charset=utf-8">
    <meta name=Generator content="Microsoft Word 15 (filtered)">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .top {
            width: 70%;
            /* height: 100%; */
            margin-left: 15%;
            background-image: url("../jj.png");
            background-repeat: no-repeat;
            background-size: cover;
            border: 1px solid black;

            padding-bottom: 50px;
        }

        .td {
            width: 200px;
            font-size: 14.0pt;
            font-family: "Calibri", sans-serif;
        }

        .td2 {
            font-size: 14.0pt;
            font-family: "Times New Roman", serif;
            text-transform: uppercase;
        }

        /* h2,
        h3 {
            text-align: center;
        } */

        .result {
            margin-left: 15%;
            ;
        }

        .imgtop {
            margin-left: 70%;
            margin-bottom: 8px;
        }
    </style>
</head>

<body lang=EN-US style='word-wrap:break-word'>
    <button onclick="ExportPdf()" class="btn btn-white">PDF</button>
    <div id="myCanvas" class="card canvas_div_pdf dd">
        <p style='text-align: center;font-size:14.0pt;font-family:"Century",serif;color:#1F497D'>COUNCIL OF INDIAN SCHOOL CERTIFICATE EXAMINATION</p>
        <p style='text-align: center;font-size:18.0pt;color:red'>SENIOR SECONDARY EXAM RESULT 2019</p>
        <p style='text-align: center;font-size:16.0pt;font-family:"Calibri",sans-serif;color:#1F497D'>CANDIDATE’S DETAILS </p>
        <img width="100" class="imgtop" src="../images/<?php echo $row_title["img"]; ?>" alt="" srcset="">
        <div class="top">
            <table>
                <tr>
                    <td class="td">
                        <b>UNIQUE
                            ID</b>
                    </td>
                    <td class="td2">
                        <?php echo $row_title["uid"]; ?>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>NAME</b>
                    </td>
                    <td class="td2">
                        <b><?php echo strtoupper($row_title["name"]); ?></b>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>FATHER’S
                            NAME</b>
                    </td>
                    <td class="td2">
                        <?php echo strtoupper($row_title["fname"]); ?>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>MOTHER’S NAME</b>
                    </td>
                    <td class="td2">
                        <?php echo strtoupper($row_title["mname"]); ?>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>SCHOOL
                            / DISTRICT</b>

                    </td>
                    <td class="td2">
                        <?php echo strtoupper($row_title["sd"]); ?>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>STREAM</b>
                    </td>
                    <td class="td2">
                        <?php echo strtoupper($row_title["stream"]); ?>
                    </td>
                </tr>
                <tr>
                    <td class="td">
                        <b>CATEGORY</b>
                    </td>
                    <td class="td2">
                        <?php echo strtoupper($row_title["cat"]); ?>
                    </td>
                </tr>
            </table>



            <div class=WordSection3>

                <table class=MsoNormalTable border=0 cellspacing=0 cellpadding=0 style='border-collapse:collapse'>
                    <tr style='height:17.1pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.1pt'>
                            <p class=MsoNormal><span style='font-size:12.0pt'>&nbsp;</span></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.1pt'>
                            <p class=MsoNormal style='margin-left:35.0pt'><b><span style='font-size:14.0pt;
  font-family:"Calibri",sans-serif;color:#1F497D'>MARKS DETAILS</span></b></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.1pt'>
                            <p class=MsoNormal><span style='font-size:12.0pt'>&nbsp;</span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.1pt'>
                            <p class=MsoNormal><span style='font-size:12.0pt'>&nbsp;</span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.1pt'>
                            <p class=MsoNormal><span style='font-size:12.0pt'>&nbsp;</span></p>
                        </td>
                    </tr>
                    <tr style='height:17.05pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Subjects</span>
                            </p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Theory</span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Practical</span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Total</span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Result</span></p>
                        </td>
                    </tr>
                    <tr style='height:17.15pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>English</span></b></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["eth"]; ?></span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["ep"]; ?></span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["eto"]; ?></span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["er"]; ?></span></p>
                        </td>
                    </tr>
                    <tr style='height:17.05pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Mathematics</span></b></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["mth"]; ?></span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["mp"]; ?></span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["mto"]; ?></span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["mr"]; ?></span></p>
                        </td>
                    </tr>
                    <tr style='height:17.15pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Physics</span></b></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["pth"]; ?></span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["pp"]; ?></span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["pto"]; ?></span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.15pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["pr"]; ?></span></p>
                        </td>
                    </tr>
                    <tr style='height:17.05pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Chemistry</span></b></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["cth"]; ?></span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["cp"]; ?></span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["cto"]; ?></span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["cr"]; ?></span></p>
                        </td>
                    </tr>
                    <tr style='height:17.05pt'>
                        <td width=192 valign=bottom style='width:2.0in;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Physical
                                        Education</span></b></p>
                        </td>
                        <td width=196 valign=bottom style='width:147.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='margin-left:74.0pt;text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["peth"]; ?></span></p>
                        </td>
                        <td width=97 valign=bottom style='width:73.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["pep"]; ?></span></p>
                        </td>
                        <td width=61 valign=bottom style='width:46.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["peto"]; ?></span></p>
                        </td>
                        <td width=55 valign=bottom style='width:41.0pt;padding:0in 0in 0in 0in;
  height:17.05pt'>
                            <p class=MsoNormal align=center style='text-align:center'><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["per"]; ?></span></p>
                        </td>
                    </tr>
                </table>





            </div>

        </div>
        <div class="result">
            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Result</span></b><span style='font-size:10.0pt'>                                                                                     
                </span><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["result"]; ?></span></b></p>

            <p class=MsoNormal><b><span style='font-size:14.0pt;font-family:"Calibri",sans-serif'>Overall
                        Grade</span></b><span style='font-size:10.0pt'>                                                                 
                </span><b><span style='font-size:13.0pt;font-family:"Calibri",sans-serif'><?php echo $row_title["og"]; ?></span></b></p>
        </div>
    </div>
</body>

</html>
<script src="https://kendo.cdn.telerik.com/2017.2.621/js/jquery.min.js"></script>
<script src="https://kendo.cdn.telerik.com/2017.2.621/js/jszip.min.js"></script>
<script src="https://kendo.cdn.telerik.com/2017.2.621/js/kendo.all.min.js"></script>
<script>
    ExportPdf();

    function ExportPdf() {
        kendo.drawing
            .drawDOM("#myCanvas", {
                paperSize: "A4",
                margin: {
                    top: "1cm",
                    bottom: "1cm"
                },
                scale: 0.8,
                height: 1000
            })
            .then(function(group) {
                 kendo.drawing.pdf.saveAs(group, "<?php echo $row_title["uid"]; ?>.pdf")
            });
    }
    // window.location.assign("verification.php");
</script>