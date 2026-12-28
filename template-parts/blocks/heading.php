<?php
$tag = 'h3' === ( $args['size'] ?? 'h2' ) ? 'h3' : 'h2';
echo ! empty( $args['text'] ) ? '<' . $tag . '>' . esc_html( $args['text'] ) . '</' . $tag . '>' : ''; // phpcs:ignore
