<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<div class="mr-prose"><?php echo render_content_html($blk['body'], ['content_format' => 'markdown']); ?></div>
