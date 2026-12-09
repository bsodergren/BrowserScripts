<?php
use Polyfony\Locales;
use Polyfony\Format;
use Polyfony\Request;
use Polyfony\Config;
use Polyfony\Security;
use Polyfony\Exception;

?>
<style type="text/css">
	.row {
		padding-top: 2em;
	}
	.card {
		margin-top: 20px;
		display: none;
		line-height: 24px;
	}
	code strong {
		font-weight: bold;
	}
	#trace,
	#dump {
		display: none;
	}
	.buttons {
		margin-top: 20px;
	}
	.card {
		font-family: monospace;
		font-size: 14px;
	}
</style>
<div class="container-fluid">

	<div class="row justify-content-center" >

		<div class="col-12 col-sm-12 col-md-10 col-lg-8">

			<h1>

				<span class="<?php echo $icon; ?>"></span>
				<?php echo Format::htmlSafe(Locales::get($message)); ?>

			</h1>

			<?php if ($requires_attention) { ?>

			<code>
				<strong>
					@line <?php echo Format::htmlSafe($line); ?>
				</strong>
				in <?php echo Format::htmlSafe($file); ?>
			</code>

			<div class="buttons">

				<div class="btn-group">

					<a
					href="#report-incident"
					class="btn btn-warning"
					onclick="reportIncident()">

						<span class="fa fa-envelope"></span>
						<?php echo Locales::get('Send_event_to_tech_support'); ?>

					</a>

					<a
					href="#techical-details"
					class="btn btn-light"
					onclick="$('#trace').toggle(250);">

						<span class="fa fa-caret-down"></span>
						<?php echo Locales::get('Technical_details'); ?>

					</a>

				</div>

			</div>

			<div
			class="card"
			id="trace">
				<?php echo $html_trace; ?>
			</div>

<textarea id="dump">
Error : <?php echo Format::htmlSafe($message); ?>

Code : <?php echo Format::htmlSafe($code); ?>

Date : <?php echo date('r'); ?>
URL : <?php echo Format::htmlSafe(Request::getUrl()); ?>

Method : <?php echo Request::isPost() ? 'POST' : 'GET'; ?>

REFERER : <?php echo Format::htmlSafe(Request::server('HTTP_REFERER', 'None')); ?>

Domain : <?php echo Format::htmlSafe(Config::get('router', 'domain')); ?>

Agent : <?php echo Format::htmlSafe(Request::server('HTTP_USER_AGENT')); ?>

IP : <?php echo Format::htmlSafe(Request::server('REMOTE_ADDR')); ?>

Protocol : <?php echo Format::htmlSafe(Request::getProtocol()); ?>

User : <?php echo Format::htmlSafe(! Security::isAuthenticated() ?: Security::getAccount()->get('login')); ?>

Trace :
<?php echo Format::htmlSafe($string_trace); ?>
</textarea>
<?php } ?>
<script type="text/javascript">
function reportIncident() {

	var link = "mailto:"+'<?php echo Config::get('mail', 'tech_support_mail'); ?>'
	+ "?subject=" + escape("Exception (<?php echo Config::get('router', 'domain'); ?>) - <?php echo Format::htmlSafe($message); ?>")
	+ "&body=" + escape(document.getElementById('dump').value);

	window.location.href = link;

}
</script>
		</div>
	</div>
</div>
