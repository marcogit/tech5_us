<?php
/**
 * Base header shell for Tech5 US.
 *
 * @package Tech5
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-surface text-text-primary antialiased' ); ?>>
<?php wp_body_open(); ?>

<header class="sticky top-0 z-20 border-b border-border bg-surface/95 backdrop-blur-xs">
	<div class="tech5-container flex items-center justify-between py-4">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 no-underline">
			<span class="inline-flex h-8 w-8 items-center justify-center rounded-default bg-primary text-text-inverse font-display font-extrabold text-sm">
				T5
			</span>
			<span class="h6 text-primary">Tech5 US · Foundations</span>
		</a>
		<nav aria-label="Styleguide sections" class="hidden md:flex items-center gap-6 caption text-text-secondary">
			<a href="#colors" class="hover:text-primary transition-colors">Colores</a>
			<a href="#typography" class="hover:text-primary transition-colors">Tipografía</a>
			<a href="#buttons" class="hover:text-primary transition-colors">Botones</a>
			<a href="#spacing" class="hover:text-primary transition-colors">Tamaños y Espaciados</a>
			<a href="#layout" class="hover:text-primary transition-colors">Radios, Sombras y Grid</a>
		</nav>
	</div>
</header>
