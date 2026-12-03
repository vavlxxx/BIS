<?php
$fields = bis_get_team_education_fields();
$education = array_filter(array_intersect_key($args, $fields), 'strlen');
if (!$education) {
    return;
}
?>
<template data-team-education>
  <section class="team-modal__education">
    <h4>Образование</h4>
    <dl>
      <?php foreach ($fields as $field => $label) : ?>
        <?php if (isset($education[$field])) : ?>
          <dt><?php echo esc_html($label); ?></dt>
          <dd><?php echo esc_html($education[$field]); ?></dd>
        <?php endif; ?>
      <?php endforeach; ?>
    </dl>
  </section>
</template>
