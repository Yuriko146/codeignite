<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="border:1px solid #900;padding:10px;margin:10px;background:#fdd;">
    <p><strong><?php echo isset($heading) ? $heading : 'Error'; ?></strong></p>
    <p><?php echo isset($message) ? $message : ''; ?></p>
</div>