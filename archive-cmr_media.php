<?php
/**
 * Archive Template for CMR Media (/cmr_media/)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<style>
.cmr-media-archive-wrap {
    background: #ffffff;
    padding: 135px 0 90px;
    min-height: 60vh;
}
.cmr-media-archive-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}
.cmr-media-archive-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    padding-bottom: 28px;
    margin-bottom: 40px;
    border-bottom: 1px solid #e5e7eb;
}
.cmr-media-archive-kicker {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #4820B0;
    margin-bottom: 8px;
}
.cmr-media-archive-title {
    font-size: 42px;
    font-weight: 600;
    line-height: 1.15;
    color: #111111;
    margin: 0;
    letter-spacing: -0.02em !important;
}
.cmr-media-archive-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.cmr-media-filter-btn {
    padding: 8px 18px;
    border-radius: 999px;
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #111111;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}
.cmr-media-filter-btn:hover,
.cmr-media-filter-btn.is-active {
    background: #4820B0;
    border-color: #4820B0;
    color: #ffffff;
}
.cmr-media-archive-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
}
.cmr-archive-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: #111111;
    transition: transform 0.25s ease;
}
.cmr-archive-card:hover {
    transform: translateY(-4px);
}
.cmr-archive-thumb {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    border-radius: 10px;
    margin-bottom: 16px;
    background: #111111;
}
.cmr-archive-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.cmr-archive-card:hover .cmr-archive-thumb img {
    transform: scale(1.03);
}
.cmr-archive-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(255, 255, 255, 0.95);
    color: #111111;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 4px;
    z-index: 2;
}
.cmr-archive-play {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 48px;
    height: 48px;
    background: rgba(0, 0, 0, 0.45);
    border: 2px solid #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    transition: background 0.2s ease, transform 0.2s ease;
}
.cmr-archive-card:hover .cmr-archive-play {
    background: #4820B0;
    border-color: #4820B0;
    transform: translate(-50%, -50%) scale(1.06);
}
.cmr-archive-play svg {
    width: 18px;
    height: 18px;
    fill: #ffffff;
    margin-left: 2px;
}
.cmr-archive-meta {
    font-size: 11px;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 8px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.cmr-archive-meta .cmr-archive-type {
    color: #4820B0;
}
.cmr-archive-card-title {
    font-size: 20px;
    font-weight: 600;
    color: #111111;
    margin: 0;
    line-height: 1.35;
    letter-spacing: 0 !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.cmr-media-archive-pagination {
    margin-top: 56px;
    display: flex;
    justify-content: center;
    gap: 8px;
}
.cmr-media-archive-pagination .page-numbers {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid #e5e7eb;
    color: #111111;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
}
.cmr-media-archive-pagination .page-numbers.current,
.cmr-media-archive-pagination .page-numbers:hover {
    background: #4820B0;
    border-color: #4820B0;
    color: #ffffff;
}
@media (max-width: 992px) {
    .cmr-media-archive-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}
@media (max-width: 640px) {
    .cmr-media-archive-wrap {
        padding: 105px 0 60px;
    }
    .cmr-media-archive-title {
        font-size: 32px;
    }
    .cmr-media-archive-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}
</style>

<main id="primary" class="cmr-media-archive-wrap">
    <div class="cmr-media-archive-container">
        <div class="cmr-media-archive-header">
            <div>
                <div class="cmr-media-archive-kicker">CMR Live</div>
                <h1 class="cmr-media-archive-title">Podcasts, Videos &amp; Top Views</h1>
            </div>
            <div class="cmr-media-archive-filters" role="tablist" aria-label="Filter media by type">
                <button type="button" class="cmr-media-filter-btn is-active" data-filter="all">All</button>
                <button type="button" class="cmr-media-filter-btn" data-filter="podcast">Podcast</button>
                <button type="button" class="cmr-media-filter-btn" data-filter="top views">Top Views</button>
                <button type="button" class="cmr-media-filter-btn" data-filter="video">Videos</button>
            </div>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="cmr-media-archive-grid" id="cmr-media-archive-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    $post_id        = get_the_ID();
                    $thumbnail_url  = function_exists( 'cmr_get_thumbnail_with_fallback' ) ? cmr_get_thumbnail_with_fallback( $post_id, 'large' ) : get_the_post_thumbnail_url( $post_id, 'large' );
                    $item_type      = get_post_meta( $post_id, '_cmr_media_type', true ) ?: 'PODCAST';
                    $media_duration = get_post_meta( $post_id, '_cmr_media_duration', true ) ?: '05:00 MINS';
                    $post_date      = get_the_date( 'd M Y' );

                    $category_name = 'CMR LIVE';
                    $terms         = get_the_terms( $post_id, 'category' );
                    if ( $terms && ! is_wp_error( $terms ) ) {
                        $category_name = $terms[0]->name;
                    }
                    $filter_key = strtolower( trim( $item_type ) );
                    ?>
                    <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="cmr-archive-card" data-media-type="<?php echo esc_attr( $filter_key ); ?>">
                        <div class="cmr-archive-thumb">
                            <?php if ( $thumbnail_url ) : ?>
                                <img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async">
                            <?php endif; ?>
                            <span class="cmr-archive-badge"><?php echo esc_html( $media_duration ); ?></span>
                            <span class="cmr-archive-play" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </div>
                        <div class="cmr-archive-meta">
                            <span class="cmr-archive-type"><?php echo esc_html( strtoupper( $item_type ) ); ?></span> &bull;
                            <?php echo esc_html( strtoupper( $category_name ) ); ?> &bull;
                            <?php echo esc_html( strtoupper( $post_date ) ); ?>
                        </div>
                        <h2 class="cmr-archive-card-title"><?php the_title(); ?></h2>
                    </a>
                <?php endwhile; ?>
            </div>

            <div class="cmr-media-archive-pagination">
                <?php
                echo paginate_links( array(
                    'prev_text' => '&lsaquo;',
                    'next_text' => '&rsaquo;',
                ) );
                ?>
            </div>
        <?php else : ?>
            <p style="font-size: 18px; color: #555;">No media items found.</p>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btns = document.querySelectorAll('.cmr-media-filter-btn');
    var cards = document.querySelectorAll('#cmr-media-archive-grid .cmr-archive-card');
    if (!btns.length || !cards.length) return;

    btns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var filter = this.getAttribute('data-filter');
            btns.forEach(function(b) { b.classList.remove('is-active'); });
            this.classList.add('is-active');

            cards.forEach(function(card) {
                var type = (card.getAttribute('data-media-type') || '').toLowerCase();
                if (filter === 'all' || type.indexOf(filter) !== -1) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php
get_footer();
