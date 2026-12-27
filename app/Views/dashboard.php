<?php
requireFile(dirname(__DIR__) . '/Views/sessionstart.php');

$GLOBALS['css'] = ["css/dashboard.css"];

requireFile(dirname(__DIR__) . '/Views/headerandnavbar.php');

requireFile(dirname(__DIR__) . '/Filters/IsLoggedIn.php');

IsLoggedIn(false);
?>

<div class="content">
    <div class="intro">
        <h1>Dashboard</h1>

        <div class="contact">
            <div>
                <img src="images/contacts.png" alt="Show Contacts">
                <br>
                <a href="show" target="_self">Show Contacts</a>
            </div>

            <div>
                <img src="images/add.png" alt="Add Contacts">
                <br>
                <a href="add" target="_self">Add Contacts</a>
            </div>

            <div>
                <img src="images/filter.png" alt="Filter Contacts">
                <br>
                <a href="filter" target="_self">Filter Contacts</a>
            </div>

            <div>
                <img src="images/search.png" alt="Search Contacts">
                <br>
                <a href="search" target="_self">Search Contacts</a>
            </div>
        </div>
    </div>
</div>
</div>

<?php requireFile(dirname(__DIR__) . '/Views/footer.php'); ?>
