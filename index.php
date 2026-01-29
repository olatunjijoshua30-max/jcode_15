<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Meter</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <div class="main">
        <div class="main2">
<form method="post" onsubmit="returnshowAlert()">


                <?php
                    error_reporting(E_ALL);
                    if (isset($_REQUEST["submit"])){
                        $subject1 = $_REQUEST["subject1"];
                        $teacher1 = trim(addslashes($_REQUEST["teacher1"]));
                        $principal1 = trim(addslashes($_REQUEST["principal1"]));
                        $student = trim(addslashes($_REQUEST["student"]));
                        $st = $_REQUEST["st"];
                        $met = $_REQUEST["met"];
                        $tam = $_REQUEST["tam"];
                        $total1=$st+$met+$tam;
                    

                        
                    if ($total1 >= 70 && $total1 <=100){
                        $grade1 = "A";
                        $remark1 = "Excellent";
                    }
                    else if ($total1 >= 60){
                        $grade1 = "B";
                        $remark1 = "Very Good";
                    }
                    else if ($total1 >= 50){
                        $grade1 = "c";
                        $remark1 = "Good";
                    }
                    else if ($total1 >= 40){
                        $grade1 = "D";
                        $remark1 = "Pass";
                    }  
                    else if ($total1 >= 0 && $total1 <= 39){
                        $grade1 = "F";
                        $remark1 = "Fail";
                    }
                    else{
                        $grade1 = "Invalid Score";
                        $remark1 = "Invalid Score";
                    }
                    

                     $subject2 = $_REQUEST["subject2"];
                        $teacher1 = trim(addslashes($_REQUEST["teacher1"]));
                        $principal1 = trim(addslashes($_REQUEST["principal1"]));
                        $student = trim(addslashes($_REQUEST["student"]));
                        $est = $_REQUEST["est"];
                        $mest = $_REQUEST["mest"];
                        $xam = $_REQUEST["xam"];
                        $total2=$est+$mest+$xam;
                    

                        
                    if ($total2 >= 70 && $total2 <=100){
                        $grade2 = "A";
                        $remark2 = "Excellent";
                    }
                    else if ($total2 >= 60){
                        $grade2 = "B";
                        $remark2 = "Very Good";
                    }
                    else if ($total2 >= 50){
                        $grade2 = "c";
                        $remark2 = "Good";
                    }
                    else if ($total2 >= 40){
                        $grade2 = "D";
                        $remark2 = "Pass";
                    }  
                    else if ($total2 >= 0 && $total2 <= 39){
                        $grade2 = "F";
                        $remark2 = "Fail";
                    }
                    else{
                        $grade2 = "Invalid Score";
                        $remark2 = "Invalid Score";
                    }



                        $subject3 = $_REQUEST["subject3"];
                        $teacher1 = trim(addslashes($_REQUEST["teacher1"]));
                        $principal1 = trim(addslashes($_REQUEST["principal1"]));
                        $student = trim(addslashes($_REQUEST["student"]));
                        $eac = $_REQUEST["eac"];
                        $rizz = $_REQUEST["rizz"];
                        $izt = $_REQUEST["izt"];
                        $total3=$eac+$rizz+$izt;
                    

                        
                    if ($total3 >= 70 && $total3 <=100){
                        $grade3 = "A";
                        $remark3 = "Excellent";
                    }
                    else if ($total3 >= 60){
                        $grade3 = "B";
                        $remark3 = "Very Good";
                    }
                    else if ($total3 >= 50){
                        $grade3 = "c";
                        $remark3 = "Good";
                    }
                    else if ($total3 >= 40){
                        $grade3 = "D";
                        $remark3 = "Pass";
                    }  
                    else if ($total3 >= 0 && $total3 <= 39){
                        $grade3 = "F";
                        $remark3 = "Fail";
                    }
                    else{
                        $grade3 = "Invalid Score";
                        $remark3 = "Invalid Score";
                    }



                        $subject4 = $_REQUEST["subject4"];
                        $teacher1 = trim(addslashes($_REQUEST["teacher1"]));
                        $principal1 = trim(addslashes($_REQUEST["principal1"]));
                        $student = trim(addslashes($_REQUEST["student"]));
                        $risa = $_REQUEST["risa"];
                        $ris = $_REQUEST["ris"];
                        $pec = $_REQUEST["pec"];
                        $total4=$risa+$ris+$pec;
                    

                        
                    if ($total4 >= 70 && $total4 <=100){
                        $grade4 = "A";
                        $remark4 = "Excellent";
                    }
                    else if ($total4 >= 60){
                        $grade4 = "B";
                        $remark4 = "Very Good";
                    }
                    else if ($total4 >= 50){
                        $grade4 = "c";
                        $remark4 = "Good";
                    }
                    else if ($total4 >= 40){
                        $grade4 = "D";
                        $remark4 = "Pass";
                    }  
                    else if ($total4 >= 0 && $total4 <= 39){
                        $grade4 = "F";
                        $remark4 = "Fail";
                    }
                    else{
                        $grade4 = "Invalid Score";
                        $remark4 = "Invalid Score";
                    }



                        $subject5 = $_REQUEST["subject5"];
                        $teacher1 = trim(addslashes($_REQUEST["teacher1"]));
                        $principal1 = trim(addslashes($_REQUEST["principal1"]));
                        $student = trim(addslashes($_REQUEST["student"]));
                        $pero = $_REQUEST["pero"];
                        $ero = $_REQUEST["ero"];
                        $euro = $_REQUEST["euro"];
                        $total5=$pero+$ero+$euro;
                    

                        
                    if ($total5 >= 70 && $total5 <=100){
                        $grade5 = "A";
                        $remark5 = "Excellent";
                    }
                    else if ($total5 >= 60){
                        $grade5 = "B";
                        $remark5 = "Very Good";
                    }
                    else if ($total5 >= 50){
                        $grade5 = "c";
                        $remark5 = "Good";
                    }
                    else if ($total5 >= 40){
                        $grade5 = "D";
                        $remark5 = "Pass";
                    }  
                    else if ($total5 >= 0 && $total5 <= 39){
                        $grade5 = "F";
                        $remark5 = "Fail";
                    }
                    else{
                        $grade5 = "Invalid Score";
                        $remark5 = "Invalid Score";
                    }
                    


                       
                    }


                ?>


                <h2 id="greet"></h2>


               <input type="text" placeholder="Student's Name" id="student1" name="student" required oninput="bag()"> <br><br>
                <select name="lass" id="lass" onchange="love()">
                    <option value="">--Select Class--</option>
                        <?php
                            $lasslist = "JSS1, JSS2, JSS3, SS1, SS2, SS3";
                            $arrlass = explode (",", $lasslist);
                            $countlass = count ($arrlass);
                            $maincount = $countlass - 1;

                            for ($lass=0; $lass <= $maincount; $lass++){
                                echo "<option value='$arrlass[$lass]'>$arrlass[$lass]</option>";
                            }
                        ?>
                </select> <br><br>

                <select name="subject1" id="ject" required onchange="cal()">
                    <option value="">--Select Subject1--</option>
                        <?php
                            $subjectlist = "Mathematics, English, Chemistry, Biology, Physics";
                            $arrsubject1 = explode(",", $subjectlist);
                            $countsubject1 = count ($arrsubject1);
                            $maincount = $countsubject1 - 1;

                            for ($x = 0; $x <= $maincount; $x++){
                                echo "<option value='$arrsubject1[$x]'>$arrsubject1[$x]</option>";
                            }
                        ?>
                </select> 
                        <input type="number" name="st" id="st" placeholder="Test 1" title="Enter student's first test score" oninput="cal()">
                        <input type="number" name="met" id="met" placeholder="Test 2" title="Enter student's second test score" oninput="cal()">
                        <input type="number" name="tam" id="tam" placeholder="Exam" title="Enter student's exam score" oninput="cal()">
                        <input type="number" name="total1" id="rtotal11" placeholder="Total" title="Total Score" oninput = "cal()"><br><br>
                        
                <select name="subject2" id="rect" onchange="cala()">
                    <option value="">--Select Subject2--</option>
                        <?php
                            $subjectlist = "Mathematics, English, Chemistry, Biology, Physics";
                            $arrsubject2 = explode(",", $subjectlist);
                            $countsubject2 = count ($arrsubject2);
                            $maincount = $countsubject2 - 1;

                            for ($x = 0; $x <= $maincount; $x++){
                                echo "<option value='$arrsubject2[$x]'>$arrsubject2[$x]</option>";
                            }
                        ?>
                </select>
                        <input type="number" name="est" id="est" placeholder="Test 1" title="Enter student's first test score" oninput="cala()">
                        <input type="number" name="mest" id="mest" placeholder="Test 2" title="Enter student's second test score" oninput="cala()">
                        <input type="number" name="xam" id="xam" placeholder="Exam" title="Enter student's exam score" oninput="cala()">
                        <input type="number" name="total2" id="rtotal22" placeholder="Total" title="Total Score" oninput="cala()"><br><br>
                 <select name="subject3" id="bect" onchange="calb()">
                    <option value="">--Select Subject3--</option>
                        <?php
                            $subjectlist = "Mathematics, English, Chemistry, Biology, Physics";
                            $arrsubject3 = explode(",", $subjectlist);
                            $countsubject3 = count ($arrsubject3);
                            $maincount = $countsubject3 - 1;

                            for ($x = 0; $x <= $maincount; $x++){
                                echo "<option value='$arrsubject3[$x]'>$arrsubject3[$x]</option>";
                            }
                        ?>
                </select> 
                        <input type="number" name="eac" id="eac" placeholder="Test 1" title="Enter student's first test score" oninput="calb()">
                        <input type="number" name="rizz" id="rizz" placeholder="Test 2" title="Enter student's second test score" oninput="calb()">
                        <input type="number" name="izt" id="izt" placeholder="Exam" title="Enter student's exam score" oninput="calb()">
                        <input type="number" name="total3" id="rtotal33" placeholder="Total" title="Total Score" oninput="calb()"><br><br>
                <select name="subject4" id="mect" onchange="calc()">
                    <option value="">--Select Subject4--</option>
                        <?php
                            $subjectlist = "Mathematics, English, Chemistry, Biology, Physics";
                            $arrsubject4 = explode(",", $subjectlist);
                            $countsubject4 = count ($arrsubject4);
                            $maincount = $countsubject4 - 1;

                            for ($x = 0; $x <= $maincount; $x++){
                                echo "<option value='$arrsubject4[$x]'>$arrsubject4[$x]</option>";
                            }
                        ?>
                </select> 
                        <input type="number" name="risa" id="risa" placeholder="Test 1" title="Enter student's first test score" oninput="calc()">
                        <input type="number" name="ris" id="ris" placeholder="Test 2" title="Enter student's second test score" oninput="calc()">
                        <input type="number" name="pec" id="pec" placeholder="Exam" title="Enter student's exam score" oninput="calc()">
                        <input type="number" name="total4" id="rtotal44" placeholder="Total" title="Total Score" oninput="calc()"><br><br>
                <select name="subject5" id="sect" onchange="cald()">
                    <option value="">--Select Subject5--</option>
                        <?php
                            $subjectlist = "Mathematics, English, Chemistry, Biology, Physics";
                            $arrsubject5 = explode(",", $subjectlist);
                            $countsubject5 = count ($arrsubject5);
                            $maincount = $countsubject5 - 1;

                            for ($x = 0; $x <= $maincount; $x++){
                                echo "<option value='$arrsubject5[$x]'>$arrsubject5[$x]</option>";
                            }
                        ?>
                </select> 
                        <input type="number" name="pero" id="pero" placeholder="Test 1" title="Enter student's first test score" oninput="cald()">
                        <input type="number" name="ero" id="ero" placeholder="Test 2" title="Enter student's second test score" oninput="cald()">
                        <input type="number" name="euro" id="euro" placeholder="Exam" title="Enter student's exam score" oninput="cald()">
                        <input type="number" name="total5" id="rtotal55" placeholder="Total" title="Total Score" oninput="cald()"><br><br>


                        <label for="teacher1">Class Teacher's Remark</label> <br>
                        <input type="text" name="teacher1" id="teacher1" oninput="mark1()" > <br><br>

                        <label for="principal1">Principal's Remark</label> <br>
                        <input type="text" name="principal1" id="principal1" oninput="mark2()" ><br>
                
                        <button type="submit" name="submit" onclick="returnconfirm();">Check Result</button>
        
