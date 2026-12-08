<?php get_header(); ?>

<main class="site-main">
    <div class="container" style="padding-block: 80px;">
        <h1>Blog / Beranda</h1>
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; else : ?>
            <p>Belum ada konten.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
