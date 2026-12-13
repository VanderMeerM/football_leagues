
<?php

if (!$_COOKIE['fb_timezone']) {

?>

<script>
const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
const expTime = new Date().getSeconds() + 600;
document.cookie = `fb_timezone=${timeZone}; expires= ${expTime}; path=/`;
window.location.reload();
</script>

<?php
} else {

$curr_timezone = $_COOKIE['fb_timezone'];

}

date_default_timezone_set($curr_timezone);



