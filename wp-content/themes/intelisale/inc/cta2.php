<section id="modal-section" class="pt-0 pb-0 position-relative">
	<div class="container">
		 <div class="row justify-content-center mb-30px mx-0">
            <div class="col-12 position-relative text-center bg-dark-gray pt-40px pb-40px pe-10 ps-10 border-radius-6px position-relative overflow-hidden lg-p-30px">
                <h5 class="alt-font d-block d-xl-inline-block align-middle text-white mb-10px fw-600 lg-me-0 lg-mb-20px"><?php the_sub_field('cta2_title'); ?></h5>
                <p class="lg-w-100 text-white"><?php the_sub_field('cta2_subtitle'); ?></p>
                <a href="#modal-popup3" class="btn btn-extra-large btn-round-edge popup-with-move-anim btn-white btn-box-shadow text-transform-none"><?php the_sub_field('cta2_link_text'); ?>
                <span class="bg-white text-white"><i class="fa-solid fa-arrow-right text-dark-gray"></i></span></a>
                 <div class="bg-gradient-flamingo-amethyst-green h-6px w-100 position-absolute left-0px bottom-0px"></div>
                <!-- start modal pop-up -->
                <div id="modal-popup3" class="zoom-anim-dialog mfp-hide col-xl-6 col-lg-6 col-md-7 col-11 mx-auto bg-white text-center modal-popup-main pb-30px pt-70px ps-50px pe-50px">
                    <?php the_sub_field('popup_form'); ?>
                </div> 
                <!-- end modal pop-up --> 
               
            </div>                    
        </div>
	</div>
</section>