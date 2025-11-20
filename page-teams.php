<?php
/**
 * Template Name: Team Members
 * Only shows images categorized as "Team Members"
 */

get_header(); ?>

<main class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">

        <?php
            $team = new WP_Query( array(
                'post_type'      => 'team_member',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',   // drag & drop order
                'order'          => 'ASC'
            ) );

            if ( $team->have_posts() ) : ?>
                <div class="team-grid">
                    <?php while ( $team->have_posts() ) : $team->the_post(); ?>
                        <div class="team-member">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium' ); ?>
                            <?php endif; ?>

                            <h3><?php the_title(); ?></h3>
                            <p class="position"><?php echo esc_html( get_field('position') ); ?></p>
                            <?php the_excerpt(); // or the_content() for full bio ?>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>