<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php

$waterStep = 50;

?>

<body>
    <form action="" method="post">
        <label for="">скільки чаю
            <input type="range" name="tea" value="50" min="<?= $waterStep ?>" max="1000" step="<?= $waterStep ?>" oninput="this.nextElementSibling.value = this.value">
            <output><?= $waterStep ?></output>
        </label>
        <label for="">скільки цукру
            <input type="range" name="sugar" value="1" min="0" max="10" step="1" oninput="this.nextElementSibling.value = this.value">
            <output>0</output>
        </label>
        <label for="">міцність чаю
            <select name="power" id="">
                <option value="10">слабкий</option>
                <option value="20">середній</option>
                <option value="30">міцний</option>
            </select>
        </label>
        <button type="submit">submit</button>
    </form>
</body>

</html>

<?php

if (isset($_POST['tea']) && isset($_POST['sugar']) && isset($_POST['power'])) {
    $maxCupAmount = 250;
    $teaAmount = 0;     //налито в чашці
    $sugarAmount = 0;   //цукор в чашці
    $tea = $_POST['tea'];       //чаю замовили
    $sugar = $_POST['sugar'];   //цукру замовили
    $power = $_POST['power'];   //міцність чаю 
    $powerAmount = 0;   //час тримання пакєту в чашці
    echo "замовили $tea мл чаю <br>";
    echo "замовили $sugar ложок цукру <br>";

    //1000ml => 10
    //50ml => 0.5
    // 50 * 10    / 1000 
    // $tea => $sugar 
    // $waterStep => $sugarStep
    $stepsCount = $tea / $waterStep;    //за скіки кроків налиєм воду 
    $sugarStep = $sugar / $stepsCount;  //цукру за кожен крок
    $powerPerStep = $power / 5;   //час тримання пакєту за крок

    while ($tea > 0) {
        $tea = ($tea - $waterStep);
        $teaAmount = ($teaAmount + $waterStep);
        echo $teaAmount . ' чаю в чашці' . '<br>';
        if ($sugar > 0) {
            $sugar = ($sugar - $sugarStep);
            $sugarAmount = ($sugarAmount + $sugarStep);
            if ($teaAmount == $maxCupAmount || $tea == 0) {
                echo round($sugarAmount, 1) . ' ложок цукру в чашці' . '<br>';
            }
        }
        $powerAmount = ($powerAmount + $powerPerStep);
        if ($teaAmount == $maxCupAmount || $tea == 0) {
            echo 'тримаєм в чашці' . $powerAmount . " секунд <br>";
        }
        if ($teaAmount == $maxCupAmount) {
            echo 'чашка заповнена  <br> <br>';
            $teaAmount = 0;     //імітуєм наливання в нову чашку
            $sugarAmount = 0;
            $powerAmount = 0;
        }
    }
}
?>