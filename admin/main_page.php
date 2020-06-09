<?php if (!defined('ABSPATH')) exit; ?>
<script type="text/javascript">
	function togglePath() {
		var ftps = document.getElementById("ftps");
		var path = document.getElementById("path");
		var ftpsvideo = document.getElementById("ftps-video");
		var sftpvideo = document.getElementById("sftp-video");
		path.style.display = ftps.checked ? "block" : "none";
		ftpsvideo.style.display = ftps.checked ? "block" : "none";
		sftpvideo.style.display = ftps.checked ? "none" : "block";
	}
</script>
<?php require_once dirname( __FILE__ ) . '/header.php'; ?>
	<div id="wrapper" class="toplevel_page_liquidweb-automated-migration">
		<div class="grid">
			<div class="grid__col grid__col--6-of-12" style= "float: left; width: 50%;">
				<form id="liquidweb_migrate_form" dummy=">" action="<?php echo $this->bvinfo->appUrl(); ?>/home/migrate" onsubmit="document.getElementById('migratesubmit').disabled = true;" style="padding:0 2% 2em 1%;" method="post" name="signup">

					<input type="hidden" name="bvsrc" value="wpplugin" />
					<input type="hidden" name="migrate" value="liquidweb" />
					<?php echo $this->siteInfoTags(); ?>
					<input type='hidden' name='adminurl' value="<?php echo $this->mainUrl() ?>"/>

					<div class="row-fluid" style="padding:0 2% 2em 1%;">
						<div class="span5" style="border-right: 1px solid #EEE; padding-top:1%;">
							<label id='label_email'>Email</label>
							<div class="control-group">
								<div class="controls">
									<input type="text" id="email" name="email" placeholder="ex. user@mydomain.com">
								</div>
							</div>
							<label class="control-label" for="input02">Destination Site URL</label>
							<div class="control-group">
								<div class="controls">
									<input type="text" class="input-large" name="newurl" placeholder="ex. https://example.com">
								</div>
							</div>
							<label class="control-label" for="input02">FTP Type</label>
							<div class="control-group" style="margin-bottom: 2rem;">
								<input type="radio" id="sftp" checked value="sftp" name="type" style="width: 0px;margin-bottom: unset;" onclick="togglePath()">sFTP
								<input type="radio" id="ftps" value="ftps" name="type" style="width: 0px;margin-bottom: unset;" onclick="togglePath()">FTPS
							</div>
							<label class="control-label" for="input02">Host/Server Address</label>
							<div class="control-group">
								<div class="controls">
									<input type="text" class="input-large" name="address" placeholder="ex. 123.456.789.101">
								</div>
							</div>
							<label class="control-label" for="input02">FTP Username</label>
							<div class="control-group">
								<div class="controls">
									<input type="text" class="input-large" placeholder="ex. username" name="username">
								</div>
							</div>
							<label class="control-label" for="input02">FTP Password</label>
							<div class="control-group">
								<div class="controls">
									<input type="password" class="input-large" name="passwd" placeholder="********">
								</div>
							</div>
						<div id="path" style="display: none">
							<label class="control-label" for="input02">Directory Path</label>
							<div class="control-group">
								<div class="controls">
									<input type="text" class="input-large" name="path" placeholder="ex. /var/www/html/">
								</div>
							</div>
						</div>
							<div class="control-group">
									<div class="controls" style="margin-bottom: 20px">
										<input type="checkbox" name="consent" style="width: 10px; margin-bottom: 0px" onchange="document.getElementById('migratesubmit').disabled = !this.checked;" value="1"/>I agree to Blogvault <a href="https://blogvault.net/tos" target="_blank" rel="noopener noreferrer">Terms of Service</a> and <a href="https://blogvault.net/privacy" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
									</div>
							</div>
						</div>
					</div>
					<input type='submit' disabled id='migratesubmit' value='Migrate' class="button button-primary" style="width: 100px;">
				</form>
			</div>
			<div class="grid__col grid__col--6-of-12">
				<div id="sftp-video" style="display: block">
					<iframe width="560" height="315" src="https://www.youtube.com/embed/WgDLHx67_us" frameborder="0" allowfullscreen></iframe>
				</div>
				<div id="ftps-video" style="display: none">
					<iframe width="560" height="315" src="https://www.youtube.com/embed/-uoGC2oTb14" frameborder="0" allowfullscreen></iframe>
				</div>
			</div>
		</div>
	</div> <!-- wrapper ends here -->