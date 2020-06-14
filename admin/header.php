<?php

if (!defined('ABSPATH')) exit;
	$_error = null;
	if (array_key_exists('error', $_REQUEST)) {
		$_error = $_REQUEST['error'];
		$open_tag = '<div class="error" style="padding-bottom:0.5%;margin-left:0;"><p>';
		$close_tag = '</p></div>';
		if ($_error == "email") {
			$error_message = $open_tag . 'There is already an account with this email.' . $close_tag;
		} else if ($_error == "blog") {
			$error_message = $open_tag . 'Could not create an account. Please contact <a href="http://blogvault.net/contact/">blogVault Support</a><br />
				<font color="red">NOTE: We do not support automated migration of locally hosted sites.</font>' . $close_tag;
		} else if (($_error == "custom") && isset($_REQUEST['bvnonce']) && wp_verify_nonce($_REQUEST['bvnonce'], "bvnonce")) {
			$error_message = $open_tag . esc_html(base64_decode($_REQUEST['message'])) . $close_tag;
		}
	}
?>

<div class="logo-container" style="padding: 50px 0px 10px 20px; flex:left">
	<a href="https://www.liquidweb.com/" style="padding-right: 20px;"><img src="<?php echo plugins_url($this->getPluginLogo(), __FILE__); ?>" /></a>
	<a href="http://blogvault.net/"><img src="<?php echo plugins_url('../img/logo.png', __FILE__); ?>" /></a>
</div>

<div class="lw-video" style="padding:0 2% 2em 1%;">
	<h1>Migrate My Site to Liquid Web / Nexcess</h1>
	<p>For detailed instructions on how to migrate your site, please visit our Knowledgebase Articles for 
		<a href="https://help.nexcess.net/74095-wordpress/migrating-to-nexcess-with-managed-wordpress-and-managed-woocommerce-hosting">Nexcess</a> or 
		<a href="https://www.liquidweb.com/kb/migrating-to-liquid-web-with-managed-wordpress-portal/">Liquid Web</a>
	</p>
	<p><font size="3">The Liquid Web & Nexcess WP Migrate plugin makes it very easy to migrate your entire site from your previous hosting provider to Liquid Web & Nexcess.
</div>
<?php
	if (isset($error_message)) {
		echo $error_message;
	}
?>