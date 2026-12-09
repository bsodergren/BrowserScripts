<h1>
	Email template number <?php echo $number; ?>
</h1>
<p>
	This is merely a demo template, bellow we iterate on stuff
</p>

<?php foreach (
    $names as $name
) { ?>

	<div class="name">
		<?php echo $name; ?>
	</div>

<?php } ?>