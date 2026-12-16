<?php
  if (!defined('ABSPATH')) {
    exit;
  }
  $colored = $args['colored'];
  $hero = get_theme_file_uri('assets/images/hero_2.png');
  $latest_projects = get_posts([
    'post_type'=>'project',
    'post_status'=>'publish',
    'posts_per_page'=> 3,
    'fields'=>'ids',
    'orderby'=>'menu_order',
    'order'=>'ASC',
  ]);

  $latest_projects = array_map(function ($project_id) {
    return [
      'id'=>$project_id,
      'featured_image_url'=>get_the_post_thumbnail_url($project_id),
      'title'=>get_the_title($project_id),
      'excerpt'=>get_the_excerpt($project_id),
      'project_link'=>get_permalink($project_id),
      'languages'=>wp_get_post_terms(
        $project_id,
        'project_language',
        ['fields'=>'all']
      ),
    ];
  }, $latest_projects)
?>
<section 
  class="window-tab <?php echo $colored ? "colored" : "" ?>" 
  id="first-column"
>
  <div class="window-tab-header">
    <h1>
      Home
    </h1>
  </div>
  <section class="window-content first-column">
    <section class="scroll-snapping-container">
      <section class="eabcdev-home">
        <div class="scroll-section">
          <div class="eabcdev-home-jumbotron">
            <div class="eabcdev-home-jumbotron-logo">
              <img src="<?php echo esc_url($hero); ?>" alt="eabcdev-logo">
            </div>
          </div>
          <div class="eabcdev-home-intro">
            <h1 class="thick-condensed">EABCDEV</h1>
            <p>Gamer, Rider, Coder.</p>
          </div>
        </div>        
        <div class="eabcdev-home-base scroll-section">
          <section class="base-section">
            <h1 class="eabcdev-home-base-header">Latest Projects:</h1>
            <article class="eabcdev-home-latest-projects">
              <ul class="limited-items-container">
                <?php foreach($latest_projects as $project) : ?>
                <li>
                  <h1>asdasd</h1>
                  <div
                    style="
                    background-image: 
                      linear-gradient(rgba(46,46,46,0.7), rgba(46,46,46,0.7)),
                      url('<?php echo esc_url($project['featured_image_url']); ?>');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    "
                  >
                    <p>asdasd</p>
                  </div>
                </li>
                <?php endforeach; ?>
              </ul>
            </article>
            <article class="eabcdev-home-contact">
            </article>
          </section>
        </div>
      </section>
    </section>
  </section>
</section>