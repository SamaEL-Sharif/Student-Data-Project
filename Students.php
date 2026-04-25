<?php
$students = [
    ['name'=>'Ahmed','grade'=>'95','age'=>'21'],
    ['name'=>'Mohmmed','grade'=>'82','age'=>'22'],
    ['name'=>'Adam','grade'=>'74','age'=>'23'],
    ['name'=>'Omar','grade'=>'66','age'=>'24'],
    ['name'=>'Sama','grade'=>'55','age'=>'25'],
];
function calculateStatus($grade){
    if ($grade>=90){
        return'Excellent';
    }else if ($grade>=80){
        return'Very Good';
    }else if ($grade>=70){
        return'Good';
    }else if ($grade>=60){
        return 'Acceptable';
    }else{
        return 'Fail';
    }
}
$grades = array_column($students,'grade');
$maxGrade=max ($grades);
$minGrade=min ($grades);
$averageGrade= array_sum($grades) / count($students);
$successCount = 0;
foreach($grades as $value){
if ($value >= 60 ){
    $successCount++;
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Data</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f7f9;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px;
    }

    table {
        border-collapse: collapse;
        width: 80%;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background-color: #f1f1f1;  
    }

    mark {
        background-color: #ffd700;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .statistics {
        margin-top: 20px;
        background: #333;
        color: white;
        padding: 20px;
        border-radius: 10px;
        width: 80%;
    }
</style>
</head>
<body>
    <table border='2px'>
    <tr>
    <td><mark>Name</td>
    <td><mark>Grade</td>
    <td><mark>Age</td>
    <td><mark>Evaluation</td>
    </tr>
<?php
foreach ($students as $student){?>
<tr>
<td>
<?php  echo $student ['name']?>
</td>
<td>
<?php echo $student['grade']?>
</td>
<td>
<?php echo $student['age']?>
</td>
<td>
 <?php echo calculateStatus($student['grade']);?>
</td>
</tr>

<?php
}
?>
</table>
<br>
<h3>Student Statistics</h3>
<p><b>Maximum Grade</b> <?php echo $maxGrade; ?></p>
<p><b>Minimum</b> <?php echo $minGrade; ?></p>
<p><b>Average Grade</b> <?php echo number_format($averageGrade, 2); ?></p>
<p><b>Total Success Students</b> <?php echo $successCount; ?> من أصل <?php echo count($students); ?></p>
</body>
</body>
</html>