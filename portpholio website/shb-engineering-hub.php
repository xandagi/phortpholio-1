<?php
/**
 * Plugin Name: SHB Engineering Hub
 * Plugin URI: https://iffatyasin.dev
 * Description: A standalone, high-performance engineering portfolio dashboard for Iffat Yasin.
 * Version: 1.0.0
 * Author: Engr Iffat Yasin
 * Text Domain: shb-hub
 */

if (!defined('ABSPATH')) exit;

/**
 * PHASE 1 & 3: DATABASE & ACTIVATION
 */
register_activation_hook(__FILE__, 'shb_activate_plugin');

function shb_activate_plugin() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shb_projects';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        project_title varchar(255) NOT NULL,
        version varchar(20) DEFAULT '1.0.0',
        category varchar(100) NOT NULL,
        tech_specs text NOT NULL,
        demo_link varchar(255) DEFAULT '',
        feature_highlights longtext NOT NULL,
        logic_flow text DEFAULT '',
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Initial Data
    $projects = [
        [
            'title' => 'SHB FinancePro',
            'version' => 'v2.4.0',
            'category' => 'FinTech',
            'specs' => json_encode(['Native PHP', 'SQL Optimization', 'Neumorphic UI', 'Double Entry']),
            'features' => 'Real-time balance sheets, Ledger tracking, Multi-currency support, Neumorphic data visualization.',
            'logic' => 'Request -> Auth Layer -> Transaction Controller -> MariaDB Row Locking -> Response'
        ],
        [
            'title' => 'SHB Native ERP',
            'version' => 'v3.1.2',
            'category' => 'Management Systems',
            'specs' => json_encode(['PHP 8.2', 'AJAX Core', 'Inventory Logic', 'PDF Invoicing']),
            'features' => 'Warehouse management, Purchase orders, Sales tracking, Automated inventory alerts.',
            'logic' => 'Supply Chain Flow: Vendor -> Stock In -> Quality Check -> Distribution -> Customer'
        ],
        [
            'title' => 'SHB POS Bridge',
            'version' => 'v1.8.5',
            'category' => 'Retail',
            'specs' => json_encode(['High-speed AJAX', 'Barcode Ready', 'Offline Sync', 'Thermal Printing']),
            'features' => 'Sub-second checkout, Barcode integration, Daily sales reporting, Receipt customization.',
            'logic' => 'Scan -> AJAX Validation -> Cart Object -> DB Commit -> Print Stream'
        ],
        [
            'title' => 'Tech-OS CRM Pro',
            'version' => 'v4.0.0',
            'category' => 'CRM',
            'specs' => json_encode(['Lead Scoring', 'Email API', 'Glassmorphism', 'Kanban Board']),
            'features' => 'Pipeline management, Automated lead follow-ups, Customer lifecycle tracking, Visual metrics.',
            'logic' => 'Inquiry -> Lead Engine -> Scoring Alg -> Sales Pipeline -> Conversion'
        ],
        [
            'title' => 'SHB Retail Pro',
            'version' => 'v2.1.0',
            'category' => 'Retail',
            'specs' => json_encode(['Inventory Specialist', 'Batch Tracking', 'SQL Optimization']),
            'features' => 'Advanced inventory specialist system for high-volume retail environments.',
            'logic' => 'Procurement -> Stock Valuation -> Sales Forecast -> Reorder Alert'
        ],
        [
            'title' => 'Ultra Landing Page',
            'version' => 'v1.0.2',
            'category' => 'Web Platform',
            'specs' => json_encode(['GSAP Animations', 'SEO Optimized', 'Responsive']),
            'features' => 'High-conversion landing page with smooth animations and lightning-fast load times.',
            'logic' => 'User Land -> Scroll Trigger -> Feature Reveal -> CTA Engagement'
        ],
        [
            'title' => 'MathMind Websites',
            'version' => 'v1.5.0',
            'category' => 'Technology Platform',
            'specs' => json_encode(['Educational Logic', 'Interactive UI', 'PHP 8.x']),
            'features' => 'Learning management platform specializing in mathematical logic and interactive problem solving.',
            'logic' => 'Problem Load -> Logic Validator -> Result Engine -> Progress Sync'
        ]
    ];

    foreach ($projects as $p) {
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE project_title = %s", $p['title']));
        if (!$exists) {
            $wpdb->insert($table_name, [
                'project_title' => $p['title'],
                'version' => $p['version'],
                'category' => $p['category'],
                'tech_specs' => $p['specs'],
                'feature_highlights' => $p['features'],
                'logic_flow' => $p['logic']
            ]);
        }
    }

    // Create Portfolio Page
    $page_title = 'Software Engineering Portfolio';
    $page_slug = 'dev-portfolio';
    $page_check = get_page_by_path($page_slug);
    if (!isset($page_check->ID)) {
        wp_insert_post([
            'post_title'    => $page_title,
            'post_content'  => '[shb_dev_hub]',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => $page_slug
        ]);
    }
}

