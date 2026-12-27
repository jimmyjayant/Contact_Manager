<?php
$GLOBALS['css'] = ["css/logout.css"];
$GLOBALS['js'] = ["script/logout.js"];

requireFile(dirname(__DIR__) . '/Views/headerandnavbar.php');
?>

<div class="content">
    <div class="intro">
        <h1>Logout</h1>

        <div id="status">
            Logging Out, Please wait.....
        </div>
    </div>
</div>
</div>

<?php requireFile(dirname(__DIR__) . '/Views/footer.php'); ?>
