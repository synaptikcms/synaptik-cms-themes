<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
$tag = $blk['level'] === '3' ? 'h3' : 'h2';
?>
<?php if ($blk['eyebrow'] !== ''): ?><p class="mr-eyebrow"><?php echo hsc($blk['eyebrow']); ?></p><?php endif; ?>
<<?php echo $tag; ?> class="<?php echo $tag === 'h3' ? 'mr-h3' : 'mr-h2'; ?>"><?php echo hsc($blk['title']); ?></<?php echo $tag; ?>>
<?php if ($blk['subtitle'] !== ''): ?><p class="mr-lead"><?php echo hsc($blk['subtitle']); ?></p><?php endif; ?>