/**
 * PHASE 2: AJAX HANDLERS
 */
add_action('wp_ajax_shb_get_project', 'shb_get_project_callback');
add_action('wp_ajax_nopriv_shb_get_project', 'shb_get_project_callback');

function shb_get_project_callback() {
    global $wpdb;
    check_ajax_referer('shb_nonce', 'nonce');
    
    $id = intval($_POST['project_id']);
    $table_name = $wpdb->prefix . 'shb_projects';
    $project = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));

    if ($project) {
        $project->tech_specs = json_decode($project->tech_specs);
        wp_send_json_success($project);
    } else {
        wp_send_json_error('Project not found');
    }
}

add_action('wp_ajax_shb_submit_inquiry', 'shb_submit_inquiry_callback');
add_action('wp_ajax_nopriv_shb_submit_inquiry', 'shb_submit_inquiry_callback');

function shb_submit_inquiry_callback() {
    check_ajax_referer('shb_nonce', 'nonce');
    // Basic lead gen logic (would normally save to DB or email)
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $service = sanitize_text_field($_POST['service']);
    
    // Logic simulated
    wp_send_json_success(['message' => "Thank you, $name! Your request for $service has been received."]);
}

/**
 * PHASE 4: TEMPLATE HIJACK
 */
add_action('template_redirect', 'shb_portfolio_template_redirect');

function shb_portfolio_template_redirect() {
    if (is_page('dev-portfolio')) {
        shb_render_standalone_hub();
        exit;
    }
}

