<?php
/*
アンカー
el_a_8
*/
?>
<?php if( have_rows('anchor') ): ?>
            <section class="o-anchor splide js-anchor-slide" aria-label="ANCHOR">
              <div class="splide__track" id="splide01-track">
                <ul class="splide__list o-anchor_list" id="splide01-list" style="">
                  <?php while( have_rows('anchor') ): the_row(); ?>
                  <?php
                  $_anc_link = get_sub_field('link');
                  $_anc_text = get_sub_field('title');
                  ?>
                  <li class="splide__slide" id="splide01-slide01" style="">
                    <a href="#<?php echo $_anc_link;?>" class="a-button is-design-none is-type-text js-scroll">
                      <span class="a-button_inner ">
                        <span class="a-button_text anime-text-line-reverse tw-font-bold"><?php echo $_anc_text;?></span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                          <path d="M1.3,3.33c.32-.39,.9-.45,1.29-.12l.12,.12,4.31,4.91L11.34,3.33c.36-.36,.94-.37,1.3,0,.04,.04,.08,.09,.12,.14,.32,.44,.32,1.04,0,1.49l-5.03,5.72c-.32,.39-.9,.45-1.29,.12-.04-.04-.09-.08-.12-.12L1.28,4.95c-.38-.47-.38-1.15,.02-1.61h0Z"></path>
                          <rect width="14" height="14" style="fill:none;"></rect>
                        </svg>
                      </span>
                    </a>
                  </li>
                  <?php endwhile; ?>
                </ul>
              </div>
              <div class="splide__arrows"></div>
            </section>
<?php endif; ?>