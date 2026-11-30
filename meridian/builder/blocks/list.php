<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<ul class="mr-checks"><?php foreach ($blk['bullets'] as $li): ?><li><?php echo hsc($li); ?></li><?php endforeach; ?></ul>
