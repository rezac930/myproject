<?php
$pageTitle = 'فروشگاه اینترنتی محصولات نوبهار';
$headCodes = '
  <meta name="description" content="فروشگاه اینترنتی محصولات نوبهار برای خرید زعفران درجه یک سرگل و نگین، خرید نبات، چای و دمنوش و...">
  <meta name="keywords" content="زعفران، نوبهار، زعفران نوبهار، فروشگاه اینترنتی، مواد غذایی، نبات، چای، دمنوش، قهوه">
  <meta property="og:title" content="فروشگاه اینترنتی محصولات نوبهار">
  <meta property="og:description" content="نوبهار، تأمین کننده مواد غذایی با کیفیت شامل زعفران، نبات، چای، قهوه و...">
  <meta property="og:image" content="img/logo.png">
  
  <link rel="stylesheet" href="/css/style.css" class="css">
';
include 'header.php';
?>

<main>
	<div class="slider">
		<div class="slides flex" id="slides-container"></div>
		<button class="prev" onclick="nextSlide();">&#10095;</button>
		<button class="next" onclick="prevSlide();">&#10094;</button>
		<div class="indicators" id="indicators-container"></div>
	</div>
	
	<div id="product-list">
		
	</div>
	
	<script src="/js/script.js" defer></script>
</main>

<?php include 'footer.php'; ?>