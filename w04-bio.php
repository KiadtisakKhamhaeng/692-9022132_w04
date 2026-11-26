<?php
$pageTitle = "w04-bio";
include 'includes/header.php';
include 'includes/navbar.php';
$user = "Kiadtisak Khamheang";
$program = "Information Technology";
$myURL = "---";
$expected_grade = array(
    array('code' => '9022062-65', 'grade' => 'B+' ),
    array('code' => '9023021-54', 'grade' => 'A' ),
    array('code' => '0265011-65', 'grade' => 'A' ),
    array('code' => '0165007-65', 'grade' => 'B'),
    array('code' => '9022132-65', 'grade' => 'A' ),
    array('code' => '9023121-55', 'grade' => 'B+')
);
?>

<div class="grid md:grid-cols-12 gap-6 items-stretch min-h-[70vh]">
    <div class="md:col-span-12">
        <h1>w04</h1>
        <?php
        echo "User Agent: " . $_SERVER["HTTP_USER_AGENT"] . "<br>";
        echo "Host: " . $_SERVER["HTTP_HOST"] . "<br>";
        echo "SERVER_SOFTWARE: " . $_SERVER["SERVER_SOFTWARE"] . "<br>";
        echo "SCRIPT_FILENAME: " . $_SERVER["SCRIPT_FILENAME"] . "<br>";
        ?>
    </div>

    <div class="md:col-span-12">
        <h2>Name: <?= $user ?></h2>
        <p>Program: <?= $program ?></p>
        <p>URL: <?= $myURL ?></p><br><br><br>

        <figcaption>Expected Grades 2569-2</figcaption>
        <table class="table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expected_grade as $exg) {
                echo '<tr>';
                echo '<th>' . $exg['code'] . '</th>';
                if ($exg['grade'] == 'A') {
                    echo '<th class="bg-green-500 font-bold">' . $exg['grade'] . '</th>';
                } else if ($exg['grade'] == 'D') {
                    echo '<th class="bg-red-500 font-bold">' . $exg['grade'] . '</th>';
                } else {
                    echo '<th>' . $exg['grade'] . '</th>';
                }
                echo '</tr>';
                } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include 'includes/footer.php';
?>