<!-- <?php /* AVSBDMNG */

include "/membri/.dummy/subdomains.php";

switch(@GetSubdomain("fropity", $_SERVER['HTTP_HOST'])) {
	case "about": Header("Location: /about/"); break;
	case "status": Header("Location: /status/"); break;
	default: Header("Location: /not_found.html");
}
?> -->
