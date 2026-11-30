<section class="mr-pagehead">
    <div class="mr-wrap">
        <?php echo mr_breadcrumb($trail ?? []); ?>
        <?php if (!empty($eyebrow)): ?><p class="mr-eyebrow"><?php echo hsc($eyebrow); ?></p><?php endif; ?>
        <h1 class="mr-pagehead-title"><?php echo hsc($title ?? ''); ?></h1>
        <?php if (!empty($lead)): ?><p class="mr-lead"><?php echo hsc($lead); ?></p><?php endif; ?>
        <?php if (!empty($meta)): ?>
        <p class="mr-pagehead-meta">
            <?php foreach ($meta as $mr_i => $mr_part): ?><?php echo $mr_i ? '<span aria-hidden="true">·</span>' : ''; ?><span><?php echo hsc($mr_part); ?></span><?php endforeach; ?>
        </p>
        <?php endif; ?>
    </div>
</section>
