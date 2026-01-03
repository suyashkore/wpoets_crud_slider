<?php
$pageTitle = 'Frontend';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = db();

// Fetch tabs
$tabsStmt = $pdo->query("SELECT id, name, sort_order FROM tabs ORDER BY sort_order ASC, id ASC");
$tabs = $tabsStmt->fetchAll();

// Fetch slides for all tabs
$slidesStmt = $pdo->query("
    SELECT s.id, s.tab_id, s.title, s.subtitle, s.body, s.image_path, s.sort_order, t.name AS tab_name
    FROM slides s
    JOIN tabs t ON t.id = s.tab_id
    ORDER BY t.sort_order ASC, s.sort_order ASC, s.id ASC
");
$slides = $slidesStmt->fetchAll();

// Group slides by tab_id
$slidesByTab = [];
foreach ($slides as $s) {
    // Fix image path: remove leading slash to make it relative to the project folder
    $s['image_path'] = ltrim($s['image_path'] ?? '', '/');

    $tid = (int)$s['tab_id'];
    if (!isset($slidesByTab[$tid])) $slidesByTab[$tid] = [];
    $slidesByTab[$tid][] = $s;
}

// pick default tab
$defaultTabId = $tabs ? (int)$tabs[0]['id'] : 0;

// Get default image for the first slide of the default tab
$defaultImage = '';
if ($defaultTabId && isset($slidesByTab[$defaultTabId]) && !empty($slidesByTab[$defaultTabId])) {
    $defaultImage = $slidesByTab[$defaultTabId][0]['image_path'];
}

require_once __DIR__ . '/partials/header.php';
?>

<div class="container">
    <div class="mb-4">
        <h1 class="h4 mb-1">Tabs + Slider + Connected Image</h1>
        <div class="text-muted small">Desktop: tabs → slider → 1:1 image. Mobile: accordion + slider with background images.</div>
    </div>

    <?php if (!$tabs): ?>
        <div class="alert alert-warning">
            No tabs found. Go to <a href="admin/index.php" class="alert-link">Admin</a> and create Tabs & Slides.
        </div>
    <?php endif; ?>

    <!-- Desktop view -->
    <section class="desktop-only">
        <div class="row g-3 align-items-stretch">
            <div class="col-lg-3">
                <div class="app-card p-3 tabs-col">
                    <div class="fw-semibold mb-2">Tabs</div>
                    <div class="nav flex-column nav-pills tabs-list" id="tabList" role="tablist" aria-orientation="vertical">
                        <?php foreach ($tabs as $i => $tab): ?>
                            <button
                                class="nav-link <?php echo $i === 0 ? 'active' : ''; ?>"
                                type="button"
                                data-tab-id="<?php echo (int)$tab['id']; ?>"
                            >
                                <?php echo e($tab['name']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 slider-col">
                <div class="app-card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-semibold">Slider</div>
                        <div class="small text-muted" id="slideCounter"></div>
                    </div>

                    <div id="desktopSlider" class="desktop-slider">
                        <?php if ($defaultTabId && isset($slidesByTab[$defaultTabId])): ?>
                            <?php foreach ($slidesByTab[$defaultTabId] as $slide): ?>
                                <div class="slide-item mb-4">
                                    <h3 class="h5"><?php echo e($slide['title']); ?></h3>
                                    <div class="text-muted mb-2"><?php echo e($slide['subtitle']); ?></div>
                                    <div class="slide-body"><?php echo $slide['body']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="app-card p-3 h-100">
                    <div class="fw-semibold mb-2">Image</div>
                    <div class="image-square">
                        <img id="linkedImage" src="<?php echo e($defaultImage); ?>" alt="Selected slide image" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobile view -->
    <section class="mobile-only">
        <div class="accordion" id="tabsAccordion">
            <?php foreach ($tabs as $i => $tab): ?>
                <?php $tabId = (int)$tab['id']; ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-<?php echo $tabId; ?>">
                        <button class="accordion-button <?php echo $i === 0 ? '' : 'collapsed'; ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse-<?php echo $tabId; ?>"
                                aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                                aria-controls="collapse-<?php echo $tabId; ?>">
                            <?php echo e($tab['name']); ?>
                        </button>
                    </h2>
                    <div id="collapse-<?php echo $tabId; ?>"
                         class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>"
                         aria-labelledby="heading-<?php echo $tabId; ?>"
                         data-bs-parent="#tabsAccordion">
                        <div class="accordion-body">
                            <div class="mobile-slider" data-tab-id="<?php echo $tabId; ?>">
                                <?php if (isset($slidesByTab[$tabId])): ?>
                                    <?php foreach ($slidesByTab[$tabId] as $slide): ?>
                                        <div class="mobile-slide-item p-4 text-white d-flex flex-column justify-content-end rounded"
                                             style="background-image: url('<?php echo e($slide['image_path']); ?>'); background-size: cover; background-position: center; min-height: 250px;">
                                            <h3 class="h5 mb-1" style="text-shadow: 0 1px 3px rgba(0,0,0,0.8);"><?php echo e($slide['title']); ?></h3>
                                            <div class="small" style="text-shadow: 0 1px 3px rgba(0,0,0,0.8);"><?php echo e($slide['subtitle']); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<script>
    window.APP_DATA = <?php echo json_encode([
        'defaultTabId' => $defaultTabId,
        'slidesByTab'  => $slidesByTab,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
</script>

<!-- JS Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<script>
$(document).ready(function() {
    const $desktopSlider = $('#desktopSlider');
    const $linkedImage = $('#linkedImage');
    const $slideCounter = $('#slideCounter');

    // Initialize Desktop Slider
    function initDesktopSlider() {
        if ($desktopSlider.children().length > 0) {
            $desktopSlider.slick({
                dots: false,
                arrows: true,
                infinite: true,
                speed: 300,
                slidesToShow: 1,
                adaptiveHeight: true
            });
        }
    }

    // Initial load
    initDesktopSlider();
    
    // Set initial counter
    const initialCount = $desktopSlider.find('.slide-item').length;
    if(initialCount > 0) $slideCounter.text('1 / ' + initialCount);

    // Update Image on Slide Change
    $desktopSlider.on('afterChange', function(event, slick, currentSlide) {
        const activeTabId = $('#tabList .nav-link.active').data('tab-id');
        const slides = window.APP_DATA.slidesByTab[activeTabId] || [];
        
        if (slides[currentSlide]) {
            $linkedImage.attr('src', slides[currentSlide].image_path);
            $slideCounter.text((currentSlide + 1) + ' / ' + slides.length);
        }
    });

    // Handle Tab Clicks
    $('#tabList .nav-link').on('click', function(e) {
        e.preventDefault();
        const $this = $(this);
        const tabId = $this.data('tab-id');

        // Update UI classes
        $('#tabList .nav-link').removeClass('active');
        $this.addClass('active');

        // Destroy existing slider
        if ($desktopSlider.hasClass('slick-initialized')) {
            $desktopSlider.slick('unslick');
        }

        // Populate new slides
        const slides = window.APP_DATA.slidesByTab[tabId] || [];
        let html = '';
        
        if (slides.length === 0) {
            html = '<div class="p-3 text-muted">No slides available.</div>';
            $linkedImage.attr('src', '');
            $slideCounter.text('');
        } else {
            slides.forEach(s => {
                html += `
                    <div class="slide-item mb-4">
                        <h3 class="h5">${s.title}</h3>
                        <div class="text-muted mb-2">${s.subtitle}</div>
                        <div class="slide-body">${s.body}</div>
                    </div>
                `;
            });
            
            // Reset image to first slide
            $linkedImage.attr('src', slides[0].image_path);
            $slideCounter.text('1 / ' + slides.length);
        }

        $desktopSlider.html(html);
        initDesktopSlider();
    });

    // Initialize Mobile Sliders (Accordion)
    $('.mobile-slider').each(function() {
        if ($(this).children().length > 0) {
            $(this).slick({
                dots: true,
                arrows: false,
                infinite: true,
                autoplay: false
            });
        }
    });
    
    // Fix for Slick inside hidden accordion (refresh position when opened)
    $('.accordion-collapse').on('shown.bs.collapse', function () {
        $('.mobile-slider').slick('setPosition');
    });
});
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
