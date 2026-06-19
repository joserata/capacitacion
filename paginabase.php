<?php
require 'check_session.php';

$title = 'Encuestas - Sistema UNAL';
include 'includes/header.php';
?>


<div class="container-fluid">

<iframe
    src="escenario.php"
    width="100%"
    height="950"
    style="
        border:none;
        border-radius:12px;
        overflow:hidden;
        box-shadow:0 0 20px rgba(0,0,0,.3);
    ">
</iframe>

</div>

<?php include 'includes/footer.php'; ?>