<?php
/*
Template Name: Individual Member Portfolio
*/

get_header();

$members = array(
    'member-1' => array(
        'id'          => 'member-1',
        'name'        => 'Pabulario Sandrick Jan',
        'role'        => 'PM/Project manager',
        'location'    => 'Opol Misamis Oriental',
        'age'         => '21',
        'gender'      => 'M',
        'image'       => 'pabulario.png',
        'theme'       => 'army',
        'interest'    => 'Army inspired',
        'placeholder' => 'https://placehold.co/400x450/6842a6/ffffff?text=Pabulario+Sandrick+Jan',
        'description' => 'I lead our team and develop innovative web and mobile applications.',
        'skills'      => array('Project Planning', 'Team Coordination', 'Web Development', 'PHP', 'Laravel'),
        'dance_gif'   => 'pabulario.gif',
        'projects'    => array(
            array(
                'id' => 'ojt-management-system',
                'number' => '01 / OJT MANAGEMENT',
                'title' => 'OJT Management System',
                'description' => 'Project planning and team coordination for a student internship management platform.'
            ),
            array(
                'id' => 'smart-rice-warehouse',
                'number' => '02 / IoT PROJECT',
                'title' => 'Smart Rice Warehouse',
                'description' => 'Project planning and team coordination for an IoT-based rice warehouse monitoring system.'
            )
        ),
        'resume'      => 'pabulario.jpg',
        'email'       => 'Sandrickjanpabulario@gmail.com'
    ),
    'member-2' => array(
        'id'          => 'member-2',
        'name'        => 'Dayanan Archie',
        'role'        => 'Technical Writer',
        'location'    => 'Igpit Opol Misamis Oriental',
        'age'         => '21',
        'gender'      => 'Female',
        'image'       => 'dayanan.png',
        'theme'       => 'volleyball',
        'interest'    => 'Volleyball',
        'placeholder' => 'https://placehold.co/400x450/21133f/ffffff?text=Dayanan+Archie',
        'description' => 'I create and work on our technical papers.',
        'skills'      => array('Technical Writing', 'Documentation', 'Research & Analysis', 'Content Editing'),
        'dance_gif'   => 'archiee.gif',
        'projects'    => array(
            array(
                'id' => 'ojt-management-system',
                'number' => '01 / OJT MANAGEMENT',
                'title' => 'OJT Management System',
                'description' => 'Technical documentation and project papers for a student internship management platform.'
            ),
            array(
                'id' => 'smart-rice-warehouse',
                'number' => '02 / IoT PROJECT',
                'title' => 'Smart Rice Warehouse',
                'description' => 'Technical documentation and project materials for an IoT-based rice warehouse monitoring system.'
            )
        ),
        'resume'      => 'resume-member-2.jpg',
        'email'       => 'occ.daynan.archie@gmail.com'
    ),
    'member-3' => array(
        'id'          => 'member-3',
        'name'        => 'Fernandez Nathaniel',
        'role'        => 'System Analyst',
        'location'    => 'Binuhan, Taboc Opol Misamis Oriental',
        'age'         => '22',
        'gender'      => 'Male',
        'image'       => 'fernandez.png',
        'theme'       => 'gamer',
        'interest'    => 'FreeLancer',
        'placeholder' => 'https://placehold.co/400x450/9470d3/ffffff?text=Fernandez+Nathaniel',
        'description' => 'I make the blueprint of our project and also i work for the backend.',
        'skills'      => array('System Analysis', 'Requirements Gathering', 'System Blueprinting', 'Database Design', 'Workflow Modeling'),
        'dance_gif'   => 'fernandez.gif',
        'projects'    => array(
            array(
                'id' => 'ojt-management-system',
                'number' => '01 / OJT MANAGEMENT',
                'title' => 'OJT Management System',
                'description' => 'Requirements, workflows, and database planning for a student internship management platform.'
            ),
            array(
                'id' => 'smart-rice-warehouse',
                'number' => '02 / IoT PROJECT',
                'title' => 'Smart Rice Warehouse',
                'description' => 'System blueprint, monitoring requirements, and data planning for rice warehouse operations.'
            )
        ),
        'resume'      => 'hi.jpg',
        'email'       => 'occ.fernandez.nathaniel@example.com'
    ),
    'member-4' => array(
        'id'          => 'member-4',
        'name'        => 'Quimanhan Jan Alexis',
        'role'        => 'Programmer',
        'location'    => 'Camaroc, Opol Misamis Oriental',
        'age'         => '21',
        'gender'      => 'Male',
        'image'       => 'quimanhan.png',
        'theme'       => 'gaming-volleyball',
        'interest'    => 'Gaming + volleyball',
        'placeholder' => 'https://placehold.co/400x450/49306e/ffffff?text=Quimanhan+Jan+Alexis',
        'description' => 'I develop the application and the backend of our project and also the database.',
        'skills'      => array('PHP', 'Laravel', 'MySQL', 'Backend Development', 'Database Design'),
        'dance_gif'   => 'alex.gif',
        'projects'    => array(
            array(
                'id' => 'ojt-management-system',
                'number' => '01 / OJT MANAGEMENT',
                'title' => 'OJT Management System',
                'description' => 'Application, backend, and database development for student internship workflows.'
            ),
            array(
                'id' => 'smart-rice-warehouse',
                'number' => '02 / IoT PROJECT',
                'title' => 'Smart Rice Warehouse',
                'description' => 'Programming support for the rice warehouse monitoring and management system.'
            )
        ),
        'resume'      => 'resume-member-4.jpg',
        'email'       => 'janalexisquimanhan@gmail.com'
    )
);