function shb_render_standalone_hub() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shb_projects';
    $projects = $wpdb->get_results("SELECT * FROM $table_name");
    $nonce = wp_create_nonce('shb_nonce');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Engineering Hub | Iffat Yasin</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --bg-color: #e0e5ec;
                --text-color: #44475a;
                --primary-accent: #4b6cb7;
                --soft-shadow: 9px 9px 16px rgb(163,177,198,0.6), -9px -9px 16px rgba(255,255,255, 0.5);
                --inner-shadow: inset 6px 6px 12px #c1c9d2, inset -6px -6px 12px #ffffff;
                --glass-bg: rgba(255, 255, 255, 0.4);
                --glass-border: rgba(255, 255, 255, 0.2);
            }

            * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
            body { background: var(--bg-color); color: var(--text-color); overflow-x: hidden; }

            /* Sidebar */
            .sidebar {
                position: fixed;
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
                width: 80px;
                background: var(--glass-bg);
                backdrop-filter: blur(10px);
                border: 1px solid var(--glass-border);
                border-radius: 20px;
                padding: 30px 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 30px;
                box-shadow: var(--soft-shadow);
                z-index: 1000;
            }

            .sidebar-icon {
                width: 45px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: var(--bg-color);
                box-shadow: var(--soft-shadow);
                cursor: pointer;
                transition: 0.3s;
                color: var(--text-color);
                text-decoration: none;
            }

            .sidebar-icon:hover {
                box-shadow: var(--inner-shadow);
                color: var(--primary-accent);
                transform: scale(0.95);
            }

            /* Main Content */
            .main-wrapper {
                margin-left: 120px;
                padding: 40px;
                max-width: 1400px;
            }

            header {
                margin-bottom: 50px;
                text-align: center;
            }

            header h1 {
                font-size: 2.8rem;
                font-weight: 700;
                background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 10px;
            }

            header p { opacity: 0.7; font-weight: 300; letter-spacing: 1px; }

            /* Grid Layout */
            .project-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 35px;
            }

            .project-card {
                background: var(--bg-color);
                border-radius: 25px;
                padding: 30px;
                box-shadow: var(--soft-shadow);
                transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                position: relative;
                overflow: hidden;
            }

            .project-card:hover {
                transform: translateY(-10px);
            }

            .project-card .category {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                color: var(--primary-accent);
                margin-bottom: 15px;
                display: block;
            }

            .project-card h3 { font-size: 1.4rem; margin-bottom: 15px; }

            .version-badge {
                position: absolute;
                top: 20px;
                right: 20px;
                background: var(--glass-bg);
                padding: 4px 12px;
                border-radius: 50px;
                font-size: 0.7rem;
                font-weight: 600;
                box-shadow: var(--inner-shadow);
            }

            .tech-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 20px;
            }

            .tag {
                background: var(--bg-color);
                box-shadow: var(--inner-shadow);
                padding: 4px 12px;
                border-radius: 6px;
                font-size: 0.7rem;
                font-weight: 500;
            }

            .btn-details {
                width: 100%;
                padding: 12px;
                border-radius: 12px;
                border: none;
                background: var(--bg-color);
                box-shadow: var(--soft-shadow);
                cursor: pointer;
                font-weight: 600;
                transition: 0.3s;
                color: var(--text-color);
            }

            .btn-details:hover {
                box-shadow: var(--inner-shadow);
                color: var(--primary-accent);
            }

            /* Modal Styling */
            .shb-modal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(224, 229, 236, 0.9);
                backdrop-filter: blur(15px);
                z-index: 2000;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .modal-content {
                background: var(--bg-color);
                width: 100%;
                max-width: 900px;
                border-radius: 30px;
                box-shadow: var(--soft-shadow);
                padding: 40px;
                position: relative;
                max-height: 90vh;
                overflow-y: auto;
            }

            .close-modal {
                position: absolute;
                top: 25px;
                right: 25px;
                font-size: 1.5rem;
                cursor: pointer;
                transition: 0.3s;
            }

            .modal-body h2 { margin-bottom: 20px; color: var(--primary-accent); }
            .logic-flow-box {
                background: #f0f3f7;
                padding: 20px;
                border-radius: 15px;
                box-shadow: var(--inner-shadow);
                margin: 20px 0;
                font-family: 'Courier New', Courier, monospace;
                font-size: 0.9rem;
                border-left: 5px solid var(--primary-accent);
            }

            /* Comparison Table */
            .comparison-section { margin-top: 80px; }
            .comp-table-container {
                overflow-x: auto;
                background: var(--bg-color);
                border-radius: 20px;
                box-shadow: var(--soft-shadow);
                padding: 20px;
            }

            table { width: 100%; border-collapse: collapse; min-width: 600px; }
            th, td { padding: 20px; text-align: left; border-bottom: 1px solid rgba(0,0,0,0.05); }
            th { font-weight: 600; color: var(--primary-accent); }

            /* Footer */
            footer {
                margin-top: 100px;
                text-align: center;
                padding: 40px;
                background: var(--bg-color);
                box-shadow: inset 0 10px 20px rgba(0,0,0,0.02);
            }

            .signature { font-size: 0.9rem; opacity: 0.8; }

            /* Inquiry Form */
            .inquiry-section {
                max-width: 600px;
                margin: 80px auto;
                padding: 40px;
                background: var(--bg-color);
                border-radius: 30px;
                box-shadow: var(--soft-shadow);
            }

            .form-group { margin-bottom: 20px; }
            .form-group label { display: block; margin-bottom: 8px; font-weight: 600; }
            .form-group input, .form-group select {
                width: 100%;
                padding: 12px;
                border: none;
                background: var(--bg-color);
                box-shadow: var(--inner-shadow);
                border-radius: 10px;
                outline: none;
            }

            .btn-submit {
                background: var(--bg-color);
                box-shadow: var(--soft-shadow);
                border: none;
                padding: 15px 30px;
                border-radius: 12px;
                font-weight: 700;
                color: var(--primary-accent);
                cursor: pointer;
                transition: 0.3s;
                width: 100%;
            }

            .btn-submit:hover { box-shadow: var(--inner-shadow); }

            @media (max-width: 768px) {
                .sidebar { display: none; }
                .main-wrapper { margin-left: 0; padding: 20px; }
            }
        </style>
    </head>
    <body>

        <div class="sidebar">
            <a href="#projects" class="sidebar-icon" title="Projects"><i class="fas fa-layer-group"></i></a>
            <a href="#comparison" class="sidebar-icon" title="Architecture"><i class="fas fa-sitemap"></i></a>
            <a href="#inquiry" class="sidebar-icon" title="Inquiry"><i class="fas fa-envelope"></i></a>
            <a href="<?php echo home_url(); ?>" class="sidebar-icon" title="Exit Hub"><i class="fas fa-power-off"></i></a>
        </div>

        <div class="main-wrapper">
            <header>
                <h1>SHB Engineering Hub</h1>
                <p>Architecting Advanced Enterprise Solutions for the Modern Web</p>
            </header>

            <section id="projects" class="project-grid">
                <?php foreach ($projects as $project) : 
                    $specs = json_decode($project->tech_specs);
                ?>
                    <div class="project-card">
                        <span class="version-badge"><?php echo esc_html($project->version); ?></span>
                        <span class="category"><?php echo esc_html($project->category); ?></span>
                        <h3><?php echo esc_html($project->project_title); ?></h3>
                        <div class="tech-tags">
                            <?php foreach ($specs as $spec) : ?>
                                <span class="tag"><?php echo esc_html($spec); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <button class="btn-details" onclick="openProject(<?php echo $project->id; ?>)">
                            View Architecture <i class="fas fa-arrow-right" style="font-size: 0.8rem; margin-left: 5px;"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </section>

            <section id="comparison" class="comparison-section">
                <header>
                    <h2 style="font-size: 2rem; margin-bottom: 20px;">System Comparative Analysis</h2>
                    <p>Evaluating High-Performance vs. Distribution Logic</p>
                </header>
                <div class="comp-table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Feature Set</th>
                                <th>SHB Retail Pro</th>
                                <th>SHB Native ERP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Primary Target</td>
                                <td>Inventory Specialization</td>
                                <td>General Trading</td>
                            </tr>
                            <tr>
                                <td>Database Load</td>
                                <td>Optimized for Frequent Writes</td>
                                <td>Optimized for Complex Joins</td>
                            </tr>
                            <tr>
                                <td>User Interface</td>
                                <td>Fast-Touch POS Friendly</td>
                                <td>Dense Data Management</td>
                            </tr>
                            <tr>
                                <td>Integration</td>
                                <td>Third-party Barcode APIs</td>
                                <td>Internal Ledger/Accounting</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="inquiry" class="inquiry-section">
                <h2 style="text-align: center; margin-bottom: 30px;">Request System Demo</h2>
                <form id="shbInquiryForm">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Business Email</label>
                        <input type="email" name="email" required placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label>Service Inquiry</label>
                        <select name="service">
                            <option value="ERP Implementation">Request ERP Demo</option>
                            <option value="POS System Setup">Request POS Bridge</option>
                            <option value="CRM Customization">CRM Architecture</option>
                            <option value="Full Stack Development">Custom Development</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">Initialize Lead Protocol</button>
                </form>
            </section>

            <footer>
                <p class="signature">
                    Designed and Developed by <strong>Engr Iffat Yasin</strong> | 
                    Software Engineer Specialist
                </p>
                <p style="font-size: 0.7rem; margin-top: 10px; opacity: 0.5;">&copy; <?php echo date('Y'); ?> SHB Systems. All Rights Reserved.</p>
            </footer>
        </div>

        <!-- Project Modal -->
        <div id="projectModal" class="shb-modal">
            <div class="modal-content">
                <span class="close-modal" onclick="closeModal()">&times;</span>
                <div id="modalBody" class="modal-body">
                    <!-- Loaded via AJAX -->
                    <div style="text-align: center; padding: 40px;">
                        <i class="fas fa-cog fa-spin" style="font-size: 2rem; color: var(--primary-accent);"></i>
                        <p style="margin-top: 20px;">Fetching System Schema...</p>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            const ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";
            const shbNonce = "<?php echo $nonce; ?>";

            function openProject(id) {
                $('#projectModal').css('display', 'flex');
                $('#modalBody').html('<div style="text-align: center; padding: 40px;"><i class="fas fa-cog fa-spin" style="font-size: 2rem; color: var(--primary-accent);"></i><p style="margin-top: 20px;">Fetching System Schema...</p></div>');

                $.post(ajaxUrl, {
                    action: 'shb_get_project',
                    project_id: id,
                    nonce: shbNonce
                }, function(response) {
                    if(response.success) {
                        const p = response.data;
                        let html = `
                            <h2>${p.project_title} <span style="font-size: 1rem; opacity: 0.6;">(${p.version})</span></h2>
                            <p style="margin-bottom: 20px; line-height: 1.6;">${p.feature_highlights}</p>
                            
                            <h4 style="margin-bottom: 10px;">Core Engineering Logic:</h4>
                            <div class="logic-flow-box">
                                ${p.logic_flow}
                            </div>
                            
                            <h4 style="margin-bottom: 10px;">Tech Stack Badging:</h4>
                            <div class="tech-tags">
                                ${p.tech_specs.map(s => `<span class="tag">${s}</span>`).join('')}
                            </div>

                            <div style="margin-top: 30px;">
                                <a href="#" class="btn-details" style="display:inline-block; width: auto; text-decoration:none; padding: 12px 25px;">Launch Live Demo</a>
                            </div>
                        `;
                        $('#modalBody').html(html);
                    }
                });
            }

            function closeModal() {
                $('#projectModal').hide();
            }

            $(window).click(function(event) {
                if ($(event.target).is('#projectModal')) {
                    closeModal();
                }
            });

            $('#shbInquiryForm').submit(function(e) {
                e.preventDefault();
                const btn = $(this).find('button');
                btn.prop('disabled', true).text('Sending...');

                $.post(ajaxUrl, {
                    action: 'shb_submit_inquiry',
                    nonce: shbNonce,
                    name: $(this).find('input[name="name"]').val(),
                    email: $(this).find('input[name="email"]').val(),
                    service: $(this).find('select[name="service"]').val()
                }, function(response) {
                    if(response.success) {
                        alert(response.data.message);
                        $('#shbInquiryForm')[0].reset();
                    }
                    btn.prop('disabled', false).text('Initialize Lead Protocol');
                });
            });
        </script>
    </body>
    </html>
    <?php
}
