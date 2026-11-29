<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Pack Classic — Optimisez votre candidature', "Le Pack Classic NexRaiz vous aide à retravailler votre CV, votre lettre de motivation et votre préparation aux entretiens, avec un coach dédié.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<?php render_stepper('classic', 1); ?>
<div id="pack-world"></div>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/pack-journey.js"></script>
<script>
renderPackWorld(1, <?php echo json_encode(step_url(2, 'classic')); ?>);
</script>
<?php render_footer(); ?>
