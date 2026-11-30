<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<div class="mr-spacer mr-spacer--<?php echo in_array($blk['size'], ['s', 'l'], true) ? $blk['size'] : 'm'; ?>" aria-hidden="true"></div>
