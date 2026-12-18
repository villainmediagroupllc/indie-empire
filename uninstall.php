<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
require_once __DIR__.'/includes/class-lifecycle.php';
Indie_Empire_Lifecycle::uninstall();
