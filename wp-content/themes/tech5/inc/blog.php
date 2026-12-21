<?php
/**
 * Blog Feed Shortcode (`[tech5_blog]`) & Dynamic Block (`tech5/blog-feed`).
 *
 * Matches Figma T5_BLOG:
 * - Category filter bar (738:11055)
 * - Horizontal news card list (738:11040)
 *
 * @package Tech5
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the Tech5 Blog Feed (category filter bar + horizontal post cards).
 *
 * @param array $atts Shortcode or block attributes.
 * @return string
 */
function tech5_render_blog_feed( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'posts_per_page' => -1,
			'per_page'       => 4,
			'postsPerPage'   => 4,
			'category'       => '',
			'show_filters'   => 'true',
		),
		$atts,
		'tech5_blog'
	);

	$per_page = (int) ( ! empty( $atts['per_page'] ) ? $atts['per_page'] : $atts['postsPerPage'] );
	if ( $per_page < 1 ) {
		$per_page = 4;
	}

	$active_cat = '';
	if ( ! empty( $_GET['category'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_cat = sanitize_title( wp_unslash( $_GET['category'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( ! empty( $atts['category'] ) ) {
		$active_cat = sanitize_title( $atts['category'] );
	}

	$show_filters = filter_var( $atts['show_filters'], FILTER_VALIDATE_BOOLEAN );

	$categories = get_categories(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	$query_args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	$posts_query      = new WP_Query( $query_args );
	$placeholder_icon = get_template_directory_uri() . '/assets/icons/domain/glass-card-placeholder.svg';

	ob_start();
	?>
	<div class="tech5-blog-feed" data-active-category="<?php echo esc_attr( $active_cat ); ?>" data-per-page="<?php echo esc_attr( $per_page ); ?>">
		<?php if ( $show_filters ) : ?>
			<nav class="tech5-blog-filters" aria-label="<?php esc_attr_e( 'Blog categories', 'tech5' ); ?>">
				<button
					type="button"
					class="tech5-blog-filter<?php echo '' === $active_cat ? ' is-active' : ''; ?>"
					data-category="all"
					aria-pressed="<?php echo '' === $active_cat ? 'true' : 'false'; ?>"
				>
					<?php esc_html_e( 'All Posts', 'tech5' ); ?>
				</button>
				<?php foreach ( $categories as $cat ) : ?>
					<?php
					if ( 'uncategorized' === $cat->slug && 0 === (int) $cat->count ) {
						continue;
					}
					$is_current = ( $active_cat === $cat->slug );
					?>
					<button
						type="button"
						class="tech5-blog-filter<?php echo $is_current ? ' is-active' : ''; ?>"
						data-category="<?php echo esc_attr( $cat->slug ); ?>"
						aria-pressed="<?php echo $is_current ? 'true' : 'false'; ?>"
					>
						<?php echo esc_html( $cat->name ); ?>
					</button>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="tech5-blog-list">
			<?php if ( $posts_query->have_posts() ) : ?>
				<?php
				while ( $posts_query->have_posts() ) :
					$posts_query->the_post();
					$post_id    = get_the_ID();
					$post_cats  = get_the_category( $post_id );
					$cat_slugs  = array();
					foreach ( $post_cats as $c ) {
						$cat_slugs[] = $c->slug;
					}
					$cat_attr   = implode( ' ', $cat_slugs );
					$is_hidden  = ( '' !== $active_cat && ! in_array( $active_cat, $cat_slugs, true ) );
					$thumb_url  = get_the_post_thumbnail_url( $post_id, 'medium_large' );
					$raw_excerpt = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_strip_all_tags( get_the_content( null, false, $post_id ) );
					$excerpt    = wp_trim_words( $raw_excerpt, 24, ' ...' );
					?>
					<article
						id="post-<?php echo esc_attr( $post_id ); ?>"
						class="tech5-blog-card<?php echo $is_hidden ? ' is-hidden' : ''; ?>"
						data-categories="<?php echo esc_attr( $cat_attr ); ?>"
					>
						<a class="tech5-blog-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $thumb_url ) : ?>
								<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
							<?php else : ?>
								<img class="is-placeholder" src="<?php echo esc_url( $placeholder_icon ); ?>" alt="" loading="lazy" />
							<?php endif; ?>
						</a>
						<div class="tech5-blog-card__body">
							<h3 class="tech5-blog-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<time class="tech5-blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
								<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
							</time>
							<?php if ( ! empty( $excerpt ) ) : ?>
								<p class="tech5-blog-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
							<?php endif; ?>
							<a class="tech5-blog-card__link" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Learn more', 'tech5' ); ?>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="tech5-blog-empty"><?php esc_html_e( 'No articles published yet.', 'tech5' ); ?></p>
			<?php endif; ?>
		</div>
		<p class="tech5-blog-empty tech5-blog-empty--filtered" style="display:none;">
			<?php esc_html_e( 'No articles found in this category.', 'tech5' ); ?>
		</p>
		<nav class="tech5-blog-pagination" aria-label="<?php esc_attr_e( 'Blog pagination', 'tech5' ); ?>"></nav>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'tech5_blog', 'tech5_render_blog_feed' );

/**
 * Register the dynamic Gutenberg block `tech5/blog-feed` backed by `tech5_render_blog_feed()`.
 */
function tech5_register_blog_feed_block() {
	register_block_type(
		'tech5/blog-feed',
		array(
			'api_version'     => 3,
			'editor_script'   => 'tech5-blocks-editor',
			'render_callback' => 'tech5_render_blog_feed',
			'attributes'      => array(
				'postsPerPage' => array(
					'type'    => 'number',
					'default' => 12,
				),
				'showFilters'  => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
		)
	);
}
add_action( 'init', 'tech5_register_blog_feed_block' );

/**
 * Enqueue lightweight client-side category filtering and pagination for `[tech5_blog]`.
 */
function tech5_enqueue_blog_filter_script() {
	if ( is_admin() ) {
		return;
	}

	$inline_js = <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.tech5-blog-feed').forEach(function (feed) {
    var buttons = Array.from(feed.querySelectorAll('.tech5-blog-filter'));
    var cards = Array.from(feed.querySelectorAll('.tech5-blog-card'));
    var emptyMsg = feed.querySelector('.tech5-blog-empty--filtered');
    var pagination = feed.querySelector('.tech5-blog-pagination');
    var perPage = parseInt(feed.getAttribute('data-per-page') || '4', 10);
    if (isNaN(perPage) || perPage < 1) {
      perPage = 4;
    }

    var urlParams = new URLSearchParams(window.location.search);
    var currentCategory = feed.getAttribute('data-active-category') || urlParams.get('category') || 'all';
    if (!currentCategory) {
      currentCategory = 'all';
    }
    var currentPage = parseInt(urlParams.get('paged') || '1', 10);
    if (isNaN(currentPage) || currentPage < 1) {
      currentPage = 1;
    }

    function render(shouldScroll) {
      var matching = cards.filter(function (card) {
        if (currentCategory === 'all') {
          return true;
        }
        var cats = (card.getAttribute('data-categories') || '').split(/\s+/).filter(Boolean);
        return cats.indexOf(currentCategory) !== -1;
      });

      var totalPages = Math.max(1, Math.ceil(matching.length / perPage));
      if (currentPage > totalPages) {
        currentPage = totalPages;
      }

      var start = (currentPage - 1) * perPage;
      var end = start + perPage;

      cards.forEach(function (card) {
        card.classList.add('is-hidden');
      });

      matching.forEach(function (card, index) {
        var visible = index >= start && index < end;
        card.classList.toggle('is-hidden', !visible);
        if (visible && card.classList.contains('tech5-reveal')) {
          card.classList.add('is-visible');
        }
      });

      if (emptyMsg) {
        emptyMsg.style.display = cards.length > 0 && matching.length === 0 ? 'block' : 'none';
      }

      buttons.forEach(function (b) {
        var active = (b.getAttribute('data-category') || 'all') === currentCategory;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      if (pagination) {
        pagination.innerHTML = '';
        if (totalPages > 1) {
          pagination.style.display = 'flex';

          var prevBtn = document.createElement('button');
          prevBtn.type = 'button';
          prevBtn.className = 'tech5-page-btn tech5-page-btn--nav';
          prevBtn.textContent = 'Prev';
          prevBtn.disabled = currentPage <= 1;
          prevBtn.addEventListener('click', function () {
            if (currentPage > 1) {
              currentPage--;
              render(true);
            }
          });
          pagination.appendChild(prevBtn);

          for (var p = 1; p <= totalPages; p++) {
            (function (pageNum) {
              var numBtn = document.createElement('button');
              numBtn.type = 'button';
              numBtn.className = 'tech5-page-btn tech5-page-btn--num' + (pageNum === currentPage ? ' is-active' : '');
              numBtn.textContent = String(pageNum);
              numBtn.setAttribute('aria-current', pageNum === currentPage ? 'page' : 'false');
              numBtn.addEventListener('click', function () {
                if (currentPage !== pageNum) {
                  currentPage = pageNum;
                  render(true);
                }
              });
              pagination.appendChild(numBtn);
            })(p);
          }

          var nextBtn = document.createElement('button');
          nextBtn.type = 'button';
          nextBtn.className = 'tech5-page-btn tech5-page-btn--nav';
          nextBtn.textContent = 'Next';
          nextBtn.disabled = currentPage >= totalPages;
          nextBtn.addEventListener('click', function () {
            if (currentPage < totalPages) {
              currentPage++;
              render(true);
            }
          });
          pagination.appendChild(nextBtn);
        } else {
          pagination.style.display = 'none';
        }
      }

      if (window.history && window.history.replaceState) {
        var url = new URL(window.location.href);
        if (currentCategory === 'all') {
          url.searchParams.delete('category');
        } else {
          url.searchParams.set('category', currentCategory);
        }
        if (currentPage <= 1) {
          url.searchParams.delete('paged');
        } else {
          url.searchParams.set('paged', String(currentPage));
        }
        window.history.replaceState({}, '', url.toString());
      }

      if (shouldScroll) {
        var rect = feed.getBoundingClientRect();
        if (rect.top < 100) {
          window.scrollTo({
            top: window.scrollY + rect.top - 110,
            behavior: 'smooth'
          });
        }
      }
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        currentCategory = btn.getAttribute('data-category') || 'all';
        currentPage = 1;
        render(false);
      });
    });

    render(false);
  });
});
JS;

	wp_add_inline_script( 'tech5-navigation', $inline_js );
}
add_action( 'wp_enqueue_scripts', 'tech5_enqueue_blog_filter_script', 25 );
