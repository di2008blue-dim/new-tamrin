<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moveno</title>

    <link href="style.css" rel="stylesheet" type="text/css">

</head>
<body dir="rtl">



<header>
    <h1>MOVENO</h1>
</header>


<?php
    $subs=[
       '1' => 'هیجانی',
       '2' => 'ترسناک',
       '3' => 'فانتزی',
       '4' => 'درام',
];
    $films=[
        ['bname' => 'Edge of Tomorrow</br>لبه ی فردا', 'cover' => 'B1.jpg'],
        ['bname' => 'Deadpool</br>ددپول', 'cover' => 'B2.jpg'],
        ['bname' => 'The Fall Guy</br>مرد ساده لوح', 'cover' => 'B3.jpg'],
        ['bname' => 'Avengers Infinity War</br>انتقام جویان', 'cover' => 'B4.jpg'],
        ['bname' => 'Aline:Romulus</br>بیگانه:رومولوس', 'cover' => 'B5.jpg'],
        ['bname' => 'Inception</br>تلقین', 'cover' => 'B6.jpg'],
]; 
?>

<?php
foreach($subs as $sid => $sname){ ?>
<a class="sub" href=""><?=$sname?></a>
<?php } ?>

</br>
</br>

<h3>معرفی فیلم ها</h3>

<div class="content">
    <?php
    foreach($films as $film) { ?>

<div class="box">
<img src="image/<?=$film['cover']?>">

<strong><?=$film['bname']?></strong>

</div>
<?php } ?>
</div>


</body>
</html>