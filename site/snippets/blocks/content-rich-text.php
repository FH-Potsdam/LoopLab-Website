<?php
// https://github.com/femundfilou/kirby-asset-manager
$assetManager->add('css', 'assets/css/blocks/content-rich-text.css');
// $assetManager->add('js', 'assets/js/blocks/FILE.css');

$source = isset($block) && $block->type() !== "" ? $block : $page;

$toggleLink = $toggleLink ?? $source->toggleLink()->bool();
$link = $link ?? $source->link()->url()->toUrl();
$linkLabel = $linkLabel ?? $source->linkLabel();
$toggleButton = $toggleButton ?? $source->toggleButton()->bool();
$buttonLink = $buttonLink ?? $source->buttonLink()->url()->toUrl();
$buttonLabel = $buttonLabel ?? $source->buttonLabel();
?>



<section style="background-color: <?= isset($block) && $block->type() !== "" ? $block->backgroundColor() : "var(--background-background-primary)" ?>" class="content-rich-text">
	<div class="grid">
		<div class="content">
			<?php foreach ($source->content()->get("content")->toBlocks() as $block): ?>
				<div><?= $block ?></div>
			<?php endforeach ?>
		</div>
	</div>
	<?php if ($toggleLink) : ?>
		<?php snippet('button', [
			'kind' => 'link',
			'onDark' => '',
			'link' => $link,
			'label' => $linkLabel,
		]) ?>
	<?php endif ?>
	<?php if ($toggleButton) : ?>
		<?php snippet('button', [
			'kind' => 'primary',
			'onDark' => '',
			'link' => $buttonLink,
			'label' => $buttonLabel,
		]) ?>
	<?php endif ?>
</section>