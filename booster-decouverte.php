<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Pack Booster — Découverte', "Le Pack Booster NexRaiz vous accompagne pour accélérer votre carrière : positionnement, branding, leadership et coaching individuel.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<?php render_stepper('booster', 1); ?>
<div id="pack-world"></div>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/pack-journey.js"></script>
<script>
renderPackWorld(2, <?php echo json_encode(step_url(2, 'booster')); ?>);
</script>
<?php render_footer(); ?>
