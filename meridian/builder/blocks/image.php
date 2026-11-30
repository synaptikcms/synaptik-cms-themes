<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
$src = mr_img_url($blk['src']);
if ($src === '') return;
?>
<figure class="mr-figure"><img src="<?php echo hsc($src); ?>" alt="<?php echo hsc($blk['alt']); ?>" loading="lazy"><?php if ($blk['caption'] !== ''): ?><figcaption><?php echo hsc($blk['caption']); ?></figcaption><?php endif; ?></figure>
