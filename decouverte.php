<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Pack Assistance RH — Découverte', "Le Pack Assistance RH NexRaiz vous écoute, vous rassure et vous guide pas à pas face à une difficulté professionnelle, en toute confidentialité.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<?php render_stepper('assistance', 1); ?>
<div id="pack-world"></div>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/pack-journey.js"></script>
<script>
renderPackWorld(0, <?php echo json_encode(step_url(2, 'assistance')); ?>);
</script>
<?php render_footer(); ?>
