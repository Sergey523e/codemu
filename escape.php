<?php
$str = '
	1
		2
			3
';
$res = preg_replace("/\\t+/","\t", $str);
var_dump($res);
?>
