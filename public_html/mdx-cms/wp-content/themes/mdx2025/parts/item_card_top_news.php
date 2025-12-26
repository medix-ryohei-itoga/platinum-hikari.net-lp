                          <li>
                            <a href="<?php the_permalink(); ?>" class="o-news-index_link" aria-label="News"></a>
                            <div class="o-news-index_head">
                              <div class="o-news-index_head-date"><?php the_time('Y.m.d'); ?></div>
                              <?php
                              $_taxonomy = 'news_category';
                              $_news_category = get_the_terms($post->ID, $_taxonomy);
                              if( $_news_category && !is_wp_error($_news_category) ):
                              ?>
                              <div class="o-news-index_head-category">
                                <?php foreach($_news_category as $_category): ?>
                                <span class="is-<?php echo $_category->slug; ?>"><?php echo $_category->name; ?></span>
                                <?php break; ?>
                                <?php endforeach; ?>
                              </div>
                              <?php endif; ?>
                            </div>
                            <div class="o-news-index_content">
                              <p class="o-news-index_headline">
                                <span class="anime-text-line-reverse"><?php the_title(); ?></span>
                              </p>
                            </div>
                          </li>