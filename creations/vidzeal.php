<?php
$catalogue = getSheet(__DIR__ . '/data/catalogue.tsv', 'Category');
$onlyCategory = !nodeIs('vidzeal') ? humanize(nodeValue()) : false;
?>

<!-- ======= Portfolio Section ======= -->
<section style="margin-top: 40px" id="portfolio" class="portfolio">
	<div class="container" data-aos="fade-up">
	<?php //include_once "assets/mozzamove.html"; ?>
	<div class="section-title">
		<h2 style="margin-right: 100px">Vidzeal Catalogue 2023</h2>
		<p class="orders-byline">From dry skin to pigmentation to eczema to foot pain to body aches to PMS, try our vitalizing and rejuvenating bodybutters, serums, balms and bath salts.</p>
	</div>

	<div id="filters">
		<ul id="portfolio-filters">
			<li data-filter="all" class="filter-active">
				<?php echo getLink('All', pageUrl('vidzeal'), !$onlyCategory ? 'text-decoration-underline' : '') . ' (' . count($catalogue->rows) . ')'; ?>
			</li>
			<li data-filter=".filter-cart" class="filter-cart">Cart <span class="cart-count"></span></li><?php foreach ($catalogue->group as $category => $items) {?>
			<li data-filter=".filter-<?php echo $slug = urlize($category); ?>"><?php
				echo getLink($category, pageUrl($slug), $onlyCategory == $category ? 'text-decoration-underline' : '') . ' (' . count($items) . ')';
				//echo disk_file_exists(__DIR__ . '/' . $slug . '.php') ? '' : $slug . '.php missing';
				?></li><?php } ?>
		</ul>
	</div>

	<div id="mozza-search" class="d-none">
		<input class="search-text" type="text" placeholder="Search" />
		<label><input type="radio" name="type" value="name" />Name</label>
		<label><input type="radio" name="type" value="text" checked />Text</label>
		<!-- <label><input type="radio" name="type" value="offer" />Offer</label> -->
	</div>
	
	<div id="mozza-summary" class="d-none">
		<table class="order-items" border="1">
		<thead><tr><th>Name</th><th>Price</th><th>Quantity</th><th>Amount</th></tr><thead>
		<tbody></tbody>
		</table>
		<p style="background-color: #F84637; color: #fff; font-weight: bold; padding: 15px;">THIS SITE DOESNT YET HAVE ECOMMERCE.</p>
		<a href="javascript: void(0);" data-to="<?php echo variable(VAREmail);?>" data-name="<?php echo variable(VARName);?>" class="send-order-summary-by-email btn btn-primary">Prepare Order Request Email</a>
		<a href="#" style="display: none" target="_blank" id="order-email-link" class="btn btn-primary">Send Mail</a>
		<a href="#" data-upi-url="<?php echo variable('upi_link'); ?>" class="place-order-upi btn btn-primary" style="display: none">Pay <span class="total"></span> via UPI</a>
		<a href="#" class="place-order-whatsapp hide btn btn-secondary">Order via WhatApp for <span class="total"></span></a>
	</div>

	<div class="portfolio row grid-container catalogue-container" data-aos="fade-up" data-aos-delay="300">
<?php
$lastCat = false;
$base = replaceHtml('%wildcard-safe-url%%section%/assets/vidzeal-');
$showPrice = $canOrder = false && is_local();

foreach ($catalogue->rows as $item) {
$category = $catalogue->getValue($item, 'Category');
if ($onlyCategory && $onlyCategory != $category) continue;

$slug = urlize($category);
$product_slug = urlize($name = $catalogue->getValue($item, 'Name'));
$price = $showPrice ? $catalogue->getValue($item, 'Price') : '__';
$newCat = $lastCat != $category ? ' first-of-category' : '';
$lastCat = $category;
?>
	<div class="portfolio-item col-lg-4 col-md-6 col-xs-12 mb-4 order-item1 filter-<?php echo $slug . $newCat; ?>" data-product-slug="<?php echo $product_slug; ?>" data-product-price="<?php echo str_replace(',', '', $price); ?>">
	<div class="grid-inner content-box outer portfolio-wrap">
		<p class="float-right text-decoration-underline text-right category filter-<?php echo $slug; ?>">
			<?php echo getLink($category, pageUrl($slug), $onlyCategory == $category ? 'text-decoration-underline' : '') ?>
		</p>
		<h4 class="m-0"><span class="product-name"><?php echo $name; ?></span></h4>
		<p class="mb-0 short-desc fst-italic"><?php echo $catalogue->getValue($item, 'ShortDescription'); ?></p>
		<img src="<?php echo $base . $product_slug; ?>.jpg" class="img-fluid" alt="<?php echo $name; ?>">
		<div class="portfolio-info">
			<p class="bg-info my-2 p-2 rounded desc"><?php echo $catalogue->getValue($item, 'Description'); ?></p>
			<p class="all-ingredients">
				<b class="all-ingredients">Key Ingredients:</b>
				<span class="ingredients"><?php echo $catalogue->getValue($item, 'Ingredients'); ?>
			</p>
			<table class="price-and-add"><tr>
				<td width="40%">
					<b><?php echo $catalogue->getValue($item, 'Size'); ?></b>
					<span class="<?php echo $showPrice ? '' : 'd-none';?>">|<br />Rs <?php echo $price; ?>/-</span>
				</td>
				<td class="add<?php echo $canOrder ? '' : ' d-none';?>">
					<span class="toggle-cart">add</span>
					<div class="quantity-div"><button>-</button> <button>+</button> <input type="number" class="quantity-value" readonly value="1" /></div>
				</td>
			</tr></table>
		</div>
	</div>
	</div>
<?php } ?>

	</div>

	</div>
</section><!-- End Portfolio Section -->
