<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<div <?php echo vpb_attrs($b, 'mr-spacer mr-spacer--' . (in_array($b['size'], ['s', 'l'], true) ? $b['size'] : 'm')); ?> aria-hidden="true"></div>
