<?php
if ( ! defined( 'FW' ) ) {
    die( 'Forbidden' );
}

/**
 * @var array $atts
 */

/*
|--------------------------------------------------------------------------
| Enqueue icon-v2 frontend CSS (only when icon is used)
|--------------------------------------------------------------------------
*/
if (
    ! empty( $atts['icon'] ) &&
    isset( fw()->backend->option_type( 'icon-v2' )->packs_loader )
) {
    fw()->backend->option_type( 'icon-v2' )->packs_loader->enqueue_frontend_css();
}

/*
|--------------------------------------------------------------------------
| Base wrapper setup
|--------------------------------------------------------------------------
*/
$atts['base_class']       = 'iconbox';
$atts['unique_id_prefix'] = 'ib-';

$atts['css_class'] = ! empty( $atts['style'] )
    ? trim( $atts['style'] . ' clearfix ' . ( $atts['css_class'] ?? '' ) )
    : trim( 'clearfix ' . ( $atts['css_class'] ?? '' ) );

$attr  = sc_build_wrapper_attr( $atts );
$style = $atts['style'] ?? 'iconbox-1';

/*
|--------------------------------------------------------------------------
| Advanced custom classes
|--------------------------------------------------------------------------
*/
$icon_class = ! empty( $atts['icon_class'] )
    ? esc_attr( $atts['icon_class'] )
    : '';

$title_class = ! empty( $atts['title_class'] )
    ? esc_attr( $atts['title_class'] )
    : '';

$content_class = ! empty( $atts['content_class'] )
    ? esc_attr( $atts['content_class'] )
    : '';
    
/*
|--------------------------------------------------------------------------
| Icon renderer helper (scoped & safe)
|--------------------------------------------------------------------------
*/
if ( ! function_exists( 'sc_iconbox_render_icon' ) ) {
    function sc_iconbox_render_icon( $icon, $extra_class = '' ) {
        if ( empty( $icon ) ) {
            return '';
        }

        $extra_class = $extra_class ? ' ' . esc_attr( $extra_class ) : '';

        // Image icon
        if (
            isset( $icon['type'] ) &&
            $icon['type'] === 'custom-upload' &&
            ! empty( $icon['url'] )
        ) {
            return sprintf(
                '<img src="%s" alt="%s" class="iconbox-icon-image%s" loading="lazy">',
                esc_url( $icon['url'] ),
                esc_attr( $icon['alt'] ?? '' ),
                $extra_class
            );
        }

        // Font icon
        if (
            isset( $icon['type'] ) &&
            $icon['type'] === 'icon-font' &&
            ! empty( $icon['icon-class'] )
        ) {
            return '<i class="' . esc_attr( $icon['icon-class'] . $extra_class ) . '" aria-hidden="true"></i>';
        }

        return '';
    }
}
?>

<div <?php echo fw_attr_to_html( $attr ); ?>>

<?php if ( $style === 'iconbox-1' ) : ?>

    <!-- Icon above title -->
    <div class="text-center">
        <div class="iconbox-image mb-2">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <?php if ( ! empty( $atts['title'] ) ) : ?>
            <h3 class="<?php echo $title_class; ?>">
                <?php echo wp_kses_post( $atts['title'] ); ?>
            </h3>
        <?php endif; ?>

        <?php if ( ! empty( $atts['content'] ) ) : ?>
            <p class="<?php echo $content_class; ?>">
                <?php echo wp_kses_post( $atts['content'] ); ?>
            </p>
        <?php endif; ?>
    </div>

<?php elseif ( $style === 'iconbox-2' ) : ?>

    <!-- Icon inline with title -->
    <div class="d-flex align-items-center gap-2">
        <div class="iconbox-image">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <div class="iconbox-aside">
            <?php if ( ! empty( $atts['title'] ) ) : ?>
                <h3 class="<?php echo $title_class; ?>">
                    <?php echo wp_kses_post( $atts['title'] ); ?>
                </h3>
            <?php endif; ?>

            <?php if ( ! empty( $atts['content'] ) ) : ?>
                <p class="<?php echo $content_class; ?>">
                    <?php echo wp_kses_post( $atts['content'] ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ( $style === 'iconbox-3' ) : ?>

    <!-- Icon left, stacked text -->
    <div class="d-flex align-items-start gap-3">
        <div class="iconbox-image">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <div>
            <?php if ( ! empty( $atts['title'] ) ) : ?>
                <h3 class="<?php echo $title_class; ?>">
                    <?php echo wp_kses_post( $atts['title'] ); ?>
                </h3>
            <?php endif; ?>

            <?php if ( ! empty( $atts['content'] ) ) : ?>
                <p class="<?php echo $content_class; ?>">
                    <?php echo wp_kses_post( $atts['content'] ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ( $style === 'iconbox-4' ) : ?>

    <!-- Icon right, stacked text -->
    <div class="d-flex align-items-start gap-3 flex-row-reverse">
        <div class="iconbox-image">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <div>
            <?php if ( ! empty( $atts['title'] ) ) : ?>
                <h3 class="<?php echo $title_class; ?>">
                    <?php echo wp_kses_post( $atts['title'] ); ?>
                </h3>
            <?php endif; ?>

            <?php if ( ! empty( $atts['content'] ) ) : ?>
                <p class="<?php echo $content_class; ?>">
                    <?php echo wp_kses_post( $atts['content'] ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ( $style === 'iconbox-5' ) : ?>

    <!-- Icon in circle badge -->
    <div class="text-center">
        <div class="iconbox-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
             style="width:60px;height:60px;">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <?php if ( ! empty( $atts['title'] ) ) : ?>
            <h3 class="<?php echo $title_class; ?>">
                <?php echo wp_kses_post( $atts['title'] ); ?>
            </h3>
        <?php endif; ?>

        <?php if ( ! empty( $atts['content'] ) ) : ?>
            <p class="<?php echo $content_class; ?>">
                <?php echo wp_kses_post( $atts['content'] ); ?>
            </p>
        <?php endif; ?>
    </div>

<?php elseif ( $style === 'iconbox-6' ) : ?>

    <!-- Hover card -->
    <div class="p-3 rounded shadow-sm text-center">
        <div class="iconbox-image mb-2">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <?php if ( ! empty( $atts['title'] ) ) : ?>
            <h3 class="<?php echo $title_class; ?>">
                <?php echo wp_kses_post( $atts['title'] ); ?>
            </h3>
        <?php endif; ?>

        <?php if ( ! empty( $atts['content'] ) ) : ?>
            <p class="<?php echo $content_class; ?>">
                <?php echo wp_kses_post( $atts['content'] ); ?>
            </p>
        <?php endif; ?>
    </div>

<?php elseif ( $style === 'iconbox-7' ) : ?>

    <!-- Horizontal Bootstrap card -->
    <div class="card border-0 d-flex flex-row align-items-start p-3">
        <div class="me-3">
            <?php echo sc_iconbox_render_icon( $atts['icon'], $icon_class ); ?>
        </div>

        <div class="card-body p-0">
            <?php if ( ! empty( $atts['title'] ) ) : ?>
                <h5 class="card-title <?php echo $title_class; ?>">
                    <?php echo wp_kses_post( $atts['title'] ); ?>
                </h5>
            <?php endif; ?>

            <?php if ( ! empty( $atts['content'] ) ) : ?>
                <p class="card-text <?php echo $content_class; ?>">
                    <?php echo wp_kses_post( $atts['content'] ); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

<?php endif; ?>

</div>
