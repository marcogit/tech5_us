<?php
/**
 * Base footer shell for Tech5 US.
 *
 * @package Tech5
 */
?>
<footer class="mt-20 border-t border-border bg-surface-tertiary py-10">
	<div class="tech5-container flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
		<p class="caption text-text-secondary">
			Tech5 US · Base Theme (Tailwind CSS v4) — Design Foundations sincronizados con Figma <code>Tech5-Website2026</code>.
		</p>
		<p class="caption text-text-disabled">
			WordPress <?php echo esc_html( get_bloginfo( 'version' ) ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
