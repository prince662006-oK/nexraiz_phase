<?php
require __DIR__ . '/includes/bootstrap.php';

render_head('Pack Wellbeing — Découverte', "Le Pack Wellbeing NexRaiz vous accompagne pour réduire le stress, améliorer votre bien-être et retrouver une vie plus sereine, au travail comme dans la vie.");
render_top_header();
?>
<style>@import url('marquete/style.css');</style>
<main class="pt-16">
<?php render_stepper('wellbeing', 1); ?>
<div id="pack-world"></div>
</main>
<dialog id="modal">
    <button class="close" onclick="modal.close()" aria-label="Fermer">×</button>
    <div id="modalBody"></div>
</dialog>
<script src="marquete/pack-journey.js"></script>
<script src="marquete/wellbeing-journey.js"></script>
<script>
renderWellbeingWorld(<?php echo json_encode(step_url(2, 'wellbeing')); ?>);
</script>
<?php render_footer(); ?>
