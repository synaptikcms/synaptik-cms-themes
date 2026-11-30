<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
?>
<figure class="mr-voice"><blockquote><p><?php echo hsc($blk['text']); ?></p></blockquote><?php if ($blk['author'] !== ''): ?><figcaption><strong><?php echo hsc($blk['author']); ?></strong></figcaption><?php endif; ?></figure>
