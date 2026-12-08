<?php
global $action;
global $itemtype;


$page_item = items()->getItem([
	"itemtype" => "page",
	"tags" => "page:Products", 
	"status" => 1, 
	"extend" => [
		"user" => true, 
		"mediae" => true, 
	]
]);


if($page_item) {
	$this->sharingMetaData($page_item);
}

$collections = items()->getItems([
	"itemtype" => $itemtype, 
	"status" => 1, 
	"order" => "$itemtype.position ASC", 
	"extend" => [
		"tags" => true, 
		"mediae" => true, 
		"prices" => true,
	]
]);
// debug([$collections]);
?>

<div class="scene products i:productcollectionsitems">

<? if($page_item): 
	$media = items()->sliceMediae($page_item, "single_media"); ?>
	<div class="article i:article id:<?= $page_item["item_id"] ?> product" itemscope itemtype="http://schema.org/Article">

		<?= HTML()->renderSnippet("snippets/media.php", [
			"item" => $page_item,
			"media" => $media,
		]) ?>


		<h1 itemprop="headline"><?= $page_item["name"] ?></h1>


		<?= HTML()->renderSnippet("snippets/info.php", [
			"item" => $page_item,
			"url" => HTML()->path,
			"media" => $media,
			"sharing" => true
		]) ?>


		<? if($page_item["html"]): ?>
		<div class="articlebody" itemprop="articleBody">
			<?= $page_item["html"] ?>
		</div>
		<? endif; ?>

	</div>

<? else:?>

	<div class="article">
		<h1>Products</h1>
	</div>

<? endif; ?>


	<div class="all_products">

<?		if($collections): ?>
		<ul class="items productcollections i:productcollectionlist">
<?			foreach($collections as $collection):
				$media = items()->sliceMediae($collection, "single_media");
				 ?>
			<li class="item article productcollection id:<?= $collection["item_id"] ?><?= $collection["classname"] ? " ".$collection["classname"] : "" ?>"<?= HTML()->jsData() ?>>


				<?= HTML()->renderSnippet("snippets/media.php", [
					"item" => $collection,
					"media" => $media,
				]) ?>


				<?= HTML()->renderSnippet("snippets/tags.php", [
					"item" => $collection,
					"context" => [$itemtype]
				]) ?>


				<h3 itemprop="name"><a href="<?= HTML()->path ?>/<?= $collection["sindex"] ?>"><?= $collection["name"] ?></a></h3>

<?
				$lowest_price = shop()->getPrice($collection["item_id"]);
				$multiple_prices = false;
				foreach($collection["items"] as $product):
					$product_price = shop()->getPrice($product["item_id"]);
					// debug([$product_price]);
					if(!$lowest_price || ($product_price && $product_price["price"] < $lowest_price["price"])) {
						$lowest_price = $product_price;
					}

					if($lowest_price && $product_price && $product_price["price"] !== $lowest_price["price"]) {
						$multiple_prices = true;
					}

				endforeach;
				// debug([$lowest_price]);

				if($lowest_price): ?>
				<div class="price">
<?					if($multiple_prices): ?>
					<p>From <?= formatPrice($lowest_price); ?></p>
<?					else: ?>
					<p><?= formatPrice($lowest_price); ?></p>
<?					endif; ?>
				</div>
<?				endif; ?>


				<? if($collection["description"]): ?>
				<div class="description" itemprop="description">
					<p><?= nl2br($collection["description"]) ?></p>
				</div>
				<? endif; ?>

			</li>
<?			endforeach; ?>
		</ul>

<?		else: ?>

		<p>No products</p>

<?		endif; ?>

	</div>

</div>
