<?php
global $action;
global $itemtype;


$sindex = $action[0];
$variant_id = isset($action[1]) ? $action[1] : "";


$pagination_pattern = [
	"pattern" => [
		"itemtype" => $itemtype, 
		"status" => 1, 
		"extend" => [
			"tags" => true, 
			"prices" => true, 
			"mediae" => true,
		]
	],
	"sindex" => $sindex,
	"limit" => 1
];


$pagination_items = items()->paginate($pagination_pattern);


if($pagination_items && $pagination_items["range_items"]) {

	$collection = $pagination_items["range_items"][0];

	$this->pageTitle($collection["name"]);
	$this->bodyClass($collection["classname"] ? $collection["classname"] : "productcollections");
	$this->sharingMetaData($collection);

	// set related pattern
	$related_pattern = [
		"itemtype" => $collection["itemtype"], 
		"tags" => $collection["tags"], 
		"exclude" => $collection["id"]
	];

	$related_title = "Related products";

}
else {
	// itemtype pattern for missing item
	$related_pattern = ["itemtype" => $itemtype];
	$related_title = "Other products";

}

// add base pattern properties
$related_pattern["limit"] = 5;
$related_pattern["extend"] = [
	"tags" => true, 
	"prices" => true, 
	"mediae" => true
];

// get related items
$related_items = items()->getRelatedItems($related_pattern);



$lowest_price = shop()->getPrice($collection["item_id"]);
$multiple_prices = false;
foreach($collection["items"] as $product) {
	$product_price = shop()->getPrice($product["item_id"]);
	// debug([$product_price]);
	if(!$lowest_price || ($product_price && $product_price["price"] < $lowest_price["price"])) {
		$lowest_price = $product_price;
	}

	if($lowest_price && $product_price && $product_price["price"] !== $lowest_price["price"]) {
		$multiple_prices = true;
	}

}
// debug([$lowest_price]);

?>

<div class="scene product productcollection i:productcollectionitem">

<? if($collection):
	// $media = items()->sliceMediae($collection, "single_media");
	?>

	<div class="productcollection" data-pathname="<?= html()->path."/".$sindex ?>" data-variant-id="<?= $variant_id ?>">

		<?= HTML()->renderSnippet("snippets/tags.php", [
			"item" => $collection,
			"context" => [$itemtype],
			"default" => [HTML()->path, translate("All products")]
		]) ?>


		<?/*= HTML()->renderSnippet("snippets/media.php", [
			"item" => $collection,
			"media" => $media,
		])*/ ?>


		<h1 itemprop="name"><?= $collection["name"] ?></h1>


		<div class="price">
			<h2>Price</h2>
<?		if($multiple_prices): ?>
			<p>From <?= formatPrice($lowest_price); ?></p>
<?		else: ?>
			<p><?= formatPrice($lowest_price); ?></p>
<?		endif; ?>
		</div>


		<div class="color options" data-property="color">
			<h2>Choose color</h2>
		</div>

		<div class="size options" data-property="size">
			<h2>Choose size</h2>
		</div>

		<ul class="products">
<?		foreach($collection["items"] as $product):
			$media = items()->getFirstMedia($collection, "single_media"); ?>
			<li class="variant" data-item-id="<?= $product["item_id"] ?>" itemscope itemtype="http://schema.org/Product">

				<?= HTML()->renderSnippet("snippets/tags.php", [
					"item" => $product,
					"context" => ["size","color"],
				]) ?>

				<?= HTML()->renderSnippet("snippets/productinfo.php", [
					"item" => $product,
					"media" => $media,
				]) ?>


				<?= HTML()->renderSnippet("snippets/offer.php", [
					"item" => $product,
					"collection" => $collection,
				]) ?>


				<?= HTML()->renderSnippet("snippets/mediae.php", [
					"item" => $product,
				]) ?>

			</li>
<? 		endforeach; ?>
		</ul>

		<?= shop()->formStart("/shop/addToCart", ["class" => "add_to_cart"]) ?>
			<?= shop()->input("quantity", ["value" => 1, "type" => "hidden"]); ?>
			<?= shop()->input("item_id", ["type" => "hidden"]); ?>
			<? /*= shop()->input("collection_id", ["value" => $collection["item_id"], "type" => "hidden"]);*/ ?>

			<ul class="actions">
				<?= shop()->submit("Add to cart", ["class" => "primary disabled", "wrapper" => "li.add"]) ?>
			</ul>
		<?= shop()->formEnd() ?>


		<div class="articlebody" itemprop="articleBody">
			<?= $collection["html"] ?>
		</div>

		<div class="shipping">
			<p>Read about <a href="/terms">shipping</a>.</p>
		</div>

		<?= HTML()->renderSnippet("snippets/mediae.php", [
			"class" => "main",
			"item" => $collection,
		]) ?>

	</div>


	<?= HTML()->renderSnippet("snippets/pagination.php", [
		"items" => $pagination_items,
		"type" => "sindex",
		"show_total" => false,
		"labels" => ["prev" => "{name}", "next" => "{name}"]
	]) ?>


<? else: ?>

	<h1>Technology has limits</h1>
	<p>We could not find the specified product.</p>

<? endif; ?>


<?= HTML()->renderSnippet("snippets/related.php", [
	"items" => $related_items,
]) ?>


</div>
