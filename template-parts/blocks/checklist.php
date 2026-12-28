<ul class="ticks"><?php foreach ( (array) ( $args['items'] ?? array() ) as $item ) : ?><li><?php echo esc_html( $item['text'] ); ?></li><?php endforeach; ?></ul>
