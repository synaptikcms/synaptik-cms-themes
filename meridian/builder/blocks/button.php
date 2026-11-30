<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<p class="mr-actions"><?php echo mr_btn($blk['label'], $blk['url'], $blk['style'] === 'outline' ? 'outline' : 'primary'); ?></p>
