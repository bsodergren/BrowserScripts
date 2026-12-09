<?php use Polyfony\Request;

?>

<ol class="breadcrumb" style="margin:0;padding-left:45px;border-radius:0;">

	<li class="breadcrumb-item ">
		<a href="/" >Index</a>
	</li>

	<?php if (Polyfony\Router::getCurrentRoute()->name == 'demo') { ?>

		<li class="breadcrumb-item">
			<a href="/demo/">Demo</a>
		</li>

		<?php if (Request::get('category', null)) { ?>
			<li class="breadcrumb-item active">
				<?php /* This is only safe because of the route's category restrictions */ ?>
				<?php echo ucfirst(Request::get('category', null)); ?>
			</li>
		<?php } ?>

	<?php } ?>

</ol>

<?php echo Bootstrap\Alert::flash(); ?>