</form>
        </div>
            <div class="main3">

                <input type="text" placeholder="Student's Name" id="student2" name="student" 
                oninput="bag()" required value="<?php if (isset($_REQUEST['submit'])) echo htmlspecialchars ($_REQUEST['student']); ?>" readonly >
 <br>

                 <input type="text" name="lass" id="rlass" readonly oninput="love()" value="<?php if (isset($_REQUEST['submit'])) echo htmlspecialchars ($_REQUEST['lass']); ?>" >
                <table border="1" cellpadding="5" class="ding">

                    <tr>
                        <th>Subject</th>
                        <th>Test 1</th>
                        <th>Test 2</th>
                        <th>Exam</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>
                        <?php

                        // $st = $met = $tam = $total1 = $grade1 = $remark1 = "";
                        if (isset($_REQUEST["submit"])){
                    echo "<tr>";
                       echo "<td>".($subject1)."</td>";
                       echo "<td>".($st)."</td>";
                       echo "<td>".($met)."</td>";
                       echo "<td>".($tam)."</td>";
                       echo "<td>".($total1)."</td>";
                       echo "<td>".($grade1)."</td>";
                       echo "<td>".($remark1)."</td>";
                    
                    echo "</tr>";

                    echo "<tr>";
                       echo "<td>".($subject2)."</td>";
                       echo "<td>".($est)."</td>";
                       echo "<td>".($mest)."</td>";
                       echo "<td>".($xam)."</td>";
                       echo "<td>".($total2)."</td>";
                       echo "<td>".($grade2)."</td>";
                       echo "<td>".($remark2)."</td>";
                    
                    echo "</tr>";


                    echo "<tr>";
                       echo "<td>".($subject3)."</td>";
                       echo "<td>".($eac)."</td>";
                       echo "<td>".($rizz)."</td>";
                       echo "<td>".($izt)."</td>";
                       echo "<td>".($total3)."</td>";
                       echo "<td>".($grade3)."</td>";
                       echo "<td>".($remark3)."</td>";
                    
                    echo "</tr>";



                    echo "<tr>";
                       echo "<td>".($subject4)."</td>";
                       echo "<td>".($risa)."</td>";
                       echo "<td>".($ris)."</td>";
                       echo "<td>".($pec)."</td>";
                       echo "<td>".($total4)."</td>";
                       echo "<td>".($grade4)."</td>";
                       echo "<td>".($remark4)."</td>";
                    
                    echo "</tr>";



                    echo "<tr>";
                       echo "<td>".($subject5)."</td>";
                       echo "<td>".($pero)."</td>";
                       echo "<td>".($ero)."</td>";
                       echo "<td>".($euro)."</td>";
                       echo "<td>".($total5)."</td>";
                       echo "<td>".($grade5)."</td>";
                       echo "<td>".($remark5)."</td>";
                    
                    echo "</tr>";
                    
       



       

                        }
                    
                    
                   

                    ?>
                </table>

                        

                    <label for="rteacher1" id="tea">Class Teacher's Remark</label> <br>
                    <input type="text" name="teacher1" id="rteacher1" readonly oninput="mark1()" value="<?php if (isset($_REQUEST['submit'])) echo htmlspecialchars ($_REQUEST['teacher1']); ?>" > <br><br>

                        <label for="rprincipal1" id="pal">Principal's Remark</label> <br>
                        <input type="text" name="principal1" id="rprincipal1" readonly oninput="mark2()" value="<?php if (isset($_REQUEST['submit'])) echo htmlspecialchars ($_REQUEST['principal1']); ?>" >
                
            </div>
    </div>
    <script type="text/javascript">
        function cal() {
            let ject = document.getElementById("ject").value;
            

            let st = document.getElementById("st").value;
            

            let met = document.getElementById("met").value;
               

            let tam = document.getElementById("tam").value;
            
            
            let total1 = Number(st) + Number(met) + Number(tam);
            // document.getElementById("rtotal1").innerHTML = total1;
            document.getElementById("rtotal11").value = total1;

            // if (total1 >= 70 && total1 <= 100) {
            //     document.getElementById("rgrade1").innerHTML = "A";
            //     document.getElementById("rremark1").innerHTML = "Execellent";
            

            // } else if (total1 >=60 && total1 <=69){

            //     document.getElementById("rgrade1").innerHTML = "B";
            //     document.getElementById("rremark1").innerHTML = "Good";

            // } else if (total1 >=50 && total1 <=59){

            //     document.getElementById("rgrade1").innerHTML = "C";
            //     document.getElementById("rremark1").innerHTML = "Credit";

            // } else if (total1 >=45 && total1 <=49){

            //     document.getElementById("rgrade1").innerHTML = "D";
            //     document.getElementById("rremark1").innerHTML = "Pass";

            // } else if (total1 >=40 && total1 <=44){

            //     document.getElementById("rgrade1").innerHTML = "E";
            //     document.getElementById("rremark1").innerHTML = "Weak Pass";

            // }  else if (total1 >=0 && total1 <=39){

            //     document.getElementById("rgrade1").innerHTML = "F";
            //     document.getElementById("rremark1").innerHTML = "Fail";

            // }  else if (total1 <=0){

            //     document.getElementById("rgrade1").innerHTML = "Invalid Score";
            //     document.getElementById("rremark1").innerHTML = "Invalid Score";
            // }

        }
        function cala() {
            let rect = document.getElementById("rect").value;
            

            let est = document.getElementById("est").value;
            

            let mest = document.getElementById("mest").value;
               

            let xam = document.getElementById("xam").value;
           
            
            let total2 = Number(est) + Number(mest) + Number(xam);
            // document.getElementById("rtotal2").innerHTML = total2;
            document.getElementById("rtotal22").value = total2;

            // if (total2 >= 70 && total2 <= 100) {
            //     document.getElementById("rgrade2").innerHTML = "A";
            //     document.getElementById("rremark2").innerHTML = "Execellent";
            

            // } else if (total2 >=60 && total2 <=69){

            //     document.getElementById("rgrade2").innerHTML = "B";
            //     document.getElementById("rremark2").innerHTML = "Good";

            // } else if (total2 >=50 && total2 <=59){

            //     document.getElementById("rgrade2").innerHTML = "C";
            //     document.getElementById("rremark2").innerHTML = "Credit";

            // } else if (total2 >=45 && total2 <=49){

            //     document.getElementById("rgrade2").innerHTML = "D";
            //     document.getElementById("rremark2").innerHTML = "Pass";

            // } else if (total2 >=40 && total2 <=44){

            //     document.getElementById("rgrade2").innerHTML = "E";
            //     document.getElementById("rremark2").innerHTML = "Weak Pass"; 

            // }  else if (total2 >=0 && total2 <=39){

            //     document.getElementById("rgrade2").innerHTML = "F";
            //     document.getElementById("rremark2").innerHTML = "Fail";

            // }  else if (total2 <=0){

            //     document.getElementById("rgrade2").innerHTML = "Invalid Score";
            //     document.getElementById("rremark2").innerHTML = "Invalid Score";
            // }

        }
        function calb() {
            let bect = document.getElementById("bect").value;
            

            let eac = document.getElementById("eac").value;
        

            let rizz = document.getElementById("rizz").value;
              

            let izt = document.getElementById("izt").value;
           
            
            let total3 = Number(eac) + Number(rizz) + Number(izt);
            // document.getElementById("rtotal3").innerHTML = total3;
            document.getElementById("rtotal33").value = total3;

            // if (total3 >= 70 && total3 <= 100) {
            //     document.getElementById("rgrade3").innerHTML = "A";
            //     document.getElementById("rremark3").innerHTML = "Execellent";
            

            // } else if (total3 >=60 && total3 <=69){

            //     document.getElementById("rgrade3").innerHTML = "B";
            //     document.getElementById("rremark3").innerHTML = "Good";

            // } else if (total3 >=50 && total3 <=59){

            //     document.getElementById("rgrade3").innerHTML = "C";
            //     document.getElementById("rremark3").innerHTML = "Credit";
         

            // } else if (total3 >=45 && total3 <=49){

            //     document.getElementById("rgrade3").innerHTML = "D";
            //     document.getElementById("rremark3").innerHTML = "Pass";

            // } else if (total3 >=40 && total3 <=44){

            //     document.getElementById("rgrade3").innerHTML = "E";
            //     document.getElementById("rremark3").innerHTML = "Weak Pass";

            // }  else if (total3 >=0 && total3 <=39){

            //     document.getElementById("rgrade3").innerHTML = "F";
            //     document.getElementById("rremark3").innerHTML = "Fail";

            // }  else if (total3 <=0){

            //     document.getElementById("rgrade3").innerHTML = "Invalid Score";
            //     document.getElementById("rremark3").innerHTML = "Invalid Score";
            // }

        }
        function calc() {
            let mect = document.getElementById("mect").value;
            

            let risa = document.getElementById("risa").value;
           

            let ris = document.getElementById("ris").value;
           

            let pec = document.getElementById("pec").value;
         
            
            let total4 = Number(risa) + Number(ris) + Number(pec);
            // document.getElementById("rtotal4").innerHTML = total4;
            document.getElementById("rtotal44").value = total4;

            // if (total4 >= 70 && total4 <= 100) {
            //     document.getElementById("rgrade4").innerHTML = "A";
            //     document.getElementById("rremark4").innerHTML = "Execellent";
            

            // } else if (total4 >=60 && total4 <=69){

            //     document.getElementById("rgrade4").innerHTML = "B";
            //     document.getElementById("rremark4").innerHTML = "Good";

            // } else if (total4 >=50 && total4 <=59){

            //     document.getElementById("rgrade4").innerHTML = "C";
            //     document.getElementById("rremark4").innerHTML = "Credit";

            // }  else if (total4 >=45 && total4 <=49){

            //     document.getElementById("rgrade4").innerHTML = "D";
            //     document.getElementById("rremark4").innerHTML = "Poor";

            // } else if (total4 >=40 && total4 <=44){

            //     document.getElementById("rgrade4").innerHTML = "E";
            //     document.getElementById("rremark4").innerHTML = "Weak Pass";

            // }  else if (total4 >=0 && total4 <=39){

            //     document.getElementById("rgrade4").innerHTML = "F";
            //     document.getElementById("rremark4").innerHTML = "Fail";
    

            // }  else if (total4 <=0){

            //     document.getElementById("rgrade4").innerHTML = "Invalid Score";
            //     document.getElementById("rremark4").innerHTML = "Invalid Score";
            // }

        }
        function cald() {
            let sect = document.getElementById("sect").value;
        

            let pero = document.getElementById("pero").value;
          

            let ero = document.getElementById("ero").value;
               

            let euro = document.getElementById("euro").value;
          
            
            let total5 = Number(pero) + Number(ero) + Number(euro);
            // document.getElementById("rtotal5").innerHTML = total5;
            document.getElementById("rtotal55").value = total5;

            // if (total5 >= 70 && total5 <= 100) {
            //     document.getElementById("rgrade5").innerHTML = "A";
            //     document.getElementById("rremark5").innerHTML = "Execellent";
            

            // } else if (total5 >=60 && total5 <=69){

            //     document.getElementById("rgrade5").innerHTML = "B";
            //     document.getElementById("rremark5").innerHTML = "Good";

            // } else if (total5 >=50 && total5 <=59){

            //     document.getElementById("rgrade5").innerHTML = "c";
            //     document.getElementById("rremark5").innerHTML = "Credit";


            // } else if (total5 >=45 && total5 <=49){

            //     document.getElementById("rgrade5").innerHTML = "D";
            //     document.getElementById("rremark5").innerHTML = "Pass";
                
            //     } else if (total5 >=40 && total5 <=44){

            //     document.getElementById("rgrade5").innerHTML = "E";
            //     document.getElementById("rremark5").innerHTML = "Weak Pass";

            // }  else if (total5 >=0 && total5 <=39){

            //     document.getElementById("rgrade5").innerHTML = "F";
            //     document.getElementById("rremark5").innerHTML = "Fail";

            // }  else if (total5 <=0){

            //     document.getElementById("rgrade5").innerHTML = "Invalid Score";
            //     document.getElementById("rremark5").innerHTML = "Invalid Score";
            // }

        }

        // function mark1() {
        //     let teacher1 = document.getElementById("teacher1").value;
        //     document.getElementById("rteacher1").value = teacher1;
        // }
        // function mark2() {
        //     let principal1 = document.getElementById("principal1").value;
        //     document.getElementById("rprincipal1").value = principal1;
        // }
        
        // function bag(){
        //     let studentName = document.getElementById("student1").value;
        //     document.getElementById("student2").value = studentName;
        // }

        // function love() {
        //     let lass= document.getElementById("lass").value;
        //     document.getElementById("rlass").value = lass;
        // }




        let hour=new Date().getHours();
        if (hour>= 0 && hour < 12){
            document.getElementById("greet").innerHTML="Good Morning";
        }
        else if (hour>= 12 && hour< 16){
            document.getElementById("greet").innerHTML="Good Afternoon";
        }
        else{
            document.getElementById("greet").innerHTML="Good Evening";
        }

        
        function returnconfirm() {
            return confirm("Are you sure to submit this form");
        }

        

        



    </script>




</body>
</html>