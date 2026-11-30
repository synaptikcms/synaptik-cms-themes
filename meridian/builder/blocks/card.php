<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
$href = mr_link($blk['url']);
$tag = $href !== '' ? 'a' : 'div';
?>
<<?php echo $tag; ?> class="mr-service"<?php echo $href !== '' ? ' href="' . hsc($href) . '"' : ''; ?>>
    <?php if ($blk['icon'] !== ''): ?><span class="mr-service-icon"><?php echo mr_icon($blk['icon']); ?></span><?php endif; ?>
    <h3 class="mr-h4"><?php echo hsc($blk['title']); ?></h3>
    <p><?php echo hsc($blk['text']); ?></p>
</<?php echo $tag; ?>>
