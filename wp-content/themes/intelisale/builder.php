<?php

/* 

Template Name: Page Builder

*/

 get_header(); ?>


<?php if(have_rows('content')) : ?>

	<?php while(have_rows('content')) : the_row(); ?>

		<?php if(get_row_layout() == 'margin' ) :  ?>

			<?php get_template_part("inc/margin"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'hero' ) :  ?>

			<?php get_template_part("inc/hero"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'naslov_dve_kolone' ) :  ?>

			<?php get_template_part("inc/title", "two-columns"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'slika_sadrzaj' ) :  ?>

			<?php get_template_part("inc/image", "text"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'sadrzaj_slika' ) :  ?>

			<?php get_template_part("inc/text", "image"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'naslov_slika' ) :  ?>

			<?php get_template_part("inc/title", "image"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'slider_proizvodi' ) :  ?>

			<?php get_template_part("inc/slider"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'number_items_1' ) :  ?>

			<?php get_template_part("inc/number", "items-1"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'tab_1' ) :  ?>

			<?php get_template_part("inc/tab", "1"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'testimonials' ) :  ?>

			<?php get_template_part("inc/testimonials"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'accordion_1' ) :  ?>

			<?php get_template_part("inc/accordion"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'title' ) :  ?>

			<?php get_template_part("inc/title"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'number_items_2' ) :  ?>

			<?php get_template_part("inc/number", "items-2"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'three_column' ) :  ?>

			<?php get_template_part("inc/three", "column-boxes"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'timeline' ) :  ?>

			<?php get_template_part("inc/timeline"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'image_features' ) :  ?>

			<?php get_template_part("inc/image", "features"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'timeline_vice' ) :  ?>

			<?php get_template_part("inc/timeline", "vice-versa"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'image_features_vice' ) :  ?>

			<?php get_template_part("inc/image", "features-vice"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'short_features' ) :  ?>

			<?php get_template_part("inc/short", "features"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'image_accordion' ) :  ?>

			<?php get_template_part("inc/image", "accordion"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'image_accordion2' ) :  ?>

			<?php get_template_part("inc/image", "accordion2"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'textual_features' ) :  ?>

			<?php get_template_part("inc/textual", "features"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'image_content' ) :  ?>

			<?php get_template_part("inc/image", "content"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'swipe_text' ) :  ?>

			<?php get_template_part("inc/swipe", "text"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'hero_inner' ) :  ?>

			<?php get_template_part("inc/hero", "inner"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'slider_2' ) :  ?>

			<?php get_template_part("inc/slider", "2"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'tab_2' ) :  ?>

			<?php get_template_part("inc/tab", "2"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'content_image' ) :  ?>

			<?php get_template_part("inc/content", "image"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'float_text' ) :  ?>

			<?php get_template_part("inc/floating", "text"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'karijera_listing' ) :  ?>

			<?php get_template_part("inc/karijera", "listing"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'horizontal_list' ) :  ?>

			<?php get_template_part("inc/horizontal", "list"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'element_step' ) :  ?>

			<?php get_template_part("inc/element", "step"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'element_icon_step' ) :  ?>

			<?php get_template_part("inc/element", "icon-steps"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'cta_1' ) :  ?>

			<?php get_template_part("inc/cta1"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'one_testimonial' ) :  ?>

			<?php get_template_part("inc/one", "testimonial"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'reference' ) :  ?>

			<?php get_template_part("inc/reference"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'short_features_light' ) :  ?>

			<?php get_template_part("inc/short", "features-light"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'tab_3' ) :  ?>

			<?php get_template_part("inc/tab", "3"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'gallery' ) :  ?>

			<?php get_template_part("inc/gallery"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'hero_two_column' ) :  ?>

			<?php get_template_part("inc/hero", "two-column"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'two_column_list' ) :  ?>

			<?php get_template_part("inc/two", "column-list"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'cta2' ) :  ?>

			<?php get_template_part("inc/cta2"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'cta3' ) :  ?>

			<?php get_template_part("inc/cta3"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'timeline_horizontal' ) :  ?>

			<?php get_template_part("inc/timeline", "horizontal"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'team' ) :  ?>

			<?php get_template_part("inc/team"); ?>

		<?php endif; ?>

		<?php if(get_row_layout() == 'gallery_2' ) :  ?>

			<?php get_template_part("inc/gallery", "2"); ?>

		<?php endif; ?>
				
	<?php endwhile; ?>

<?php endif; ?>


<?php get_footer(); ?>