// Determine which member to display
$slug = '';
if (!empty($_GET['member'])) {
    $slug = sanitize_key($_GET['member']);
} elseif (!empty(get_query_var('member'))) {
    $slug = sanitize_key(get_query_var('member'));
} else {
    $post_slug = get_post_field('post_name', get_queried_object_id());
    if (!empty($post_slug)) {
        $slug = $post_slug;
    }
}

// Map shorthand aliases
$slug_map = array(
    '1' => 'member-1',
    '2' => 'member-2',
    '3' => 'member-3',
    '4' => 'member-4',
    'pabulario' => 'member-1',
    'pabolario' => 'member-1',
    'dayanan' => 'member-2',
    'fernandez' => 'member-3',
    'quimanhan' => 'member-4',
    'Pabolario' => 'member-1',
    'Dayanan' => 'member-2',
    'Fernandez' => 'member-3',
    'Quimanhan' => 'member-4',
);
if (isset($slug_map[$slug])) {
    $slug = $slug_map[$slug];
}

// Default to member-1 if empty, 'member', or invalid
if (!isset($members[$slug])) {
    $slug = 'member-1';
}

$member = $members[$slug];

$project_galleries = array(
    'ojt-management-system' => array(
        'category' => 'Web & Mobile Application',
        'title' => 'OJT Management System',
        'description' => 'A web and mobile system for internship coordination, attendance monitoring, student documentation, and progress tracking.',
        'images' => array(
            array('image' => 'project1.png', 'caption' => 'OJT Management System preview'),
            array('image' => 'project2.png', 'caption' => 'OJT Management System preview'),
            array('image' => 'project4.png', 'caption' => 'OJT Management System preview')
        )
    ),
    'smart-rice-warehouse' => array(
        'category' => 'Internet of Things',
        'title' => 'Smart Rice Warehouse',
        'description' => 'An IoT-based warehouse monitoring and management system for rice storage.',
        'images' => array(
            array('image' => 'IoT-Enabled Rice Warehouse Blueprint.png', 'caption' => 'Rice warehouse system blueprint'),
            array('image' => 'rice.png', 'caption' => 'Smart Rice Warehouse preview'),
            array('image' => 'yes.png', 'caption' => 'Smart Rice Warehouse preview'),
            array('image' => 'no.png', 'caption' => 'Smart Rice Warehouse preview')
        )
    )
);

// Image fallback
$img_file = get_template_directory() . '/images/' . $member['image'];
$img_url  = is_file($img_file)
    ? get_template_directory_uri() . '/images/' . rawurlencode($member['image']) . '?v=' . filemtime($img_file)
    : ($member['placeholder'] ?? 'https://placehold.co/400x450/6842a6/ffffff?text=' . urlencode($member['name']));

