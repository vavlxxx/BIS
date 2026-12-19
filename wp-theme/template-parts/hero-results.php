<?php $results = $args['results'] ?? bis_get_hero_results(); ?>
<div class="hero-results">
    <p class="hero-results__lead"><?php echo esc_html($results['text']); ?></p>
    <div class="hero-results__grid">
        <?php for ($index = 1; $index <= 4; $index++) : ?>
            <div class="hero-results__metric">
                <strong><?php echo esc_html($results["metric_{$index}_value"]); ?><?php if ($results["metric_{$index}_unit"] !== '') : ?> <small><?php echo esc_html($results["metric_{$index}_unit"]); ?></small><?php endif; ?></strong>
                <span><?php echo esc_html($results["metric_{$index}_label"]); ?></span>
            </div>
        <?php endfor; ?>
        <div class="hero-results__guarantee">
            <strong><?php echo esc_html($results['guarantee_value']); ?></strong>
            <div>
                <h3><?php echo esc_html($results['guarantee_title']); ?></h3>
                <p><?php echo esc_html($results['guarantee_description']); ?></p>
            </div>
        </div>
        <?php for ($index = 1; $index <= 2; $index++) : ?>
            <div class="hero-results__outcome">
                <h3><?php echo esc_html($results["outcome_{$index}_title"]); ?></h3>
                <p><?php echo esc_html($results["outcome_{$index}_description"]); ?></p>
            </div>
        <?php endfor; ?>
    </div>
</div>
