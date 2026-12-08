<?php
global $action;
global $model;
global $itemtype;

$items = items()->getItems([
	"itemtype" => $itemtype, 
	"order" => "status DESC, position ASC, published_at DESC", 
	"extend" => [
		"tags" => true, 
		"mediae" => true,
	]
]);
?>

<div class="scene i:scene defaultList <?= $itemtype ?>List">
	<h1>Product collections</h1>

	<ul class="actions">
		<?= $JML->listNew(array("label" => "New collection")) ?>
		<?= HTML()->link("Products", "/janitor/product/list", ["wrapper" => "li.products", "class" => "button"])?>
	</ul>

	<div class="all_items i:defaultList taggable sortable filters"<?= $HTML->jsData(["order", "tags", "search"], ["filter-tag-contexts" => "$itemtype,on"]) ?>>
<?		if($items): ?>
		<ul class="items">
<?			foreach($items as $item): ?>
			<li class="item item_id:<?= $item["id"] ?>">
				<h3><?= strip_tags($item["name"]) ?></h3>

				<?= $JML->tagList($item["tags"], ["context" => "$itemtype,on"]) ?>

				<?= $JML->listActions($item) ?>
			 </li>
<?			endforeach; ?>
		</ul>
<?		else: ?>
		<p>No products.</p>
<?		endif; ?>
	</div>

</div>
