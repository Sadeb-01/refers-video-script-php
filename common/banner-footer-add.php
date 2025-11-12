<?php 
require_once 'includes/init.php';
$adds = fetching_adds_data_admin();
?>
<?php echo (!empty($adds) && isset($adds['bottom_add'])) ? $adds['bottom_add'] : ''; ?>