$resume_file = get_template_directory() . '/images/' . ($member['resume'] ?? '');
$resume_url  = is_file($resume_file)
    ? get_template_directory_uri() . '/images/' . rawurlencode($member['resume']) . '?v=' . filemtime($resume_file)
    : '';
?>

<section class="individual-hero individual-hero--<?php echo esc_attr($member['theme'] ?? 'default'); ?>">

    <div class="container individual-grid">

        <div class="individual-text">

            <p class="member-label"><span></span> MEET THE TEAM</p>

            <div class="member-nav-tabs" role="navigation" aria-label="Choose a team member">
                <?php foreach ($members as $m_id => $m_data) :
                    $tab_url = function_exists('team_portfolio_get_member_url')
                        ? team_portfolio_get_member_url($m_id)
                        : add_query_arg('member', $m_id, home_url('/?view=member'));
                    $is_active = ($m_id === $slug) ? 'active' : '';
                ?>
                    <a href="<?php echo esc_url($tab_url); ?>"
                       class="<?php echo esc_attr($is_active); ?>"
                       <?php echo $m_id === $slug ? 'aria-current="page"' : ''; ?>>
                        <?php echo esc_html($m_data['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <h1>
                Hi, I’m<br>
                <span><?php echo esc_html($member['name']); ?></span>
            </h1>

            <h3 class="individual-role"><?php echo esc_html($member['role']); ?></h3>

            <div class="individual-about">
                <h2>About Me</h2>
                <p class="individual-description"><?php echo esc_html($member['description']); ?></p>
            </div>

            <?php
            $member_details = array(
                'Location' => isset($member['location']) ? trim((string) $member['location']) : '',
                'Age'      => isset($member['age']) ? trim((string) $member['age']) : '',
                'Gender'   => isset($member['gender']) ? trim((string) $member['gender']) : ''
            );
            $member_details = array_filter($member_details, function ($value) {
                return $value !== '';
            });
            ?>
            <?php if (!empty($member_details)) : ?>
                <dl class="member-details">
                    <?php foreach ($member_details as $label => $value) : ?>
                        <div>
                            <dt><?php echo esc_html($label); ?></dt>
                            <dd><?php echo esc_html($value); ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>

            <div class="individual-actions">
                <a href="<?php echo esc_url('mailto:' . $member['email']); ?>"
                   class="btn">
                    Contact Me <span aria-hidden="true">→</span>
                </a>
                <button type="button"
                        class="btn resume-trigger"
                        data-dialog="resume-dialog"
                        aria-haspopup="dialog">
                    View Resume <span aria-hidden="true">↗</span>
                </button>
                <span class="individual-email"><?php echo esc_html($member['email']); ?></span>
            </div>

        </div>

        <div class="individual-photo">

            <div class="individual-photo-frame">
                <img
                    <?php if (!empty($member['dance_gif'])) : ?>
                    class="profile-photo-toggle"
                    tabindex="0"
                    role="button"
                    aria-pressed="false"
                    data-normal-src="<?php echo esc_url($img_url); ?>"
                    data-dance-src="<?php echo esc_url(get_template_directory_uri() . '/images/' . rawurlencode($member['dance_gif'])); ?>"
                    <?php endif; ?>
                    src="<?php echo esc_url($img_url); ?>"
                    alt="<?php echo esc_attr($member['name']); ?>"
                >
                <div class="photo-caption">
                    <span class="photo-caption-dot"></span>
                    <span><?php echo esc_html($member['interest'] ?? 'TEAM UNCHAKA'); ?></span>
                </div>
            </div>

            <?php if (!empty($member['dance_gif'])) : ?>
                <button type="button"
                        class="dance-gif-toggle"
                        aria-expanded="false"
                        data-dance-gif-toggle>
                    <span aria-hidden="true">★</span>
                    <span class="dance-gif-toggle-label">Show Dancing GIF</span>
                </button>
            <?php endif; ?>

        </div>

    </div>

</section>

<dialog class="resume-dialog" id="resume-dialog" aria-label="<?php echo esc_attr($member['name']); ?> Resume">
    <div class="resume-dialog-header">
        <div>
            <span class="resume-dialog-label">RESUME</span>
            <h2><?php echo esc_html($member['name']); ?> - Resume</h2>
        </div>
        <button type="button" class="resume-dialog-close" aria-label="Close resume">×</button>
    </div>

    <?php if ($resume_url !== '') : ?>
        <img
            class="resume-image"
            src="<?php echo esc_url($resume_url); ?>"
            alt="<?php echo esc_attr($member['name']); ?> resume"
        >
    <?php else : ?>
        <div class="resume-empty">
            <strong>Resume image is not uploaded yet.</strong>
            <span>Upload it as <code><?php echo esc_html($member['resume']); ?></code> in the theme images folder.</span>
        </div>
    <?php endif; ?>
</dialog>

<section class="individual-skills">

    <div class="container">

        <div class="section-title">
            <h2>My <span>Skills</span></h2>
            <p>Technologies and tools I work with</p>
        </div>

        <div class="skills-grid">

            <?php 
            $skills_list = is_array($member['skills'] ?? null)
                ? $member['skills']
                : (is_string($member['skills'] ?? null) && trim($member['skills']) !== ''
                    ? array_map('trim', explode(',', $member['skills']))
                    : array());

            foreach ($skills_list as $index => $skill) : 
            ?>

                <div class="skill-card">
                    <span class="skill-number">
                        <?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?>
                    </span>
                    <h3><?php echo esc_html($skill); ?></h3>
                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="individual-projects">

    <div class="container">

        <div class="section-title">
            <h2>My <span>Projects</span></h2>
            <p>Some of my contributions and achievements</p>
        </div>

        <div class="project-grid">

            <?php foreach ($member['projects'] as $project) : ?>
                <button class="project-card member-project-card" type="button"
                        data-open-project-gallery="<?php echo esc_attr($project['id']); ?>"
                        aria-label="<?php echo esc_attr('View images for ' . $project['title']); ?>">
                    <div class="project-info">
                        <span class="project-number"><?php echo esc_html($project['number']); ?></span>
                        <h3><?php echo esc_html($project['title']); ?></h3>
                        <p><?php echo esc_html($project['description']); ?></p>
                    </div>
                    <span class="project-arrow" aria-hidden="true">↗</span>
                </button>
            <?php endforeach; ?>

        </div>

        <?php foreach ($project_galleries as $project_id => $gallery) : ?>
            <?php $gallery_title_id = 'member-project-gallery-title-' . $project_id; ?>
            <dialog class="project-gallery-dialog" id="project-gallery-<?php echo esc_attr($project_id); ?>"
                    data-project-gallery aria-labelledby="<?php echo esc_attr($gallery_title_id); ?>">
                <div class="project-gallery-header">
                    <div>
                        <span class="project-tag"><?php echo esc_html($gallery['category']); ?> · PROJECT GALLERY</span>
                        <h2 id="<?php echo esc_attr($gallery_title_id); ?>"><?php echo esc_html($gallery['title']); ?></h2>
                        <p class="project-gallery-description"><?php echo esc_html($gallery['description']); ?></p>
                    </div>
                    <button class="project-gallery-close" type="button" data-close-project-gallery
                            aria-label="Close project gallery">×</button>
                </div>
                <div class="project-gallery-grid">
                    <?php foreach ($gallery['images'] as $gallery_image) : ?>
                        <figure class="project-gallery-image">
                            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/' . rawurlencode($gallery_image['image'])); ?>"
                                 alt="<?php echo esc_attr($gallery_image['caption']); ?>">
                            <figcaption><?php echo esc_html($gallery_image['caption']); ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </dialog>
        <?php endforeach; ?>

    </div>

</section>

<?php
$portfolio_url = function_exists('team_portfolio_get_portfolio_url')
    ? team_portfolio_get_portfolio_url()
    : home_url('/?view=portfolio');
$back_to_team_url = $portfolio_url . '#members';
?>
<div class="individual-back container">
    <a href="<?php echo esc_url($back_to_team_url); ?>" class="btn btn-outline back-to-team-btn">
        <span class="back-arrow" aria-hidden="true">←</span> Back to Our Team
    </a>
</div>

<?php get_footer(); ?>
